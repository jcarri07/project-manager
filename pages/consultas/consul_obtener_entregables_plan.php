<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

include_once __DIR__ . ('/../../databases/conexion.php');



// ==========================================
// RECIBIR ID DE LA PLANIFICACIÓN
// ==========================================

$idPlan = filter_input(INPUT_GET, 'id_project_plans', FILTER_VALIDATE_INT);

if (!$idPlan || $idPlan <= 0) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Identificador de planificación inválido.'
    ]);

    exit;
}

$sql = "SELECT id_project_deliverables, nombre_entregable, descripcion_entregable, criterio_aceptacion_entregable, estado_entregable,fecha_objetivo_entregable, id_user_responsable, CONCAT(users.nombre_user,' ',users.apellido_user) AS nombre_resp_entre, fecha_creacion_entregable FROM project_plan_deliverables, users WHERE project_plan_deliverables.id_user_responsable = users.id_usuario AND id_project_plans = ? ";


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

$entregables = [];

while ($fila = mysqli_fetch_assoc($resultado)) {

    $entregables[] = $fila;
}


mysqli_stmt_close($stmt);

echo json_encode([
    'success' => true,
    'data' => $entregables
], JSON_UNESCAPED_UNICODE);

exit;
