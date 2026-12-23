<?php

use Telegram\Bot\Api;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

require_once dirname(__DIR__) . '/vendor/autoload.php';

define('SIGPR_TELEGRAM_MAX_INTENTOS', 5);
define('SIGPR_TELEGRAM_VIGENCIA_MINUTOS', 5);
define('SIGPR_TELEGRAM_MAX_SOLICITUDES', 3);

function sigprTelegramEnviarMensaje(
    Api $telegram,
    string $chatId,
    string $mensaje
): void {

    try {

        $telegram->sendMessage([
            'chat_id' => $chatId,
            'text' => $mensaje
        ]);
    } catch (Throwable $e) {

        error_log(
            '[SIGPR TELEGRAM MENSAJE] ' . $e->getMessage()
        );
    }
}

function sigprTelegramNormalizarCedula(
    string $cedula
): ?string {
    $cedula = strtoupper(trim($cedula));
    $cedula = preg_replace('/[\s.\-]/u', '', $cedula);
    $cedula = preg_replace('/^[VEJGP]/', '', $cedula);
    if (!preg_match('/^\d{5,12}$/', $cedula)) {
        return null;
    }
    return $cedula;
}

function sigprTelegramBuscarUsuario(
    mysqli $conn,
    string $cedula
): ?array {

    $sql = "SELECT id_usuario, nombre_user, apellido_user, email, users_telegram_chat_id FROM users
        WHERE REPLACE(REPLACE(REPLACE(UPPER(cedula), '-', ''),' ', ''),'.', '') = ? LIMIT 1";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $cedula);

    $stmt->execute();

    $stmt->bind_result($idUsuario, $nombre, $apellido, $email, $chatIdActual);

    if (!$stmt->fetch()) {

        $stmt->close();

        return null;
    }

    $usuario = [
        'id_usuario' => (int) $idUsuario,
        'nombre_user' => $nombre,
        'apellido_user' => $apellido,
        'email' => $email,
        'users_telegram_chat_id' => $chatIdActual
    ];

    $stmt->close();

    return $usuario;
}


// ==========================================================
// 4. CONTAR SOLICITUDES RECIENTES
// ==========================================================

function sigprTelegramContarSolicitudesChat(
    mysqli $conn,
    string $chatId
): int {

    $stmt = $conn->prepare(" SELECT COUNT(*) FROM telegram_verification_codes
        WHERE users_telegram_chat_id = ? AND created_at_telegram_verification_codes >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)");

    $stmt->bind_param("s", $chatId);

    $stmt->execute();

    $stmt->bind_result($cantidad);

    $stmt->fetch();

    $stmt->close();

    return (int) $cantidad;
}


function sigprTelegramContarSolicitudesUsuario(
    mysqli $conn,
    int $idUsuario
): int {

    $stmt = $conn->prepare("SELECT COUNT(*) FROM telegram_verification_codes
        WHERE id_usuario = ? AND created_at_telegram_verification_codes >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)");

    $stmt->bind_param("i", $idUsuario);

    $stmt->execute();

    $stmt->bind_result($cantidad);

    $stmt->fetch();

    $stmt->close();

    return (int) $cantidad;
}


// ==========================================================
// 5. ENVIAR CÓDIGO MEDIANTE SYMFONY MAILER
// ==========================================================

function sigprTelegramEnviarCodigoCorreo(
    string $emailUsuario,
    string $nombreUsuario,
    string $codigo
): bool {

    try {

        $configCorreo = require dirname(__DIR__) .
            '/config/config_correo_notificaciones.php';

        if (
            empty($configCorreo['dsn']) ||
            empty($configCorreo['email']) ||
            empty($configCorreo['nombre'])
        ) {

            throw new RuntimeException(
                'Configuración de correo incompleta.'
            );
        }

        $nombreSeguro = htmlspecialchars(
            $nombreUsuario,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $codigoSeguro = htmlspecialchars(
            $codigo,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $transport = Transport::fromDsn(
            $configCorreo['dsn']
        );

        $mailer = new Mailer($transport);

        $email = (new Email())
            ->from(
                new Address(
                    $configCorreo['email'],
                    $configCorreo['nombre']
                )
            )
            ->to(
                new Address(
                    $emailUsuario,
                    $nombreUsuario
                )
            )
            ->subject(
                'Código de verificación - SIGPR'
            )
            ->text(
                "Hola {$nombreUsuario}.\n\n" .
                    "Tu código de verificación de Telegram es: {$codigo}\n\n" .
                    "Este código vence en cinco minutos y solo puede utilizarse una vez.\n\n" .
                    "Si no solicitaste esta vinculación, ignora este mensaje."
            )
            ->html(
                <<<HTML
                <!DOCTYPE html>
                <html lang="es">
                <head>
                    <meta charset="UTF-8">
                    <title>Verificación SIGPR</title>
                </head>
                <body style="font-family:Arial,sans-serif;background:#F1F4F8;padding:25px;">
                    <div style="max-width:550px;margin:auto;background:#FFFFFF;padding:30px;border-radius:10px;">
                        <h2 style="color:#204C81;">Sistema de Gestión de Proyectos</h2>

                        <p>Hola <strong>{$nombreSeguro}</strong>.</p>

                        <p>
                            Has solicitado vincular tu cuenta de SIGPR
                            con Telegram.
                        </p>

                        <p>Tu código de verificación es:</p>

                        <div style="background:#F1F4F8;padding:20px;text-align:center;border-radius:8px;">
                            <span style="font-size:32px;font-weight:bold;letter-spacing:8px;color:#204C81;">
                                {$codigoSeguro}
                            </span>
                        </div>

                        <p>
                            Este código vence en <strong>cinco minutos</strong>
                            y solo puede utilizarse una vez.
                        </p>

                        <p style="color:#777;font-size:13px;">
                            Si no solicitaste esta vinculación,
                            ignora este mensaje.
                        </p>
                    </div>
                </body>
                </html>
                HTML
            );

        $mailer->send($email);

        return true;
    } catch (Throwable $e) {

        error_log(
            '[SIGPR TELEGRAM CORREO] ' . $e->getMessage()
        );

        return false;
    }
}


// ==========================================================
// 6. COMPROBAR SI EL CHAT YA TIENE UNA VERIFICACIÓN ACTIVA
// ==========================================================

function sigprTelegramTieneVerificacionPendiente(
    mysqli $conn,
    string $chatId
): bool {

    // Marcar como expirados los códigos vencidos de este chat.
    $stmt = $conn->prepare(" UPDATE telegram_verification_codes SET status_telegram_verification_codes  = 'expired'
        WHERE users_telegram_chat_id = ? AND status_telegram_verification_codes  = 'pending' AND expires_at_telegram_verification_codes <= NOW() ");

    $stmt->bind_param("s", $chatId);

    $stmt->execute();

    $stmt->close();

    $stmt = $conn->prepare(" SELECT id_telegram_verification_codes  FROM telegram_verification_codes 
    WHERE users_telegram_chat_id = ? AND status_telegram_verification_codes = 'pending' AND expires_at_telegram_verification_codes > NOW() ORDER BY id_telegram_verification_codes DESC LIMIT 1 ");

    $stmt->bind_param("s", $chatId);

    $stmt->execute();

    $stmt->store_result();

    $existe = $stmt->num_rows > 0;

    $stmt->close();

    return $existe;
}


// ==========================================================
// 7. SOLICITAR CÓDIGO DE VERIFICACIÓN
// ==========================================================

function sigprTelegramSolicitarCodigo(
    mysqli $conn,
    Api $telegram,
    string $chatId,
    string $cedula,
    string $verificationSecret
): void {

    $respuestaGenerica =
        "Si la cédula está registrada y tiene un correo válido, " .
        "recibirás un código de verificación. " .
        "Introduce ese código aquí cuando lo recibas.";

    // ----------------------------------------------
    // Limitar solicitudes por chat.
    // ----------------------------------------------

    if (
        sigprTelegramContarSolicitudesChat($conn, $chatId)
        >= SIGPR_TELEGRAM_MAX_SOLICITUDES
    ) {

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            'Has alcanzado el límite de solicitudes. Inténtalo nuevamente después de 15 minutos.'
        );

        return;
    }

    // ----------------------------------------------
    // Buscar usuario mediante su cédula.
    // ----------------------------------------------

    $usuario = sigprTelegramBuscarUsuario(
        $conn,
        $cedula
    );

    // Respuesta genérica para evitar revelar
    // si una cédula está registrada.
    if (!$usuario) {

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            $respuestaGenerica
        );

        return;
    }

    $idUsuario = $usuario['id_usuario'];

    $emailUsuario = trim(
        (string) $usuario['email']
    );

    $nombreUsuario = trim(
        (string) $usuario['nombre_user'] .
            ' ' .
            (string) $usuario['apellido_user']
    );

    // ----------------------------------------------
    // Comprobar si la cuenta ya está vinculada.
    // ----------------------------------------------

    if (!empty($usuario['users_telegram_chat_id'])) {

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            'Esta cuenta SIGPR ya tiene una vinculación de Telegram. Para cambiarla, contacta al administrador del sistema.'
        );

        return;
    }

    // ----------------------------------------------
    // Comprobar límite por usuario.
    // ----------------------------------------------

    if (
        sigprTelegramContarSolicitudesUsuario(
            $conn,
            $idUsuario
        ) >= SIGPR_TELEGRAM_MAX_SOLICITUDES
    ) {

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            'No es posible generar otro código en este momento. Inténtalo nuevamente después de 15 minutos.'
        );

        return;
    }

    // ----------------------------------------------
    // Comprobar correo.
    // ----------------------------------------------

    if (
        !filter_var($emailUsuario, FILTER_VALIDATE_EMAIL)
    ) {

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            $respuestaGenerica
        );

        return;
    }

    // ----------------------------------------------
    // Evitar solicitudes activas desde otro chat.
    // ----------------------------------------------

    $stmt = $conn->prepare("SELECT id_telegram_verification_codes FROM telegram_verification_codes
        WHERE id_usuario = ? AND status_telegram_verification_codes = 'pending' AND expires_at_telegram_verification_codes > NOW() LIMIT 1");

    $stmt->bind_param("i", $idUsuario);

    $stmt->execute();

    $stmt->store_result();

    $existeOtraSolicitud = $stmt->num_rows > 0;

    $stmt->close();

    if ($existeOtraSolicitud) {

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            'Esta cuenta ya tiene una solicitud de verificación pendiente. Espera a que venza o contacta al administrador si no reconoces la solicitud.'
        );

        return;
    }

    // ----------------------------------------------
    // Generar código aleatorio de seis dígitos.
    // ----------------------------------------------

    $codigo = str_pad(
        (string) random_int(0, 999999),
        6,
        '0',
        STR_PAD_LEFT
    );

    // El hash depende también del chat.
    $codigoHash = hash_hmac(
        'sha256',
        $chatId . ':' . $codigo,
        $verificationSecret
    );

    // ----------------------------------------------
    // Guardar código en la base de datos.
    // ----------------------------------------------

    $stmt = $conn->prepare("INSERT INTO telegram_verification_codes (id_usuario, users_telegram_chat_id, codigo_hash_telegram_verification_codes, attempts_telegram_verification_codes, status_telegram_verification_codes, expires_at_telegram_verification_codes)
        VALUES (?, ?, ?, 0, 'pending', DATE_ADD(NOW(), INTERVAL 5 MINUTE))");

    $stmt->bind_param("iss", $idUsuario, $chatId, $codigoHash);

    $stmt->execute();

    $idVerificacion = $conn->insert_id;

    $stmt->close();

    // ----------------------------------------------
    // Enviar código al correo registrado.
    // ----------------------------------------------

    $enviado = sigprTelegramEnviarCodigoCorreo(
        $emailUsuario,
        $nombreUsuario,
        $codigo
    );

    if (!$enviado) {

        $stmt = $conn->prepare("UPDATE telegram_verification_codes SET status_telegram_verification_codes  = 'cancelled' WHERE id_telegram_verification_codes = ? AND status_telegram_verification_codes  = 'pending'");

        $stmt->bind_param("i", $idVerificacion);

        $stmt->execute();

        $stmt->close();

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            'No fue posible enviar el código de verificación. Inténtalo nuevamente más tarde.'
        );

        return;
    }

    sigprTelegramEnviarMensaje(
        $telegram,
        $chatId,
        "Si la cédula está registrada, recibirás un código en el correo asociado a tu cuenta SIGPR.\n\n" .
            "Introduce aquí el código de seis dígitos.\n\n" .
            "El código vence en cinco minutos.\n\n" .
            "Escribe /cancel para cancelar el proceso."
    );
}


// ==========================================================
// 8. VALIDAR CÓDIGO Y VINCULAR CUENTA
// ==========================================================

function sigprTelegramVerificarCodigo(
    mysqli $conn,
    string $chatId,
    string $codigo,
    string $verificationSecret
): string {

    if (!preg_match('/^\d{6}$/', $codigo)) {
        return 'Introduce un código válido de seis dígitos.';
    }

    try {

        $conn->begin_transaction();

        // ----------------------------------------------
        // Obtener y bloquear la verificación pendiente.
        // ----------------------------------------------

        $stmt = $conn->prepare("SELECT id_telegram_verification_codes, id_usuario, codigo_hash_telegram_verification_codes, attempts_telegram_verification_codes, (expires_at_telegram_verification_codes <= NOW()) AS vencido FROM telegram_verification_codes
            WHERE users_telegram_chat_id = ? AND status_telegram_verification_codes  = 'pending' ORDER BY id_telegram_verification_codes DESC LIMIT 1 FOR UPDATE");

        $stmt->bind_param("s", $chatId);

        $stmt->execute();

        $stmt->bind_result(
            $idVerificacion,
            $idUsuario,
            $codigoHashGuardado,
            $intentos,
            $vencido
        );

        $existe = $stmt->fetch();

        $stmt->close();

        if (!$existe) {

            $conn->rollback();

            return 'No hay una verificación pendiente. Envía /start para comenzar nuevamente.';
        }

        $idVerificacion = (int) $idVerificacion;
        $idUsuario = (int) $idUsuario;
        $intentos = (int) $intentos;

        // ----------------------------------------------
        // Comprobar vencimiento.
        // ----------------------------------------------

        if ((int) $vencido === 1) {

            $stmt = $conn->prepare("
                UPDATE telegram_verification_codes
                SET status = 'expired'
                WHERE id = ?
            ");

            $stmt->bind_param("i", $idVerificacion);

            $stmt->execute();

            $stmt->close();

            $conn->commit();

            return 'El código ha expirado. Envía /start para solicitar otro.';
        }

        if ($intentos >= SIGPR_TELEGRAM_MAX_INTENTOS) {

            $stmt = $conn->prepare("UPDATE telegram_verification_codes SET status_telegram_verification_codes = 'cancelled'
                WHERE id = ?
            ");

            $stmt->bind_param("i", $idVerificacion);

            $stmt->execute();

            $stmt->close();

            $conn->commit();

            return 'Has superado el límite de intentos. Debes iniciar nuevamente el proceso.';
        }

        // ----------------------------------------------
        // Validar hash del código.
        // ----------------------------------------------

        $codigoHashRecibido = hash_hmac(
            'sha256',
            $chatId . ':' . $codigo,
            $verificationSecret
        );

        if (
            !hash_equals($codigoHashGuardado, $codigoHashRecibido)
        ) {

            $intentosNuevos = $intentos + 1;

            $nuevoEstado = (
                $intentosNuevos >= SIGPR_TELEGRAM_MAX_INTENTOS
            ) ? 'cancelled' : 'pending';

            $stmt = $conn->prepare("UPDATE telegram_verification_codes SET attempts_telegram_verification_codes = ?, status_telegram_verification_codes = ? WHERE id_telegram_verification_codes = ?");

            $stmt->bind_param(
                "isi",
                $intentosNuevos,
                $nuevoEstado,
                $idVerificacion
            );

            $stmt->execute();

            $stmt->close();

            $conn->commit();

            if (
                $intentosNuevos >= SIGPR_TELEGRAM_MAX_INTENTOS
            ) {

                return 'Código incorrecto. Has superado el límite de cinco intentos. Inicia nuevamente con /start.';
            }

            $restantes =
                SIGPR_TELEGRAM_MAX_INTENTOS - $intentosNuevos;

            return "El código introducido es incorrecto. Intentos restantes: {$restantes}.";
        }

        // ----------------------------------------------
        // Bloquear y comprobar cuenta SIGPR.
        // ----------------------------------------------

        $stmt = $conn->prepare("
            SELECT users_telegram_chat_id
            FROM users
            WHERE id_usuario = ?
            LIMIT 1
            FOR UPDATE
        ");

        $stmt->bind_param("i", $idUsuario);

        $stmt->execute();

        $stmt->bind_result($chatIdActual);

        $existeUsuario = $stmt->fetch();

        $stmt->close();

        if (!$existeUsuario) {

            $conn->rollback();

            return 'No se encontró la cuenta de SIGPR.';
        }

        if (
            !empty($chatIdActual) &&
            (string) $chatIdActual !== $chatId
        ) {

            $stmt = $conn->prepare("UPDATE telegram_verification_codes SET status_telegram_verification_codes = 'cancelled' WHERE id_telegram_verification_codes = ?");

            $stmt->bind_param("i", $idVerificacion);

            $stmt->execute();

            $stmt->close();

            $conn->commit();

            return 'Esta cuenta ya tiene otro chat de Telegram vinculado. Contacta al administrador.';
        }

        // ----------------------------------------------
        // Comprobar que el chat no pertenezca a otra cuenta.
        // ----------------------------------------------

        $stmt = $conn->prepare(" SELECT id_usuario FROM users
            WHERE users_telegram_chat_id = ? AND id_usuario <> ? LIMIT 1 FOR UPDATE ");

        $stmt->bind_param("si", $chatId, $idUsuario);

        $stmt->execute();

        $stmt->bind_result($otroUsuario);

        $chatOcupado = $stmt->fetch();

        $stmt->close();

        if ($chatOcupado) {

            $conn->rollback();

            return 'Este chat de Telegram ya está asociado a otra cuenta SIGPR.';
        }

        // ----------------------------------------------
        // Vincular y activar notificaciones.
        // ----------------------------------------------

        $stmt = $conn->prepare(" UPDATE users SET users_telegram_chat_id = ?, telegram_notifications_enabled = 1, telegram_linked_fecha = NOW() WHERE id_usuario = ?
            AND (users_telegram_chat_id IS NULL OR users_telegram_chat_id = '' OR users_telegram_chat_id = ?) ");

        $stmt->bind_param("sis", $chatId, $idUsuario, $chatId);

        $stmt->execute();

        if ($stmt->affected_rows !== 1) {

            $stmt->close();

            throw new RuntimeException(
                'No se pudo actualizar la cuenta SIGPR.'
            );
        }

        $stmt->close();

        // ----------------------------------------------
        // Marcar código como verificado.
        // ----------------------------------------------

        $stmt = $conn->prepare("UPDATE telegram_verification_codes SET status_telegram_verification_codes = 'verified', verified_at_telegram_verification_codes = NOW() WHERE id_telegram_verification_codes = ? AND status_telegram_verification_codes = 'pending'");

        $stmt->bind_param("i", $idVerificacion);

        $stmt->execute();

        $stmt->close();

        // Cancelar otros códigos pendientes del usuario.
        $stmt = $conn->prepare("UPDATE telegram_verification_codes SET status_telegram_verification_codes = 'cancelled' WHERE id_usuario = ? AND id_telegram_verification_codes <> ? AND status_telegram_verification_codes = 'pending'");

        $stmt->bind_param(
            "ii",
            $idUsuario,
            $idVerificacion
        );

        $stmt->execute();

        $stmt->close();

        $conn->commit();

        return "¡Vinculación completada correctamente!\n\n" .
            "Tu cuenta SIGPR ya está asociada a Telegram.\n" .
            "Las notificaciones de Telegram han quedado activadas automáticamente.";
    } catch (Throwable $e) {

        $conn->rollback();

        error_log(
            '[SIGPR TELEGRAM VERIFICACION] ' . $e->getMessage()
        );

        throw $e;
    }
}


// ==========================================================
// 9. PROCESAR MENSAJES RECIBIDOS
// ==========================================================

function sigprTelegramProcesarMensaje(
    mysqli $conn,
    Api $telegram,
    $mensaje,
    string $verificationSecret
): void {

    if (!$mensaje) {
        return;
    }

    $chat = $mensaje->getChat();
    $usuarioTelegram = $mensaje->getFrom();

    if (!$chat || !$usuarioTelegram) {
        return;
    }

    // Solo aceptar conversaciones privadas.
    if ($chat->getType() !== 'private') {
        return;
    }

    if ($usuarioTelegram->getIsBot()) {
        return;
    }

    $chatId = (string) $chat->getId();

    $texto = trim(
        (string) $mensaje->getText()
    );

    if ($texto === '') {
        return;
    }

    // ----------------------------------------------
    // Comando /cancel.
    // ----------------------------------------------

    if (
        preg_match('/^\/cancel(?:@\w+)?$/i', $texto)
    ) {

        $stmt = $conn->prepare(" UPDATE telegram_verification_codes SET status_telegram_verification_codes = 'cancelled' WHERE users_telegram_chat_id = ? AND status_telegram_verification_codes = 'pending' ");

        $stmt->bind_param("s", $chatId);

        $stmt->execute();

        $stmt->close();

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            'La verificación ha sido cancelada. Envía /start cuando desees comenzar nuevamente.'
        );

        return;
    }

    $tieneVerificacion = sigprTelegramTieneVerificacionPendiente(
        $conn,
        $chatId
    );

    if ($tieneVerificacion) {

        // Si envía /start nuevamente, conservar
        // la verificación actual.
        if (
            preg_match('/^\/start(?:@\w+)?(?:\s+.*)?$/i', $texto)
        ) {

            sigprTelegramEnviarMensaje(
                $telegram,
                $chatId,
                'Ya tienes una verificación pendiente. Introduce el código que recibiste por correo o escribe /cancel.'
            );

            return;
        }

        $respuesta = sigprTelegramVerificarCodigo(
            $conn,
            $chatId,
            $texto,
            $verificationSecret
        );

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            $respuesta
        );

        return;
    }

    // ----------------------------------------------
    // Comando /start.
    // ----------------------------------------------

    if (
        preg_match('/^\/start(?:@\w+)?(?:\s+.*)?$/i', $texto)
    ) {

        // Verificar si el chat ya está vinculado.
        $stmt = $conn->prepare(" SELECT id_usuario FROM users WHERE users_telegram_chat_id = ? LIMIT 1");

        $stmt->bind_param("s", $chatId);

        $stmt->execute();

        $stmt->store_result();

        $yaVinculado = $stmt->num_rows > 0;

        $stmt->close();

        if ($yaVinculado) {

            sigprTelegramEnviarMensaje(
                $telegram,
                $chatId,
                'Este chat ya está vinculado a una cuenta SIGPR.'
            );

            return;
        }

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            "¡Bienvenido al sistema de notificaciones SIGPR!\n\n" .
                "Para vincular tu cuenta, introduce tu cédula.\n\n" .
                "Formato de ejemplo: V-12345678"
        );

        return;
    }

    // ----------------------------------------------
    // Interpretar el mensaje como cédula.
    // ----------------------------------------------

    $cedula = sigprTelegramNormalizarCedula($texto);

    if ($cedula === null) {

        sigprTelegramEnviarMensaje(
            $telegram,
            $chatId,
            "La cédula no tiene un formato válido.\n\n" .
                "Introduce tu cédula con el formato V-12345678."
        );

        return;
    }

    sigprTelegramSolicitarCodigo($conn, $telegram, $chatId, $cedula, $verificationSecret);
}
