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

        // 3. Submit abstract -> triggers Abstract Submitted email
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
        Mail::assertSent(TemplateMailable::class, fn ($m) => str_contains($m->emailSubject, $abstract->reference_code));

        // 4. Admin reviews & approves abstract -> triggers Abstract Approved email
        $admin = User::where('email', 'admin@mau.edu.ng')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/abstracts')->assertOk()->assertSee($abstract->reference_code);
        $this->actingAs($admin)->post(route('admin.abstracts.review', $abstract), [
            'status' => 'approved',
            'reviewer_notes' => 'Strong methodology and relevant to Sub-Theme 3.',
        ])->assertRedirect(route('admin.abstracts.show', $abstract));

        $this->assertSame('approved', $abstract->fresh()->status);
        Mail::assertSent(TemplateMailable::class, fn ($m) => str_contains($m->emailSubject, 'Abstract Approved'));

        // 5. Participant initiates Paystack payment & completes sandbox -> receipt page works
        $payInit = $this->actingAs($user->fresh())->post('/participant/payments/initiate', [
            'gateway' => 'paystack',
        ]);
        $payment = Payment::where('user_id', $user->id)->firstOrFail();
        $payInit->assertRedirect(route('participant.payments.sandbox', $payment));

        $this->actingAs($user->fresh())->post(route('participant.payments.sandbox.complete', $payment), [
            'action' => 'success',
        ])->assertRedirect(route('participant.payments.index'));

        $this->assertSame('paid', $payment->fresh()->status);
        $this->actingAs($user->fresh())->get(route('participant.payments.receipt', $payment))->assertOk()->assertSee($payment->reference);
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
        $this->actingAs($admin)->get('/admin/users')->assertOk();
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
