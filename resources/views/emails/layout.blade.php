<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $emailSubject }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6f4;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f3f6f4;padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #dbe5df;">
          <tr>
            <td style="background-color:{{ $primaryColor ?? '#0a3125' }};padding:26px 32px;border-bottom:4px solid {{ $accentColor ?? '#e5a00d' }};">
              <p style="margin:0;font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:{{ $accentColor ?? '#e5a00d' }};font-weight:700;">
                Modibbo Adama University, Yola &middot; Faculty of Environmental Sciences
              </p>
              <h1 style="margin:6px 0 0;font-size:20px;color:#ffffff;font-weight:700;">
                {{ $conferenceName ?? 'FESCON 2027' }}
              </h1>
            </td>
          </tr>
          <tr>
            <td style="padding:32px;font-size:15px;line-height:1.65;color:#334155;">
              {!! $htmlBody !!}
            </td>
          </tr>
          <tr>
            <td style="background:#f8faf9;padding:20px 32px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;text-align:center;">
              <p style="margin:0 0 6px;">International Conference on Environmental Sustainability, Security and Development (5 – 8 May 2027)</p>
              <p style="margin:0;">Modibbo Adama University, Yola, Adamawa State, Nigeria &middot; fescon@mau.edu.ng</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
