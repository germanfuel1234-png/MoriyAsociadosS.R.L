<?php
// Procesa el formulario de contacto y envía un mail a la casilla de la empresa.
// Usa SMTP real (lib/smtp-mailer.php + mail-config.php) si está configurado;
// si no, cae a mail() nativo de PHP (ver mail-config.example.php).

declare(strict_types=1);

require_once __DIR__ . '/lib/smtp-mailer.php';

$destino = 'mori@morisrl.com.ar';

function volver(string $estado): void {
  header('Location: contacto.php?enviado=' . $estado);
  exit;
}

function irAGracias(): void {
  header('Location: gracias.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: contacto.php');
  exit;
}

// Honeypot: si el campo oculto viene completo, es un bot. Mostramos éxito sin enviar nada.
if (!empty($_POST['sitio_web'])) {
  irAGracias();
}

// Rate limit simple por IP (sin sesión ni base de datos: un archivo por IP con el
// timestamp del último envío). Evita que un script mande mails sin límite.
$rateLimitSeconds = 30;
$rateDir = __DIR__ . '/data/ratelimit';
if (!is_dir($rateDir)) {
  mkdir($rateDir, 0700, true);
  file_put_contents($rateDir . '/.htaccess', "Require all denied\n");
}
$ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
$rateFile = $rateDir . '/' . hash('sha256', $ip) . '.txt';
if (is_file($rateFile) && (time() - filemtime($rateFile)) < $rateLimitSeconds) {
  volver('limite');
}
touch($rateFile);

// Despojar CR/LF de los campos que van a un header de mail, para evitar inyección
// de headers adicionales (ej. "nombre" con "\r\nBcc: ..." agregando destinatarios).
$sinSaltos = static fn(string $v): string => str_replace(["\r", "\n"], '', $v);

$nombre  = $sinSaltos(trim($_POST['nombre'] ?? ''));
$email   = trim($_POST['email'] ?? '');
$asunto  = $sinSaltos(trim($_POST['asunto'] ?? ''));
$mensaje = trim($_POST['mensaje'] ?? '');

if ($nombre === '' || $email === '' || $asunto === '' || $mensaje === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  volver('error');
}

$cuerpo = "Nombre: {$nombre}\n";
$cuerpo .= "Email: {$email}\n";
$cuerpo .= "Asunto: {$asunto}\n\n";
$cuerpo .= "Mensaje:\n{$mensaje}\n";

$asuntoCompleto = '[Web] ' . $asunto;
$replyTo = $nombre . ' <' . $email . '>';

$configFile = __DIR__ . '/mail-config.php';
$enviado = false;

if (is_file($configFile)) {
  $config = require $configFile;
  try {
    $mailer = new SmtpMailer($config['host'], $config['port'], $config['username'], $config['password']);
    $mailer->send($config['username'], 'Formulario Web', $destino, $replyTo, $asuntoCompleto, $cuerpo);
    $enviado = true;
  } catch (SmtpMailerException $e) {
    error_log('Error SMTP contacto-enviar.php: ' . $e->getMessage());
    $enviado = false;
  }
} else {
  // Sin mail-config.php: intento con mail() nativo (requiere sendmail en el hosting).
  $headers = [];
  $headers[] = 'MIME-Version: 1.0';
  $headers[] = 'Content-type: text/plain; charset=UTF-8';
  $headers[] = 'From: Formulario Web <no-responder@morisrl.com.ar>';
  $headers[] = 'Reply-To: ' . $replyTo;
  $enviado = mail($destino, $asuntoCompleto, $cuerpo, implode("\r\n", $headers));
}

if ($enviado) {
  irAGracias();
}
volver('error');
