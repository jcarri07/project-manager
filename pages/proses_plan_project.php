

<?php


require_once('../databases/conexion.php');

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

$query_2 = mysqli_query($conn, "SELECT * FROM users WHERE users.cedula = '$_SESSION[cedula]'")
	or die('error: ' . mysqli_error($conn));

$data  = mysqli_fetch_assoc($query_2);
$val_Type_User = $data['id_user_type'];
$Val_Id_User = $data['id_usuario'];


if ($_GET['act'] == 'insert_init_plan_proj') {

	$d_id_proyecto_for_plan = mysqli_real_escape_string($conn, trim($_POST['id_proyecto_for_plan']));
	$d_num_mayor = 1;
	$d_num_menor = 0;
	$d_estatus_plan = "Propuesto";
	$d_resu_ejec_plan = mysqli_real_escape_string($conn, trim($_POST['resu_ejec_plan']));
	//$d_supuestos_plan_proj = mysqli_real_escape_string($conn, trim($_POST['supuestos_plan_proj']));
	//$d_restricc_plan_proj = mysqli_real_escape_string($conn, trim($_POST['restricc_plan_proj']));
	//$d_depend_externas_plan_proj = mysqli_real_escape_string($conn, trim($_POST['depend_externas_plan_proj']));
	$d_fech_ini_plan = mysqli_real_escape_string($conn, trim($_POST['fech_ini_plan']));
	$d_fech_fin_plan = mysqli_real_escape_string($conn, trim($_POST['fech_fin_plan']));
	$d_id_pm_plan = mysqli_real_escape_string($conn, trim($_POST['id_pm_plan']));
	$d_fecha_reg_min_plan_proy = mysqli_real_escape_string($conn, trim($_POST['fecha_reg_min_plan_proy']));
	$status_temp_proy = 'Planificando';

	$query = mysqli_query($conn, "INSERT INTO project_plans(id_proyecto, n_version_mayor, n_version_menor, estado_plan, resumen_ejecutivo, fecha_inicio_plan, fecha_fin_plan, id_project_manager, fecha_creacion_plan)
											VALUES('$d_id_proyecto_for_plan', '$d_num_mayor', '$d_num_menor', '$d_estatus_plan', '$d_resu_ejec_plan', '$d_fech_ini_plan', '$d_fech_fin_plan', '$d_id_pm_plan', '$d_fecha_reg_min_plan_proy')");

	if ($query) {

		$query_2 = mysqli_query($conn, "UPDATE projects SET estatus='$status_temp_proy' WHERE projects.id_proyecto = '$d_id_proyecto_for_plan' ");

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_alcance_plan_proy') {

	$d_id_proyecto_plan = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_proy_plan_alcance_incluido = mysqli_real_escape_string($conn, trim($_POST['proy_plan_alcance_incluido']));
	$d_proy_plan_alcance_excluido = mysqli_real_escape_string($conn, trim($_POST['proy_plan_alcance_excluido']));
	$d_fecha_upt_plan_proy = mysqli_real_escape_string($conn, trim($_POST['fecha_upt_plan_proy']));

	$query = mysqli_query($conn, "UPDATE project_plans SET alcance_incluido='$d_proy_plan_alcance_incluido', alcance_excluido='$d_proy_plan_alcance_excluido', fecha_modificacion_plan='$d_fecha_upt_plan_proy' WHERE project_plans.id_project_plans = '$d_id_proyecto_plan' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_entregable_plan_proy') {

	$d_id_proyecto_plan = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_nom_entregable = mysqli_real_escape_string($conn, trim($_POST['nom_entregable']));
	$d_descripcion_entre = mysqli_real_escape_string($conn, trim($_POST['descripcion_entre']));
	$d_criterios_acept = mysqli_real_escape_string($conn, trim($_POST['criterios_acept']));
	$d_id_respon_select = mysqli_real_escape_string($conn, trim($_POST['id_respon_select']));
	$d_fech_entregable = mysqli_real_escape_string($conn, trim($_POST['fech_entregable']));
	$d_estatus_entreg = "Pendiente";
	$d_fecha_reg_entreg = mysqli_real_escape_string($conn, trim($_POST['fecha_reg_entreg']));

	$query = mysqli_query($conn, "INSERT INTO project_plan_deliverables(id_project_plans , nombre_entregable, descripcion_entregable, criterio_aceptacion_entregable, id_user_responsable, fecha_objetivo_entregable, estado_entregable, fecha_creacion_entregable)
											VALUES('$d_id_proyecto_plan', '$d_nom_entregable', '$d_descripcion_entre', '$d_criterios_acept', '$d_id_respon_select', '$d_fech_entregable', '$d_estatus_entreg', '$d_fecha_reg_entreg')");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_actividad_tarea_plan_proy') {

	$cont = 0;
	$sql0 = ("SELECT * FROM project_activities");
	$result = mysqli_query($conn, $sql0);
	$datos = array();

	while ($row = mysqli_fetch_array($result)) {
		$cont++;
	}

	if ($cont == 0) {
		$DIDM = 1;
	} else {
		$DIDM = $cont + 1;
	}

	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_nombre_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['nombre_actividad_proy']));
	$d_descripcion_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['descripcion_actividad_proy']));
	$d_fecha_ini_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['fecha_ini_actividad_proy']));
	$d_fecha_fin_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['fecha_fin_actividad_proy']));
	$d_durac_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['durac_actividad_proy']));
	$d_estado_actividad = "Pendiente";
	$d_observacion_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['observacion_actividad_proy']));
	$d_fecha_creac_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['fecha_creac_actividad_proy']));

	$query = mysqli_query($conn, "INSERT INTO project_activities(id_project_activities, id_project_plans, nombre_actividad, descripcion_actividad, fecha_inicio_plan_actividad, fecha_fin_plan_actividad, duracion_actividad, estado_actividad, observaciones_actividad, fecha_creacion_actividad)
											VALUES('$DIDM', '$d_id_project_plans', '$d_nombre_actividad_proy', '$d_descripcion_actividad_proy', '$d_fecha_ini_actividad_proy', '$d_fecha_fin_actividad_proy', '$d_durac_actividad_proy', '$d_estado_actividad', '$d_observacion_actividad_proy', '$d_fecha_creac_actividad_proy')");

	if ($query) {

		if (!empty($_POST['respon_act_tarea'])) {
			foreach ($_POST['respon_act_tarea'] as $id_riesgo_e) {
				$id_riesgo_e = intval($id_riesgo_e);
				$sql_riesgo = "INSERT INTO users_project_activities(id_users, id_project_activities, id_project_plans) 
						VALUES ('$id_riesgo_e', '$DIDM', '$d_id_project_plans')";
				mysqli_query($conn, $sql_riesgo);
			}
		}

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_hitos_plan_proy') {

	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_nombre_hito_proy = mysqli_real_escape_string($conn, trim($_POST['nombre_hito_proy']));
	$d_descripcion_hito_proy = mysqli_real_escape_string($conn, trim($_POST['descripcion_hito_proy']));
	$d_fecha_ocurren_hito_proy = mysqli_real_escape_string($conn, trim($_POST['fecha_ocurren_hito_proy']));
	$d_estado_hito = "Pendiente";

	$query = mysqli_query($conn, "INSERT INTO project_plans_milestones(id_project_plans, nombre_hitos, descripcion_hitos, fecha_hito, estado_hito)
											VALUES('$d_id_project_plans', '$d_nombre_hito_proy', '$d_descripcion_hito_proy', '$d_fecha_ocurren_hito_proy', '$d_estado_hito')");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_recurso_plan_proy') {

	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_tipo_recurso_proy = mysqli_real_escape_string($conn, trim($_POST['tipo_recurso_proy']));
	$d_descripcion_recurso_proy = mysqli_real_escape_string($conn, trim($_POST['descripcion_recurso_proy']));
	$d_cant_dedic_recurso_proy = mysqli_real_escape_string($conn, trim($_POST['cant_dedic_recurso_proy']));
	$d_periodo_recur_plan_proy = mysqli_real_escape_string($conn, trim($_POST['periodo_recur_plan_proy']));
	$d_id_respon_recurso_tarea = mysqli_real_escape_string($conn, trim($_POST['id_respon_recurso_tarea']));
	$d_disponib_recur_plan_proy = mysqli_real_escape_string($conn, trim($_POST['disponib_recur_plan_proy']));

	$query = mysqli_query($conn, "INSERT INTO project_plan_resources(id_project_plans, tipo_recurso, descripcion_recurso, cantidad_recurso, periodo_recurso, id_responsable_recurso, disponibilidad_recurso)
											VALUES('$d_id_project_plans', '$d_tipo_recurso_proy', '$d_descripcion_recurso_proy', '$d_cant_dedic_recurso_proy', '$d_periodo_recur_plan_proy', '$d_id_respon_recurso_tarea', '$d_disponib_recur_plan_proy')");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_presupuestos_plan_proy') {

	$d_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['id_proyecto']));

	$sql0 = ("SELECT presupuesto_est FROM projects WHERE id_proyecto = '$d_id_proyecto' LIMIT 1");
	$result = mysqli_query($conn, $sql0);
	$datos = array();

	while ($row = mysqli_fetch_array($result)) {
		$dato_presupuesto_est = $row['presupuesto_est'];
	}

	//echo ("Presupuesto: " . $dato_presupuesto_est);

	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_categoria_presup_proy = mysqli_real_escape_string($conn, trim($_POST['categoria_presup_proy']));
	$d_descripcion_presup_proy = mysqli_real_escape_string($conn, trim($_POST['descripcion_presup_proy']));
	$d_monto_presup_proy = mysqli_real_escape_string($conn, trim($_POST['monto_presup_proy']));
	$d_valor_total_presupuesto = $dato_presupuesto_est;

	$d_porcent_presup_proy = (($d_monto_presup_proy * 100) / $dato_presupuesto_est);
	$d_porcent_presup_proy = round($d_porcent_presup_proy, 2);

	//echo (" Porcentaje: " . $d_porcent_presup_proy);

	$query = mysqli_query($conn, "INSERT INTO project_plan_budgets(id_project_plans, categoria_presupuesto, descripcion_presupuesto, monto_presupuesto, porcentaje_presupuesto, valor_total_presupuesto)
											VALUES('$d_id_project_plans', '$d_categoria_presup_proy', '$d_descripcion_presup_proy', '$d_monto_presup_proy', '$d_porcent_presup_proy', '$d_valor_total_presupuesto')");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_new_riesg_respon_proy') {

	$d_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['id_proyecto']));
	$d_respon_riesgo_proy = mysqli_real_escape_string($conn, trim($_POST['respon_riesgo_proy']));
	$d_estado_risg_plan_proy = mysqli_real_escape_string($conn, trim($_POST['estado_risg_plan_proy']));

	foreach ($_POST['list_riesgo_proy'] as $id_riesgo_list) {
		$id_riesgo_list = intval($id_riesgo_list);
		$query = mysqli_query($conn, "INSERT INTO projects_risk(id_proyecto, id_risk, estado_risk, responsable_risk)
											VALUES('$d_id_proyecto', '$id_riesgo_list', '$d_estado_risg_plan_proy', '$d_respon_riesgo_proy')");
	}

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_new_supuestos_proy') {

	$d_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['id_proyecto']));
	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_nom_supuestos_proy = mysqli_real_escape_string($conn, trim($_POST['nom_supuestos_proy']));
	$d_descripcion_supuesto_nuevo_proy = mysqli_real_escape_string($conn, trim($_POST['descripcion_supuesto_nuevo_proy']));
	$d_impacto_supest_proy = mysqli_real_escape_string($conn, trim($_POST['impacto_supest_proy']));
	$d_estado_supest_proy = mysqli_real_escape_string($conn, trim($_POST['estado_supest_proy']));

	$query = mysqli_query($conn, "INSERT INTO project_plans_assumptions(id_proyecto, id_project_plan, nombre_supuesto, descripcion_supuesto, impacto_supuestos, estado_supuestos)
											VALUES('$d_id_proyecto', '$d_id_project_plans', '$d_nom_supuestos_proy', '$d_descripcion_supuesto_nuevo_proy', '$d_impacto_supest_proy', '$d_estado_supest_proy')");


	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_new_restricciones_proy') {

	$d_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['id_proyecto']));
	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_nom_restricc_proy = mysqli_real_escape_string($conn, trim($_POST['nom_restricc_proy']));
	$d_descripcion_restricc_nuevo_proy = mysqli_real_escape_string($conn, trim($_POST['descripcion_restricc_nuevo_proy']));
	$d_impacto_restricc_proy = mysqli_real_escape_string($conn, trim($_POST['impacto_restricc_proy']));

	$query = mysqli_query($conn, "INSERT INTO project_plans_restriction(id_proyecto, id_project_plan, nombre_restriccion, descripcion_restriccion, impacto_restriccion)
											VALUES('$d_id_proyecto', '$d_id_project_plans', '$d_nom_restricc_proy', '$d_descripcion_restricc_nuevo_proy', '$d_impacto_restricc_proy')");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_new_seguimiento_proy') {

	//$d_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['id_proyecto']));
	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_nom_indicador_proy = mysqli_real_escape_string($conn, trim($_POST['nom_indicador_proy']));
	$d_descripcion_seguimiento_nuevo_proy = mysqli_real_escape_string($conn, trim($_POST['descripcion_seguimiento_nuevo_proy']));
	$d_seguimiento_tipo_proy = mysqli_real_escape_string($conn, trim($_POST['seguimiento_tipo_proy']));

	$d_seguimiento_meta_proy = mysqli_real_escape_string($conn, trim($_POST['seguimiento_meta_proy']));
	$d_seguimiento_periodicidad_proy = mysqli_real_escape_string($conn, trim($_POST['seguimiento_periodicidad_proy']));
	$d_respon_seguimiento_proy = mysqli_real_escape_string($conn, trim($_POST['respon_seguimiento_proy']));

	$query = mysqli_query($conn, "INSERT INTO project_plans_tracing(id_project_plans, indicador_tracing, descripcion_tracing, tipo_tracing, meta_tracing, periodicidad_tracing, responsable_tracing)
											VALUES('$d_id_project_plans', '$d_nom_indicador_proy', '$d_descripcion_seguimiento_nuevo_proy', '$d_seguimiento_tipo_proy', '$d_seguimiento_meta_proy', '$d_seguimiento_periodicidad_proy', '$d_respon_seguimiento_proy')");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'insert_new_fech_calend_proy') {
	//$d_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['id_proyecto']));
	$d_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['id_project_plans']));
	$d_new_periodo_calendario_proy = mysqli_real_escape_string($conn, trim($_POST['new_periodo_calendario_proy']));
	$d_fech_corte_calendario_proy = mysqli_real_escape_string($conn, trim($_POST['fech_corte_calendario_proy']));
	$d_fech_entrega_calendario_proy = mysqli_real_escape_string($conn, trim($_POST['fech_entrega_calendario_proy']));
	$d_estado_fech_corte_proy = mysqli_real_escape_string($conn, trim($_POST['estado_fech_corte_proy']));

	$query = mysqli_query($conn, "INSERT INTO project_plans_calendar(id_project_plans, periodo_calendar, fecha_corte, fecha_entrega, estado_calender)
											VALUES('$d_id_project_plans', '$d_new_periodo_calendario_proy', '$d_fech_corte_calendario_proy', '$d_fech_entrega_calendario_proy', '$d_estado_fech_corte_proy')");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_fech_calendar_plan_proy') {

	$e_id_project_plans_calendar = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_plans_calendar']));
	$e_periodo_calendar = mysqli_real_escape_string($conn, trim($_POST['edit_periodo_calendar']));
	$e_fecha_corte = mysqli_real_escape_string($conn, trim($_POST['edit_fecha_corte']));
	$e_fecha_entrega = mysqli_real_escape_string($conn, trim($_POST['edit_fecha_entrega']));
	$e_estado_calender = mysqli_real_escape_string($conn, trim($_POST['edit_estado_calender']));

	$query = mysqli_query($conn, "UPDATE project_plans_calendar SET periodo_calendar='$e_periodo_calendar',fecha_corte='$e_fecha_corte',fecha_entrega='$e_fecha_entrega',estado_calender='$e_estado_calender' WHERE project_plans_calendar.id_project_plans_calendar = '$e_id_project_plans_calendar' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_seguimiento_plan_proy') {

	$e_edit_id_project_plans_tracing = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_plans_tracing']));
	$e_edit_indicador_tracing = mysqli_real_escape_string($conn, trim($_POST['edit_indicador_tracing']));
	$e_edit_descripcion_tracing = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_tracing']));
	$e_edit_tipo_tracing = mysqli_real_escape_string($conn, trim($_POST['edit_tipo_tracing']));
	$e_edit_meta_tracing = mysqli_real_escape_string($conn, trim($_POST['edit_meta_tracing']));
	$e_edit_periodicidad_tracing = mysqli_real_escape_string($conn, trim($_POST['edit_periodicidad_tracing']));
	$e_edit_nom_resp_tracing = mysqli_real_escape_string($conn, trim($_POST['edit_nom_resp_tracing']));

	$query = mysqli_query($conn, "UPDATE project_plans_tracing SET indicador_tracing='$e_edit_indicador_tracing',descripcion_tracing='$e_edit_descripcion_tracing',tipo_tracing='$e_edit_tipo_tracing',meta_tracing='$e_edit_meta_tracing', periodicidad_tracing='$e_edit_periodicidad_tracing', responsable_tracing='$e_edit_nom_resp_tracing' WHERE project_plans_tracing.id_project_plans_tracing = '$e_edit_id_project_plans_tracing' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_riesg_respon_plan_proy') {

	$e_id_projects_risk = mysqli_real_escape_string($conn, trim($_POST['edit_id_projects_risk']));
	$e_estado_risk = mysqli_real_escape_string($conn, trim($_POST['edit_estado_risk']));
	$e_responsable_risk = mysqli_real_escape_string($conn, trim($_POST['edit_responsable_risk']));

	$query = mysqli_query($conn, "UPDATE projects_risk SET estado_risk='$e_estado_risk',responsable_risk='$e_responsable_risk' WHERE projects_risk.id_projects_risk = '$e_id_projects_risk' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_supuesto_plan_proy') {

	$e_id_project_plans_assumptions = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_plans_assumptions']));
	$e_nombre_supuesto = mysqli_real_escape_string($conn, trim($_POST['edit_nombre_supuesto']));
	$e_estado_supuestos = mysqli_real_escape_string($conn, trim($_POST['edit_estado_supuestos']));
	$e_descripcion_supuesto = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_supuesto']));
	$e_impacto_supuestos = mysqli_real_escape_string($conn, trim($_POST['edit_impacto_supuestos']));

	$query = mysqli_query($conn, "UPDATE project_plans_assumptions SET nombre_supuesto='$e_nombre_supuesto', descripcion_supuesto='$e_descripcion_supuesto', impacto_supuestos='$e_impacto_supuestos', estado_supuestos='$e_estado_supuestos' WHERE project_plans_assumptions.id_project_plans_assumptions = '$e_id_project_plans_assumptions' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_restriction_plan_proy') {

	$e_id_project_plans_restriction = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_plans_restriction']));
	$e_nombre_restriccion = mysqli_real_escape_string($conn, trim($_POST['edit_nombre_restriccion']));
	$e_descripcion_restriccion = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_restriccion']));
	$e_impacto_restriccion = mysqli_real_escape_string($conn, trim($_POST['edit_impacto_restriccion']));

	$query = mysqli_query($conn, "UPDATE project_plans_restriction SET nombre_restriccion='$e_nombre_restriccion', descripcion_restriccion='$e_descripcion_restriccion', impacto_restriccion='$e_impacto_restriccion' WHERE project_plans_restriction.id_project_plans_restriction = '$e_id_project_plans_restriction' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_presupuestos_plan_proy') {

	//$d_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['id_proyecto']));


	$e_id_project_plan_budgets = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_plan_budgets']));
	$e_categoria_presupuesto = mysqli_real_escape_string($conn, trim($_POST['edit_categoria_presupuesto']));
	$e_descripcion_presupuesto = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_presupuesto']));
	$e_monto_presupuesto = mysqli_real_escape_string($conn, trim($_POST['edit_monto_presupuesto']));
	$e_valor_total_presupuesto = mysqli_real_escape_string($conn, trim($_POST['edit_valor_total_presupuesto']));

	$e_porcent_presup_proy = (($e_monto_presupuesto * 100) / $e_valor_total_presupuesto);
	$e_porcent_presup_proy = round($e_porcent_presup_proy, 2);

	$query = mysqli_query($conn, "UPDATE project_plan_budgets SET categoria_presupuesto='$e_categoria_presupuesto', descripcion_presupuesto='$e_descripcion_presupuesto', monto_presupuesto='$e_monto_presupuesto', porcentaje_presupuesto='$e_porcent_presup_proy' WHERE project_plan_budgets.id_project_plan_budgets = '$e_id_project_plan_budgets' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_recursos_plan_proy') {

	$e_id_project_resources = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_resources']));
	$e_tipo_recurso = mysqli_real_escape_string($conn, trim($_POST['edit_tipo_recurso']));
	$e_descripcion_recurso = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_recurso']));
	$e_cantidad_recurso = mysqli_real_escape_string($conn, trim($_POST['edit_cantidad_recurso']));
	$e_periodo_recurso = mysqli_real_escape_string($conn, trim($_POST['edit_periodo_recurso']));
	$e_disponibilidad_recurso = mysqli_real_escape_string($conn, trim($_POST['edit_disponibilidad_recurso']));
	$e_id_responsable_recurso = mysqli_real_escape_string($conn, trim($_POST['edit_id_responsable_recurso']));

	$query = mysqli_query($conn, "UPDATE project_plan_resources SET tipo_recurso='$e_tipo_recurso', descripcion_recurso='$e_descripcion_recurso', cantidad_recurso='$e_cantidad_recurso', periodo_recurso='$e_periodo_recurso', id_responsable_recurso='$e_id_responsable_recurso', disponibilidad_recurso='$e_disponibilidad_recurso' WHERE project_plan_resources.id_project_resources = '$e_id_project_resources' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_actividad_plan_proy') {

	$e_id_project_plans = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_plans']));
	$e_id_proyecto = mysqli_real_escape_string($conn, trim($_POST['edit_id_proyecto']));
	$e_id_project_activities = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_activities']));
	$e_nombre_actividad = mysqli_real_escape_string($conn, trim($_POST['edit_nombre_actividad']));
	$e_descripcion_actividad = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_actividad']));
	$e_fecha_inicio_plan_actividad = mysqli_real_escape_string($conn, trim($_POST['edit_fecha_inicio_plan_actividad']));
	$e_fecha_fin_plan_actividad = mysqli_real_escape_string($conn, trim($_POST['edit_fecha_fin_plan_actividad']));
	$e_durac_actividad_proy = mysqli_real_escape_string($conn, trim($_POST['edit_durac_actividad_proy']));
	$e_estado_actividad = mysqli_real_escape_string($conn, trim($_POST['edit_estado_actividad']));
	$e_observaciones_actividad = mysqli_real_escape_string($conn, trim($_POST['edit_observaciones_actividad']));
	$e_fecha_modificacion_actividad = mysqli_real_escape_string($conn, trim($_POST['edit_fecha_modificacion_actividad']));

	$query = mysqli_query($conn, "UPDATE project_activities SET nombre_actividad='$e_nombre_actividad', descripcion_actividad='$e_descripcion_actividad', fecha_inicio_plan_actividad='$e_fecha_inicio_plan_actividad', fecha_fin_plan_actividad='$e_fecha_fin_plan_actividad', duracion_actividad='$e_durac_actividad_proy', estado_actividad='$e_estado_actividad', observaciones_actividad='$e_observaciones_actividad', fecha_modificacion_actividad = '$e_fecha_modificacion_actividad' WHERE project_activities.id_project_activities = '$e_id_project_activities' ");

	if ($query) {

		if (!empty($_POST['edit_new_responsable_select'])) {
			foreach ($_POST['edit_new_responsable_select'] as $e_id_responsable) {
				$e_id_responsable = intval($e_id_responsable);
				$sql_riesgo = "INSERT INTO users_project_activities(id_users, id_project_activities, id_project_plans) 
						VALUES ('$e_id_responsable', '$e_id_project_activities', '$e_id_project_plans')";
				mysqli_query($conn, $sql_riesgo);
			}
		}

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_hitos_plan_proy') {

	$e_id_project_plans_milestones = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_plans_milestones']));
	$e_nombre_hitos = mysqli_real_escape_string($conn, trim($_POST['edit_nombre_hitos']));
	$e_descripcion_hitos = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_hitos']));
	$e_fecha_hito = mysqli_real_escape_string($conn, trim($_POST['edit_fecha_hito']));
	$e_estado_hito = mysqli_real_escape_string($conn, trim($_POST['edit_estado_hito']));

	$query = mysqli_query($conn, "UPDATE project_plans_milestones SET nombre_hitos='$e_nombre_hitos', descripcion_hitos='$e_descripcion_hitos', fecha_hito='$e_fecha_hito', estado_hito='$e_estado_hito' WHERE project_plans_milestones.id_project_plans_milestones = '$e_id_project_plans_milestones' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_deliverables_plan_proy') {

	$e_id_project_deliverables = mysqli_real_escape_string($conn, trim($_POST['edit_id_project_deliverables']));
	$e_edit_nombre_entregable = mysqli_real_escape_string($conn, trim($_POST['edit_nombre_entregable']));
	$e_descripcion_entregable = mysqli_real_escape_string($conn, trim($_POST['edit_descripcion_entregable']));
	$e_criterio_aceptacion_entregable = mysqli_real_escape_string($conn, trim($_POST['edit_criterio_aceptacion_entregable']));
	$e_id_user_responsable = mysqli_real_escape_string($conn, trim($_POST['edit_id_user_responsable']));
	$e_fecha_objetivo_entregable = mysqli_real_escape_string($conn, trim($_POST['edit_fecha_objetivo_entregable']));
	$e_estado_entregable = mysqli_real_escape_string($conn, trim($_POST['edit_estado_entregable']));

	$query = mysqli_query($conn, "UPDATE project_plan_deliverables SET nombre_entregable='$e_edit_nombre_entregable', descripcion_entregable='$e_descripcion_entregable', criterio_aceptacion_entregable='$e_criterio_aceptacion_entregable', id_user_responsable='$e_id_user_responsable', fecha_objetivo_entregable='$e_fecha_objetivo_entregable', estado_entregable='$e_estado_entregable' WHERE project_plan_deliverables.id_project_deliverables = '$e_id_project_deliverables' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_responsable_actividad_proy') {

	$delate_id_project_act = mysqli_real_escape_string($conn, trim($_REQUEST['id_users_project_activities']));

	$query = mysqli_query($conn, "DELETE FROM users_project_activities WHERE users_project_activities.id_users_project_activities =  '$delate_id_project_act' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_calendario_plan_proy') {

	$d_id_project_plans_calendar = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_plans_calendar']));

	$query = mysqli_query($conn, "DELETE FROM project_plans_calendar WHERE project_plans_calendar.id_project_plans_calendar =  '$d_id_project_plans_calendar' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_tracing_plan_proy') {

	$d_id_project_plans_tracing = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_plans_tracing']));

	$query = mysqli_query($conn, "DELETE FROM project_plans_tracing WHERE project_plans_tracing.id_project_plans_tracing = '$d_id_project_plans_tracing' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_restriction_plan_proy') {

	$d_id_project_plans_restriction = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_plans_restriction']));

	$query = mysqli_query($conn, "DELETE FROM project_plans_restriction WHERE project_plans_restriction.id_project_plans_restriction = '$d_id_project_plans_restriction' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_assumptions_plan_proy') {

	$d_id_project_plans_assumptions = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_plans_assumptions']));

	$query = mysqli_query($conn, "DELETE FROM project_plans_assumptions WHERE project_plans_assumptions.id_project_plans_assumptions = '$d_id_project_plans_assumptions' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_projects_risk_plan_proy') {

	$d_id_projects_risk = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_projects_risk']));

	$query = mysqli_query($conn, "DELETE FROM projects_risk WHERE projects_risk.id_projects_risk = '$d_id_projects_risk' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delete_presupuestos_plan_proy') {

	$d_id_project_plan_budgets = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_plan_budgets']));

	$query = mysqli_query($conn, "DELETE FROM project_plan_budgets WHERE project_plan_budgets.id_project_plan_budgets = '$d_id_project_plan_budgets' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_project_resources_plan_proy') {

	$d_id_project_resources = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_resources']));

	$query = mysqli_query($conn, "DELETE FROM project_plan_resources WHERE project_plan_resources.id_project_resources = '$d_id_project_resources' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_milestones_plan_proy') {

	$d_id_project_plans_milestones = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_plans_milestones']));

	$query = mysqli_query($conn, "DELETE FROM project_plans_milestones WHERE project_plans_milestones.id_project_plans_milestones = '$d_id_project_plans_milestones' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_activities_plan_proy') {

	$d_id_project_activities = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_activities']));

	$query_1 = mysqli_query($conn, "DELETE FROM users_project_activities WHERE users_project_activities.id_project_activities = '$d_id_project_activities' ");

	if ($query_1) {

		$query_2 = mysqli_query($conn, "DELETE FROM project_activities WHERE project_activities.id_project_activities = '$d_id_project_activities' ");


		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'delate_deliverable_plan_proy') {

	$d_id_project_deliverables = mysqli_real_escape_string($conn, trim($_REQUEST['delate_id_project_deliverables']));

	$query = mysqli_query($conn, "DELETE FROM project_plan_deliverables WHERE project_plan_deliverables.id_project_deliverables = '$d_id_project_deliverables' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'solic_valid_plan_proyecto') {

	$id_project_plans_solic_valid = (int) ($_POST['id_project_plans']);
	$id_proyecto_solic_valid = (int) ($_POST['id_proyecto']);
	$new_estado_plan_proy = "Evaluacion";
	$valFecha_valid_plan_proy = date('Y-m-d');

	$sql0 = ("SELECT * FROM project_plans WHERE project_plans.id_project_plans = '$id_project_plans_solic_valid'");
	$result = mysqli_query($conn, $sql0);

	while ($row = mysqli_fetch_array($result)) {
		$cont_ver_may = $row['n_version_mayor'];
		$cont_ver_min = $row['n_version_menor'];
	}

	$new_num_ver_may = $cont_ver_may;
	$new_num_ver_men = $cont_ver_min;

	if ($cont_ver_min == 9) {
		$new_num_ver_may = $cont_ver_may + 1;
		$new_num_ver_men = 0;
	} else {
		$new_num_ver_men = $cont_ver_min + 1;
	}

	$query = mysqli_query($conn, "UPDATE project_plans SET n_version_mayor = '$new_num_ver_may', n_version_menor = '$new_num_ver_men', estado_plan = '$new_estado_plan_proy', fecha_envio_revision_plan = '$valFecha_valid_plan_proy' WHERE project_plans.id_project_plans = '$id_project_plans_solic_valid' ");

	if ($query) {

		if ($val_Type_User == 1) {
			header("location: ../pages/project_indiv_tables_direct.php?alert=1");
		}
		if ($val_Type_User == 2) {
			header("location: ../pages/project_gen_tables_jef.php?alert=1");
		}
		if ($val_Type_User == 3) {
			header("location: ../pages/project_tables_trab.php?alert=1");
		}
	}
}

if ($_GET['act'] == 'update_decision_plan_proy') {

	$id_direct_user = $Val_Id_User;
	$update_id_proyecto_menu = mysqli_real_escape_string($conn, trim($_POST['id_proyecto_menu']));
	$update_id_project_plans_menu = mysqli_real_escape_string($conn, trim($_POST['id_project_plans_menu']));
	$decis_plan_proy = mysqli_real_escape_string($conn, trim($_POST['decision_plan_proy']));
	$update_proy_plan_coment_decis = mysqli_real_escape_string($conn, trim($_POST['proy_plan_coment_decis']));
	$update_fecha_aut_plan_proy = mysqli_real_escape_string($conn, trim($_POST['fecha_aut_plan_proy']));
	$status_val_plan_proy = "Propuesto";

	switch ($decis_plan_proy) {
		case 1:
			$status_val_plan_proy = "Aprobado";
			break;
		case 2:
			$status_val_plan_proy = "Propuesto";
			break;
		case 3:
			$status_val_plan_proy = "Cancelado";
			break;
	}

	$query = mysqli_query($conn, "UPDATE project_plans SET estado_plan = '$status_val_plan_proy' ,id_responsable_reporte = '$id_direct_user', recomendacion_manager = '$update_proy_plan_coment_decis', fecha_autorizacion_plan = '$update_fecha_aut_plan_proy' WHERE project_plans.id_project_plans = '$update_id_project_plans_menu'");

	if ($query) {

		if ($status_val_plan_proy == "Cancelado") {
			$query_2 = mysqli_query($conn, "UPDATE projects SET estatus='$status_val_plan_proy' WHERE projects.id_proyecto = '$update_id_proyecto_menu' ");
		}

		header("location: ../pages/project_gen_tables_direct.php?alert=1");
	}
}

?>