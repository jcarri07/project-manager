
<?php

/**
 * ============================================================================
 * SIGPR - TelegramNotificaciones.php
 * ============================================================================
 *
 * Módulo central para administrar las notificaciones de SIGPR mediante
 * Telegram Bot API.
 *
 * FUNCIONAMIENTO:
 *
 * 1. Recibe los mismos datos utilizados por enviarCorreo().
 * 2. Identifica al destinatario mediante su correo y, preferiblemente,
 *    mediante su id_usuario.
 * 3. Comprueba que tenga Telegram vinculado.
 * 4. Comprueba que las notificaciones estén activadas.
 * 5. Construye el mensaje según el tipo de evento.
 * 6. Envía un mensaje individual al chat_id correspondiente.
 *
 * Para agregar nuevas notificaciones:
 *
 * 1. Agregar una plantilla en sigprTelegramObtenerPlantillas().
 * 2. Invocar notificarTelegramPorCorreo() desde el proceso correspondiente.
 *
 * ============================================================================
 */

require_once __DIR__ . '/telegram.php';

function sigprTelegramEscapar($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sigprTelegramObtenerPlantillas(): array
{
    return [

        'nueva_propuesta' => static function (array $datos): string {

            $nombre = sigprTelegramEscapar(
                $datos['nombre_destinatario'] ?? 'Usuario'
            );

            $proyecto = sigprTelegramEscapar(
                $datos['nombre_proyecto'] ?? 'Proyecto'
            );

            return "🔔 <b>NOTIFICACIÓN SIGPR</b>\n\n" . "Estimado/a <b>{$nombre}</b>,\n\n" . "El sistema de gestión de proyectos le informa " . "que se ha registrado una nueva propuesta de proyecto:\n\n" . "📋 <b>{$proyecto}</b>\n\n" . "Puede ingresar al sistema SIGPR para consultar " . "los detalles de la propuesta.\n\n" . "<i>Este mensaje ha sido generado automáticamente por SIGPR.</i>";
        },

        'reevaluar_propuesta' => static function (array $datos): string {

            $nombre = sigprTelegramEscapar(
                $datos['nombre_destinatario'] ?? 'Usuario'
            );

            $proyecto = sigprTelegramEscapar(
                $datos['nombre_proyecto'] ?? 'Proyecto'
            );

            return
                "🔔 <b>NOTIFICACIÓN SIGPR</b>\n\n" .

                "Estimado/a <b>{$nombre}</b>,\n\n" .

                "El sistema de gestión de proyectos le informa " .
                "que debe reevaluar la propuesta del siguiente proyecto:\n\n" .

                "📋 <b>{$proyecto}</b>\n\n" .

                "Puede ingresar al sistema SIGPR para consultar " .
                "las observaciones y los detalles de la evaluación correspondiente.\n\n" .

                "<i>Este mensaje ha sido generado automáticamente por SIGPR.</i>";
        },

        'reevaluar_evaluacion' => static function (array $datos): string {

            $nombre = sigprTelegramEscapar(
                $datos['nombre_destinatario'] ?? 'Usuario'
            );

            $proyecto = sigprTelegramEscapar(
                $datos['nombre_proyecto'] ?? 'Proyecto'
            );

            return
                "🔔 <b>NOTIFICACIÓN SIGPR</b>\n\n" .

                "Estimado/a <b>{$nombre}</b>,\n\n" .

                "Se requiere revisar nuevamente la evaluación " .
                "correspondiente al proyecto:\n\n" .

                "📋 <b>{$proyecto}</b>\n\n" .

                "Ingrese al sistema SIGPR para consultar " .
                "los detalles y realizar las correcciones necesarias.\n\n" .

                "<i>Este mensaje ha sido generado automáticamente por SIGPR.</i>";
        },

        'asignacion_project_manager' => static function (array $datos): string {

            $nombre = sigprTelegramEscapar(
                $datos['nombre_destinatario'] ?? 'Usuario'
            );

            $proyecto = sigprTelegramEscapar(
                $datos['nombre_proyecto'] ?? 'Proyecto'
            );

            return
                "🔔 <b>NOTIFICACIÓN SIGPR</b>\n\n" .

                "Estimado/a <b>{$nombre}</b>,\n\n" .

                "El sistema de gestión de proyectos le informa " .
                "que se le ha asignado como Project Manager " .
                "del siguiente proyecto:\n\n" .

                "📋 <b>{$proyecto}</b>\n\n" .

                "Puede ingresar al sistema SIGPR para consultar " .
                "la información y las responsabilidades asignadas.\n\n" .

                "<i>Este mensaje ha sido generado automáticamente por SIGPR.</i>";
        },

        'solicitud_validacion_plan' => static function (array $datos): string {

            $nombre = sigprTelegramEscapar(
                $datos['nombre_destinatario'] ?? 'Usuario'
            );

            return
                "🔔 <b>NOTIFICACIÓN SIGPR</b>\n\n" .
                "Estimado/a <b>{$nombre}</b>,\n\n" .
                "Se ha generado una nueva solicitud de validación " .
                "de planificación de proyectos.\n\n" .
                "Puede ingresar al sistema SIGPR para consultar " .
                "los detalles de la solicitud.\n\n" .
                "<i>Notificación automática de SIGPR.</i>";
        },

        'evaluacion_inicial_completada' => static function (array $datos): string {

            $nombre = sigprTelegramEscapar(
                $datos['nombre_destinatario'] ?? 'Usuario'
            );

            $proyecto = sigprTelegramEscapar(
                $datos['nombre_proyecto'] ?? 'Proyecto'
            );

            return
                "🔔 <b>NOTIFICACIÓN SIGPR</b>\n\n" .
                "Estimado/a <b>{$nombre}</b>,\n\n" .
                "Se ha culminado la evaluación inicial del proyecto:\n\n" .
                "📋 <b>{$proyecto}</b>\n\n" .
                "Puede ingresar al sistema SIGPR para consultar " .
                "los detalles de la evaluación.\n\n" .
                "<i>Notificación automática de SIGPR.</i>";
        }

    ];
}

function sigprTelegramBuscarDestinatario(
    mysqli $conn,
    string $email,
    ?int $idUsuario = null
): array {

    try {
        if ($idUsuario !== null && $idUsuario > 0) {

            $sql = "SELECT id_usuario, nombre_user, apellido_user, users_telegram_chat_id, telegram_notifications_enabled FROM users
                WHERE id_usuario = ? AND LOWER(TRIM(email)) = LOWER(TRIM(?)) LIMIT 1";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "is",
                $idUsuario,
                $email
            );
        } else {

            $sql = "SELECT id_usuario, nombre_user, apellido_user, users_telegram_chat_id, telegram_notifications_enabled FROM users
                WHERE LOWER(TRIM(email)) = LOWER(TRIM(?)) LIMIT 2";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "s",
                $email
            );
        }

        $stmt->execute();

        $stmt->store_result();

        if ($stmt->num_rows === 0) {

            $stmt->close();

            return [
                'success' => false,
                'message' => 'No se encontró una cuenta SIGPR para el destinatario.'
            ];
        }

        if ($stmt->num_rows > 1) {

            $stmt->close();

            return [
                'success' => false,
                'message' => 'El correo corresponde a más de una cuenta SIGPR. Debe proporcionarse el id_usuario.'
            ];
        }

        $stmt->bind_result(
            $idEncontrado,
            $nombre,
            $apellido,
            $chatId,
            $notificacionesActivas
        );

        $stmt->fetch();

        $usuario = [
            'id_usuario' => (int) $idEncontrado,
            'nombre' => trim((string) $nombre . ' ' . (string) $apellido),
            'chat_id' => $chatId,
            'notificaciones_activas' => (int) $notificacionesActivas
        ];

        $stmt->close();


        return [
            'success' => true,
            'usuario' => $usuario
        ];
    } catch (Throwable $e) {

        error_log(
            '[SIGPR TELEGRAM BUSCAR DESTINATARIO] ' .
                $e->getMessage()
        );

        return [
            'success' => false,
            'message' => 'Error al consultar el destinatario en SIGPR.'
        ];
    }
}

function notificarTelegramPorCorreo(mysqli $conn, array $datosCorreo, string $tipoNotificacion, array $datosEvento = [], ?int $destinatarioId = null): array
{

    try {

        $email = trim(
            (string) (
                $datosCorreo['destinatario_email'] ?? ''
            )
        );

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            return [
                'success' => false,
                'skipped' => true,
                'message' => 'El correo destinatario no es válido.'
            ];
        }

        $resultadoUsuario = sigprTelegramBuscarDestinatario($conn, $email, $destinatarioId);

        if (empty($resultadoUsuario['success'])) {

            error_log(
                '[SIGPR TELEGRAM] ' .
                    ($resultadoUsuario['message'] ?? 'No se encontró el destinatario.')
            );

            return [
                'success' => false,
                'skipped' => true,
                'message' => $resultadoUsuario['message']
            ];
        }

        $usuario = $resultadoUsuario['usuario'];

        $chatId = trim(
            (string) ($usuario['chat_id'] ?? '')
        );

        if ($chatId === '') {
            return [
                'success' => false,
                'skipped' => true,
                'message' => 'El usuario no tiene Telegram vinculado.'
            ];
        }

        if (
            $usuario['notificaciones_activas'] !== 1
        ) {

            return [
                'success' => false,
                'skipped' => true,
                'message' => 'Las notificaciones de Telegram están desactivadas.'
            ];
        }

        $plantillas = sigprTelegramObtenerPlantillas();

        if (!isset($plantillas[$tipoNotificacion])) {

            error_log(
                '[SIGPR TELEGRAM] Tipo de notificación no definido: ' .
                    $tipoNotificacion
            );

            return [
                'success' => false,
                'skipped' => true,
                'message' => 'No existe una plantilla para este tipo de notificación.'
            ];
        }

        $nombreDestinatario = trim(
            (string) $usuario['nombre']
        );

        if ($nombreDestinatario === '') {

            $nombreDestinatario = trim(
                (string) (
                    $datosCorreo['destinatario_nombre'] ?? 'Usuario'
                )
            );
        }

        $datosMensaje = array_merge(
            $datosEvento,
            [
                'nombre_destinatario' => $nombreDestinatario
            ]
        );

        $mensaje = $plantillas[$tipoNotificacion](
            $datosMensaje
        );

        if (
            !is_string($mensaje) ||
            trim($mensaje) === ''
        ) {

            throw new RuntimeException(
                'La plantilla de Telegram generó un mensaje vacío.'
            );
        }

        $resultadoEnvio = enviarTelegram(
            $chatId,
            $mensaje,
            [
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true
            ]
        );


        if (
            empty($resultadoEnvio['success'])
        ) {

            error_log(
                '[SIGPR TELEGRAM] Error enviando notificación. ' .
                    'Usuario ID: ' . $usuario['id_usuario'] .
                    '. Evento: ' . $tipoNotificacion
            );

            return [
                'success' => false,
                'message' => 'No se pudo enviar la notificación por Telegram.'
            ];
        }

        return [

            'success' => true,

            'message' => 'Notificación enviada correctamente por Telegram.',

            'id_usuario' => $usuario['id_usuario'],

            'message_id' => $resultadoEnvio['message_id'] ?? null

        ];
    } catch (Throwable $e) {

        error_log('[SIGPR TELEGRAM NOTIFICACIONES] ' . $e->getMessage());

        return [
            'success' => false,
            'message' => 'Error interno al procesar la notificación de Telegram.'
        ];
    }
}
