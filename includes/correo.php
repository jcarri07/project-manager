
<?php

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

require_once dirname(__DIR__) . '/vendor/autoload.php';

function enviarCorreo(array $datos): array
{
    $destinatario = filter_var(
        $datos['destinatario_email'] ?? '',
        FILTER_VALIDATE_EMAIL
    );

    $nombreDestinatario = trim(
        $datos['destinatario_nombre'] ?? ''
    );

    $asunto = trim($datos['asunto'] ?? '');
    $html = trim($datos['html'] ?? '');
    $texto = trim($datos['texto'] ?? '');

    if (
        !$destinatario ||
        $asunto === '' ||
        ($html === '' && $texto === '')
    ) {
        return [
            'success' => false,
            'message' => 'Datos incompletos o inválidos.'
        ];
    }

    try {

        $config = require dirname(__DIR__) .
            '/config/config_correo_notificaciones.php';

        $transport = Transport::fromDsn($config['dsn']);

        $mailer = new Mailer($transport);

        $email = (new Email())
            ->from(new Address(
                $config['email'],
                $config['nombre']
            ))
            ->to(new Address(
                $destinatario,
                $nombreDestinatario
            ))
            ->subject($asunto);

        if ($html !== '') {
            $logoPath = dirname(__DIR__) . '/assets/img/apple-icon.png';

            if (strpos($html, 'cid:logo-sigpr') !== false) {

                if (!is_file($logoPath)) {
                    throw new \RuntimeException(
                        'No se encontró el logo SIGPR en: ' . $logoPath
                    );
                }

                $email->addPart((new DataPart(new File($logoPath), 'logo-sigpr', 'image/png'))->asInline());
            }

            $email->html($html);
        }

        if ($texto !== '') {
            $email->text($texto);
        }

        $replyTo = filter_var(
            $datos['reply_to'] ?? '',
            FILTER_VALIDATE_EMAIL
        );

        if ($replyTo) {
            $email->replyTo($replyTo);
        }

        $mailer->send($email);

        return [
            'success' => true,
            'message' => 'Correo enviado correctamente.'
        ];
    } catch (\Throwable $e) {

        error_log('[ERROR CORREO] ' . $e->getMessage());

        return [
            'success' => false,
            'message' => 'Error al enviar el correo: ' . $e->getMessage()
        ];
    }
}
