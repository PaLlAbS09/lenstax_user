<?php
/**
 * SMTP Mailer for Lenstax CRM
 * Uses direct SSL socket connection to Gmail SMTP (smtp.gmail.com:465)
 * Requires no external dependencies or Composer packages.
 */

function sendLenstaxOtpEmail($toEmail, $recipientName, $otp, &$error = null)
{
    $smtpHost = 'ssl://smtp.gmail.com';
    $smtpPort = 465;
    $username = 'lenstax.auth@gmail.com';
    $password = 'aedtikmfpiearrsg'; // Gmail App Password

    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $socket = @stream_socket_client(
        "$smtpHost:$smtpPort",
        $errno,
        $errstr,
        15,
        STREAM_CLIENT_CONNECT,
        $context
    );

    if (!$socket) {
        $error = "Could not connect to mail server: $errstr ($errno)";
        return false;
    }

    $getResponse = function ($sock) {
        $data = "";
        while ($line = fgets($sock, 515)) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };

    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '220') {
        $error = "Server banner error: $res";
        fclose($socket);
        return false;
    }

    $host = !empty($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'localhost';
    fwrite($socket, "EHLO $host\r\n");
    $getResponse($socket);

    fwrite($socket, "AUTH LOGIN\r\n");
    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '334') {
        $error = "AUTH LOGIN rejected: $res";
        fclose($socket);
        return false;
    }

    fwrite($socket, base64_encode($username) . "\r\n");
    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '334') {
        $error = "Username rejected: $res";
        fclose($socket);
        return false;
    }

    fwrite($socket, base64_encode($password) . "\r\n");
    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '235') {
        $error = "Authentication failed: $res";
        fclose($socket);
        return false;
    }

    fwrite($socket, "MAIL FROM: <$username>\r\n");
    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '250') {
        $error = "MAIL FROM rejected: $res";
        fclose($socket);
        return false;
    }

    fwrite($socket, "RCPT TO: <$toEmail>\r\n");
    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '250') {
        $error = "RCPT TO rejected: $res";
        fclose($socket);
        return false;
    }

    fwrite($socket, "DATA\r\n");
    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '354') {
        $error = "DATA rejected: $res";
        fclose($socket);
        return false;
    }

    $subject = "Your Lenstax CRM Login Verification Code: $otp";
    $safeName = !empty($recipientName) ? htmlspecialchars($recipientName) : 'User';

    $htmlContent = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: "Segoe UI", Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
            .container { max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 1px solid #e5e7eb; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; text-align: center; color: #ffffff; }
            .header h1 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 0.5px; }
            .content { padding: 30px 25px; text-align: center; }
            .greeting { font-size: 15px; margin-bottom: 15px; color: #4b5563; }
            .otp-box { background: #f0f4ff; border: 2px dashed #667eea; border-radius: 10px; padding: 15px; margin: 20px auto; display: inline-block; }
            .otp-code { font-size: 32px; font-weight: 800; letter-spacing: 6px; color: #4338ca; font-family: monospace; }
            .note { font-size: 13px; color: #6b7280; line-height: 1.6; margin-top: 20px; }
            .footer { background: #f9fafb; padding: 15px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>Lenstax CRM</h1>
            </div>
            <div class="content">
                <p class="greeting">Hello <strong>' . $safeName . '</strong>,</p>
                <p style="font-size: 14px; color: #374151;">Use the following One-Time Password (OTP) to complete your login:</p>
                <div class="otp-box">
                    <span class="otp-code">' . htmlspecialchars($otp) . '</span>
                </div>
                <p class="note">This OTP is valid for <strong>2 minutes</strong>. Do not share this code with anyone.<br>If you did not attempt this login, please contact support immediately.</p>
            </div>
            <div class="footer">
                &copy; ' . date('Y') . ' Lenstax. All rights reserved.
            </div>
        </div>
    </body>
    </html>';

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Lenstax CRM <$username>\r\n";
    $headers .= "Reply-To: $username\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "Date: " . date("r") . "\r\n";

    $msgBody = "$headers\r\n$htmlContent\r\n.\r\n";
    fwrite($socket, $msgBody);
    $res = $getResponse($socket);
    if (substr($res, 0, 3) !== '250') {
        $error = "Failed to deliver message: $res";
        fclose($socket);
        return false;
    }

    fwrite($socket, "QUIT\r\n");
    fclose($socket);
    return true;
}
?>