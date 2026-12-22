
<?php

use Telegram\Bot\Api;

// Cargar Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Función reutilizable para enviar notificaciones
function enviarTelegram(
    string $chatId,
    string $mensaje,
    array $opciones = []
): array {

    // Validar datos
    $chatId = trim($chatId);
    $mensaje = trim($mensaje);

    if ($chatId === '' || $mensaje === '') {
        return [
            'success' => false,
            'message' => 'El chat ID o el mensaje están vacíos.'
        ];
    }

    try {

        // Cargar configuración
        $config = require dirname(__DIR__) .
            '/config/config_telegram_notificaciones.php';

        if (empty($config['token'])) {
            throw new RuntimeException(
                'No se ha configurado el token de Telegram.'
            );
        }

        // Inicializar SDK
        $telegram = new Api($config['token']);

        // Parámetros del mensaje
        $datosMensaje = array_merge([
            'chat_id' => $chatId,
            'text' => $mensaje,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true
        ], $opciones);

        // Enviar mensaje
        $respuesta = $telegram->sendMessage($datosMensaje);

        return [
            'success' => true,
            'message' => 'Notificación enviada correctamente.',
            'message_id' => $respuesta->getMessageId()
        ];

    } catch (\Throwable $e) {

        error_log('[ERROR TELEGRAM] ' . $e->getMessage());

        return [
            'success' => false,
            'message' => 'Error al enviar la notificación por Telegram: ' .
                $e->getMessage()
        ];
    }
}
