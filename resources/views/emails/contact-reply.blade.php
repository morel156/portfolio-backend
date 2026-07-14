<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#0b0f1a;font-family:'Segoe UI',Helvetica,Arial,sans-serif;color:#e6e9f0;">
    <div style="max-width:600px;margin:0 auto;padding:32px 24px;">
        <div style="background:#131a2a;border:1px solid #1f2a44;border-radius:16px;padding:32px;">
            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;">Bonjour {{ $contact->name }},</p>

            <div style="font-size:15px;line-height:1.7;white-space:pre-line;">{{ $replyBody }}</div>

            <hr style="border:none;border-top:1px solid #1f2a44;margin:28px 0;">

            <p style="margin:0 0 6px;font-size:12px;color:#8a93a8;">En réponse à votre message :</p>
            <blockquote style="margin:0;padding:12px 16px;border-left:3px solid #3b82f6;background:#0f1626;border-radius:8px;font-size:13px;color:#aab3c5;white-space:pre-line;">{{ $contact->message }}</blockquote>

            <p style="margin:24px 0 0;font-size:13px;color:#8a93a8;">— {{ config('app.name') }}</p>
        </div>
    </div>
</body>
</html>
