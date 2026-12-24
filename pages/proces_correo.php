
<?php

require_once('../databases/conexion.php');
require_once __DIR__ . '/../includes/correo.php';
require_once __DIR__ . '/../includes/TelegramNotificaciones.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cedulaSesion = (string) $_SESSION['cedula'];

$query_2 = mysqli_query($conn, "SELECT * FROM users WHERE users.cedula = '$_SESSION[cedula]'");

$data2  = mysqli_fetch_assoc($query_2);
$val_Type_User = $data2['id_user_type'];
$Val_Id_User = $data2['id_usuario'];

$query_3 = mysqli_query($conn, "SELECT * FROM users WHERE users.id_user_type = '1' ORDER BY id_usuario ASC LIMIT 1");

$data3  = mysqli_fetch_assoc($query_3);
$id_admin = $data3['id_usuario'];
$correo_User_admin = $data3['email'];
$Nombre_User_admin_correo = $data3['nombre_user'] . " " . $data3['apellido_user'];
$Nombre_User_admin_html = htmlspecialchars($Nombre_User_admin_correo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

function sigprEnviarCorreoYTelegram(mysqli $conn, array $datosCorreo, string $tipoNotificacion, array $datosEvento, int $idUsuarioDestinatario): array
{

    $resultadoCorreo = enviarCorreo($datosCorreo);
    if (empty($resultadoCorreo['success'])) {

        return [
            'correo_success' => false,
            'correo' => $resultadoCorreo,
            'telegram' => null
        ];
    }
    // TELEGRAM

    try {

        $resultadoTelegram = notificarTelegramPorCorreo($conn, $datosCorreo, $tipoNotificacion, $datosEvento, $idUsuarioDestinatario);

        if (empty($resultadoTelegram['success']) && empty($resultadoTelegram['skipped'])) {
            error_log('[SIGPR TELEGRAM] Error en el evento: ' . $tipoNotificacion . ' | Usuario: ' . $idUsuarioDestinatario);
        }
    } catch (Throwable $e) {

        error_log('[SIGPR TELEGRAM] ' . $e->getMessage());
        $resultadoTelegram = ['success' => false, 'message' => 'Error al enviar Telegram.'];
    }

    return ['correo_success' => true, 'correo' => $resultadoCorreo, 'telegram' => $resultadoTelegram];
}

if ($_GET['act'] == 'correo_solic_valid_plan_proyecto') {

    $html_correo = <<<HTML
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Notificación SIGPR</title>
            </head>

            <body style="
                margin:0;
                padding:0;
                background-color:#F1F4F8;
                font-family:Arial, Helvetica, sans-serif;
            ">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                border="0" style="background-color:#F1F4F8;">

                <tr>
                    <td align="center" style="padding:25px 12px;">

                        <table role="presentation" width="600" cellpadding="0"
                            cellspacing="0" border="0"
                            style="width:100%; max-width:600px; background-color:#FFFFFF; border:1px solid #DCE4ED; border-radius:12px; overflow:hidden;">

                            <!-- ENCABEZADO -->
                            <tr>
                                <td align="center" style="background-color:#204C81; padding:30px 25px; ">

                                    <img
                                        src="cid:logo-sigpr"
                                        alt="Logo SIGPR"
                                        width="72"
                                        height="72"
                                        style="
                                            display:block;
                                            width:72px;
                                            height:72px;
                                            border:0;
                                            background-color:#FFFFFF;
                                        "
                                    >

                                    <h2 style="
                                        color:#FFFFFF;
                                        font-size:20px;
                                        margin:18px 0 6px;
                                    ">
                                        Sistema de Gestión de Proyectos
                                    </h2>

                                    <h1 style="
                                        color:#FFFFFF;
                                        font-size:24px;
                                        margin:0;
                                    ">
                                        Nueva evaluación
                                    </h1>

                                </td>
                            </tr>

                            <!-- CONTENIDO -->
                            <tr>
                                <td style="
                                    padding:35px 30px;
                                    color:#495057;
                                    font-size:15px;
                                    line-height:1.6;
                                ">

                                    <h2 style="
                                        color:#263746;
                                        font-size:21px;
                                        margin:0 0 18px;
                                    ">
                                        Estimado/a {$Nombre_User_admin_html},
                                    </h2>

                                    <p style="margin:0 0 18px;">
                                        El sistema de gestión de proyectos
                                        le informa que se ha generado
                                        una nueva evaluación de una planificacion de proyectos.
                                    </p>

                                    <!-- AVISO -->
                                    <table role="presentation" width="100%"
                                        cellpadding="0" cellspacing="0"
                                        border="0"
                                        style="
                                            background-color:#EAF1F8;
                                            border-left:4px solid #2E5F91;
                                            border-radius:5px;
                                        ">

                                        <tr>
                                            <td style="padding:18px 20px;">

                                                <h3 style="
                                                    color:#204C81;
                                                    font-size:16px;
                                                    margin:0 0 8px;
                                                ">
                                                    Notificación del sistema
                                                </h3>

                                                <p style="
                                                    color:#495057;
                                                    margin:0;
                                                    font-size:14px;
                                                    line-height:1.6;
                                                ">
                                                    Puede ingresar al sistema
                                                    para consultar los detalles
                                                    de la evaluación correspondiente.
                                                </p>

                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:25px 0 0;">
                                        Este mensaje ha sido generado
                                        automáticamente por el sistema.
                                    </p>

                                </td>
                            </tr>

                            <tr>
                                <td align="center"
                                    style="
                                        background-color:#F1F4F8;
                                        padding:20px;
                                        border-top:1px solid #DCE4ED;
                                    ">

                                    <p style="
                                        color:#495057;
                                        font-size:13px;
                                        font-weight:bold;
                                        margin:0 0 5px;
                                    ">
                                        Sistema de Gestión de Proyectos
                                    </p>

                                    <p style="
                                        color:#6C757D;
                                        font-size:12px;
                                        margin:0;
                                    ">
                                        SIGPR - Notificaciones automáticas
                                    </p>

                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

            </table>

            </body>
            </html>
            HTML;

    $datosCorreo = [

        'destinatario_email' => $correo_User_admin,
        'destinatario_nombre' => $Nombre_User_admin_correo,

        'reply_to' => 'notificaciones.projectmanager@gmail.com',

        'asunto' => 'Prueba de Symfony Mailer',

        'html' => $html_correo

    ];

    $envio = sigprEnviarCorreoYTelegram($conn, $datosCorreo, 'solicitud_validacion_plan', [], (int) $id_admin);

    if ($envio['correo_success']) {
        if ($val_Type_User == 1) {
            header("location: ../pages/project_indiv_tables_direct.php?alert=1");
        }
        if ($val_Type_User == 2) {
            header("location: ../pages/project_gen_tables_jef.php?alert=1");
        }
        if ($val_Type_User == 3) {
            header("location: ../pages/project_tables_trab.php?alert=1");
        }
    } else {

        echo 'ERROR: ' . htmlspecialchars($envio['correo']['message'] ?? 'Error al enviar el correo.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if ($_GET['act'] == 'correo_insert_eval_proy') {

    $d_id_proy_eval = $_GET['id_proy_eval'];

    $query_4 = mysqli_query($conn, "SELECT * FROM projects WHERE projects.id_proyecto = '$d_id_proy_eval'");

    $data4  = mysqli_fetch_assoc($query_4);
    $val_nom_proy = $data4['nombre'];

    $html_correo = <<<HTML
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Notificación SIGPR</title>
            </head>

            <body style="
                margin:0;
                padding:0;
                background-color:#F1F4F8;
                font-family:Arial, Helvetica, sans-serif;
            ">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F1F4F8;">

                <tr>
                    <td align="center" style="padding:25px 12px;">

                        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#FFFFFF; border:1px solid #DCE4ED; border-radius:12px; overflow:hidden;">

                            <!-- ENCABEZADO -->
                            <tr>
                                <td align="center" style="background-color:#204C81; padding:30px 25px; ">

                                    <img src="cid:logo-sigpr" alt="Logo SIGPR" width="72" height="72" style=" display:block; width:72px; height:72px; border:0; background-color:#FFFFFF; "
                                    >

                                    <h2 style=" color:#FFFFFF; font-size:20px; margin:18px 0 6px; ">
                                        Sistema de Gestión de Proyectos
                                    </h2>

                                    <h1 style=" color:#FFFFFF; font-size:24px; margin:0; ">
                                        Nueva evaluación
                                    </h1>

                                </td>
                            </tr>

                            <!-- CONTENIDO -->
                            <tr>
                                <td style=" padding:35px 30px; color:#495057; font-size:15px; line-height:1.6; ">

                                    <h2 style=" color:#263746; font-size:21px; margin:0 0 18px; ">
                                        Estimado/a {$Nombre_User_admin_html},
                                    </h2>

                                    <p style="margin:0 0 18px;">
                                        El sistema de gestión de proyectos
                                        le informa que se ha culminado
                                        la evaluación inicial del proyecto $val_nom_proy.
                                    </p>

                                    <!-- AVISO -->
                                    <table role="presentation" width="100%"
                                        cellpadding="0" cellspacing="0"
                                        border="0"
                                        style="
                                            background-color:#EAF1F8;
                                            border-left:4px solid #2E5F91;
                                            border-radius:5px;
                                        ">

                                        <tr>
                                            <td style="padding:18px 20px;">

                                                <h3 style="
                                                    color:#204C81;
                                                    font-size:16px;
                                                    margin:0 0 8px;
                                                ">
                                                    Notificación del sistema
                                                </h3>

                                                <p style="
                                                    color:#495057;
                                                    margin:0;
                                                    font-size:14px;
                                                    line-height:1.6;
                                                ">
                                                    Puede ingresar al sistema
                                                    para consultar los detalles
                                                    de la evaluación correspondiente.
                                                </p>

                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:25px 0 0;">
                                        Este mensaje ha sido generado
                                        automáticamente por el sistema.
                                    </p>

                                </td>
                            </tr>

                            <tr>
                                <td align="center"
                                    style="
                                        background-color:#F1F4F8;
                                        padding:20px;
                                        border-top:1px solid #DCE4ED;
                                    ">

                                    <p style="
                                        color:#495057;
                                        font-size:13px;
                                        font-weight:bold;
                                        margin:0 0 5px;
                                    ">
                                        Sistema de Gestión de Proyectos
                                    </p>

                                    <p style="
                                        color:#6C757D;
                                        font-size:12px;
                                        margin:0;
                                    ">
                                        SIGPR - Notificaciones automáticas
                                    </p>

                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

            </table>

            </body>
            </html>
            HTML;

    $datosCorreo = [

        'destinatario_email' => $correo_User_admin,
        'destinatario_nombre' => $Nombre_User_admin_correo,
        'reply_to' => 'notificaciones.projectmanager@gmail.com',
        'asunto' => 'Prueba de Symfony Mailer',
        'html' => $html_correo

    ];

    $envio = sigprEnviarCorreoYTelegram(
        $conn,
        $datosCorreo,
        'evaluacion_inicial_completada',
        ['nombre_proyecto' => $val_nom_proy],
        (int) $id_admin
    );

    if ($envio['correo_success']) {
        if ($val_Type_User == 1) {
            header("location: ../pages/project_indiv_tables_direct.php?alert=1");
        }
        if ($val_Type_User == 2) {
            header("location: ../pages/project_gen_tables_jef.php?alert=1");
        }
        if ($val_Type_User == 3) {
            header("location: ../pages/project_tables_trab.php?alert=1");
        }
    } else {

        echo 'ERROR: ' . htmlspecialchars($envio['correo']['message'] ?? 'Error al enviar el correo.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if ($_GET['act'] == 'correo_insert_decision_proy') {

    $d_id_proy_eval = $_GET['id_proy_eval'];
    $d_id_pm_decision_select = $_GET['id_pm_decision_select'];

    //echo ("El id del proyecto: $d_id_proy_eval");
    //echo (" El id del PM: $d_id_pm_decision_select");

    $query_4 = mysqli_query($conn, "SELECT * FROM projects WHERE projects.id_proyecto = '$d_id_proy_eval'");

    $data4  = mysqli_fetch_assoc($query_4);
    $val_nom_proy = $data4['nombre'];

    $query_5 = mysqli_query($conn, "SELECT * FROM users WHERE users.id_usuario = '$d_id_pm_decision_select' ORDER BY id_usuario ASC LIMIT 1");
    $data5  = mysqli_fetch_assoc($query_5);

    $correo_User_pm = $data5['email'];
    $Nombre_User_pm_correo = $data5['nombre_user'] . " " . $data5['apellido_user'];
    $Nombre_User_pm_correo_html = htmlspecialchars($Nombre_User_pm_correo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $html_correo = <<<HTML
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Notificación SIGPR</title>
            </head>

            <body style="
                margin:0;
                padding:0;
                background-color:#F1F4F8;
                font-family:Arial, Helvetica, sans-serif;
            ">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F1F4F8;">

                <tr>
                    <td align="center" style="padding:25px 12px;">

                        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#FFFFFF; border:1px solid #DCE4ED; border-radius:12px; overflow:hidden;">

                            <!-- ENCABEZADO -->
                            <tr>
                                <td align="center" style="background-color:#204C81; padding:30px 25px; ">

                                    <img src="cid:logo-sigpr" alt="Logo SIGPR" width="72" height="72" style=" display:block; width:72px; height:72px; border:0; background-color:#FFFFFF; "
                                    >

                                    <h2 style=" color:#FFFFFF; font-size:20px; margin:18px 0 6px; ">
                                        Sistema de Gestión de Proyectos
                                    </h2>

                                    <h1 style=" color:#FFFFFF; font-size:24px; margin:0; ">
                                        Project Manager
                                    </h1>

                                </td>
                            </tr>

                            <!-- CONTENIDO -->
                            <tr>
                                <td style=" padding:35px 30px; color:#495057; font-size:15px; line-height:1.6; ">

                                    <h2 style=" color:#263746; font-size:21px; margin:0 0 18px; ">
                                        Estimado/a {$Nombre_User_pm_correo_html},
                                    </h2>

                                    <p style="margin:0 0 18px;">
                                        El sistema de gestión de proyectos
                                        le informa que fue asignado como el 
                                        Project Manager del proyecto $val_nom_proy.
                                    </p>

                                    <!-- AVISO -->
                                    <table role="presentation" width="100%"
                                        cellpadding="0" cellspacing="0"
                                        border="0"
                                        style="
                                            background-color:#EAF1F8;
                                            border-left:4px solid #2E5F91;
                                            border-radius:5px;
                                        ">

                                        <tr>
                                            <td style="padding:18px 20px;">

                                                <h3 style="
                                                    color:#204C81;
                                                    font-size:16px;
                                                    margin:0 0 8px;
                                                ">
                                                    Notificación del sistema
                                                </h3>

                                                <p style="
                                                    color:#495057;
                                                    margin:0;
                                                    font-size:14px;
                                                    line-height:1.6;
                                                ">
                                                    Puede ingresar al sistema
                                                    para consultar los detalles
                                                    de la evaluación correspondiente.
                                                </p>

                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:25px 0 0;">
                                        Este mensaje ha sido generado
                                        automáticamente por el sistema.
                                    </p>

                                </td>
                            </tr>

                            <tr>
                                <td align="center"
                                    style="
                                        background-color:#F1F4F8;
                                        padding:20px;
                                        border-top:1px solid #DCE4ED;
                                    ">

                                    <p style="
                                        color:#495057;
                                        font-size:13px;
                                        font-weight:bold;
                                        margin:0 0 5px;
                                    ">
                                        Sistema de Gestión de Proyectos
                                    </p>

                                    <p style="
                                        color:#6C757D;
                                        font-size:12px;
                                        margin:0;
                                    ">
                                        SIGPR - Notificaciones automáticas
                                    </p>

                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

            </table>

            </body>
            </html>
            HTML;

    $datosCorreo = [

        'destinatario_email' => $correo_User_pm,
        'destinatario_nombre' => $Nombre_User_pm_correo,

        'reply_to' => 'notificaciones.projectmanager@gmail.com',

        'asunto' => 'Asignación de Project Manager',

        'html' => $html_correo

    ];

    $envio = sigprEnviarCorreoYTelegram(
        $conn,
        $datosCorreo,
        'asignacion_project_manager',
        ['nombre_proyecto' => $val_nom_proy],
        (int) $data5['id_usuario']
    );

    if ($envio['correo_success']) {
        if ($val_Type_User == 1) {
            header("location: ../pages/project_gen_tables_direct.php?alert=1");
        }
        if ($val_Type_User == 2) {
            header("location: ../pages/project_gen_tables_jef.php?alert=1");
        }
        if ($val_Type_User == 3) {
            header("location: ../pages/project_tables_trab.php?alert=1");
        }
    } else {

        echo 'ERROR: ' . htmlspecialchars($envio['correo']['message'] ?? 'Error al enviar el correo.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    //echo ($correo_User_pm);
}

if ($_GET['act'] == 'correo_devul_insert_decision_proy') {

    $d_id_proy_eval = $_GET['id_proy_eval'];

    $query_4 = mysqli_query($conn, "SELECT * FROM projects WHERE projects.id_proyecto = '$d_id_proy_eval'");

    $data4  = mysqli_fetch_assoc($query_4);
    $val_id_validador = $data4['id_validador'];

    $query_5 = mysqli_query($conn, "SELECT * FROM users WHERE users.id_usuario = '$val_id_validador' ORDER BY id_usuario ASC LIMIT 1");
    $data5  = mysqli_fetch_assoc($query_5);

    $correo_User_valid = $data5['email'];
    $Nombre_User_pm_correo = $data5['nombre_user'] . " " . $data5['apellido_user'];
    $Nombre_User_pm_correo_html = htmlspecialchars($Nombre_User_pm_correo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $html_correo = <<<HTML
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Notificación SIGPR</title>
            </head>

            <body style=" margin:0; padding:0; background-color:#F1F4F8; font-family:Arial, Helvetica, sans-serif; ">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F1F4F8;">

                <tr>
                    <td align="center" style="padding:25px 12px;">

                        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#FFFFFF; border:1px solid #DCE4ED; border-radius:12px; overflow:hidden;">

                            <!-- ENCABEZADO -->
                            <tr>
                                <td align="center" style="background-color:#204C81; padding:30px 25px; ">

                                    <img src="cid:logo-sigpr" alt="Logo SIGPR" width="72" height="72" style=" display:block; width:72px; height:72px; border:0; background-color:#FFFFFF; "
                                    >

                                    <h2 style=" color:#FFFFFF; font-size:20px; margin:18px 0 6px; ">
                                        Sistema de Gestión de Proyectos
                                    </h2>

                                    <h1 style=" color:#FFFFFF; font-size:24px; margin:0; ">
                                        Evaluador
                                    </h1>

                                </td>
                            </tr>

                            <!-- CONTENIDO -->
                            <tr>
                                <td style=" padding:35px 30px; color:#495057; font-size:15px; line-height:1.6; ">

                                    <h2 style=" color:#263746; font-size:21px; margin:0 0 18px; ">
                                        Estimado/a {$Nombre_User_pm_correo_html},
                                    </h2>

                                    <p style="margin:0 0 18px;">
                                        El sistema de gestión de proyectos
                                        le informa que debe revaluar la 
                                        evaluación del proyecto $val_nom_proy.
                                    </p>

                                    <!-- AVISO -->
                                    <table role="presentation" width="100%"
                                        cellpadding="0" cellspacing="0"
                                        border="0"
                                        style="
                                            background-color:#EAF1F8;
                                            border-left:4px solid #2E5F91;
                                            border-radius:5px;
                                        ">

                                        <tr>
                                            <td style="padding:18px 20px;">

                                                <h3 style="
                                                    color:#204C81;
                                                    font-size:16px;
                                                    margin:0 0 8px;
                                                ">
                                                    Notificación del sistema
                                                </h3>

                                                <p style="
                                                    color:#495057;
                                                    margin:0;
                                                    font-size:14px;
                                                    line-height:1.6;
                                                ">
                                                    Puede ingresar al sistema
                                                    para consultar los detalles
                                                    de la evaluación correspondiente.
                                                </p>

                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:25px 0 0;">
                                        Este mensaje ha sido generado
                                        automáticamente por el sistema.
                                    </p>

                                </td>
                            </tr>

                            <tr>
                                <td align="center"
                                    style="
                                        background-color:#F1F4F8;
                                        padding:20px;
                                        border-top:1px solid #DCE4ED;
                                    ">

                                    <p style="
                                        color:#495057;
                                        font-size:13px;
                                        font-weight:bold;
                                        margin:0 0 5px;
                                    ">
                                        Sistema de Gestión de Proyectos
                                    </p>

                                    <p style="
                                        color:#6C757D;
                                        font-size:12px;
                                        margin:0;
                                    ">
                                        SIGPR - Notificaciones automáticas
                                    </p>

                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

            </table>

            </body>
            </html>
            HTML;

    $datosCorreo = [
        'destinatario_email' => $correo_User_valid,
        'destinatario_nombre' => $Nombre_User_pm_correo,
        'reply_to' => 'notificaciones.projectmanager@gmail.com',
        'asunto' => 'Revaluar la Evaluación',
        'html' => $html_correo
    ];

    $envio = sigprEnviarCorreoYTelegram($conn, $datosCorreo, 'reevaluar_evaluacion', ['nombre_proyecto' => $val_nom_proy], (int) $data5['id_usuario']);

    if ($envio['correo_success']) {
        if ($val_Type_User == 1) {
            header("location: ../pages/project_gen_tables_direct.php?alert=1");
        }
        if ($val_Type_User == 2) {
            header("location: ../pages/project_gen_tables_jef.php?alert=1");
        }
        if ($val_Type_User == 3) {
            header("location: ../pages/project_tables_trab.php?alert=1");
        }
    } else {

        echo 'ERROR: ' . htmlspecialchars($envio['correo']['message'] ?? 'Error al enviar el correo.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    //echo ($correo_User_pm);
}

if ($_GET['act'] == 'correo_update_valid_proy_trab') {

    $d_id_proy_eval = $_GET['id_proy_eval'];

    $query_4 = mysqli_query($conn, "SELECT * FROM projects WHERE projects.id_proyecto = '$d_id_proy_eval'");

    $data4  = mysqli_fetch_assoc($query_4);
    $val_nomb_nuevo = $data4['nombre'];

    $html_correo = <<<HTML
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Notificación SIGPR</title>
            </head>

            <body style=" margin:0; padding:0; background-color:#F1F4F8; font-family:Arial, Helvetica, sans-serif; ">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F1F4F8;">

                <tr>
                    <td align="center" style="padding:25px 12px;">

                        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#FFFFFF; border:1px solid #DCE4ED; border-radius:12px; overflow:hidden;">

                            <!-- ENCABEZADO -->
                            <tr>
                                <td align="center" style="background-color:#204C81; padding:30px 25px; ">

                                    <img src="cid:logo-sigpr" alt="Logo SIGPR" width="72" height="72" style=" display:block; width:72px; height:72px; border:0; background-color:#FFFFFF; "
                                    >

                                    <h2 style=" color:#FFFFFF; font-size:20px; margin:18px 0 6px; ">
                                        Sistema de Gestión de Proyectos
                                    </h2>

                                    <h1 style=" color:#FFFFFF; font-size:24px; margin:0; ">
                                        Nueva Propuesta
                                    </h1>

                                </td>
                            </tr>

                            <!-- CONTENIDO -->
                            <tr>
                                <td style=" padding:35px 30px; color:#495057; font-size:15px; line-height:1.6; ">

                                    <h2 style=" color:#263746; font-size:21px; margin:0 0 18px; ">
                                        Estimado/a {$Nombre_User_admin_html},
                                    </h2>

                                    <p style="margin:0 0 18px;">
                                        El sistema de gestión de proyectos
                                        le informa que se ha propuesto un
                                        nuevo proyecto: $val_nomb_nuevo.
                                    </p>

                                    <!-- AVISO -->
                                    <table role="presentation" width="100%"
                                        cellpadding="0" cellspacing="0"
                                        border="0"
                                        style="
                                            background-color:#EAF1F8;
                                            border-left:4px solid #2E5F91;
                                            border-radius:5px;
                                        ">

                                        <tr>
                                            <td style="padding:18px 20px;">

                                                <h3 style=" color:#204C81; font-size:16px; margin:0 0 8px; ">
                                                    Notificación del sistema
                                                </h3>

                                                <p style="
                                                    color:#495057;
                                                    margin:0;
                                                    font-size:14px;
                                                    line-height:1.6;
                                                ">
                                                    Puede ingresar al sistema
                                                    para consultar los detalles
                                                    de la evaluación correspondiente.
                                                </p>

                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:25px 0 0;">
                                        Este mensaje ha sido generado
                                        automáticamente por el sistema.
                                    </p>

                                </td>
                            </tr>

                            <tr>
                                <td align="center"
                                    style="
                                        background-color:#F1F4F8;
                                        padding:20px;
                                        border-top:1px solid #DCE4ED;
                                    ">

                                    <p style="
                                        color:#495057;
                                        font-size:13px;
                                        font-weight:bold;
                                        margin:0 0 5px;
                                    ">
                                        Sistema de Gestión de Proyectos
                                    </p>

                                    <p style="
                                        color:#6C757D;
                                        font-size:12px;
                                        margin:0;
                                    ">
                                        SIGPR - Notificaciones automáticas
                                    </p>

                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

            </table>

            </body>
            </html>
            HTML;

    $datosCorreo = [

        'destinatario_email' => $correo_User_admin,
        'destinatario_nombre' => $Nombre_User_admin_correo,

        'reply_to' => 'notificaciones.projectmanager@gmail.com',

        'asunto' => 'Nueva Propuesta',

        'html' => $html_correo

    ];

    $envio = sigprEnviarCorreoYTelegram($conn, $datosCorreo, 'nueva_propuesta', ['nombre_proyecto' => $val_nomb_nuevo], (int) $id_admin);

    if ($envio['correo_success']) {
        if ($val_Type_User == 1) {
            header("location: ../pages/project_gen_tables_direct.php?alert=1");
        }
        if ($val_Type_User == 2) {
            header("location: ../pages/project_gen_tables_jef.php?alert=1");
        }
        if ($val_Type_User == 3) {
            header("location: ../pages/project_tables_trab.php?alert=1");
        }
    } else {
        echo 'ERROR: ' . htmlspecialchars($envio['correo']['message'] ?? 'Error al enviar el correo.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    //echo ($correo_User_pm);
}

if ($_GET['act'] == 'correo_devul_insert_eval_proy') {

    $d_id_proy_eval = $_GET['id_proy_eval'];

    $query_4 = mysqli_query($conn, "SELECT * FROM projects WHERE projects.id_proyecto = '$d_id_proy_eval'");

    $data4  = mysqli_fetch_assoc($query_4);
    $val_id_validador = $data4['id_solicitante'];
    $val_nom_proy = $data4['nombre'];

    $query_5 = mysqli_query($conn, "SELECT * FROM users WHERE users.id_usuario = '$val_id_validador' ORDER BY id_usuario ASC LIMIT 1");
    $data5  = mysqli_fetch_assoc($query_5);

    $correo_User_valid = $data5['email'];
    $Nombre_User_pm_correo = $data5['nombre_user'] . " " . $data5['apellido_user'];
    $Nombre_User_pm_correo_html = htmlspecialchars($Nombre_User_pm_correo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $html_correo = <<<HTML
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Notificación SIGPR</title>
            </head>

            <body style=" margin:0; padding:0; background-color:#F1F4F8; font-family:Arial, Helvetica, sans-serif; ">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F1F4F8;">

                <tr>
                    <td align="center" style="padding:25px 12px;">

                        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#FFFFFF; border:1px solid #DCE4ED; border-radius:12px; overflow:hidden;">

                            <!-- ENCABEZADO -->
                            <tr>
                                <td align="center" style="background-color:#204C81; padding:30px 25px; ">

                                    <img src="cid:logo-sigpr" alt="Logo SIGPR" width="72" height="72" style=" display:block; width:72px; height:72px; border:0; background-color:#FFFFFF; "
                                    >

                                    <h2 style=" color:#FFFFFF; font-size:20px; margin:18px 0 6px; ">
                                        Sistema de Gestión de Proyectos
                                    </h2>

                                    <h1 style=" color:#FFFFFF; font-size:24px; margin:0; ">
                                        Solicitante
                                    </h1>

                                </td>
                            </tr>

                            <!-- CONTENIDO -->
                            <tr>
                                <td style=" padding:35px 30px; color:#495057; font-size:15px; line-height:1.6; ">

                                    <h2 style=" color:#263746; font-size:21px; margin:0 0 18px; ">
                                        Estimado/a {$Nombre_User_pm_correo_html},
                                    </h2>

                                    <p style="margin:0 0 18px;">
                                        El sistema de gestión de proyectos
                                        le informa que debe revaluar la 
                                        propuesto del proyecto $val_nom_proy.
                                    </p>

                                    <!-- AVISO -->
                                    <table role="presentation" width="100%"
                                        cellpadding="0" cellspacing="0"
                                        border="0"
                                        style="
                                            background-color:#EAF1F8;
                                            border-left:4px solid #2E5F91;
                                            border-radius:5px;
                                        ">

                                        <tr>
                                            <td style="padding:18px 20px;">

                                                <h3 style="
                                                    color:#204C81;
                                                    font-size:16px;
                                                    margin:0 0 8px;
                                                ">
                                                    Notificación del sistema
                                                </h3>

                                                <p style="
                                                    color:#495057;
                                                    margin:0;
                                                    font-size:14px;
                                                    line-height:1.6;
                                                ">
                                                    Puede ingresar al sistema
                                                    para consultar los detalles
                                                    de la evaluación correspondiente.
                                                </p>

                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:25px 0 0;">
                                        Este mensaje ha sido generado
                                        automáticamente por el sistema.
                                    </p>

                                </td>
                            </tr>

                            <tr>
                                <td align="center"
                                    style="
                                        background-color:#F1F4F8;
                                        padding:20px;
                                        border-top:1px solid #DCE4ED;
                                    ">

                                    <p style="
                                        color:#495057;
                                        font-size:13px;
                                        font-weight:bold;
                                        margin:0 0 5px;
                                    ">
                                        Sistema de Gestión de Proyectos
                                    </p>

                                    <p style="
                                        color:#6C757D;
                                        font-size:12px;
                                        margin:0;
                                    ">
                                        SIGPR - Notificaciones automáticas
                                    </p>

                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

            </table>

            </body>
            </html>
            HTML;

    $datosCorreo = [

        'destinatario_email' => $correo_User_valid,
        'destinatario_nombre' => $Nombre_User_pm_correo,

        'reply_to' => 'notificaciones.projectmanager@gmail.com',

        'asunto' => 'Revaluar la Propuesta',

        'html' => $html_correo

    ];

    $envio = sigprEnviarCorreoYTelegram($conn, $datosCorreo, 'reevaluar_propuesta', ['nombre_proyecto' => $val_nom_proy], (int) $data5['id_usuario']);

    if ($envio['correo_success']) {
        if ($val_Type_User == 1) {
            header("location: ../pages/project_gen_tables_direct.php?alert=1");
        }
        if ($val_Type_User == 2) {
            header("location: ../pages/project_gen_tables_jef.php?alert=1");
        }
        if ($val_Type_User == 3) {
            header("location: ../pages/project_tables_trab.php?alert=1");
        }
    } else {
        echo 'ERROR: ' . htmlspecialchars($envio['correo']['message'] ?? 'Error al enviar el correo.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
