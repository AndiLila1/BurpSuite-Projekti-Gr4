<?php
require_once __DIR__ . "/mail_config.php";

function smtpRead($socket)
{
    $data = "";
    while ($line = fgets($socket, 515)) {
        $data .= $line;
        if (isset($line[3]) && $line[3] === " ") {
            break;
        }
    }
    return $data;
}

function smtpCommand($socket, $command, $expectedCode)
{
    fwrite($socket, $command . "\r\n");
    $response = smtpRead($socket);
    $code = (int)substr($response, 0, 3);

    if ($code !== $expectedCode) {
        throw new Exception("SMTP error: " . trim($response));
    }
}

function sendSmtpMail($toEmail, $toName, $subject, $body)
{
    if (
        SMTP_USERNAME === "emaili-yt@gmail.com" ||
        SMTP_PASSWORD === "APP_PASSWORD_KETU" ||
        empty(SMTP_USERNAME) ||
        empty(SMTP_PASSWORD)
    ) {
        return [false, "SMTP nuk eshte konfiguruar. Vendos emailin dhe App Password te includes/mail_config.php."];
    }

    $socket = @stream_socket_client(
        "ssl://" . SMTP_HOST . ":" . SMTP_PORT,
        $errno,
        $errstr,
        20,
        STREAM_CLIENT_CONNECT
    );

    if (!$socket) {
        return [false, "Nuk u lidh me SMTP: {$errstr} ({$errno})"];
    }

    try {
        smtpRead($socket);
        smtpCommand($socket, "EHLO localhost", 250);
        smtpCommand($socket, "AUTH LOGIN", 334);
        smtpCommand($socket, base64_encode(SMTP_USERNAME), 334);
        smtpCommand($socket, base64_encode(SMTP_PASSWORD), 235);
        smtpCommand($socket, "MAIL FROM:<" . SMTP_FROM_EMAIL . ">", 250);
        smtpCommand($socket, "RCPT TO:<" . $toEmail . ">", 250);
        smtpCommand($socket, "DATA", 354);

        $encodedSubject = "=?UTF-8?B?" . base64_encode($subject) . "?=";
        $safeToName = trim($toName) !== "" ? $toName : $toEmail;
        $message  = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
        $message .= "To: " . $safeToName . " <" . $toEmail . ">\r\n";
        $message .= "Subject: " . $encodedSubject . "\r\n";
        $message .= "MIME-Version: 1.0\r\n";
        $message .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $message .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $message .= $body . "\r\n.";

        smtpCommand($socket, $message, 250);
        smtpCommand($socket, "QUIT", 221);
        fclose($socket);

        return [true, ""];
    } catch (Exception $e) {
        fclose($socket);
        return [false, $e->getMessage()];
    }
}
?>
