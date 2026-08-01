<?php

function send_mail(string $toEmail, string $subject, string $message): bool
{
    $headers = [
        'From' => GMAIL_USER,
        'Reply-To' => GMAIL_USER,
        'Content-Type' => 'text/plain; charset=UTF-8',
        'X-Mailer' => 'PHP/' . phpversion()
    ];
    $headersStr = '';
    foreach ($headers as $key => $value) {
        $headersStr .= $key . ': ' . $value . "\r\n";
    }

    return @mail($toEmail, $subject, $message, $headersStr);
}

function send_verification_email(string $user, string $toEmail)
{
    $subject = "Welcome to camagru {$user}!";
    $rawToken = bin2hex(random_bytes(25));
    $verifyUrl = APP_URL . "/api/verification?token={$rawToken}";

    $message = <<<EOT
Hello $user,

Thanks for signing up! Please click the link below to verify your email address:

{$verifyUrl}

This link expires in 30 minutes.

If you didn’t request this, you can ignore this message.
EOT;

    send_mail($toEmail, $subject, $message);
    return hash('sha256', $rawToken);
}

function send_reset_email(string $user, string $toEmail)
{
    $subject = "Camagru password reset";
    $rawToken = bin2hex(random_bytes(25));
    $resetUrl = APP_URL . "/reset?token={$rawToken}";

    $message = <<<EOT
Hello $user,

Someone (hopefully you) requested a password reset for your Camagru account.
Click the link below to choose a new password:

{$resetUrl}

This link expires in 30 minutes.

If you didn’t request this, you can ignore this message.
EOT;

    send_mail($toEmail, $subject, $message);
    return hash('sha256', $rawToken);
}

function send_comment_notification(string $author, string $toEmail, string $commenter)
{
    $subject = "New comment on your Camagru picture";
    $galleryUrl = APP_URL . "/gallery";

    $message = <<<EOT
Hello $author,

$commenter just commented one of your pictures on Camagru!
Check it out here:

{$galleryUrl}

You can disable these notifications in your account settings.
EOT;

    send_mail($toEmail, $subject, $message);
}
