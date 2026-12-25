<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Reset Sandi</title>
</head>
<body style="margin: 0; padding: 20px 10px; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #334155;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 540px; margin: 0 auto; background-color: #ffffff; border-radius: 14px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
        
        <!-- Header Rapi & Ringan -->
        <tr>
            <td style="background-color: #ffffff; padding: 26px 28px 18px; text-align: center; border-bottom: 2px solid #16a34a;">
                <div style="font-size: 20px; font-weight: 800; color: #0d2461; text-transform: uppercase; letter-spacing: 0.5px;">
                    RA &amp; KOBER AL-IKHWAN
                </div>
                <div style="font-size: 11px; font-weight: 700; color: #16a34a; letter-spacing: 1px; margin-top: 4px; text-transform: uppercase;">
                    Portal Pendaftaran SPMB 2027/2028
                </div>
            </td>
        </tr>

        <!-- Content Body -->
        <tr>
            <td style="padding: 28px 28px 20px;">
                <div style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 12px;">
                    Halo, {{ $userName }}
                </div>
                <p style="font-size: 13.5px; line-height: 1.6; color: #475569; margin: 0 0 14px;">
                    Anda menerima email ini karena ada permintaan untuk mereset kata sandi akun pendaftar SPMB di <strong>RA &amp; KOBER AL-IKHWAN</strong>.
                </p>
                <p style="font-size: 13.5px; line-height: 1.6; color: #475569; margin: 0 0 20px;">
                    Gunakan kode verifikasi (OTP) berikut untuk melanjutkan proses reset kata sandi:
                </p>

                <!-- Box OTP Bersih & Rapi -->
                <div style="background-color: #f0fdf4; border: 2px solid #86efac; border-radius: 10px; padding: 20px; text-align: center; margin-bottom: 20px;">
                    <div style="font-size: 11px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 6px;">
                        KODE VERIFIKASI (OTP)
                    </div>
                    <div style="font-family: 'Courier New', Courier, monospace; font-size: 36px; font-weight: 800; color: #0d2461; letter-spacing: 8px;">
                        {{ $otp }}
                    </div>
                    <div style="font-size: 11px; color: #166534; font-weight: 600; margin-top: 6px;">
                        Berlaku selama 10 Menit
                    </div>
                </div>

                <!-- Info Keamanan -->
                <div style="background-color: #fefce8; border-left: 3px solid #eab308; padding: 10px 14px; border-radius: 4px; margin-bottom: 18px;">
                    <p style="margin: 0; font-size: 12px; line-height: 1.5; color: #854d0e;">
                        <strong>Perhatian:</strong> Jangan berikan kode ini kepada siapa pun demi keamanan akun Anda.
                    </p>
                </div>

                <p style="font-size: 12.5px; line-height: 1.5; color: #64748b; margin: 0;">
                    Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini dan kata sandi Anda akan tetap aman.
                </p>
            </td>
        </tr>

        <!-- Footer Ringan -->
        <tr>
            <td style="padding: 18px 28px; background-color: #f8fafc; border-top: 1px solid #f1f5f9; text-align: center;">
                <div style="font-size: 12px; font-weight: 700; color: #0d2461;">
                    Panitia SPMB RA &amp; KOBER AL-IKHWAN
                </div>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">
                    &copy; {{ date('Y') }} RA &amp; KOBER AL-IKHWAN. All rights reserved.
                </div>
            </td>
        </tr>

    </table>
</body>
</html>
