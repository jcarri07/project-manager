<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

include_once __DIR__ . ('/../../databases/conexion.php');


$idPlan = filter_input(
    INPUT_GET,
    'id_project_plans',
    FILTER_VALIDATE_INT
);

if (!$idPlan || $idPlan <= 0) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Identificador de planificación inválido.'
    ]);

    exit;
}

$sql = "SELECT  project_plans_tracing.id_project_plans_tracing,project_plans_tracing.indicador_tracing,project_plans_tracing.descripcion_tracing, project_plans_tracing.tipo_tracing, project_plans_tracing.meta_tracing, project_plans_tracing.periodicidad_tracing, CONCAT(users.nombre_user,' ',users.apellido_user) AS nom_resp_tracing, responsable_tracing  FROM project_plans_tracing, users 
            WHERE project_plans_tracing.responsable_tracing = users.id_usuario AND project_plans_tracing.id_project_plans = ?";


$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Error al preparar la consulta.'
    ]);

    exit;
}


mysqli_stmt_bind_param($stmt, "i", $idPlan);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$ver_seguimiento_plan = [];

while ($fila = mysqli_fetch_assoc($resultado)) {

    $ver_seguimiento_plan[] = $fila;
}


mysqli_stmt_close($stmt);

echo json_encode([
    'success' => true,
    'data' => $ver_seguimiento_plan
], JSON_UNESCAPED_UNICODE);

exit;
