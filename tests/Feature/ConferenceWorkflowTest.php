<?php

namespace Tests\Feature;

use App\Mail\TemplateMailable;
use App\Models\AbstractSubmission;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\VerifyConferenceEmail;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ConferenceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Environmental Sustainability, Security and Development');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_full_participant_and_admin_workflow(): void
    {
        Notification::fake();
        Mail::fake();

        // 1. User signs up
        $response = $this->post('/register', [
            'name' => 'Dr. Ibrahim Yusuf',
            'email' => 'ibrahim@example.com',
            'phone' => '08030001111',
            'affiliation' => 'Modibbo Adama University, Yola',
            'participant_category' => 'local',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $user = User::where('email', 'ibrahim@example.com')->firstOrFail();
        Notification::assertSentTo($user, VerifyConferenceEmail::class);

        // 2. Verify email -> lands in /participant and triggers Registration Confirmation email
        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $this->actingAs($user)->get($verifyUrl)->assertRedirect(route('participant.dashboard'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        Mail::assertSent(TemplateMailable::class, fn ($m) => str_contains($m->emailSubject, 'Registration Confirmed'));

        // Participant portal pages load
        $this->actingAs($user->fresh())->get('/participant')->assertOk();
        $this->actingAs($user->fresh())->get('/participant/abstracts')->assertOk();
        $this->actingAs($user->fresh())->get('/participant/profile')->assertOk();

        // 3. Configure Option B: select reviewer to receive admin/reviewer alerts
        $admin = User::where('email', 'admin@mau.edu.ng')->firstOrFail();
        $reviewer = User::where('email', 'reviewer@mau.edu.ng')->firstOrFail();
        Setting::setValue('notify_admin_user_ids', json_encode([$reviewer->id]), 'notifications');

        // Submit abstract (v1) -> triggers author confirmation AND selected reviewer alert
        $this->actingAs($user->fresh())->post('/participant/abstracts', [
            'title' => 'Climate-Resilient Urban Drainage Systems in Yola',
            'sub_theme' => AbstractSubmission::SUB_THEMES[2],
            'co_authors' => 'Prof. M. Adamu',
            'affiliation' => 'Modibbo Adama University, Yola',
            'abstract_text' => str_repeat('Resilient infrastructure supports sustainable urban growth and climate adaptation across Northern Nigeria. ', 4),
            'keywords' => 'Climate resilience, Urban drainage, Smart cities',
        ])->assertRedirect(route('participant.abstracts.index'));

        $abstract = AbstractSubmission::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('pending', $abstract->status);
        $this->assertSame(1, $abstract->reviewLogs()->first()->version_number);
        Mail::assertSent(TemplateMailable::class, fn ($m) => str_contains($m->emailSubject, $abstract->reference_code));
        Mail::assertSent(TemplateMailable::class, fn ($m) => $m->hasTo('reviewer@mau.edu.ng') && str_contains($m->emailSubject, 'New Abstract Submitted'));

        // Participant updates abstract (v2) -> preserves v1 & logs v2 snapshot, alerts selected reviewer
        $this->actingAs($user->fresh())->put(route('participant.abstracts.update', $abstract), [
            'title' => 'Climate-Resilient Urban Drainage Systems in Yola (Revised)',
            'sub_theme' => AbstractSubmission::SUB_THEMES[2],
            'co_authors' => 'Prof. M. Adamu',
            'affiliation' => 'Modibbo Adama University, Yola',
            'abstract_text' => str_repeat('Updated resilient drainage modeling and flood mitigation strategies for Adamawa State. ', 4),
            'keywords' => 'Climate resilience, Urban drainage, Flood mitigation',
        ])->assertRedirect(route('participant.abstracts.index'));

        $this->assertSame(2, $abstract->reviewLogs()->max('version_number'));
        $this->actingAs($user->fresh())->get(route('participant.abstracts.history', $abstract))->assertOk()->assertSee('v2')->assertSee('v1');
        Mail::assertSent(TemplateMailable::class, fn ($m) => $m->hasTo('reviewer@mau.edu.ng') && str_contains($m->emailSubject, 'v2'));

        // 4. Admin reviews & approves abstract -> triggers Abstract Approved email
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/abstracts')->assertOk()->assertSee($abstract->reference_code);
        $this->actingAs($admin)->post(route('admin.abstracts.review', $abstract), [
            'status' => 'approved',
            'reviewer_notes' => 'Strong methodology and relevant to Sub-Theme 3.',
        ])->assertRedirect(route('admin.abstracts.show', $abstract));

        $this->assertSame('approved', $abstract->fresh()->status);
        $this->assertSame(3, $abstract->reviewLogs()->count());
        $this->actingAs($admin)->get(route('admin.abstracts.show', $abstract))->assertOk()->assertSee('Review Logs (3)');
        Mail::assertSent(TemplateMailable::class, fn ($m) => str_contains($m->emailSubject, 'Abstract Approved'));

        // 5. Participant pays per-abstract & duplicate initiation is prevented if previous attempt succeeded
        Setting::setValue('zainpay_mode', 'live', 'zainpay');
        Setting::setValue('zainpay_private_key', 'live-zainpay-token', 'zainpay', true);
        Setting::setValue('zainpay_zainbox_code', 'MAU_FES_01', 'zainpay');

        Http::fake([
            'https://api.zainpay.ng/zainbox/card/initialize/payment' => Http::response([
                'code' => '00',
                'description' => 'successful',
                'data' => 'https://checkout.zainpay.ng/pay?reference=test-checkout',
            ], 200),
            'https://api.zainpay.ng/virtual-account/wallet/deposit/verify/v2/*' => Http::sequence()
                ->push(['code' => '00', 'data' => ['paymentStatus' => 'pending']], 200)
                ->push(['code' => '00', 'data' => ['paymentStatus' => 'success', 'txnRef' => 'ZP-123']], 200),
            'https://api.zainpay.ng/virtual-account/dynamic/deposit/status/*' => Http::response([
                'code' => '00',
                'data' => ['paymentStatus' => 'pending'],
            ], 200),
            'https://api.zainpay.ng/virtual-account/wallet/transaction/verify/*' => Http::response([
                'code' => '00',
                'data' => ['paymentStatus' => 'pending'],
            ], 200),
        ]);

        $this->actingAs($user->fresh())->get(route('participant.abstracts.pay', $abstract))->assertOk();

        $payInit = $this->actingAs($user->fresh())->post('/participant/payments/initiate', [
            'abstract_submission_id' => $abstract->id,
            'gateway' => 'zainpay',
        ]);
        $payment = Payment::where('user_id', $user->id)->firstOrFail();
        $this->assertSame($abstract->id, $payment->abstract_submission_id);
        $payInit->assertRedirect('https://checkout.zainpay.ng/pay?reference=test-checkout');

        // First callback returns pending -> keeps payment re-queryable
        $this->actingAs($user->fresh())
            ->get(route('participant.payments.callback.zainpay', ['txnRef' => $payment->reference]))
            ->assertRedirect(route('participant.payments.index'));
        $this->assertSame('pending', $payment->fresh()->status);

        // Attempting to initiate a NEW payment for the same abstract checks previous attempt first,
        // confirms it as paid, and aborts creating a duplicate payment!
        $this->actingAs($user->fresh())->post('/participant/payments/initiate', [
            'abstract_submission_id' => $abstract->id,
            'gateway' => 'zainpay',
        ])->assertRedirect(route('participant.abstracts.index'));

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(1, Payment::where('abstract_submission_id', $abstract->id)->count());
        $this->actingAs($user->fresh())
            ->get(route('participant.payments.receipt', $payment))
            ->assertOk()
            ->assertSee($payment->reference)
            ->assertSee($abstract->title)
            ->assertSee('<svg', false);

        // Public verification route works without login
        auth()->logout();
        $this->get(route('receipt.verify', $payment->reference))
            ->assertOk()
            ->assertSee('Official Payment Receipt Verified')
            ->assertSee($abstract->title);

        Mail::assertSent(TemplateMailable::class, fn ($m) => str_contains($m->emailSubject, 'Payment Confirmed'));
    }

    public function test_admin_and_participant_portals_are_strictly_separated(): void
    {
        $admin = User::where('email', 'admin@mau.edu.ng')->firstOrFail();
        $participant = User::where('email', 'participant@mau.edu.ng')->firstOrFail();

        // Admin visiting /participant is redirected to /admin
        $this->actingAs($admin)->get('/participant')->assertRedirect(route('admin.dashboard'));

        // Participant visiting /admin gets 403 Forbidden
        $this->actingAs($participant)->get('/admin')->assertForbidden();

        // Guest redirects to respective login pages
        auth()->logout();
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/participant')->assertRedirect(route('login'));

        // Admin cannot log in on participant login; participant cannot log in on admin login
        $this->post('/login', ['email' => 'admin@mau.edu.ng', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => 'participant@mau.edu.ng', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin logs in on /admin/login and logs out to /admin/login
        $this->post('/admin/login', ['email' => 'admin@mau.edu.ng', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // Admin modules accessible
        $this->actingAs($admin)->get('/admin/participants')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('Local Participant');

        // Admin creates a new participant category & fee dynamically -> appears on landing & signup
        $this->actingAs($admin)->post('/admin/categories', [
            'label' => 'Early Bird Scholar',
            'badge' => 'Promo',
            'currency' => 'NGN',
            'amount' => 25000,
            'description' => 'Discounted early registration.',
        ])->assertRedirect();

        $this->get('/')->assertSee('Early Bird Scholar')->assertSee('25,000');
        auth()->logout();
        $this->get('/register')->assertOk()->assertSee('Early Bird Scholar');
        $this->actingAs($admin)->get('/admin/roles')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();
        $this->actingAs($admin)->get('/admin/email-templates')->assertOk();

        // Update Theme Colors
        $this->actingAs($admin)->post('/admin/settings', [
            'section' => 'general',
            'site_name' => 'FESCON 2027',
            'conference_title' => 'Environmental Sustainability, Security and Development',
            'conference_subtitle' => 'Pathways to Resilient Communities and Sustainable Futures',
            'institution_name' => 'Faculty of Environmental Sciences · MAU Yola',
            'conference_dates' => '5 – 8 May 2027',
            'conference_venue' => 'MAU Yola',
            'contact_email' => 'fescon@mau.edu.ng',
            'theme_primary' => '#123456',
            'theme_primary_light' => '#234567',
            'theme_accent' => '#f59e0b',
            'theme_navy' => '#0f172a',
        ])->assertRedirect();

        $this->assertSame('#123456', Setting::getValue('theme_primary'));
    }
}
