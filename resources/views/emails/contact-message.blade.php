<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Portofolio</title>
</head>
<body style="margin:0;padding:0;background-color:#FAF7F2;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#1E2838;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#FAF7F2;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;background-color:#FFFFFF;border:1px solid #E8E2D5;border-radius:20px;overflow:hidden;">

                    {{-- Header --}}
                    <tr>
                        <td style="background-color:#1E2838;padding:28px 32px;">
                            <div style="font-size:10px;letter-spacing:0.18em;text-transform:uppercase;color:#F07B3F;font-weight:700;margin-bottom:10px;">
                                Pesan Baru dari Portofolio
                            </div>
                            <div style="font-size:22px;line-height:1.3;font-weight:800;color:#FFFFFF;">
                                {{ $subjectLine }}
                            </div>
                        </td>
                    </tr>

                    {{-- Sender --}}
                    <tr>
                        <td style="padding:26px 32px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#FAF7F2;border-radius:14px;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <div style="font-size:9px;letter-spacing:0.16em;text-transform:uppercase;color:#64748B;font-weight:700;margin-bottom:6px;">
                                            Pengirim
                                        </div>
                                        <div style="font-size:15px;font-weight:700;color:#1E2838;">
                                            {{ $senderName }}
                                        </div>
                                        <div style="font-size:13px;color:#475569;margin-top:3px;">
                                            <a href="mailto:{{ $senderEmail }}" style="color:#D1450F;text-decoration:none;font-weight:600;">{{ $senderEmail }}</a>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:22px 32px 0;">
                            <div style="font-size:9px;letter-spacing:0.16em;text-transform:uppercase;color:#64748B;font-weight:700;margin-bottom:10px;">
                                Isi Pesan
                            </div>
                            <div style="font-size:14px;line-height:1.75;color:#334155;white-space:pre-line;">{{ $bodyText }}</div>
                        </td>
                    </tr>

                    {{-- Action --}}
                    <tr>
                        <td style="padding:26px 32px 0;">
                            <a href="mailto:{{ $senderEmail }}?subject={{ rawurlencode('Re: '.$subjectLine) }}"
                               style="display:inline-block;background-color:#D1450F;color:#FFFFFF;font-size:11px;font-weight:800;letter-spacing:0.12em;text-transform:uppercase;text-decoration:none;padding:13px 22px;border-radius:12px;">
                                Balas Pesan
                            </a>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:26px 32px 30px;">
                            <div style="border-top:1px solid #E8E2D5;padding-top:16px;font-size:11px;line-height:1.6;color:#94A3B8;">
                                Dikirim otomatis dari formulir kontak portofolio Aulia Putri Nur Kurniawan.
                                Balas email ini untuk membalas langsung ke pengirim.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
