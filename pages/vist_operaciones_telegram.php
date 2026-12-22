
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Telegram\Bot\Api;

try {

    $config = require __DIR__ . '/../config/config_telegram_notificaciones.php';

    $telegram = new Api($config['token']);

    $actualizaciones = $telegram->getUpdates([
        'limit' => 10,
        'timeout' => 0
    ]);

    echo '<h2>Actualizaciones de Telegram</h2>';

    if (empty($actualizaciones)) {
        echo '<p>No hay mensajes nuevos.</p>';
        exit;
    }

    foreach ($actualizaciones as $actualizacion) {

        $mensaje = $actualizacion->getMessage();

        if (!$mensaje) {
            continue;
        }

        $chat = $mensaje->getChat();
        $usuario = $mensaje->getFrom();

        $chatId = $chat->getId();
        $texto = $mensaje->getText();

        echo '<hr>';

        echo '<p><strong>Chat ID:</strong> ' .
            htmlspecialchars((string) $chatId) .
            '</p>';

        echo '<p><strong>Usuario:</strong> ' .
            htmlspecialchars((string) $usuario->getFirstName()) .
            '</p>';

        echo '<p><strong>Mensaje:</strong> ' .
            htmlspecialchars((string) $texto) .
            '</p>';

        echo '<p><strong>Update ID:</strong> ' .
            htmlspecialchars((string) $actualizacion->getUpdateId()) .
            '</p>';
    }

} catch (\Throwable $e) {

    error_log('[TELEGRAM GETUPDATES] ' . $e->getMessage());

    echo '<h3>Error al consultar Telegram</h3>';

    echo '<p>' .
        htmlspecialchars($e->getMessage()) .
        '</p>';
}
