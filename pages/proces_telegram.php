
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Telegram\Bot\Api;

try {

    // Cargar configuración
    $config = require __DIR__ .
        '/../config/config_telegram_notificaciones.php';

    // Inicializar bot
    $telegram = new Api($config['token']);

    // Consultar información del bot
    $bot = $telegram->getMe();

    echo '<h2>Conexión correcta con Telegram</h2>';

    echo '<p><strong>Nombre:</strong> ' .
        htmlspecialchars($bot->getFirstName(), ENT_QUOTES, 'UTF-8') .
        '</p>';

    echo '<p><strong>Username:</strong> @' .
        htmlspecialchars($bot->getUsername(), ENT_QUOTES, 'UTF-8') .
        '</p>';

    echo '<p><strong>ID del bot:</strong> ' .
        htmlspecialchars((string) $bot->getId(), ENT_QUOTES, 'UTF-8') .
        '</p>';

} catch (\Throwable $e) {

    error_log('[PRUEBA TELEGRAM] ' . $e->getMessage());

    echo '<h2>Error de conexión con Telegram</h2>';

    echo '<p>' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') .
        '</p>';
}
