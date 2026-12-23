<?php

use Telegram\Bot\Api;


if (PHP_SAPI !== 'cli') {

    http_response_code(403);

    exit("Acceso no permitido.\n");
}

set_time_limit(0);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


// ==========================================================
// 2. CARGAR DEPENDENCIAS
// ==========================================================

require_once dirname(__DIR__) . '/vendor/autoload.php';

require_once dirname(__DIR__) .
    '/databases/conexion.php';

require_once dirname(__DIR__) .
    '/includes/TelegramVinculacion.php';


if (!isset($conn) || !($conn instanceof mysqli)) {

    exit("No se encontró una conexión MySQL válida.\n");
}

$conn->set_charset('utf8mb4');


// ==========================================================
// 3. CONFIGURACIÓN DEL BOT
// ==========================================================

$config = require dirname(__DIR__) .
    '/config/config_telegram_notificaciones.php';

if (
    empty($config['token']) ||
    empty($config['verification_secret'])
) {

    exit("Falta configurar el token o la clave de verificación.\n");
}

if (strlen($config['verification_secret']) < 64) {

    exit("La clave de verificación debe tener al menos 64 caracteres.\n");
}

$telegram = new Api($config['token']);


// ==========================================================
// 4. EVITAR PROCESOS SIMULTÁNEOS
// ==========================================================

$nombreLock = 'sigpr_telegram_getupdates';

$resultadoLock = $conn->query("
    SELECT GET_LOCK('{$nombreLock}', 0) AS lock_ok
");

$filaLock = $resultadoLock->fetch_assoc();

if ((int) $filaLock['lock_ok'] !== 1) {

    exit("Ya existe otro proceso de Telegram ejecutándose.\n");
}

// Liberar bloqueo cuando finalice el proceso.
register_shutdown_function(function () use ($conn, $nombreLock) {

    try {

        $conn->query(
            "SELECT RELEASE_LOCK('{$nombreLock}')"
        );
    } catch (Throwable $e) {

        error_log(
            '[SIGPR TELEGRAM LOCK] ' . $e->getMessage()
        );
    }
});


// ==========================================================
// 5. FUNCIONES PARA CONTROLAR UPDATE_ID
// ==========================================================

function sigprTelegramObtenerUltimoUpdateId(mysqli $conn): int
{

    $stmt = $conn->prepare("SELECT last_update_id_telegram_bot_state FROM telegram_bot_state WHERE id_telegram_bot_state = 1");
    $stmt->execute();
    $stmt->bind_result($ultimoId);

    if (!$stmt->fetch()) {

        $stmt->close();

        throw new RuntimeException(
            'No existe el registro inicial de telegram_bot_state.'
        );
    }

    $stmt->close();

    return (int) $ultimoId;
}


function sigprTelegramGuardarUltimoUpdateId(
    mysqli $conn,
    int $updateId
): void {

    $updateIdTexto = (string) $updateId;

    $stmt = $conn->prepare("UPDATE telegram_bot_state SET last_update_id_telegram_bot_state = ? WHERE id_telegram_bot_state = 1");

    $stmt->bind_param(
        "s",
        $updateIdTexto
    );

    $stmt->execute();

    $stmt->close();
}


// ==========================================================
// 6. INICIAR POLLING
// ==========================================================

$ultimoUpdateId = sigprTelegramObtenerUltimoUpdateId($conn);

$offset = $ultimoUpdateId + 1;

echo "============================================\n";
echo " SIGPR - NOTIFICACIONES TELEGRAM\n";
echo "============================================\n";

echo "Conexión con Telegram establecida.\n";
echo "Último Update ID: {$ultimoUpdateId}\n";
echo "Esperando mensajes...\n\n";


// ==========================================================
// 7. PROCESAMIENTO CONTINUO
// ==========================================================

while (true) {

    try {

        $actualizaciones = $telegram->getUpdates([

            'offset' => $offset,

            'limit' => 100,

            'timeout' => 25,

            'allowed_updates' => [
                'message'
            ]

        ]);

        if (empty($actualizaciones)) {

            continue;
        }

        $errorProcesamiento = false;

        foreach ($actualizaciones as $actualizacion) {

            $updateId = (int) $actualizacion->getUpdateId();

            try {

                $mensaje = $actualizacion->getMessage();

                if ($mensaje) {

                    sigprTelegramProcesarMensaje(
                        $conn,
                        $telegram,
                        $mensaje,
                        $config['verification_secret']
                    );
                }

                // Guardar actualización procesada.
                sigprTelegramGuardarUltimoUpdateId(
                    $conn,
                    $updateId
                );

                $offset = $updateId + 1;

                echo "[OK] Actualización procesada: {$updateId}\n";
            } catch (Throwable $e) {

                error_log(
                    '[SIGPR TELEGRAM UPDATE ' .
                        $updateId .
                        '] ' .
                        $e->getMessage()
                );

                echo "[ERROR] No se pudo procesar la actualización {$updateId}.\n";

                $errorProcesamiento = true;

                // No avanzar el offset.
                // Se intentará procesar nuevamente.
                break;
            }
        }

        if ($errorProcesamiento) {

            sleep(3);
        }
    } catch (Throwable $e) {

        error_log(
            '[SIGPR TELEGRAM GETUPDATES] ' .
                $e->getMessage()
        );

        echo "[ERROR] Falló la consulta de actualizaciones. Reintentando...\n";

        sleep(3);
    }
}
