<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau message de contact</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,0.08);">
                    <tr>
                        <td style="height:6px;background:linear-gradient(90deg,#22d3ee,#2563eb,#7c3aed,#f59e0b);"></td>
                    </tr>
                    <tr>
                        <td style="padding:36px 36px 8px;">
                            <p style="margin:0 0 6px;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#2563eb;">
                                Portfolio &middot; Formulaire de contact
                            </p>
                            <h1 style="margin:0 0 18px;font-size:22px;line-height:1.3;color:#0f172a;font-weight:800;">
                                Nouveau message de {{ $data['name'] ?? '—' }}
                            </h1>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#334155;line-height:1.7;margin-bottom:20px;">
                                <tr>
                                    <td style="padding:4px 0;width:90px;color:#94a3b8;font-weight:600;">Nom</td>
                                    <td style="padding:4px 0;font-weight:600;">{{ $data['name'] ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0;color:#94a3b8;font-weight:600;">Email</td>
                                    <td style="padding:4px 0;"><a href="mailto:{{ $data['email'] ?? '' }}" style="color:#2563eb;text-decoration:none;">{{ $data['email'] ?? '—' }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0;color:#94a3b8;font-weight:600;">Téléphone</td>
                                    <td style="padding:4px 0;">{{ ($data['phone'] ?? '') !== '' ? $data['phone'] : '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0;color:#94a3b8;font-weight:600;">Sujet</td>
                                    <td style="padding:4px 0;">{{ ($data['subject'] ?? '') !== '' ? $data['subject'] : '—' }}</td>
                                </tr>
                            </table>
                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px 20px;margin-bottom:24px;">
                                <p style="margin:0;font-size:14px;line-height:1.8;color:#334155;white-space:pre-line;">{{ $data['message'] ?? '' }}</p>
                            </div>
                            <a href="mailto:{{ $data['email'] ?? '' }}" style="display:inline-block;background:linear-gradient(90deg,#2563eb,#7c3aed);color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;">
                                Répondre &rarr;
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 36px 32px;">
                            <div style="border-top:1px solid #e2e8f0;padding-top:18px;">
                                <p style="margin:0;font-size:12px;color:#94a3b8;line-height:1.6;">
                                    Message reçu via le formulaire de contact du portfolio.
                                    Il est aussi disponible dans le back-office (Contacts).
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>
                <p style="margin:18px 0 0;font-size:11px;color:#cbd5e1;">© {{ date('Y') }} GUELLY Morel — Développeur Full Stack</p>
            </td>
        </tr>
    </table>
</body>
</html>
