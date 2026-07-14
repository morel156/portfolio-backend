<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,0.08);">
                    <!-- Bandeau -->
                    <tr>
                        <td style="height:6px;background:linear-gradient(90deg,#22d3ee,#2563eb,#7c3aed,#f59e0b);"></td>
                    </tr>
                    <tr>
                        <td style="padding:36px 36px 8px;">
                            <p style="margin:0 0 6px;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#2563eb;">
                                Nouvel article &middot; {{ ucfirst($post->category) }}
                            </p>
                            <h1 style="margin:0 0 14px;font-size:24px;line-height:1.3;color:#0f172a;font-weight:800;">
                                {{ $post->title }}
                            </h1>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#475569;">
                                {{ $post->excerpt }}
                            </p>
                            <a href="{{ $articleUrl }}" style="display:inline-block;background:linear-gradient(90deg,#2563eb,#7c3aed);color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;">
                                Lire l'article &rarr;
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 36px 32px;">
                            <div style="border-top:1px solid #e2e8f0;padding-top:18px;">
                                <p style="margin:0;font-size:12px;color:#94a3b8;line-height:1.6;">
                                    Vous recevez cet email car vous êtes inscrit à la newsletter de GUELLY Morel.<br>
                                    <a href="{{ $unsubscribeUrl }}" style="color:#94a3b8;text-decoration:underline;">Se désabonner</a>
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
