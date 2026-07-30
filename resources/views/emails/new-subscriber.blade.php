<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouvel abonné newsletter</title>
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
                                Portfolio &middot; Newsletter
                            </p>
                            <h1 style="margin:0 0 14px;font-size:22px;line-height:1.3;color:#0f172a;font-weight:800;">
                                🎉 Nouvel abonné à la newsletter
                            </h1>
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#475569;">
                                Un visiteur vient de s'inscrire à la newsletter du portfolio :
                            </p>
                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px 20px;margin-bottom:24px;">
                                <p style="margin:0;font-size:16px;font-weight:700;color:#2563eb;">{{ $subscriberEmail }}</p>
                                <p style="margin:6px 0 0;font-size:12px;color:#94a3b8;">Inscrit le {{ now()->format('d/m/Y à H:i') }}</p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 36px 32px;">
                            <div style="border-top:1px solid #e2e8f0;padding-top:18px;">
                                <p style="margin:0;font-size:12px;color:#94a3b8;line-height:1.6;">
                                    La liste complète des abonnés est disponible dans le back-office (Abonnés).
                                    Cet abonné recevra automatiquement un email à chaque nouvel article publié.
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
