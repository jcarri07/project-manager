<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../databases/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Sesión no válida.'
    ]);

    exit;
}

// Recibir identificador de actividad
$idActividad = filter_input(
    INPUT_GET,
    'id_project_activities',
    FILTER_VALIDATE_INT
);

if (!$idActividad || $idActividad <= 0) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Identificador de actividad inválido.'
    ]);

    exit;
}

$sql = "
    SELECT
        upa.id_users_project_activities,
        pa.id_project_activities,
        pa.nombre_actividad,
        pa.estado_actividad,
        u.id_usuario,
        u.nombre_user,
        u.apellido_user,
        u.cedula,
        u.foto_personal

    FROM users_project_activities AS upa

    INNER JOIN project_activities AS pa
        ON pa.id_project_activities = upa.id_project_activities

    INNER JOIN users AS u
        ON upa.id_users = u.id_usuario

    WHERE pa.id_project_activities = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Error al preparar la consulta.'
    ]);

    exit;
}

mysqli_stmt_bind_param($stmt, "i", $idActividad);

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Error al consultar los responsables.'
    ]);

    exit;
}

$resultado = mysqli_stmt_get_result($stmt);

$responsables = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    $responsables[] = $fila;
}

mysqli_stmt_close($stmt);

echo json_encode([
    'success' => true,
    'data' => $responsables
], JSON_UNESCAPED_UNICODE);
