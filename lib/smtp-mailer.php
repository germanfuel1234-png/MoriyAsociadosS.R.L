<?php
declare(strict_types=1);

// Cliente SMTP mínimo, sin dependencias externas. Soporta STARTTLS (puerto 587)
// y AUTH LOGIN, que es lo que necesita el envío por smtp.correoseguro.co de LatinCloud.

final class SmtpMailerException extends RuntimeException {}

final class SmtpMailer
{
    private $socket;

    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $username,
        private readonly string $password,
        private readonly int $timeout = 10
    ) {
    }

    public function send(string $from, string $fromName, string $to, string $replyTo, string $subject, string $body): void
    {
        $this->connect();
        $this->expect(220);

        $this->command('EHLO ' . $this->ehloDomain());
        $this->expectMultiline(250);

        $this->command('STARTTLS');
        $this->expect(220);

        if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new SmtpMailerException('No se pudo iniciar TLS con el servidor SMTP.');
        }

        $this->command('EHLO ' . $this->ehloDomain());
        $this->expectMultiline(250);

        $this->command('AUTH LOGIN');
        $this->expect(334);
        $this->command(base64_encode($this->username));
        $this->expect(334);
        $this->command(base64_encode($this->password));
        $this->expect(235);

        $this->command('MAIL FROM:<' . $from . '>');
        $this->expect(250);
        $this->command('RCPT TO:<' . $to . '>');
        $this->expect(250);

        $this->command('DATA');
        $this->expect(354);

        $headers = [
            'From: ' . $fromName . ' <' . $from . '>',
            'To: <' . $to . '>',
            'Reply-To: ' . $replyTo,
            'Subject: ' . $subject,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Date: ' . date('r'),
        ];
        $bodyEscaped = preg_replace('/^\./m', '..', $body);
        $this->raw(implode("\r\n", $headers) . "\r\n\r\n" . $bodyEscaped . "\r\n.\r\n");
        $this->expect(250);

        $this->command('QUIT');
        fclose($this->socket);
    }

    private function connect(): void
    {
        $context = stream_context_create();
        $socket = @stream_socket_client(
            'tcp://' . $this->host . ':' . $this->port,
            $errno,
            $errstr,
            $this->timeout,
            STREAM_CLIENT_CONNECT,
            $context
        );
        if ($socket === false) {
            throw new SmtpMailerException("No se pudo conectar a {$this->host}:{$this->port} ({$errstr})");
        }
        stream_set_timeout($socket, $this->timeout);
        $this->socket = $socket;
    }

    private function ehloDomain(): string
    {
        return $_SERVER['SERVER_NAME'] ?? 'localhost';
    }

    private function command(string $line): void
    {
        $this->raw($line . "\r\n");
    }

    private function raw(string $data): void
    {
        fwrite($this->socket, $data);
    }

    private function readLine(): string
    {
        $line = fgets($this->socket, 515);
        if ($line === false) {
            throw new SmtpMailerException('El servidor SMTP cerró la conexión inesperadamente.');
        }
        return $line;
    }

    private function expect(int $code): string
    {
        $line = $this->readLine();
        if ((int) substr($line, 0, 3) !== $code) {
            throw new SmtpMailerException("Respuesta SMTP inesperada (se esperaba {$code}): {$line}");
        }
        return $line;
    }

    private function expectMultiline(int $code): void
    {
        do {
            $line = $this->readLine();
            if ((int) substr($line, 0, 3) !== $code) {
                throw new SmtpMailerException("Respuesta SMTP inesperada (se esperaba {$code}): {$line}");
            }
        } while (isset($line[3]) && $line[3] === '-');
    }
}
