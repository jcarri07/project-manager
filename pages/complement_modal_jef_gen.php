<?php
// complement_modal_jef_gen.php
// Incluido desde project_gen_tables_jef.php — NO reimportar librerías ni estructura HTML.
// Las variables PHP \, \ y las librerías JS (jQuery, Bootstrap, DataTables,
// SweetAlert, Chart.js) ya están disponibles gracias al archivo padre.
?>


<!-- ------------------Codigo del modal para realizar la evaluación de los proyectos asignados ------------------ -->

<div class="modal w3-container" id="Modal_valid" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content w3-animate-opacity">

      <div class="w3-container w3-teal modal-header">
        <p class="modal-title" style="color: black;">Proyecto Pendiente de Evaluación</p>
        <div>
          <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
      </div>


      <div class="w3-container modal-body" id="modalBody">

        <form class="row g-3" action="./proses_proyecto.php?act=insert_eval_proy" id="form-upload" enctype="multipart/form-data" method="POST">

          <input type="hidden" style="display:none" class="form-control" id="edit_id_Proy_2" name="edit_id_Proy_2" readonly>

          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="check_data_proyValid" checked>
            <label class="form-check-label" for="check_data_proyValid">Información de la Propusta</label>
          </div>

          <div id="data_proy_container">

            <div class="row g-3">

              <div class="col-md-4" style="color:black">
                <label for="Comando" class="form-label">Nombre del Proyecto: <span class="text-danger">*</span> </label>
                <input type="text" class="form-control" id="edit_nombre_proy_2" name="edit_nombre_proy_2" disabled>
              </div>

              <div class="col-md-4" style="color:black">
                <label for="Cond" class="form-label">Solicitante: <span class="text-danger">*</span> </label>
                <select class="form-select" id="edit_id_solic_proy_2" name="edit_id_solic_proy_2" disabled>
                  <?php
                  $query_data = mysqli_query($conn, "SELECT * FROM users");
                  while ($miembro = mysqli_fetch_assoc($query_data)) {
                    $id = $miembro['id_usuario'];
                    $nombre = ($miembro['nombre_user']);
                    $apell = ($miembro['apellido_user']);
                    echo "<option value=\"$id\">$nombre $apell</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="col-md-4" style="color:black">
                <label for="Cond" class="form-label">Unidad: <span class="text-danger">*</span> </label>
                <select class="form-select" id="edit_unidad_proy_2" name="edit_unidad_proy_2" disabled>
                  <?php
                  $query_data = mysqli_query($conn, "SELECT * FROM unidad");
                  while ($miembro = mysqli_fetch_assoc($query_data)) {
                    $id = $miembro['id_unidad'];
                    $nombre = ($miembro['nombre_unid']);
                    echo "<option value=\"$id\">$nombre</option>";
                  }
                  ?>
                </select>
              </div>

            </div>

            <br>

            <div class="row g-3">

              <div class="col-md-3" style="color:black">
                <label for="Comando" class="form-label">Tipo: <span class="text-danger">*</span> </label>
                <input type="text" class="form-control" id="edit_tipo_proy_2" name="edit_tipo_proy_2" disabled>
              </div>

              <div class="col-md-3" style="color:black">
                <label for="Comando" class="form-label">Prioridad: <span class="text-danger">*</span> </label>
                <input type="text" class="form-control" id="edit_prioridad_proy_2" name="edit_prioridad_proy_2" disabled>
              </div>

              <div class="col-md-3" style="color:black">
                <label for="Comando" class="form-label">Sponsor: <span class="text-danger">*</span> </label>
                <input type="text" class="form-control" id="edit_sponsor_proy_2" name="edit_sponsor_proy_2" disabled>
              </div>

            </div>

            <br>

            <div class="row g-3">

              <div class="col-md-3" style="color:black">
                <label class="form-label">Inicio estimado</label>
                <input type="date" name="edit_fecha_inicio_proy_2" id="edit_fecha_inicio_proy_2" class="form-control border px-3" disabled>
              </div>

              <div class="col-md-3">
                <label class="form-label">Final estimado</label>
                <input type="date" name="edit_fecha_fin_proy_2" id="edit_fecha_fin_proy_2" class="form-control border px-3" disabled>
              </div>

              <div class="col-md-3" style="color:black">
                <label for="Comando" class="form-label">Presupesto: </label>
                <div class="input-group col-md-">
                  <input type="number" class="form-control" id="edit_presupuesto_est_proy_2" name="edit_presupuesto_est_proy_2" disabled>
                  <span class="input-group-text">$</span>
                </div>
              </div>

              <div class="col-md-3" style="color:black">
                <label for="Comando" class="form-label">Avance: </label>
                <div class="input-group col-md-">
                  <input type="number" class="form-control" id="edit_avance_proy_2" name="edit_avance_proy_2" disabled>
                  <span class=" input-group-text">%</span>
                </div>
              </div>

            </div>

            <div class="row g-3">

              <div class="col-md-3" style="color:black">
                <label for="Grafica" class="form-label">Problematica: </label>
                <textarea name="edit_problema_proy_2" id="edit_problema_proy_2" cols="40" rows="4" class="form-control" readonly></textarea>
                <div id="contador_edit_problema_proy_1"></div>
              </div>

              <div class="col-md-3" style="color:black">
                <label for="Grafica" class="form-label">Objetivos del Proyecto: </label>
                <textarea name="edit_objetivos_proy_2" id="edit_objetivos_proy_2" cols="40" rows="4" class="form-control" readonly></textarea>
                <div id="contador_edit_objetivos_proy_2"></div>
              </div>

              <div class="col-md-3" style="color:black">
                <label for="Grafica" class="form-label">Beneficios del Proyecto: </label>
                <textarea name="edit_beneficios_proy_2" id="edit_beneficios_proy_2" cols="40" rows="4" class="form-control" readonly></textarea>
                <div id="contador_edit_beneficios_proy_2"></div>
              </div>

              <div class="col-md-3" style="color:black">
                <label for="Grafica" class="form-label">Descripción del Proyecto: </label>
                <textarea name="edit_descripcion_proy_2" id="edit_descripcion_proy_2" cols="40" rows="4" class="form-control" readonly></textarea>
                <div id="contador_edit_descripcion_proy_2"></div>
              </div>

            </div>

          </div>

          <br>

          <div class="row g-3">

            <div class="col-md-6" style="color:black">
              <label for="Comando" class="form-label">Técnica: </label>
              <select name="tecnica_proy_valid" id="tecnica_proy_valid" class="form-select border px-3" required>
                <option value="">Seleccione la técnica</option>
                <option value="Viable">Viable</option>
                <option value="No viable">No viable</option>
              </select>
            </div>

            <div class="col-md-6" style="color:black">
              <label for="Comando" class="form-label">Operativa: </label>
              <select class="form-select border px-3" id="operativa_proy_valid" name="operativa_proy_valid" required>
                <option value="">Seleccione la Operatividad</option>
                <option value="Viable">Viable</option>
                <option value="No viable">No viable</option>
              </select>
            </div>

          </div>

          <div class="row g-3">

            <div class="col-md-6" style="color:black">
              <label for="Comando" class="form-label">Financiera: </label>
              <select class="form-select border px-3" id="financiera_proy_valid" name="financiera_proy_valid" required>
                <option value="">Seleccione la Operatividad</option>
                <option value="Viable">Viable</option>
                <option value="Viable con condiciones">Viable con condiciones</option>
                <option value="Intermedio">Intermedio</option>
                <option value="No viable">No viable</option>
              </select>
            </div>

            <div class="col-md-6" style="color:black">
              <label for="Comando" class="form-label">Organizacional: </label>
              <input type="text" class="form-control" id="organizacional_proy_valid" name="organizacional_proy_valid" required>
            </div>

          </div>

          <div class="row g-3">

            <div class="col-md-6" style="color:black">
              <label for="Comando" class="form-label">Areas Impactadas: </label>
              <input type="text" class="form-control" id="areas_imp_proy_valid" name="areas_imp_proy_valid" required>
            </div>

            <div class="col-md-6" style="color:black">
              <label for="Comando" class="form-label">Nivel de Impacto: </label>
              <select class="form-select border px-3" id="nivel_imp_proy_valid" name="nivel_imp_proy_valid" required>
                <option value="">Seleccione el nivel de impacto</option>
                <option value="Baja">Baja</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
                <option value="Crítica">Crítica</option>
              </select>
            </div>

          </div>

          <div class="row g-3">

            <div class="col-md-12" style="color:black">
              <label for="Grafica" class="form-label">Observaciones: </label>
              <textarea name="observa_eval_proy_valid" id="observa_eval_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" required></textarea>
              <div id="contador_observa_eval_proy_valid"></div>
            </div>

          </div>

          <div class="row g-3">

            <div class="col-md-4" style="color:black">
              <label for="Comando" class="form-label">Presupuesto Estimado (Actualizacion): </label>
              <input type="text" class="form-control" id="presu_est_proy_valid" name="presu_est_proy_valid" required>
            </div>

            <div class="col-md-4" style="color:black">
              <label for="Comando" class="form-label">Duración Estimada: </label>
              <input type="text" class="form-control" id="dur_est_proy_valid" name="dur_est_proy_valid" required>
            </div>

            <div class="col-md-4" style="color:black">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="check_ver_riesgos" checked>
                <label class="form-check-label" for="check_ver_riesgos">Asignar riesgos</label>
              </div>
            </div>

          </div>

          <div class="col-md-12 mb-3" id="ver_riesgos_container">

            <div class="row g-3">
              <div class="col-md-12" style="color:black">

                <label class="form-label">Riesgos registrados:</label>
                <br>
                <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="abrirModalAgregarRiesgo()">
                  <i class="material-icons text-sm">add_circle</i>
                  Agregar Riesgo
                </button>
                <br>

                <div class="table-responsive">
                  <table id="tabla_riesgos_seleccion" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">Seleccionar</th>
                        <th class="text-center">Riesgo</th>
                        <th class="text-center">Probabilidad</th>
                        <th class="text-center">Impacto</th>
                        <th class="text-center">Nivel</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody>

                      <?php
                      $query_riesgos = mysqli_query($conn, "SELECT * FROM risk");

                      if ($query_riesgos && mysqli_num_rows($query_riesgos) > 0) {

                        while ($riesgo = mysqli_fetch_assoc($query_riesgos)) {

                          $id_riesgo = (int)$riesgo['id_risk'];
                          $nombre_riesgo = htmlspecialchars($riesgo['riesgo']);
                          $probabilidad = htmlspecialchars($riesgo['probabilidad']);
                          $impacto = htmlspecialchars($riesgo['impacto']);
                          $nivel = htmlspecialchars($riesgo['nivel_risk']);
                          $acciones = htmlspecialchars($riesgo['acciones']);
                      ?>

                          <tr>
                            <td class="text-center">
                              <input type="checkbox" class="form-check-input chk_riesgo_seleccion" name="riesgos_proy_valid[]" value="<?php echo $id_riesgo; ?>">
                            </td>
                            <td class="text-center"><?php echo $nombre_riesgo; ?></td>
                            <td class="text-center"><?php echo $probabilidad; ?></td>
                            <td class="text-center"><?php echo $impacto; ?></td>
                            <td class="text-center"><?php echo $nivel; ?></td>
                            <td class="text-center"><?php echo $acciones; ?></td>
                          </tr>

                        <?php
                        }
                      } else {
                        ?>

                        <tr>
                          <td colspan="6" class="text-center text-secondary">
                            No hay riesgos registrados.
                          </td>
                        </tr>

                      <?php } ?>

                    </tbody>
                  </table>
                </div>

                <small class="text-secondary">
                  Seleccione los riesgos que correspondan al proyecto.
                </small>

              </div>
            </div>

          </div>

          <div class="row g-3">

            <div class="col-md-12" style="color:black">
              <label for="Grafica" class="form-label">Recursos Requeridos: </label>
              <textarea name="recur_requer_proy_valid" id="recur_requer_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" required></textarea>
              <div id="contador_recur_requer_proy_valid"></div>
            </div>

          </div>


          <div class="row g-3">

            <div class="col-md-12" style="color:black">
              <label for="Grafica" class="form-label">Justificación: </label>
              <textarea name="just_eval_proy_valid" id="just_eval_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" required></textarea>
              <div id="contador_just_eval_proy_valid">300</div>
            </div>

          </div>

          <div class="row g-3">
            <div class="col-12">
              <p class="form-label fw-semibold mb-2" style="color:#194070;">Decisión <span class="text-danger">*</span></p>
              <div class="decision-card-group">

                <div class="decision-card decision-card--aprobar">
                  <input class="decision-card__input" type="radio"
                    name="decision_proy_eval" id="flexRadioDefault1"
                    value="1" required>
                  <label class="decision-card__label" for="flexRadioDefault1">
                    <span class="decision-card__icon">
                      <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <span class="decision-card__title">Aprobar</span>
                    <span class="decision-card__desc">El proyecto queda autorizado para continuar.</span>
                  </label>
                </div>

                <div class="decision-card decision-card--info">
                  <input class="decision-card__input" type="radio"
                    name="decision_proy_eval" id="flexRadioDefault2"
                    value="2">
                  <label class="decision-card__label" for="flexRadioDefault2">
                    <span class="decision-card__icon">
                      <i class="fa-solid fa-circle-exclamation"></i>
                    </span>
                    <span class="decision-card__title">Solicitar información adicional</span>
                    <span class="decision-card__desc">Reformular la propuesta.</span>
                  </label>
                </div>

                <div class="decision-card decision-card--rechazar">
                  <input class="decision-card__input" type="radio"
                    name="decision_proy_eval" id="flexRadioDefault3"
                    value="3">
                  <label class="decision-card__label" for="flexRadioDefault3">
                    <span class="decision-card__icon">
                      <i class="fa-solid fa-circle-xmark"></i>
                    </span>
                    <span class="decision-card__title">No aprobar</span>
                    <span class="decision-card__desc">La iniciativa sera cancelada.</span>
                  </label>
                </div>

              </div>
            </div>
          </div>

          <br><br><br>

          <div class="d-grid gap-2 col-6 mx-auto">

            <button type="submit" class="btn btn-primary" id="Redirect" data-bs-dismiss="modal">Guardar</button>

          </div>

          <br><br>

        </form>

      </div>

      <div class="w3-teal modal-footer">
        <br><br>
      </div>

    </div>
  </div>
</div>

<!-- ------------------Codigo del modal para gestionar los riesgos para las riesgos ------------------ -->

<div class="modal fade" id="Modal_agregar_riesgo" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_riesgo" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">

    <div class="modal-content">

      <div class="w3-container w3-teal">
        <br>
        <p class="modal-title" style="color: black;">Registrar nuevo riesgo</p>
        <br>
        <!--
          <div class="w3-center">
            <span
              class="closeAndRedirect w3-button w3-xlarge w3-hover-red w3-display-topright"
              title="Cerrar modal">
              &times;
            </span>
          </div>
              -->
        <!--
              <button type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Cerrar">
          </button>
           -->

      </div>

      <form id="form_agregar_riesgo" action="./proses_proyecto.php?act=insert_risk" method="POST">

        <div class="modal-body" style="color:black">

          <div class="mb-3">

            <label class="form-label">Nombre del riesgo <span class="text-danger">*</span></label>

            <input type="text" class="form-control" id="new_riesgo" name="new_riesgo" required>

          </div>

          <div class="row">

            <div class="col-md-6 mb-3">

              <label class="form-label">Probabilidad <span class="text-danger">*</span> </label>

              <select class="form-select" name="new_riesgo_probabilidad" id="new_riesgo_probabilidad" required>
                <option value="">Seleccione</option>
                <option value="Baja">Baja</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
              </select>

            </div>

            <div class="col-md-6 mb-3">

              <label class="form-label">Impacto <span class="text-danger">*</span> </label>

              <select class="form-select" name="new_riesgo_impacto" id="new_riesgo_impacto" required>

                <option value="">Seleccione</option>
                <option value="Baja">Baja</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
                <option value="Crítica">Crítica</option>

              </select>

            </div>

            <div class="col-md-6 mb-3">

              <label class="form-label">Nivel <span class="text-danger">*</span> </label>

              <select class="form-select" name="new_riesgo_nivel" id="new_riesgo_nivel" required>

                <option value="">Seleccione</option>
                <option value="Baja">Baja</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
                <option value="Crítica">Crítica</option>

              </select>

            </div>

          </div>

          <div class="mb-3">

            <label class="form-label">Acciones recomendadas <span class="text-danger">*</span> </label>

            <textarea class="form-control" name="new_riesgo_acciones" id="new_riesgo_acciones" rows="4" maxlength="300" placeholder="Describa las acciones preventivas." required></textarea>

          </div>

        </div>

        <div class="modal-footer">

          <button type="button" class="btn btn-secondary mb-0" data-bs-dismiss="modal"> Cancelar </button>

          <button type="submit" class="btn btn-primary mb-0" id="btn_guardar_riesgo"> <i class="material-icons text-sm">save</i> Guardar </button>

        </div>

      </form>

    </div>

  </div>
</div>

<!-- ------------------Codigo del modal menu para completar el plan de proyecto ------------------ -->

<div class="modal fade" id="modal_menu_multiple" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_menu_multiple" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">

    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">

        <div>
          <h5 class="modal-title" id="titulo_menu_multiple">
            Gestión de la planificación
          </h5>

          <p class="modal-title">
            Seleccione el componente que desea completar.
          </p>

          <small class="modal-title">
            Identificador del plan:
            <strong id="numero_plan_seleccionado"></strong>
          </small>
        </div>

        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"></button>

      </div>

      <div class="modal-body">

        <input type="hidden" id="id_project_plans_menu" name="id_project_plans_menu">
        <input type="hidden" id="id_proyecto_menu" name="id_proyecto_menu">

        <div class="row g-3">

          <div class="col-md-4 col-sm-6">

            <div class="card border h-100 mb-0">

              <div class="card-body">

                <div class="mb-3">
                  <i class="fa-solid fa-bullseye fa-xl text-primary"></i>
                </div>

                <h6>Alcance y entregables</h6>

                <p class="text-sm text-secondary"> Definición del alcance, entregables y criterios de aceptación. </p>

                <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalAlcancePlan')">
                  <i class="fa-solid fa-pen-to-square me-1"></i>
                  Completar
                </button>

              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">

            <div class="card border h-100 mb-0">

              <div class="card-body">

                <div class="mb-3">
                  <i class="fa-solid fa-list-check fa-xl text-primary"></i>
                </div>

                <h6>Actividades y cronograma</h6>

                <p class="text-sm text-secondary"> Actividades, responsables, fechas, hitos y dependencias.</p>

                <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalActividadesPlan')">
                  <i class="fa-solid fa-pen-to-square me-1"></i>
                  Completar
                </button>

              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">

            <div class="card border h-100 mb-0">

              <div class="card-body">

                <div class="mb-3">
                  <i class="fa-solid fa-money-bill-wave fa-xl text-primary"></i>
                </div>

                <h6>Recursos y presupuesto</h6>

                <p class="text-sm text-secondary"> Recursos humanos, materiales, tecnológicos y Presupuesto. </p>

                <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalRecursosPresupuestoPlan')">
                  <i class="fa-solid fa-pen-to-square me-1"></i>
                  Completar
                </button>

              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">

            <div class="card border h-100 mb-0">

              <div class="card-body">

                <div class="mb-3">
                  <i class="fa-solid fa-triangle-exclamation fa-xl text-primary"></i>
                </div>

                <h6>Riesgos y supuestos</h6>

                <p class="text-sm text-secondary">
                  Riesgos identificados, probabilidad,
                  impacto y respuestas previstas.
                </p>

                <button type="button"
                  class="btn btn-outline-primary btn-sm mb-0"
                  onclick="abrirModal_componente('modalRiesgosPlan')">
                  <i class="fa-solid fa-pen-to-square me-1"></i>
                  Completar
                </button>

              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">

            <div class="card border h-100 mb-0">

              <div class="card-body">

                <div class="mb-3">
                  <i class="fa-solid fa-chart-line fa-xl text-primary"></i>
                </div>

                <h6>Seguimiento y comunicación</h6>

                <p class="text-sm text-secondary">
                  Indicadores, frecuencia de reportes
                  y responsables.
                </p>

                <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalSeguimientoPlan')"> <i class="fa-solid fa-pen-to-square me-1"></i> Completar </button>

              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">

            <div class="card border h-100 mb-0">

              <div class="card-body">

                <div class="mb-3">
                  <i class="fa-solid fa-bell fa-xl text-primary"></i>
                </div>

                <h6>Solicitar Evaluación</h6>

                <p class="text-sm text-secondary">
                  Pasar ha revisión el
                  plan del proyecto.
                </p>
                <button type="button" onclick="confirmarValidacion_plan_proyecto()" class="btn btn-outline-primary btn-sm mb-0" title="Solicitar evaluación"> <i class="fa-solid fa-paper-plane me-1" style="color: rgba(0, 153, 255, 0.73);"></i> SOLICITAR </button>

              </div>
            </div>
          </div>

        </div>

      </div>

    </div>
  </div>
</div>

<!-- ------------------Codigos de los sub-modal menu para completar el plan de proyecto ------------------ -->

<!--  MODAL: ALCANCE Y ENTREGABLES -->

<div class="modal fade" id="modalAlcancePlan" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">

    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">

        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-bullseye text-primary me-2"></i>
            Alcance y entregables
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <div class="modal-body">

        <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_alcance_plan_proy" method="POST">

          <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

          <div class="mb-4">
            <label for="alcance_incluido" class="form-label"> Alcance incluido <span class="text-danger">*</span> </label>
            <textarea class="form-control" id="proy_plan_alcance_incluido" name="proy_plan_alcance_incluido" rows="3" required></textarea>
            <div id="contador_proy_plan_alcance_incluido">300</div>
          </div>

          <div class="mb-3">
            <label for="alcance_excluido" class="form-label"> Alcance excluido <span class="text-danger">*</span> </label>
            <textarea class="form-control" id="proy_plan_alcance_excluido" name="proy_plan_alcance_excluido" rows="3" required></textarea>
            <div id="contador_proy_plan_alcance_excluido">300</div>
          </div>

          <div class="mb-4">

            <input type="datetime-local" class="form-control" id="fecha_upt_plan_proy" name="fecha_upt_plan_proy" style="display:none" readonly>
            <script>
              var fechaActual = new Date();
              var formattedDateTime = fechaActual.getFullYear() + '-' + ('0' + (fechaActual.getMonth() + 1)).slice(-2) + '-' + ('0' + fechaActual.getDate()).slice(-2) + 'T' + ('0' + fechaActual.getHours()).slice(-2) + ':' + ('0' + fechaActual.getMinutes()).slice(-2);
              document.getElementById('fecha_upt_plan_proy').value = formattedDateTime;
            </script>

          </div>

          <div class="mb-4">
            <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar alcance </button>
          </div>

        </form>

        <br><br>

        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-12">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Entregables registrados
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_entregable" checked>
                  <label class="form-check-label" for="check_form_entregable">Registrar Entregable</label>
                </div>

              </div>

              <div class="card-body pt-2">
                <div class="table-responsive">
                  <table id="tabla_data_entregables_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Entregable</th>
                        <th class="text-center">Crit. Aceptacion</th>
                        <th class="text-center">Fecha Estimada</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Responsable</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_entregables_plan">
                      <tr>
                        <td colspan="7" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus entregables.
                        </td>
                      </tr>
                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                      </tr>
                    </tfoot>

                  </table>
                </div>
              </div>

            </div>



            <div>

            </div>



          </div>

        </div>

        <div class="row g-3" id="ver_form_entregables_container">

          <form id="formRegEntregable" action="./proses_plan_project.php?act=insert_entregable_plan_proy" method="POST">

            <input type="hidden" id="id_project_plans_entregable" name="id_project_plans" value="">

            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label">Nombre del entregable: <span class="text-danger">*</span></label>
                <input type="text" class="form-control border px-3" id="nom_entregable" name="nom_entregable" required>
              </div>

              <div class="mb-4">
                <label for="alcance_incluido" class="form-label">Descripción del entregable: <span class="text-danger">*</span> </label>
                <textarea class="form-control" id="descripcion_entre" name="descripcion_entre" rows="5" required></textarea>
              </div>

              <div class="mb-4">
                <label for="alcance_incluido" class="form-label">Criterios de aceptación: <span class="text-danger">*</span> </label>
                <textarea class="form-control" id="criterios_acept" name="criterios_acept" rows="5" required></textarea>
              </div>

              <div class="mb-4">
                <label for="responsable" class="form-label">Responsable: <span class="text-danger">*</span> </label>
                <select class="form-select" id="id_respon_select" name="id_respon_select">
                  <option value="">Seleccione un reponsable</option>
                  <?php
                  $query_data = mysqli_query($conn, "SELECT * FROM users");

                  while ($miembro = mysqli_fetch_assoc($query_data)) {
                    $id_user = $miembro['id_usuario'];
                    $nombre = ($miembro['nombre_user']);
                    $apell = ($miembro['apellido_user']);
                    $esp = ($miembro['especialidad']);
                    echo "<option value=\"$id_user\">$nombre $apell | Especialidad: $esp</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label">Fecha de Entrega: <span class="text-danger">*</span></label>
                <input type="date" class="form-control border px-3" id="fech_entregable" name="fech_entregable" required>
              </div>

              <div class="mb-4">

                <input type="datetime-local" class="form-control" id="fecha_reg_entreg" name="fecha_reg_entreg" style="display:none" readonly>
                <script>
                  var fechaActual = new Date();
                  var formattedDateTime = fechaActual.getFullYear() + '-' + ('0' + (fechaActual.getMonth() + 1)).slice(-2) + '-' + ('0' + fechaActual.getDate()).slice(-2) + 'T' + ('0' + fechaActual.getHours()).slice(-2) + ':' + ('0' + fechaActual.getMinutes()).slice(-2);
                  document.getElementById('fecha_reg_entreg').value = formattedDateTime;
                </script>

              </div>

            </div>

            <div class="mb-4">
              <button type="submit" class="btn btn-primary mb-0" id="Guardar"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Entregable </button>
            </div>

          </form>

        </div>

        <div class="modal-footer">

          <br><br><br>

        </div>

      </div>


    </div>

  </div>

</div>

<div class="modal fade" id="modalEditarEntregablePlan" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-list-check text-primary me-2"></i>
            Editar el entregable
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_deliverables_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_deliverables" name="edit_id_project_deliverables">

            <div class="col-md-6 mb-3">
              <label class="form-label">Nombre del entregable</label>
              <input type="text" class="form-control" id="edit_nombre_entregable" name="edit_nombre_entregable">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del entregable</label>
              <textarea name="edit_descripcion_entregable" id="edit_descripcion_entregable" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_entregable">300</div>
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Criterios de aceptación</label>
              <textarea name="edit_criterio_aceptacion_entregable" id="edit_criterio_aceptacion_entregable" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_criterio_aceptacion_entregable">300</div>
            </div>

            <div class="col-md-6 mb-3">
              <label for="responsable" class="form-label">Responsable: </label>
              <select class="form-select" id="edit_id_user_responsable" name="edit_id_user_responsable">
                <?php
                $query_data = mysqli_query($conn, "SELECT * FROM users");

                while ($miembro = mysqli_fetch_assoc($query_data)) {
                  $id_user = $miembro['id_usuario'];
                  $nombre = ($miembro['nombre_user']);
                  $apell = ($miembro['apellido_user']);
                  $esp = ($miembro['especialidad']);
                  echo "<option value=\"$id_user\">$nombre $apell | Especialidad: $esp</option>";
                }
                ?>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Fecha de ocurrencia</label>
              <input type="date" class="form-control" id="edit_fecha_objetivo_entregable" name="edit_fecha_objetivo_entregable">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Estado</label>
              <select name="edit_estado_entregable" id="edit_estado_entregable" class="form-select border px-3" required>
                <option value="Completado">Completado</option>
                <option value="Pendiente">Pendiente</option>
                <option value="Inconcluso">Inconcluso</option>
              </select>
            </div>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!--  MODAL: ALCANCE Y ENTREGABLES -->



<!--  MODAL: ACTVIDADES Y PERSONAL -->

<div class="modal fade" id="modalActividadesPlan" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content">
      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-list-check text-primary me-2"></i>
            Actividades y tareas
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <div class="modal-body">

        <div class="row g-3 align-items-stretch mb-3">
          <div class="col-12 col-xl-12" style="color:black">

            <div class="card">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Tareas registradas
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_actividades_tareas" checked>

                  <label class="form-check-label"
                    for="check_form_actividades_tareas">
                    Registrar nueva tarea
                  </label>
                </div>

              </div>

              <div class="card-body">
                <div class="row g-3 align-items-start">
                  
                  <div class="col-xl-7 col-lg-7 col-12">

                  <div class="card h-100 mb-0">

                    <div class="card-body pt-2">

                        <div class="table-responsive">

                                              <table id="tabla_data_actividades_tareas_plan" class="table table-hover table-striped align-middle w-100">

                                                <thead class="table-light">
                                                  <tr>
                                                    <th class="text-center">ID</th>
                                                    <th class="text-center">Actividad</th>
                                                    <th class="text-center">Descripción</th>
                                                    <th class="text-center">Fecha Inicio</th>
                                                    <th class="text-center">Fecha Fin</th>
                                                    <th class="text-center">Estado</th>
                                                    <th class="text-center">Acciones</th>
                                                  </tr>
                                                </thead>

                                                <tbody id="tbody_actividades_tareas_plan">

                                                  <tr>
                                                    <td colspan="7" class="text-center text-secondary">
                                                      Seleccione una planificación para consultar sus actividades.
                                                    </td>
                                                  </tr>

                                                </tbody>

                                              </table>

                                            </div>
                      </div>

                  </div>

                    

                  </div>

                  <div class="col-xl-5 col-lg-5 col-12">
                    <div class="card grafica-presupuesto-card mb-0">
                      <div class="card-header pb-1">
                        <h6 class="text-secondary mb-3"> Cronograma de actividades </h6>
                      </div>
                      
                      <div class="card-body d-flex align-items-center">
                        <div class="grafica-presupuesto-container gantt-container">
                        <canvas id="chart_gantt_actividades"></canvas>
                        <div id="mensaje_gantt_actividades" class="text-center text-secondary" style="display:none;"> </div>
                      </div>
                      </div>

                    </div>
                  </div>

                </div>

              </div>

            </div>

          </div>
        </div>

        <br>

        <div class="row g-3" id="ver_form_act_tar_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_actividad_tarea_plan_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-6 mb-3">
                  <label class="form-label">Nombre de la actividad <span class="text-danger">*</span> </label>
                  <input type="text" name="nombre_actividad_proy" id="nombre_actividad_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Descripción de la actividad <span class="text-danger">*</span> </label>
                  <textarea name="descripcion_actividad_proy" id="descripcion_actividad_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_descripcion_actividad_proy">300</div>
                </div>

                <!--
                <div class="col-md-4 mb-3">
                  <label for="fecha" class="form-label">Asignar responsables: <span class="text-danger">*</span> </label>
                  <select class="form-multi-select" id="respon_act_tarea" name="respon_act_tarea[]" multiple data-coreui-search="global">
                    <?php
                    $query_data = mysqli_query($conn, "SELECT * FROM users");

                    while ($miembro = mysqli_fetch_assoc($query_data)) {
                      $id = $miembro['id_usuario'];
                      $nombre = ($miembro['nombre_user']);
                      $apell = ($miembro['apellido_user']);
                      $esp = ($miembro['especialidad']);
                      echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                    }
                    ?>
                  </select>
                </div>
            -->

                <div class="col-md-4 mb-3">
                  <label class="form-label">Fecha de inicio <span class="text-danger">*</span> </label>
                  <input type="date" name="fecha_ini_actividad_proy" id="fecha_ini_actividad_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Fecha de finalización <span class="text-danger">*</span> </label>
                  <input type="date" name="fecha_fin_actividad_proy" id="fecha_fin_actividad_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Duración de la actividad <span class="text-danger">*</span> </label>
                  <input type="text" name="durac_actividad_proy" id="durac_actividad_proy" class="form-control border px-3" readonly>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Observación de la actividad <span class="text-danger">*</span> </label>
                  <textarea name="observacion_actividad_proy" id="observacion_actividad_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_observacion_actividad_proy">300</div>
                </div>

                <div class="mb-4">
                  <input type="datetime-local" class="form-control" id="fecha_creac_actividad_proy" name="fecha_creac_actividad_proy" style="display:none" readonly>
                  <script>
                    var fechaActual = new Date();
                    var formattedDateTime = fechaActual.getFullYear() + '-' + ('0' + (fechaActual.getMonth() + 1)).slice(-2) + '-' + ('0' + fechaActual.getDate()).slice(-2) + 'T' + ('0' + fechaActual.getHours()).slice(-2) + ':' + ('0' + fechaActual.getMinutes()).slice(-2);
                    document.getElementById('fecha_creac_actividad_proy').value = formattedDateTime;
                  </script>
                </div>

              </div>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar tarea </button>
              </div>

            </div>

          </form>

        </div>

        <br><br>

        <div class="row g-3 align-items-stretch mb-3">
          <div class="col-md-12" style="color:black">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Hitos Planificados
                  </h6>
                </div>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="check_form_hitos_tareas" checked>
                  <label class="form-check-label" for="check_form_hitos_tareas">Registrar nuevo hito</label>
                </div>

              </div>

              <div class="card-body pt-2">
                <div class="table-responsive">
                  <table id="tabla_data_hitos_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Hitos</th>
                        <th class="text-center">Descripción</th>
                        <th class="text-center">Fecha del hito</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_hitos_ocurr_plan">
                      <tr>
                        <td colspan="6" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus hitos.
                        </td>
                      </tr>
                    </tbody>

                  </table>
                </div>
              </div>

            </div>

          </div>
        </div>

        <br>

        <div class="row g-3" id="ver_form_nuevo_hito_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_hitos_plan_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-12 mb-3">
                  <label class="form-label">Hito <span class="text-danger">*</span> </label>
                  <input type="text" name="nombre_hito_proy" id="nombre_hito_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Descripción del hito <span class="text-danger">*</span> </label>
                  <textarea name="descripcion_hito_proy" id="descripcion_hito_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_descripcion_hito_proy">300</div>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Fecha de ocurrencia <span class="text-danger">*</span> </label>
                  <input type="date" name="fecha_ocurren_hito_proy" id="fecha_ocurren_hito_proy" class="form-control border px-3" required>
                </div>

              </div>

              <br>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar hito </button>
              </div>

            </div>

          </form>

        </div>

        <br><br>

        <div class="modal-footer">

          <br><br><br>

        </div>

      </div>


    </div>

  </div>

</div>

<!-- Modal: Editar datos de las actividades -->

<div class="modal fade" id="modalEditActividadPlan" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-list-check text-primary me-2"></i>
            Editar la Actividad
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_actividad_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_activities" name="edit_id_project_activities" value="">
            <input type="hidden" id="edit_id_project_plans" name="edit_id_project_plans" value="">
            <input type="hidden" id="edit_id_proyecto" name="edit_id_proyecto" value="">

            <br>
            <div class="col-md-12 mb-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="check_form_edit_new_resp" checked>
                <label class="form-check-label" for="check_form_edit_new_resp">Agregar Responsable</label>
              </div>
            </div>
            <br>

            <div class="col-md-6 mb-3">
              <label class="form-label">Nombre de la actividad</label>
              <input type="text" class="form-control" id="edit_nombre_actividad" name="edit_nombre_actividad">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Estados</label>
              <select name="edit_estado_actividad" id="edit_estado_actividad" class="form-select border px-3" required>
                <option value="Completada">Completada</option>
                <option value="Pendiente">Pendiente</option>
                <option value="Cancelada">Cancelada</option>
              </select>
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción de la actividad</label>
              <textarea name="edit_descripcion_actividad" id="edit_descripcion_actividad" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_actividad">300</div>
            </div>

            <div class="col-md-4 mb-3">
              <label class="form-label">Fecha de inicio</label>
              <input type="date" class="form-control" id="edit_fecha_inicio_plan_actividad" name="edit_fecha_inicio_plan_actividad">
            </div>

            <div class="col-md-4 mb-3">
              <label class="form-label">Fecha de finalización </label>
              <input type="date" class="form-control" id="edit_fecha_fin_plan_actividad" name="edit_fecha_fin_plan_actividad">
            </div>

            <div class="col-md-4 mb-3">
              <label class="form-label">Duración de la actividad</label>
              <input type="text" name="edit_durac_actividad_proy" id="edit_durac_actividad_proy" class="form-control border px-3" readonly>
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Observación de la actividad</label>
              <textarea name="edit_observaciones_actividad" id="edit_observaciones_actividad" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_observaciones_actividad">300</div>
            </div>

            <div class="col-md-6 mb-3" id="ver_input_multi_nuevos_resp">
              <label for="fecha" class="form-label">Responsables: </label>
              <select class="form-multi-select" id="edit_new_responsable_select" name="edit_new_responsable_select[]" multiple data-coreui-search="global">
                <?php
                $query_data = mysqli_query($conn, "SELECT * FROM users");

                while ($miembro = mysqli_fetch_assoc($query_data)) {
                  $id = $miembro['id_usuario'];
                  $nombre = ($miembro['nombre_user']);
                  $apell = ($miembro['apellido_user']);
                  $esp = ($miembro['especialidad']);
                  echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                }
                ?>
              </select>
            </div>

            <div class="mb-4">
              <input type="datetime-local" class="form-control" id="edit_fecha_modificacion_actividad" name="edit_fecha_modificacion_actividad" style="display:none" readonly>
              <script>
                var fechaActual = new Date();
                var formattedDateTime = fechaActual.getFullYear() + '-' + ('0' + (fechaActual.getMonth() + 1)).slice(-2) + '-' + ('0' + fechaActual.getDate()).slice(-2) + 'T' + ('0' + fechaActual.getHours()).slice(-2) + ':' + ('0' + fechaActual.getMinutes()).slice(-2);
                document.getElementById('edit_fecha_modificacion_actividad').value = formattedDateTime;
              </script>
            </div>


            <div class="col-md-12 mb-3">

              <div class="row g-3">
                <div class="col-md-12" style="color:black">

                  <label class="form-label">Eliminar responsable:</label>
                  <br>

                  <div class="table-responsive">

                    <table id="tabla_resp_elim_seleccion"
                      class="table table-hover table-striped align-middle">

                      <thead class="table-light">
                        <tr>
                          <th class="text-center">Seleccionar</th>
                          <th class="text-center">Actividad</th>
                          <th class="text-center">Estado</th>
                          <th class="text-center">Responsable</th>
                          <th class="text-center">Cédula</th>
                          <th class="text-center">Foto</th>
                          <th class="text-center">Eliminar</th>
                        </tr>
                      </thead>

                      <tbody id="tbody_resp_elim_seleccion">
                      </tbody>

                    </table>

                  </div>

                  <small class="text-secondary">
                    Seleccione los riesgos que correspondan al proyecto.
                  </small>

                </div>
              </div>

            </div>


          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!-- Modal: Editar datos de los hitos -->

<div class="modal fade" id="modalEditarHitosPlan" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-list-check text-primary me-2"></i>
            Editar el hito
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_hitos_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_plans_milestones" name="edit_id_project_plans_milestones">

            <div class="col-md-6 mb-3">
              <label class="form-label">Hito</label>
              <input type="text" class="form-control" id="edit_nombre_hitos" name="edit_nombre_hitos">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del hito </label>
              <textarea name="edit_descripcion_hitos" id="edit_descripcion_hitos" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_hitos">300</div>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Fecha de ocurrencia</label>
              <input type="date" class="form-control" id="edit_fecha_hito" name="edit_fecha_hito">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Estado</label>
              <select name="edit_estado_hito" id="edit_estado_hito" class="form-select border px-3" required>
                <option value="Completado">Completado</option>
                <option value="Pendiente">Pendiente</option>
                <option value="Inconcluso">Inconcluso</option>
              </select>
            </div>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!--  MODAL: ACTVIDADES Y PERSONAL -->


<!--  MODAL: RECURSOS Y PRESUPUESTO -->

<div class="modal fade" id="modalRecursosPresupuestoPlan" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-recursos-presupuesto-dialog">
    <div class="modal-content">
      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-money-bill-wave text-primary me-2"></i>
            Recursos y Presupuesto
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <div class="modal-body">


        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-8">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    <i class="fa-solid fa-gears text-primary me-2"></i>
                    Recursos necesarios
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_recursos_nuevos" checked>
                  <label class="form-check-label" for="check_form_recursos_nuevos"> Registrar recurso</label>
                </div>

              </div>

              <div class="card-body pt-2">

                <div class="table-responsive">

                  <table id="tabla_data_recursos_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Tipo de recurso</th>
                        <th class="text-center">Descripción</th>
                        <th class="text-center">Cantidad / Dedicación</th>
                        <th class="text-center">Periodo</th>
                        <th class="text-center">Disponibilidad</th>
                        <th class="text-center">Responsable</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_recursos_regist_plan">

                      <tr>
                        <td colspan="8" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus recursos.
                        </td>
                      </tr>

                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                      </tr>
                    </tfoot>

                  </table>

                </div>

              </div>

            </div>

          </div>

          <div class="col-12 col-xl-4">

            <div class="card grafica-presupuesto-card mb-0">

              <div class="card-header pb-1">

                <h6 class="mb-1">
                  <i class="fa-solid fa-boxes-packing text-primary me-2"></i>
                  Disponibilidad de recursos
                </h6>

                <small class="text-secondary">
                  Estado de los recursos principales.
                </small>

              </div>

              <div class="card-body d-flex align-items-center">

                <div class="grafica-presupuesto-container">

                  <canvas id="chart_disponibilidad_recursos" class="chart-canvas"></canvas>

                </div>

              </div>

            </div>

          </div>

        </div>

        <br>

        <div class="row g-3" id="ver_form_recursos_new_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_recurso_plan_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <input type="hidden" name="id_proyecto" id="id_proyecto_recursos" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-4 mb-3">
                  <label class="form-label">Tipo de Recurso <span class="text-danger">*</span> </label>
                  <input type="text" name="tipo_recurso_proy" id="tipo_recurso_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Descripción del Recurso <span class="text-danger">*</span> </label>
                  <textarea name="descripcion_recurso_proy" id="descripcion_recurso_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_descripcion_recurso_proy">300</div>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Cantidad/Dedicación <span class="text-danger">*</span> </label>
                  <input type="text" name="cant_dedic_recurso_proy" id="cant_dedic_recurso_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Periodo <span class="text-danger">*</span> </label>
                  <input type="text" name="periodo_recur_plan_proy" id="periodo_recur_plan_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Disponibilidad <span class="text-danger">*</span> </label>
                  <select name="disponib_recur_plan_proy" id="disponib_recur_plan_proy" class="form-select border px-3" required>
                    <option value="" disabled>Seleccione</option>
                    <option value="Confirmados">Confirmados</option>
                    <option value="Por Confirmar">Por Confirmar</option>
                    <option value="No disponibles">No disponibles</option>
                  </select>
                </div>

                <div class="col-md-4 mb-3">
                  <label for="fecha" class="form-label">Asignar responsable: <span class="text-danger">*</span> </label>
                  <select class="form-select" id="id_respon_recurso_tarea" name="id_respon_recurso_tarea" required>
                    <option value="" disabled>Seleccione un Responsable</option>
                    <?php
                    $query_data = mysqli_query($conn, "SELECT * FROM users");

                    while ($miembro = mysqli_fetch_assoc($query_data)) {
                      $id = $miembro['id_usuario'];
                      $nombre = ($miembro['nombre_user']);
                      $apell = ($miembro['apellido_user']);
                      $esp = ($miembro['especialidad']);
                      echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                    }
                    ?>
                  </select>
                </div>

              </div>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar recurso </button>
              </div>

            </div>

          </form>

        </div>

        <br><br>

        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-7">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    <i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>
                    Presupuesto planificado
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_nuevo_presupuesto" checked>

                  <label class="form-check-label" for="check_form_nuevo_presupuesto">Agregar categoría</label>
                </div>

              </div>

              <div class="card-body pt-2">

                <div class="table-responsive">

                  <table id="tabla_data_presupuestos_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">

                      <tr>
                        <th class="text-center">Categoría</th>
                        <th class="text-center">Descripción</th>
                        <th class="text-center">Monto (USD)</th>
                        <th class="text-center">% del total</th>
                        <th class="text-center">Acciones</th>
                      </tr>

                    </thead>

                    <tbody id="tbody_presupuestos_plan">

                      <tr>
                        <td colspan="5" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus categorías.
                        </td>
                      </tr>

                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td class="text-center">—</td>
                        <td class="text-center"></td>
                        <td class="text-center">—</td>
                        <td class="text-center">—</td>
                        <td class="text-center">—</td>
                      </tr>
                    </tfoot>

                  </table>

                </div>

              </div>

            </div>

          </div>


          <!-- GRÁFICA DE DISTRIBUCIÓN: 33,3% -->
          <div class="col-12 col-xl-5">

            <div class="card grafica-presupuesto-card mb-0">

              <div class="card-header pb-1">

                <h6 class="mb-1">
                  <i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>
                  Distribución del presupuesto
                </h6>

                <small class="text-secondary">
                  Distribución de los montos por categoría.
                </small>

              </div>

              <div class="card-body d-flex align-items-center">

                <div class="grafica-presupuesto-container">

                  <canvas id="chart_distribucion_presupuesto" class="chart-canvas"></canvas>

                </div>

              </div>

            </div>

          </div>

        </div>

        <br>

        <div class="row g-3" id="ver_form_nuevo_presupuesto_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_presupuestos_plan_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <input type="hidden" id="id_proyecto_recursos" name="id_proyecto" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-6 mb-3">
                  <label class="form-label">Categoría: <span class="text-danger">*</span> </label>
                  <input type="text" name="categoria_presup_proy" id="categoria_presup_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Monto: <span class="text-danger">*</span> </label>
                  <input type="number" name="monto_presup_proy" id="monto_presup_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Descripción del presupuesto: <span class="text-danger">*</span> </label>
                  <textarea name="descripcion_presup_proy" id="descripcion_presup_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_descripcion_presup_proy">300</div>
                </div>

              </div>

              <br>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar categoria </button>
              </div>

            </div>

          </form>

        </div>

        <br><br>

        <div class="modal-footer">

          <br><br><br>

        </div>

      </div>


    </div>

  </div>

</div>

<!-- Modal: Editar datos del recurso -->

<div class="modal fade" id="modalEditarRecursosPlan" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-money-bill-wave text-primary me-2"></i>
            Editar el recurso
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_recursos_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_resources" name="edit_id_project_resources">

            <div class="col-md-6 mb-3">
              <label class="form-label">Tipo de Recurso</label>
              <input type="text" class="form-control" id="edit_tipo_recurso" name="edit_tipo_recurso">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del Recurso </label>
              <textarea name="edit_descripcion_recurso" id="edit_descripcion_recurso" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_recurso">300</div>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Cantidad/Dedicación</label>
              <input type="text" class="form-control" id="edit_cantidad_recurso" name="edit_cantidad_recurso">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Periodo</label>
              <input type="text" class="form-control" id="edit_periodo_recurso" name="edit_periodo_recurso">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Disponibilidad</label>
              <select name="edit_disponibilidad_recurso" id="edit_disponibilidad_recurso" class="form-select border px-3" required>
                <option value="Confirmados">Confirmados</option>
                <option value="Por Confirmar">Por Confirmar</option>
                <option value="No disponibles">No disponibles</option>
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label for="fecha" class="form-label">Asignar responsable: </label>
              <select class="form-select" id="edit_id_responsable_recurso" name="edit_id_responsable_recurso" required>
                <?php
                $query_data = mysqli_query($conn, "SELECT * FROM users");

                while ($miembro = mysqli_fetch_assoc($query_data)) {
                  $id = $miembro['id_usuario'];
                  $nombre = ($miembro['nombre_user']);
                  $apell = ($miembro['apellido_user']);
                  $esp = ($miembro['especialidad']);
                  echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                }
                ?>
              </select>
            </div>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!-- Modal: Editar datos del presupuesto -->

<div class="modal fade" id="modalEditarPresupuestoPlan" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-money-bill-wave text-primary me-2"></i>
            Editar el presupuesto
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_presupuestos_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_plan_budgets" name="edit_id_project_plan_budgets">

            <div class="col-md-6 mb-3">
              <label class="form-label">Categoría</label>
              <input type="text" class="form-control" id="edit_categoria_presupuesto" name="edit_categoria_presupuesto">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Monto</label>
              <input type="text" class="form-control" id="edit_monto_presupuesto" name="edit_monto_presupuesto">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del presupuesto </label>
              <textarea name="edit_descripcion_presupuesto" id="edit_descripcion_presupuesto" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_presupuesto">300</div>
            </div>

            <input type="hidden" class="form-control" id="edit_valor_total_presupuesto" name="edit_valor_total_presupuesto" readonly>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!--  MODAL: RECURSOS Y PRESUPUESTO -->



<!--  MODAL: RIESGOS Y SUPUESTOS -->

<div class="modal fade" id="modalRiesgosPlan" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-recursos-presupuesto-dialog">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-triangle-exclamation text-primary me-2"></i>
            Riesgos y Supuestos
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <div class="modal-body">


        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-12">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Riesgos del Proyecto
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_riesgos_nuevos" checked>
                  <label class="form-check-label" for="check_form_riesgos_nuevos"> Registrar riesgo</label>
                </div>

              </div>

              <div class="card-body pt-2">

                <div class="table-responsive">

                  <table id="tabla_data_riesgos_plan"
                    class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Riesgo</th>
                        <th class="text-center">Solución</th>
                        <th class="text-center">Probabilidad</th>
                        <th class="text-center">Impacto</th>
                        <th class="text-center">Nivel</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_riesgos_regist_plan">
                      <tr>
                        <td colspan="8" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus riesgos.
                        </td>
                      </tr>
                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                    </tfoot>

                  </table>

                </div>

              </div>

            </div>

          </div>

        </div>

        <br>

        <div class="row g-3" id="ver_form_nuevos_riesgos_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_new_riesg_respon_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <input type="hidden" name="id_proyecto" id="id_proyecto_recursos" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-6 mb-3">
                  <label class="form-label">Riesgos <span class="text-danger">*</span> </label>

                  <select class="form-multi-select" id="list_riesgo_proy" name="list_riesgo_proy[]" multiple data-coreui-search="global">
                    <?php
                    $query_data = mysqli_query($conn, "SELECT * FROM risk");

                    while ($miembro = mysqli_fetch_assoc($query_data)) {
                      $id = $miembro['id_risk'];
                      $nombre = ($miembro['riesgo']);
                      $esp = ($miembro['probabilidad']);
                      echo "<option value=\"$id\">$nombre | Probabilidad: $esp</option>";
                    }
                    ?>
                  </select>

                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Asignar Responsable <span class="text-danger">*</span> </label>
                  <select class="form-select" id="respon_riesgo_proy" name="respon_riesgo_proy">
                    <?php
                    $query_data = mysqli_query($conn, "SELECT * FROM users");

                    while ($miembro = mysqli_fetch_assoc($query_data)) {
                      $id = $miembro['id_usuario'];
                      $nombre = ($miembro['nombre_user']);
                      $apell = ($miembro['apellido_user']);
                      $esp = ($miembro['especialidad']);
                      //$NombreComp = ("$nombre" . " " . "$apell");
                      echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                    }
                    ?>
                  </select>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Estado <span class="text-danger">*</span> </label>
                  <select name="estado_risg_plan_proy" id="estado_risg_plan_proy" class="form-select border px-3" required>
                    <option value="" disabled>Seleccione</option>
                    <option value="Abierto">Abierto</option>
                    <option value="Identificados">Identificados</option>
                    <option value="Cerrado">Cerrado</option>
                  </select>
                </div>

              </div>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar el riesgo </button>
              </div>

            </div>

          </form>

        </div>

        <br><br>

        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-12">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Supuestos del Proyecto
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_supuestos_nuevos" checked>
                  <label class="form-check-label" for="check_form_supuestos_nuevos"> Agregar supuestos</label>
                </div>

              </div>

              <div class="card-body pt-2">

                <div class="table-responsive">

                  <table id="tabla_data_supuestos_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Supuesto</th>
                        <th class="text-center">Descripción</th>
                        <th class="text-center">Impacto si no se cumple</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_supestos_regist_proy">

                      <tr>
                        <td colspan="9" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus supuestos.
                        </td>
                      </tr>

                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                      </tr>
                    </tfoot>

                  </table>

                </div>

              </div>

            </div>

          </div>

        </div>

        <br><br>

        <div class="row g-3" id="ver_form_nuevos_supuestos_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_new_supuestos_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <input type="hidden" name="id_proyecto" id="id_proyecto_recursos" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-4 mb-3">
                  <label class="form-label">Supuestos <span class="text-danger">*</span> </label>
                  <input type="text" name="nom_supuestos_proy" id="nom_supuestos_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Descripción del Supuestos <span class="text-danger">*</span> </label>
                  <textarea name="descripcion_supuesto_nuevo_proy" id="descripcion_supuesto_nuevo_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_descripcion_supuesto_nuevo_proy">300</div>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Impacto si NO se cumple el Supuestos <span class="text-danger">*</span> </label>
                  <textarea name="impacto_supest_proy" id="impacto_supest_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_impacto_supest_proy">300</div>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label">Estado <span class="text-danger">*</span> </label>
                  <select name="estado_supest_proy" id="estado_supest_proy" class="form-select border px-3" required>
                    <option value="" disabled>Seleccione</option>
                    <option value="Vigente">Vigente</option>
                    <option value="Identificados">Identificados</option>
                    <option value="Cerrado">Cerrado</option>
                  </select>
                </div>

              </div>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar el supuesto </button>
              </div>

            </div>

          </form>

        </div>

        <br>

        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-12">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Restricciones del Proyecto
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_resticciones_nuevos" checked>
                  <label class="form-check-label" for="check_form_resticciones_nuevos"> Agregar restricción</label>
                </div>

              </div>

              <div class="card-body pt-2">

                <div class="table-responsive">

                  <table id="tabla_data_restricciones_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Restricción</th>
                        <th class="text-center">Descripción</th>
                        <th class="text-center">Impacto</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_restricciones_regist_proy">

                      <tr>
                        <td colspan="5" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus restricciones.
                        </td>
                      </tr>

                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                      </tr>
                    </tfoot>

                  </table>

                </div>

              </div>

            </div>

          </div>

        </div>

        <br>

        <div class="row g-3" id="ver_form_nuevos_restricc_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_new_restricciones_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <input type="hidden" name="id_proyecto" id="id_proyecto_recursos" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-4 mb-3">
                  <label class="form-label">Restriccines <span class="text-danger">*</span> </label>
                  <input type="text" name="nom_restricc_proy" id="nom_restricc_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Descripción de la restricción <span class="text-danger">*</span> </label>
                  <textarea name="descripcion_restricc_nuevo_proy" id="descripcion_restricc_nuevo_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_descripcion_restricc_nuevo_proy">300</div>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Impacto de la restricción <span class="text-danger">*</span> </label>
                  <textarea name="impacto_restricc_proy" id="impacto_restricc_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_impacto_restricc_proy">300</div>
                </div>

              </div>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar la restricción </button>
              </div>

            </div>

          </form>

        </div>

      </div>

      <div class="modal-footer">

        <br><br><br>

      </div>

    </div>



  </div>


</div>

<!-- Modal: Editar datos del calendario -->

<div class="modal fade" id="modalEditarRiesgoPlan" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-triangle-exclamation text-primary me-2"></i>
            Editar el Riesgo
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_riesg_respon_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_projects_risk" name="edit_id_projects_risk">

            <div class="col-md-6 mb-3">
              <label class="form-label">Responsable</label>
              <select class="form-select" id="edit_responsable_risk" name="edit_responsable_risk">
                <?php
                $query_data = mysqli_query($conn, "SELECT * FROM users");

                while ($miembro = mysqli_fetch_assoc($query_data)) {
                  $id = $miembro['id_usuario'];
                  $nombre = ($miembro['nombre_user']);
                  $apell = ($miembro['apellido_user']);
                  $esp = ($miembro['especialidad']);
                  //$NombreComp = ("$nombre" . " " . "$apell");
                  echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                }
                ?>
              </select>

            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Estado</label>
              <select name="edit_estado_risk" id="edit_estado_risk" class="form-select border px-3" required>
                <option value="Vigente">Vigente</option>
                <option value="Identificados">Identificados</option>
                <option value="Cerrado">Cerrado</option>
              </select>
            </div>



          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!-- Modal: Editar datos del Supuesto -->

<div class="modal fade" id="modalEditarSupuestosPlanProy" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-triangle-exclamation text-primary me-2"></i>
            Editar el Supuesto
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_supuesto_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_plans_assumptions" name="edit_id_project_plans_assumptions">

            <div class="col-md-6 mb-3">
              <label class="form-label">Supuesto</label>
              <input type="text" class="form-control" id="edit_nombre_supuesto" name="edit_nombre_supuesto">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Estado</label>
              <select name="edit_estado_supuestos" id="edit_estado_supuestos" class="form-select border px-3" required>
                <option value="Vigente">Vigente</option>
                <option value="Identificados">Identificados</option>
                <option value="Cerrado">Cerrado</option>
              </select>
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del Supuesto </label>
              <textarea name="edit_descripcion_supuesto" id="edit_descripcion_supuesto" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_supuesto">300</div>
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del Impacto </label>
              <textarea name="edit_impacto_supuestos" id="edit_impacto_supuestos" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_impacto_supuestos">300</div>
            </div>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!-- Modal: Editar datos la restriccion -->

<div class="modal fade" id="modalEditarRestriccionesPlanProy" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-triangle-exclamation text-primary me-2"></i>
            Editar la restricción
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_restriction_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_plans_restriction" name="edit_id_project_plans_restriction">

            <div class="col-md-6 mb-3">
              <label class="form-label">Restricción</label>
              <input type="text" class="form-control" id="edit_nombre_restriccion" name="edit_nombre_restriccion">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción de la restricción </label>
              <textarea name="edit_descripcion_restriccion" id="edit_descripcion_restriccion" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_restriccion">300</div>
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del Impacto de la restricción </label>
              <textarea name="edit_impacto_restriccion" id="edit_impacto_restriccion" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_impacto_restriccion">300</div>
            </div>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!--  MODAL: RIESGOS Y SUPUESTOS -->



<!--  MODAL: SEGUIMIENTO Y CALENDARIO -->

<div class="modal fade" id="modalSeguimientoPlan" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-recursos-presupuesto-dialog">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-chart-line fa-xl text-primary me-2"></i>
            Seguimiento y Calendario
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <div class="modal-body">


        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-12">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Seguimiento del Proyecto
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_seguimiento_nuevos" checked>
                  <label class="form-check-label" for="check_form_seguimiento_nuevos"> Guardar seguimiento</label>
                </div>

              </div>

              <div class="card-body pt-2">

                <div class="table-responsive">

                  <table id="tabla_data_seguimiento_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Indicador</th>
                        <th class="text-center">Descripción</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-center">Meta</th>
                        <th class="text-center">Peridiocidad</th>
                        <th class="text-center">Responsable</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_seguimiento_regist_plan">

                      <tr>
                        <td colspan="9" class="text-center text-secondary">
                          Seleccione una planificación para consultar sus seguimientos.
                        </td>
                      </tr>

                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                      </tr>
                    </tfoot>

                  </table>

                </div>

              </div>

            </div>

          </div>

        </div>

        <br>

        <div class="row g-3" id="ver_form_nuevos_seguimiento_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_new_seguimiento_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <input type="hidden" name="id_proyecto" id="id_proyecto_recursos" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-6 mb-3">
                  <label class="form-label">Indicador <span class="text-danger">*</span> </label>
                  <input type="text" name="nom_indicador_proy" id="nom_indicador_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label">Descripción del Seguimiento <span class="text-danger">*</span> </label>
                  <textarea name="descripcion_seguimiento_nuevo_proy" id="descripcion_seguimiento_nuevo_proy" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
                  <div id="contador_descripcion_seguimiento_nuevo_proy">300</div>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Tipo <span class="text-danger">*</span> </label>
                  <input type="text" name="seguimiento_tipo_proy" id="seguimiento_tipo_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Meta <span class="text-danger">*</span> </label>
                  <input type="text" name="seguimiento_meta_proy" id="seguimiento_meta_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Periodicidad <span class="text-danger">*</span> </label>
                  <input type="text" name="seguimiento_periodicidad_proy" id="seguimiento_periodicidad_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Asignar Responsable <span class="text-danger">*</span> </label>
                  <select class="form-select" id="respon_seguimiento_proy" name="respon_seguimiento_proy">
                    <?php
                    $query_data = mysqli_query($conn, "SELECT * FROM users");

                    while ($miembro = mysqli_fetch_assoc($query_data)) {
                      $id = $miembro['id_usuario'];
                      $nombre = ($miembro['nombre_user']);
                      $apell = ($miembro['apellido_user']);
                      $esp = ($miembro['especialidad']);
                      $NombreComp = ("$nombre" . " " . "$apell");
                      echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                    }
                    ?>
                  </select>
                </div>

              </div>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar el Seguimiento </button>
              </div>

            </div>

          </form>

        </div>

        <br><br>

        <div class="row g-3 align-items-stretch mb-3">

          <div class="col-12 col-xl-12">

            <div class="card h-100 mb-0">

              <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                  <h6 class="mb-1">
                    Calendario del Proyecto
                  </h6>
                </div>

                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="check_form_fech_calend_nuevos" checked>
                  <label class="form-check-label" for="check_form_fech_calend_nuevos"> Agregar Fecha</label>
                </div>

              </div>

              <div class="card-body pt-2">

                <div class="table-responsive">

                  <table id="tabla_data_fech_calend_plan" class="table table-hover table-striped align-middle">

                    <thead class="table-light">
                      <tr>
                        <th class="text-center">ID</th>
                        <th class="text-center">Periodo</th>
                        <th class="text-center">Fecha de corte</th>
                        <th class="text-center">Fecha de entrega</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbody_fech_calend_regist_plan">

                      <tr>
                        <td colspan="9" class="text-center text-secondary">
                          Seleccione una planificación para consultar su calendario.
                        </td>
                      </tr>

                    </tbody>

                    <tfoot>
                      <tr class="table-primary fw-bold">
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                        <td class="text-center"></td>
                      </tr>
                    </tfoot>

                  </table>

                </div>

              </div>

            </div>

          </div>

        </div>

        <br>

        <div class="row g-3" id="ver_form_nuevas_fech_calend_container">

          <form id="formAlcancePlan" action="./proses_plan_project.php?act=insert_new_fech_calend_proy" method="POST">

            <input type="hidden" id="id_project_plans_alcance" name="id_project_plans" value="">

            <input type="hidden" name="id_proyecto" id="id_proyecto_recursos" value="">

            <div class="card-body">
              <div class="row">

                <div class="col-md-6 mb-3">
                  <label class="form-label">Periodo: <span class="text-danger">*</span> </label>
                  <input type="text" name="new_periodo_calendario_proy" id="new_periodo_calendario_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Fecha de corte: <span class="text-danger">*</span> </label>
                  <input type="date" name="fech_corte_calendario_proy" id="fech_corte_calendario_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Fecha de entrega: <span class="text-danger">*</span> </label>
                  <input type="date" name="fech_entrega_calendario_proy" id="fech_entrega_calendario_proy" class="form-control border px-3" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Estado: <span class="text-danger">*</span> </label>
                  <select name="estado_fech_corte_proy" id="estado_fech_corte_proy" class="form-select border px-3" required>
                    <option value="" disabled>Seleccione</option>
                    <option value="Programado">Programado</option>
                    <option value="Cancelado">Cancelado</option>
                    <option value="Cerrado">Cerrado</option>
                  </select>
                </div>

              </div>

              <div class="mb-4">
                <button type="submit" class="btn btn-primary mb-0" id="btnGuardarAlcance"> <i class="fa-solid fa-floppy-disk me-1"></i> Guardar la fecha </button>
              </div>

            </div>

          </form>

        </div>

        <br>

      </div>

      <div class="modal-footer">

        <br><br><br>

      </div>

    </div>



  </div>


</div>

<!-- Modal: Editar datos del calendario -->

<div class="modal fade" id="modalEditarCalendario" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-chart-line fa-xl text-primary me-2"></i>
            Editar Calendario
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_fech_calendar_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_plans_calendar" name="edit_id_project_plans_calendar">

            <div class="col-md-6 mb-3">
              <label class="form-label">Periodo</label>
              <input type="text" class="form-control" id="edit_periodo_calendar" name="edit_periodo_calendar">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Fecha de corte</label>
              <input type="date" class="form-control" id="edit_fecha_corte" name="edit_fecha_corte" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Fecha de entrega</label>
              <input type="date" class="form-control" id="edit_fecha_entrega" name="edit_fecha_entrega" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Estado</label>
              <select name="edit_estado_calender" id="edit_estado_calender" class="form-select border px-3" required>
                <option value="Programado">Programado</option>
                <option value="Cancelado">Cancelado</option>
                <option value="Cerrado">Cerrado</option>
              </select>

            </div>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!-- Modal: Editar datos del seguimiento -->

<div class="modal fade" id="modalEditarSeguimiento" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="w3-container w3-teal modal-header">
        <div>
          <h5 class="modal-title" id="titulo_modal_alcance">
            <i class="fa-solid fa-chart-line fa-xl text-primary me-2"></i>
            Editar Seguimiento
          </h5>
        </div>
        <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

      </div>

      <form id="formEditarElementoModal" action="./proses_plan_project.php?act=update_seguimiento_plan_proy" method="POST">

        <div class="modal-body">

          <div class="row g-3">

            <input type="hidden" id="edit_id_project_plans_tracing" name="edit_id_project_plans_tracing">

            <div class="col-md-6 mb-3">
              <label class="form-label">Indicador</label>
              <input type="text" class="form-control" id="edit_indicador_tracing" name="edit_indicador_tracing">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Descripción del Seguimiento </label>
              <textarea name="edit_descripcion_tracing" id="edit_descripcion_tracing" class="form-control border px-3" maxlength="300" rows="3" required></textarea>
              <div id="contador_edit_descripcion_tracing">300</div>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Tipo</label>
              <input type="text" class="form-control" id="edit_tipo_tracing" name="edit_tipo_tracing">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Meta</label>
              <input type="text" class="form-control" id="edit_meta_tracing" name="edit_meta_tracing">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Periodicidad</label>
              <input type="text" class="form-control" id="edit_periodicidad_tracing" name="edit_periodicidad_tracing">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Responsable</label>
              <select class="form-select" id="edit_nom_resp_tracing" name="edit_nom_resp_tracing">
                <?php
                $query_data = mysqli_query($conn, "SELECT * FROM users");

                while ($miembro = mysqli_fetch_assoc($query_data)) {
                  $id = $miembro['id_usuario'];
                  $nombre = ($miembro['nombre_user']);
                  $apell = ($miembro['apellido_user']);
                  $esp = ($miembro['especialidad']);
                  $NombreComp = ("$nombre" . " " . "$apell");
                  echo "<option value=\"$id\">$nombre $apell | Especialidad: $esp</option>";
                }
                ?>
              </select>
            </div>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-primary">Guardar cambios</button>

        </div>

      </form>

    </div>
  </div>
</div>

<!--  MODAL: SEGUIMIENTO Y CALENDARIO -->

</div>

</div>

</div>


<!-- ================== SCRIPTS DE MODALES ================== -->

<script>
  function cargarEntregablesPlan(idPlan) {
    const tabla = $('#tabla_data_entregables_plan');
    const tbody = document.getElementById('tbody_entregables_plan');

    if ($.fn.DataTable.isDataTable('#tabla_data_entregables_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
        <tr>
          <td colspan="7" class="text-center text-secondary">
            Cargando entregables...
          </td>
        </tr>
      `;

    $.ajax({
      url: './consultas/consul_obtener_entregables_plan.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan
      },
      dataType: 'json',
      success: function(respuesta) {
        console.log('Entregables recibidos:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="7" class="text-center text-danger">
                  ${respuesta.message}
                </td>
              </tr>
            `;
          return;
        }

        const entregables = respuesta.data || [];

        if (entregables.length === 0) {
          tbody.innerHTML = `
              <tr>
                <td colspan="7" class="text-center text-secondary">
                  No hay entregables registrados.
                </td>
              </tr>
            `;
          return;
        }

        entregables.forEach(function(entregable) {
          const fila = document.createElement('tr');

          const valores = [
            entregable.id_project_deliverables,
            entregable.nombre_entregable,
            entregable.criterio_aceptacion_entregable,
            entregable.fecha_objetivo_entregable,
            entregable.estado_entregable,
            entregable.nombre_resp_entre
          ];

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';
          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar el entregable';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_deliverables').value = entregable.id_project_deliverables;
            document.getElementById('edit_nombre_entregable').value = entregable.nombre_entregable;
            document.getElementById('edit_descripcion_entregable').value = entregable.descripcion_entregable;
            document.getElementById('edit_criterio_aceptacion_entregable').value = entregable.criterio_aceptacion_entregable;
            document.getElementById('edit_id_user_responsable').value = entregable.id_user_responsable;
            document.getElementById('edit_fecha_objetivo_entregable').value = entregable.fecha_objetivo_entregable;
            document.getElementById('edit_estado_entregable').value = entregable.estado_entregable;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarEntregablePlan')
            );
            modal.show();
          });


          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(entregable.id_project_deliverables)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar el entregable';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_deliverable_plan_proy&delate_id_project_deliverables=${encodeURIComponent(entregable.id_project_deliverables)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);
        });

        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 5,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_entregables_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },
      error: function(xhr, estado, error) {
        console.error('Error al consultar los entregables:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="7" class="text-center text-danger">
                Error al obtener los entregables.
              </td>
            </tr>
          `;
      }
    });
  }
</script>

<script>
  function cargaractividadestareasPlan(idPlan, idProyecto) {
    const tabla = $('#tabla_data_actividades_tareas_plan');
    const tbody = document.getElementById('tbody_actividades_tareas_plan');

    if ($.fn.DataTable.isDataTable('#tabla_data_actividades_tareas_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
        <tr>
          <td colspan="7" class="text-center text-secondary">
            Cargando actividades...
          </td>
        </tr>
      `;

    $.ajax({
      url: './consultas/consul_obtener_actividades_plan.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan
      },
      dataType: 'json',
      success: function(respuesta) {
        console.log('Actividades recibidas:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="7" class="text-center text-danger">
                  ${respuesta.message}
                </td>
              </tr>
            `;
          return;
        }

        const actividades = respuesta.data || [];

        cargarGraficaGanttActividades(actividades);

        if (actividades.length === 0) {
          tbody.innerHTML = `
              <tr>
                <td colspan="7" class="text-center text-secondary">
                  No hay actividades registradas.
                </td>
              </tr>
            `;
          return;
        }

        actividades.forEach(function(actividad) {
          const fila = document.createElement('tr');

          const valores = [
            actividad.id_project_activities,
            actividad.nombre_actividad,
            actividad.descripcion_actividad,
            actividad.fecha_inicio_plan_actividad,
            actividad.fecha_fin_plan_actividad,
            actividad.estado_actividad
          ];

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';
          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar el riesgo';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_plans').value = idPlan;
            document.getElementById('edit_id_proyecto').value = idProyecto;
            document.getElementById('edit_id_project_activities').value = actividad.id_project_activities;
            document.getElementById('edit_nombre_actividad').value = actividad.nombre_actividad;
            document.getElementById('edit_descripcion_actividad').value = actividad.descripcion_actividad;
            document.getElementById('edit_fecha_inicio_plan_actividad').value = actividad.fecha_inicio_plan_actividad;
            document.getElementById('edit_fecha_fin_plan_actividad').value = actividad.fecha_fin_plan_actividad;
            document.getElementById('edit_estado_actividad').value = actividad.estado_actividad;
            document.getElementById('edit_observaciones_actividad').value = actividad.observaciones_actividad;
            document.getElementById('edit_fecha_modificacion_actividad').value = actividad.fecha_modificacion_actividad;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditActividadPlan')
            );
            modal.show();
          });


          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(actividad.id_project_activities)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar el riesgo';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_activities_plan_proy&delate_id_project_activities=${encodeURIComponent(actividad.id_project_activities)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);

        });

        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 6,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_actividades_tareas_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },
      error: function(xhr, estado, error) {
        console.error('Error al consultar las actividades:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="7" class="text-center text-danger">
                Error al obtener las actividades.
              </td>
            </tr>
          `;
      }
    });
  }

  function inicializarCargaResponsables() {

    const modalElemento = document.getElementById('modalEditActividadPlan');

    if (!modalElemento) {
      console.error('No se encontró el modal de edición de actividades.');
      return;
    }

    modalElemento.addEventListener('shown.bs.modal', function() {

      const idActividad = document.getElementById(
        'edit_id_project_activities'
      ).value;

      if (idActividad) {
        cargarResponsablesActividad(idActividad);
      }

    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', inicializarCargaResponsables);
  } else {
    inicializarCargaResponsables();
  }
</script>

<script>
  function cargarhitosPlan(idPlan) {
    const tabla = $('#tabla_data_hitos_plan');
    const tbody = document.getElementById('tbody_hitos_ocurr_plan');

    if ($.fn.DataTable.isDataTable('#tabla_data_hitos_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
        <tr>
          <td colspan="6" class="text-center text-secondary">
            Cargando hitos...
          </td>
        </tr>
      `;

    $.ajax({
      url: './consultas/consul_obtener_hitos_plan.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan
      },
      dataType: 'json',
      success: function(respuesta) {
        console.log('Hitos recibidos:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="6" class="text-center text-danger">
                  ${respuesta.message}
                </td>
              </tr>
            `;
          return;
        }

        const hitos = respuesta.data || [];

        if (hitos.length === 0) {
          tbody.innerHTML = `
              <tr>
                <td colspan="6" class="text-center text-secondary">
                  No hay hitos registrados.
                </td>
              </tr>
            `;
          return;
        }

        hitos.forEach(function(hito) {
          const fila = document.createElement('tr');

          const valores = [
            hito.id_project_plans_milestones,
            hito.nombre_hitos,
            hito.descripcion_hitos,
            hito.fecha_hito,
            hito.estado_hito
          ];

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';
          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar el hito';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_plans_milestones').value = hito.id_project_plans_milestones;
            document.getElementById('edit_nombre_hitos').value = hito.nombre_hitos;
            document.getElementById('edit_descripcion_hitos').value = hito.descripcion_hitos;
            document.getElementById('edit_fecha_hito').value = hito.fecha_hito;
            document.getElementById('edit_estado_hito').value = hito.estado_hito;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarHitosPlan')
            );
            modal.show();
          });


          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(hito.id_project_plans_milestones)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar el hito';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_milestones_plan_proy&delate_id_project_plans_milestones=${encodeURIComponent(hito.id_project_plans_milestones)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);
        });

        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 5,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_hitos_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },
      error: function(xhr, estado, error) {
        console.error('Error al consultar los hitos:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center text-danger">
                Error al obtener los hitos.
              </td>
            </tr>
          `;
      }
    });
  }
</script>


<script>
  function cargarrecursosPlan(idPlan) {

    const tabla = $('#tabla_data_recursos_plan');
    const tbody = document.getElementById('tbody_recursos_regist_plan');

    if ($.fn.DataTable.isDataTable('#tabla_data_recursos_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
      <tr>
        <td colspan="8" class="text-center text-secondary">
          Cargando recursos...
        </td>
      </tr>
    `;

    $.ajax({

      url: './consultas/consul_obtener_recursos_plan.php',
      type: 'GET',

      data: {
        id_project_plans: idPlan
      },

      dataType: 'json',

      success: function(respuesta) {

        console.log('Recursos recibidos:', respuesta);

        tbody.innerHTML = '';

        if (!respuesta.success) {

          tbody.innerHTML = `
            <tr>
              <td colspan="8" class="text-center text-danger">
                ${respuesta.message}
              </td>
            </tr>
          `;

          return;
        }

        const recursos = respuesta.data || [];

        recursos.forEach(function(recurso) {

          const fila = document.createElement('tr');

          const valores = [
            recurso.id_project_resources,
            recurso.tipo_recurso,
            recurso.descripcion_recurso,
            recurso.cantidad_recurso,
            recurso.periodo_recurso,
            recurso.disponibilidad_recurso,
            recurso.nom_apell_resp
          ];

          valores.forEach(function(valor) {

            const celda = document.createElement('td');

            celda.className = 'text-center';
            celda.textContent = valor ?? '';

            fila.appendChild(celda);

          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';
          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar el riesgo';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_resources').value = recurso.id_project_resources;
            document.getElementById('edit_tipo_recurso').value = recurso.tipo_recurso;
            document.getElementById('edit_descripcion_recurso').value = recurso.descripcion_recurso;
            document.getElementById('edit_cantidad_recurso').value = recurso.cantidad_recurso;
            document.getElementById('edit_periodo_recurso').value = recurso.periodo_recurso;
            document.getElementById('edit_disponibilidad_recurso').value = recurso.disponibilidad_recurso;
            document.getElementById('edit_id_responsable_recurso').value = recurso.id_responsable_recurso;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarRecursosPlan')
            );
            modal.show();
          });


          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(recurso.id_project_resources)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar el recurso';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_project_resources_plan_proy&delate_id_project_resources=${encodeURIComponent(recurso.id_project_resources)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);

        });

        tabla.DataTable({

          autoWidth: false,

          // Cantidad de registros por página.
          pageLength: 5,

          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],

          language: {
            url: '../assets/js/DataEsp.json',
          },

          columnDefs: [{
            targets: 7,
            orderable: false,
            searchable: false
          }]

        });

        // Ajustar columnas si la tabla está dentro de un modal.
        setTimeout(function() {

          if ($.fn.DataTable.isDataTable('#tabla_data_recursos_plan')) {

            tabla.DataTable().columns.adjust();

          }

        }, 100);

      },

      error: function(xhr, estado, error) {

        console.error('Error al consultar los recursos:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
          <tr>
            <td colspan="8" class="text-center text-danger">
              Error al obtener los recursos.
            </td>
          </tr>
        `;

      }

    });

  }
</script>


<script>
  function cargarResponsablesActividad(idActividad) {

    const tablaSelector = '#tabla_resp_elim_seleccion';
    const $tabla = $(tablaSelector);

    const tbody = document.getElementById('tbody_resp_elim_seleccion');

    // Destruir DataTable anterior
    if ($.fn.DataTable.isDataTable(tablaSelector)) {
      $tabla.DataTable().clear().destroy();
    }

    tbody.innerHTML = `
        <tr>
            <td colspan="7" class="text-center text-secondary">
                Cargando responsables...
            </td>
        </tr>
    `;

    $.ajax({

      url: './consultas/consul_obtener_resp_actividad.php',
      type: 'GET',

      data: {
        id_project_activities: idActividad
      },

      dataType: 'json',

      success: function(respuesta) {

        console.log('Responsables recibidos:', respuesta);

        if (!respuesta.success) {
          tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-danger">
                            ${respuesta.message}
                        </td>
                    </tr>
                `;
          return;
        }

        const responsables = respuesta.data || [];

        // Limpiar tbody antes de inicializar DataTables
        tbody.innerHTML = '';

        $tabla.DataTable({

          data: responsables,

          autoWidth: false,

          pageLength: 5,

          lengthMenu: [
            [5, 10, 25, 50],
            [5, 10, 25, 50]
          ],

          language: {
            url: '../assets/js/DataEsp.json',
            emptyTable: 'No hay responsables registrados.'
          },

          columns: [

            // SELECCIONAR
            {
              data: 'id_users_project_activities',
              className: 'text-center',
              orderable: false,
              searchable: false,
            },

            // ACTIVIDAD
            {
              data: 'nombre_actividad',
              className: 'text-center',
              defaultContent: '—'
            },

            // ESTADO
            {
              data: 'estado_actividad',
              className: 'text-center',
              defaultContent: '—'
            },

            // RESPONSABLE
            {
              data: null,
              className: 'text-center',

              render: function(data, type, row) {

                const nombre =
                  row.nombre_user || '';

                const apellido =
                  row.apellido_user || '';

                return nombre + ' ' + apellido;
              }
            },

            // CÉDULA
            {
              data: 'cedula',
              className: 'text-center',
              defaultContent: '—'
            },

            {
              data: 'foto_personal',
              className: 'text-center',
              render: function(data, type, row) {
                let img = data ? data : '../assets/img/default.png';
                return ` <div class="d-flex justify-content-center"> <img src="${img}" alt="foto" class="avatar avatar-lg border-radius-lg shadow-sm" style="width:55px; height:55px; object-fit:cover;"> </div> `;
              },
              defaultContent: '—'
            },

            {
              data: null,
              className: 'text-center',
              orderable: false,
              searchable: false,

              render: function(data, type, row) {

                if (type !== 'display') return '';

                return ` <button type="button"
                class="btn-editar me-2 btn-marcar-eliminacion"
                title="Eliminar responsable">
                <i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>
            </button>
        `;
              }
            }

          ],

          order: [
            [3, 'asc']
          ]

        });

        $tabla.off('click.responsable', '.btn-marcar-eliminacion');
        $tabla.on('click.responsable', '.btn-marcar-eliminacion', function() {
          const responsable = $tabla.DataTable()
            .row($(this).closest('tr'))
            .data();

          if (!responsable) return;

          //const idActividad = responsable.id_project_activities; 
          const idAsignacion = responsable.id_users_project_activities;

          window.location.href = `./proses_plan_project.php?act=delate_responsable_actividad_proy&id_users_project_activities=${encodeURIComponent(idAsignacion)}`;

        });

      },

      error: function(xhr, estado, error) {

        console.error('Error al consultar responsables:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-danger">
                        Error al obtener los responsables.
                    </td>
                </tr>
            `;
      }

    });
  }
</script>

<!-- ------------------ Codigo JS del DataTables para ver el presupuesto  ------------------ -->

<script>
  function cargarpresupuestosPlan(idPlan, idProyecto) {

    const tablaSelector = '#tabla_data_presupuestos_plan';
    const $tabla = $(tablaSelector);

    if ($.fn.DataTable.isDataTable(tablaSelector)) {
      $tabla.DataTable().destroy();
    }

    const tbody = document.getElementById('tbody_presupuestos_plan');
    tbody.innerHTML = `
        <tr>
          <td colspan="5" class="text-center text-secondary py-3">
            <i class="fa-solid fa-spinner fa-spin me-2"></i>Cargando presupuestos...
          </td>
        </tr>
      `;

    $.ajax({

      url: './consultas/consul_obtener_presupuestos_plan.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan,
        id_proyecto: idProyecto
      },
      dataType: 'json',

      success: function(respuesta) {

        console.log('Presupuestos recibidos:', respuesta);

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="5" class="text-center text-danger py-3">
                  <i class="fa-solid fa-triangle-exclamation me-2"></i>
                  ${respuesta.message || 'Error al obtener los presupuestos.'}
                </td>
              </tr>
            `;
          return;
        }

        const presupuestos = respuesta.data || [];

        let totalPorcentaje = 0;
        presupuestos.forEach(function(p) {
          totalPorcentaje += obtenerPorcentaje(p.porcentaje_presupuesto);
        });

        const presupuestoTotal =
          (respuesta.presupuesto_est === null ||
            respuesta.presupuesto_est === undefined ||
            respuesta.presupuesto_est === '') ?
          null :
          Number(respuesta.presupuesto_est);

        const excedente = totalPorcentaje - 100;
        const disponible = 100 - totalPorcentaje;
        const aviso = totalPorcentaje > 100 ?
          'No permitido: excede ' + formatearPorcentaje(excedente) :
          'Disponible: ' + formatearPorcentaje(disponible);
        const claseAviso = totalPorcentaje > 100 ? 'text-danger' : 'text-success';

        const pie = document.querySelector(tablaSelector + ' tfoot tr');
        if (pie && pie.cells.length >= 5) {
          pie.cells[0].textContent = 'TOTAL DEL PRESUPUESTO';
          pie.cells[1].textContent = '';
          pie.cells[2].textContent = (presupuestoTotal === null || !Number.isFinite(presupuestoTotal)) ?
            'No definido' :
            formatearPresupuesto(presupuestoTotal) + ' $';
          pie.cells[3].textContent = formatearPorcentaje(totalPorcentaje);
          pie.cells[4].textContent = aviso;
          pie.cells[4].className = 'text-center fw-bold ' + claseAviso;
        }

        tbody.innerHTML = '';

        $tabla.DataTable({

          data: presupuestos,

          language: {
            url: '../assets/js/DataEsp.json'
          },

          pageLength: 5,
          lengthMenu: [
            [5, 10, 25, 50],
            [5, 10, 25, 50]
          ],

          retrieve: false,

          columns: [{
              data: 'categoria_presupuesto',
              className: 'text-center',
              defaultContent: '—'
            },
            {
              data: 'descripcion_presupuesto',
              className: 'text-center',
              defaultContent: '—'
            },
            {
              data: 'monto_presupuesto',
              className: 'text-center',
              defaultContent: '0',
              render: function(data, type) {
                if (type === 'sort' || type === 'type') return Number(data) || 0;
                return formatearPresupuesto(data) + ' $';
              }
            },
            {
              data: 'porcentaje_presupuesto',
              className: 'text-center',
              defaultContent: '0',
              render: function(data, type) {
                const pct = obtenerPorcentaje(data);
                if (type === 'sort' || type === 'type') return pct;
                return formatearPorcentaje(pct);
              }
            },
            {
              data: null,
              className: 'text-center',
              orderable: false,
              searchable: false,
              render: function(data, type, row) {

                if (type !== 'display') return '';

                return `
            <button type="button" class="btn-editar me-2 btn-editar-presupuesto" title="Editar presupuesto"> <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> </button>

            <button type="button" class="btn-editar btn-eliminar-presupuesto" title="Eliminar presupuesto"> <i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i> </button>
              `;
              }
            }
          ],

          order: [
            [0, 'asc']
          ],

          columnDefs: [{
            targets: '_all',
            defaultContent: ''
          }]

        });

        $tabla.off('click.presupuesto', '.btn-editar-presupuesto');

        $tabla.on('click.presupuesto', '.btn-editar-presupuesto', function() {

          const presupuesto = $tabla.DataTable()
            .row($(this).closest('tr'))
            .data();

          if (!presupuesto) return;

          document.getElementById('edit_valor_total_presupuesto').value = presupuesto.valor_total_presupuesto;
          document.getElementById('edit_id_project_plan_budgets').value = presupuesto.id_project_plan_budgets;
          document.getElementById('edit_categoria_presupuesto').value = presupuesto.categoria_presupuesto;
          document.getElementById('edit_descripcion_presupuesto').value = presupuesto.descripcion_presupuesto;
          document.getElementById('edit_monto_presupuesto').value = presupuesto.monto_presupuesto;

          const modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEditarPresupuestoPlan')
          );

          modal.show();
        });


        // BOTÓN ELIMINAR
        $tabla.off('click.presupuesto', '.btn-eliminar-presupuesto');
        $tabla.on('click.presupuesto', '.btn-eliminar-presupuesto', function() {

          const presupuesto = $tabla.DataTable()
            .row($(this).closest('tr'))
            .data();

          if (!presupuesto) return;
          console.log('Presupuesto seleccionado para eliminar:', presupuesto.id_project_plan_budgets);
          const idPresupuesto = presupuesto.id_project_plan_budgets;

          window.location.href = `./proses_plan_project.php?act=delete_presupuestos_plan_proy&delate_id_project_plan_budgets=${encodeURIComponent(idPresupuesto)}`;
        });

      },

      error: function(xhr, estado, error) {

        console.error('Error al consultar los presupuestos:');
        console.error('Estado:', estado, '| Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="5" class="text-center text-danger py-3">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                Error al obtener los presupuestos. Intente nuevamente.
              </td>
            </tr>
          `;
      }

    });

  }


  function formatearPresupuesto(valor) {

    return Number(valor || 0).toLocaleString('es-VE', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });

  }


  function obtenerPorcentaje(valor) {

    const numero = Number(
      String(valor ?? '0')
      .replace('%', '')
      .replace(',', '.')
      .trim()
    );

    return Number.isFinite(numero) ? numero : 0;

  }


  function formatearPorcentaje(valor) {

    return Number(valor).toLocaleString('es-VE', {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2
    }) + '%';

  }
</script>

<script>
  function cargarRiesgosPlan(idPlan, idProyecto) {
    const tabla = $('#tabla_data_riesgos_plan');
    const tbody = document.getElementById('tbody_riesgos_regist_plan');

    if ($.fn.DataTable.isDataTable('#tabla_data_riesgos_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
        <tr>
          <td colspan="8" class="text-center text-secondary">
            Cargando riesgos...
          </td>
        </tr>
      `;

    $.ajax({
      url: './consultas/consul_obtener_riesgos_regist_plan.php',
      type: 'GET',
      data: {
        id_proyecto: idProyecto
      },
      dataType: 'json',
      success: function(respuesta) {
        console.log('Riesgos recibidos:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="8" class="text-center text-danger">
                  ${respuesta.message}
                </td>
              </tr>
            `;
          return;
        }

        const riesgos_plan = respuesta.data || [];

        if (riesgos_plan.length === 0) {
          tbody.innerHTML = `
              <tr>
                <td colspan="8" class="text-center text-secondary">
                  No hay riesgos registrados.
                </td>
              </tr>
            `;
          return;
        }

        riesgos_plan.forEach(function(riesgos_plan) {
          const fila = document.createElement('tr');

          const valores = [
            riesgos_plan.id_projects_risk,
            riesgos_plan.riesgo,
            riesgos_plan.acciones,
            riesgos_plan.probabilidad,
            riesgos_plan.impacto,
            riesgos_plan.nivel_risk,
            riesgos_plan.estado_risk
          ];

          //console.log("Hola " + valores);

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';
          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar el riesgo';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_projects_risk').value = riesgos_plan.id_projects_risk;
            document.getElementById('edit_responsable_risk').value = riesgos_plan.responsable_risk;
            document.getElementById('edit_estado_risk').value = riesgos_plan.estado_risk;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarRiesgoPlan')
            );
            modal.show();
          });


          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(riesgos_plan.id_projects_risk)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar el riesgo';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_projects_risk_plan_proy&delate_id_projects_risk=${encodeURIComponent(riesgos_plan.id_projects_risk)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);

        });

        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 7,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_riesgos_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },
      error: function(xhr, estado, error) {
        console.error('Error al consultar los riesgos:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="8" class="text-center text-danger">
                Error al obtener los riesgos.
              </td>
            </tr>
          `;
      }
    });
  }
</script>

<!-- ------------------ Codigo JS del DataTables para ver los supuestos  ------------------ -->

<script>
  function cargarSupuestosPlan(idPlan, idProyecto) {
    const tabla = $('#tabla_data_supuestos_plan');
    const tbody = document.getElementById('tbody_supestos_regist_proy');

    if ($.fn.DataTable.isDataTable('#tabla_data_supuestos_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
        <tr>
          <td colspan="9" class="text-center text-secondary">
            Cargando supuestos...
          </td>
        </tr>
      `;

    $.ajax({
      url: './consultas/consul_obtener_supuestos_regist_plan.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan,
        id_proyecto: idProyecto
      },
      dataType: 'json',
      success: function(respuesta) {
        console.log('Riesgos recibidos:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="9" class="text-center text-danger">
                  ${respuesta.message}
                </td>
              </tr>
            `;
          return;
        }

        const plan_supuestos = respuesta.data || [];

        if (plan_supuestos.length === 0) {
          tbody.innerHTML = `
              <tr>
                <td colspan="9" class="text-center text-secondary">
                  No hay supuestos registrados.
                </td>
              </tr>
            `;
          return;
        }

        plan_supuestos.forEach(function(plan_supuestos) {
          const fila = document.createElement('tr');

          const valores = [
            plan_supuestos.id_project_plans_assumptions,
            plan_supuestos.nombre_supuesto,
            plan_supuestos.descripcion_supuesto,
            plan_supuestos.impacto_supuestos,
            plan_supuestos.estado_supuestos
          ];

          //console.log("Hola " + valores);

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';
          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar el supuesto';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_plans_assumptions').value = plan_supuestos.id_project_plans_assumptions;
            document.getElementById('edit_nombre_supuesto').value = plan_supuestos.nombre_supuesto;
            document.getElementById('edit_descripcion_supuesto').value = plan_supuestos.descripcion_supuesto;
            document.getElementById('edit_impacto_supuestos').value = plan_supuestos.impacto_supuestos;
            document.getElementById('edit_estado_supuestos').value = plan_supuestos.estado_supuestos;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarSupuestosPlanProy')
            );
            modal.show();
          });

          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(plan_supuestos.id_project_plans_assumptions)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar el supuesto';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_assumptions_plan_proy&delate_id_project_plans_assumptions=${encodeURIComponent(plan_supuestos.id_project_plans_assumptions)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);

        });

        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 5,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_supuestos_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },
      error: function(xhr, estado, error) {
        console.error('Error al consultar los supuestos:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center text-danger">
                Error al obtener los supuestos.
              </td>
            </tr>
          `;
      }
    });
  }
</script>

<!-- ------------------ Codigo JS del DataTables para ver las restricciones ------------------ -->

<script>
  function cargarRestriccionesPlan(idPlan, idProyecto) {
    const tabla = $('#tabla_data_restricciones_plan');
    const tbody = document.getElementById('tbody_restricciones_regist_proy');

    if ($.fn.DataTable.isDataTable('#tabla_data_restricciones_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
        <tr>
          <td colspan="9" class="text-center text-secondary">
            Cargando restricciones...
          </td>
        </tr>
      `;

    $.ajax({
      url: './consultas/consul_obtener_restricciones_regist_plan.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan,
        id_proyecto: idProyecto
      },
      dataType: 'json',
      success: function(respuesta) {
        console.log('Restricciones recibidos:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="9" class="text-center text-danger">
                  ${respuesta.message}
                </td>
              </tr>
            `;
          return;
        }

        const ver_restricc_plan = respuesta.data || [];

        if (ver_restricc_plan.length === 0) {
          tbody.innerHTML = `
              <tr>
                <td colspan="5" class="text-center text-secondary">
                  No hay restricciones registradas.
                </td>
              </tr>
            `;
          return;
        }

        ver_restricc_plan.forEach(function(restriccion) {

          const fila = document.createElement('tr');

          const valores = [
            restriccion.id_project_plans_restriction,
            restriccion.nombre_restriccion,
            restriccion.descripcion_restriccion,
            restriccion.impacto_restriccion
          ];

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';

          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar la restricción';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_plans_restriction').value = restriccion.id_project_plans_restriction;
            document.getElementById('edit_nombre_restriccion').value = restriccion.nombre_restriccion;
            document.getElementById('edit_descripcion_restriccion').value = restriccion.descripcion_restriccion;
            document.getElementById('edit_impacto_restriccion').value = restriccion.impacto_restriccion;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarRestriccionesPlanProy')
            );
            modal.show();
          });

          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(restriccion.id_project_plans_restriction)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar la restricción';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_restriction_plan_proy&delate_id_project_plans_restriction=${encodeURIComponent(restriccion.id_project_plans_restriction)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);

        });

        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 4,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_restricciones_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },
      error: function(xhr, estado, error) {
        console.error('Error al consultar las restricciones:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="5" class="text-center text-danger">
                Error al obtener las restricciones.
              </td>
            </tr>
          `;
      }
    });
  }
</script>

<!-- ------------------ Codigo JS del DataTables para ver los seguimiento ------------------ -->

<script>
  function cargarSeguimientoPlan(idPlan, idProyecto) {
    const tabla = $('#tabla_data_seguimiento_plan');
    const tbody = document.getElementById('tbody_seguimiento_regist_plan');

    if ($.fn.DataTable.isDataTable('#tabla_data_seguimiento_plan')) {
      tabla.DataTable().destroy();
    }

    tbody.innerHTML = `
        <tr>
          <td colspan="9" class="text-center text-secondary">
            Cargando seguimiento...
          </td>
        </tr>
      `;

    $.ajax({
      url: './consultas/consul_obtener_seguimiento_plan_proy.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan,
        id_proyecto: idProyecto
      },
      dataType: 'json',
      success: function(respuesta) {
        console.log('Seguimientos recibidos:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
              <tr>
                <td colspan="9" class="text-center text-danger">
                  ${respuesta.message}
                </td>
              </tr>
            `;
          return;
        }

        const ver_seguimiento_plan = respuesta.data || [];

        if (ver_seguimiento_plan.length === 0) {
          tbody.innerHTML = `
              <tr>
                <td colspan="9" class="text-center text-secondary">
                  No hay seguimientos registrados.
                </td>
              </tr>
            `;
          return;
        }

        ver_seguimiento_plan.forEach(function(ver_seguimiento_plan) {

          const fila = document.createElement('tr');

          const valores = [
            ver_seguimiento_plan.id_project_plans_tracing,
            ver_seguimiento_plan.indicador_tracing,
            ver_seguimiento_plan.descripcion_tracing,
            ver_seguimiento_plan.tipo_tracing,
            ver_seguimiento_plan.meta_tracing,
            ver_seguimiento_plan.periodicidad_tracing,
            ver_seguimiento_plan.nom_resp_tracing
          ];

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';


          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar Seguimiento';
          botonEditar.innerHTML = ` <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i> `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_plans_tracing').value = ver_seguimiento_plan.id_project_plans_tracing;
            document.getElementById('edit_indicador_tracing').value = ver_seguimiento_plan.indicador_tracing;
            document.getElementById('edit_descripcion_tracing').value = ver_seguimiento_plan.descripcion_tracing;
            document.getElementById('edit_tipo_tracing').value = ver_seguimiento_plan.tipo_tracing;
            document.getElementById('edit_meta_tracing').value = ver_seguimiento_plan.meta_tracing;
            document.getElementById('edit_periodicidad_tracing').value = ver_seguimiento_plan.periodicidad_tracing;
            document.getElementById('edit_nom_resp_tracing').value = ver_seguimiento_plan.responsable_tracing;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarSeguimiento')
            );
            modal.show();
          });


          const botonEliminar = document.createElement('button');
          //botonEliminar.href = `./#?id=${encodeURIComponent(ver_seguimiento_plan.id_project_plans_tracing)}`;
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar el seguimiento';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_tracing_plan_proy&delate_id_project_plans_tracing=${encodeURIComponent(ver_seguimiento_plan.id_project_plans_tracing)}`;
          });

          // Agregar botones a la celda
          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);
        });

        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 4,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_seguimiento_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },
      error: function(xhr, estado, error) {
        console.error('Error al consultar los seguimientos:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
            <tr>
              <td colspan="5" class="text-center text-danger">
                Error al obtener los seguimientos.
              </td>
            </tr>
          `;
      }
    });
  }
</script>

<!-- ------------------ Codigo JS del DataTables para ver los calendarios/fechas ------------------ -->

<script>
  function cargarFechaCalendarioPlan(idPlan, idProyecto) {

    const tabla = $('#tabla_data_fech_calend_plan');
    const tbody = document.getElementById('tbody_fech_calend_regist_plan');

    if ($.fn.DataTable.isDataTable('#tabla_data_fech_calend_plan')) {
      tabla.DataTable().clear().destroy();
    }

    tbody.innerHTML = `
      <tr>
        <td colspan="6" class="text-center text-secondary">
          Cargando Calendario de reportes...
        </td>
      </tr>
    `;

    $.ajax({
      url: './consultas/consul_obtener_fech_calend_plan_proy.php',
      type: 'GET',
      data: {
        id_project_plans: idPlan,
        id_proyecto: idProyecto
      },
      dataType: 'json',

      success: function(respuesta) {

        console.log('Calendarios recibidos:', respuesta);
        tbody.innerHTML = '';

        if (!respuesta.success) {
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center text-danger">
                ${respuesta.message}
              </td>
            </tr>
          `;
          return;
        }

        const calendarios = respuesta.data || [];

        if (calendarios.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center text-secondary">
                No hay calendarios registrados.
              </td>
            </tr>
          `;
          return;
        }

        calendarios.forEach(function(calendario) {

          const fila = document.createElement('tr');

          const valores = [
            calendario.id_project_plans_calendar,
            calendario.periodo_calendar,
            calendario.fecha_corte,
            calendario.fecha_entrega,
            calendario.estado_calender
          ];

          valores.forEach(function(valor) {
            const celda = document.createElement('td');
            celda.className = 'text-center';
            celda.textContent = valor ?? '';
            fila.appendChild(celda);
          });

          const celdaAcciones = document.createElement('td');
          celdaAcciones.className = 'text-center';

          const botonEditar = document.createElement('button');
          botonEditar.type = 'button';
          botonEditar.className = 'btn-editar me-2';
          botonEditar.title = 'Editar calendario';
          botonEditar.innerHTML = `
            <i class="fa-solid fa-pen-to-square" style="color: rgb(35, 77, 217);"></i>
          `;

          // Abrir modal y cargar datos
          botonEditar.addEventListener('click', function() {

            document.getElementById('edit_id_project_plans_calendar').value = calendario.id_project_plans_calendar;
            document.getElementById('edit_periodo_calendar').value = calendario.periodo_calendar ?? '';
            document.getElementById('edit_fecha_corte').value = calendario.fecha_corte ? calendario.fecha_corte.substring(0, 10) : '';
            document.getElementById('edit_fecha_entrega').value = calendario.fecha_entrega ? calendario.fecha_entrega.substring(0, 10) : '';
            document.getElementById('edit_estado_calender').value = calendario.estado_calender ?? '';
            const fechaInicio = document.getElementById('edit_fecha_corte');
            const fechaFin = document.getElementById('edit_fecha_entrega');
            fechaFin.min = fechaInicio.value;

            const modal = bootstrap.Modal.getOrCreateInstance(
              document.getElementById('modalEditarCalendario')
            );
            modal.show();
          });

          // BOTÓN ELIMINAR
          const botonEliminar = document.createElement('button');
          botonEliminar.type = 'button';
          botonEliminar.className = 'btn-editar me-2';
          botonEliminar.title = 'Eliminar calendario';
          botonEliminar.innerHTML = `<i class="fa-solid fa-trash" style="color: rgb(220, 53, 69);"></i>`;
          botonEliminar.addEventListener('click', function() {
            window.location.href = `./proses_plan_project.php?act=delate_calendario_plan_proy&delate_id_project_plans_calendar=${encodeURIComponent(calendario.id_project_plans_calendar)}`;
          });

          celdaAcciones.appendChild(botonEditar);
          celdaAcciones.appendChild(botonEliminar);

          fila.appendChild(celdaAcciones);
          tbody.appendChild(fila);
        });

        // INICIALIZAR DATATABLE
        tabla.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 5,
            orderable: false,
            searchable: false
          }]
        });

        setTimeout(function() {
          if ($.fn.DataTable.isDataTable('#tabla_data_fech_calend_plan')) {
            tabla.DataTable().columns.adjust();
          }
        }, 100);
      },

      error: function(xhr, estado, error) {

        console.error('Error al consultar los calendarios:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

        tbody.innerHTML = `
          <tr>
            <td colspan="6" class="text-center text-danger">
              Error al obtener los calendarios.
            </td>
          </tr>
        `;
      }
    });
  }
</script>

<!-- ------------------ Codigo JS del DataTables, tabla de selección de riesgos ------------------ -->

<script>
  (function() {
    var selectedRiesgos = new Set();

    $(document).ready(function() {
      var tablaRiesgos = $('#tabla_riesgos_seleccion');

      if (!$.fn.DataTable.isDataTable('#tabla_riesgos_seleccion')) {
        tablaRiesgos.DataTable({
          autoWidth: false,
          pageLength: 5,
          lengthMenu: [
            [5, 10, 25],
            [5, 10, 25]
          ],
          language: {
            url: '../assets/js/DataEsp.json'
          },
          columnDefs: [{
            targets: 0,
            orderable: false,
            searchable: false,
            className: 'text-center'
          }],
          drawCallback: function() {
            $('#tabla_riesgos_seleccion tbody .chk_riesgo_seleccion').each(function() {
              var val = $(this).val();
              $(this).prop('checked', selectedRiesgos.has(val));
            });
          }
        });
      }

      $('#tabla_riesgos_seleccion tbody').on('change', '.chk_riesgo_seleccion', function() {
        var val = $(this).val();
        if ($(this).is(':checked')) {
          selectedRiesgos.add(val);
        } else {
          selectedRiesgos.delete(val);
        }
      });
    });
  })();
</script>

<script>
  const modalValidElemento = document.getElementById('Modal_valid');
  const modalRiesgoElemento = document.getElementById('Modal_agregar_riesgo');

  const modalValid = bootstrap.Modal.getOrCreateInstance(modalValidElemento);
  const modalRiesgo = bootstrap.Modal.getOrCreateInstance(modalRiesgoElemento);

  function abrirModalValidacion(id) {

    console.log("ID seleccionado:", id);

    document.getElementById('edit_id_Proy_2').value = id;

    //const modalElement = document.getElementById('Modal_valid');
    //const modal = new bootstrap.Modal(modalElement);

    modalValid.show();

    $.ajax({
      url: './consultas/consul_obtener_proyecto.php',
      type: 'GET',
      data: {
        id: id
      },
      dataType: 'json',

      success: function(respuesta) {

        console.log("Respuesta del servidor:", respuesta);

        if (!respuesta.success) {
          alert(respuesta.message);
          return;
        }

        const proyecto = respuesta.data;
        $('#edit_id_Proy_2').val(proyecto.id_proyecto);
        $('#edit_nombre_proy_2').val(proyecto.nombre);
        $('#edit_id_solic_proy_2').val(proyecto.id_solicitante);
        $('#edit_descripcion_proy_2').val(proyecto.descripcion);
        $('#edit_unidad_proy_2').val(proyecto.unidad);
        $('#edit_tipo_proy_2').val(proyecto.tipo);
        $('#edit_prioridad_proy_2').val(proyecto.prioridad);
        $('#edit_sponsor_proy_2').val(proyecto.sponsor);
        $('#edit_fecha_inicio_proy_2').val(proyecto.fecha_inicio);
        $('#edit_fecha_fin_proy_2').val(proyecto.fecha_fin);
        $('#edit_presupuesto_est_proy_2').val(proyecto.presupuesto_est);
        $('#edit_problema_proy_2').val(proyecto.problema);
        $('#edit_objetivos_proy_2').val(proyecto.objetivos);
        $('#edit_beneficios_proy_2').val(proyecto.objetivos);
        $('#edit_avance_proy_2').val(proyecto.avance);
        $('#edit_est_proy_2').val(proyecto.estatus);
        $('#edit_salud_proy_2').val(proyecto.salud);
        $('#presu_est_proy_valid').val(proyecto.presupuesto_est);
        $('#tecnica_proy_valid').val(proyecto.tecnica);
        $('#operativa_proy_valid').val(proyecto.operativa);
        $('#financiera_proy_valid').val(proyecto.financiera);
        $('#organizacional_proy_valid').val(proyecto.organizacional);
        $('#areas_imp_proy_valid').val(proyecto.areas_impacto);
        $('#nivel_imp_proy_valid').val(proyecto.nivel_impacto);
        $('#observa_eval_proy_valid').val(proyecto.observaciones_eval);
        $('#dur_est_proy_valid').val(proyecto.duracion_estimada);
        $('#recur_requer_proy_valid').val(proyecto.recursos_requeridos);
        $('#just_eval_proy_valid').val(proyecto.justificacion_eval);
      },

      error: function(xhr) {

        console.error("Error AJAX:");
        console.error(xhr.responseText);

        alert('Error al obtener los datos del proyecto.');

      }
    });

  }

  function abrirModalAgregarRiesgo() {

    modalValidElemento.addEventListener('hidden.bs.modal', function() {

      modalRiesgo.show();

    }, {
      once: true
    });

    modalRiesgoElemento.addEventListener('hidden.bs.modal', function() {

      modalValid.show();

    }, {
      once: true
    });

    modalValid.hide();

  }
</script>

<!-- ------------------ Codigo JS para activar los sub-modales de la planificacion del proyecto ------------------ -->

<script>
  let idProjectPlansSeleccionado = 0;
  let idProyectoSeleccionado = 0;

  const modalMenuMultipleElemento = document.getElementById('modal_menu_multiple');

  const modalMenuMultiple = bootstrap.Modal.getOrCreateInstance(
    modalMenuMultipleElemento
  );

  const submodalesPlanMenu = {};

  const idsSubmodalesPlan = [
    'modalAlcancePlan',
    'modalActividadesPlan',
    'modalRecursosPresupuestoPlan',
    'modalRiesgosPlan',
    'modalSeguimientoPlan'
  ];


  idsSubmodalesPlan.forEach(function(idModal) {

    const elemento = document.getElementById(idModal);
    if (!elemento) {

      console.warn('Submodal pendiente de crear:', idModal);

      return;
    }

    submodalesPlanMenu[idModal] = {

      elemento: elemento,

      instancia: bootstrap.Modal.getOrCreateInstance(elemento)

    };

    elemento.addEventListener('hidden.bs.modal', function() {

      if (idProjectPlansSeleccionado > 0) {

        modalMenuMultiple.show();

      }

    });

  });

  function abrirModal_menu_multiple(idPlan, idProyecto) {

    idPlan = parseInt(idPlan, 10);
    idProyecto = parseInt(idProyecto, 10);

    if (!Number.isInteger(idPlan) || idPlan <= 0 || !Number.isInteger(idProyecto) || idProyecto <= 0) {
      console.error('Identificadores inválidos:', {
        idPlan,
        idProyecto
      });

      alert('No se pudo identificar la planificación o el proyecto.');
      return;
    }

    console.log('ID de planificación seleccionado:', idPlan);
    console.log('ID de proyecto seleccionado:', idProyecto);

    idProjectPlansSeleccionado = idPlan;
    idProyectoSeleccionado = idProyecto;
    document.getElementById('id_project_plans_menu').value = idPlan;
    document.getElementById('numero_plan_seleccionado').textContent = idPlan;
    document.getElementById('id_proyecto_menu').value = idProyecto;

    modalMenuMultiple.show();

  }

  function cargarAlcancePlan(id) {

    console.log("ID de planificación seleccionado:", id);

    const idPlan = Number(id);

    console.log('ID recibido en cargarAlcancePlan:', id);
    console.log('ID convertido:', idPlan);
    if (!Number.isInteger(idPlan) || idPlan <= 0) {
      console.error('ID de planificación inválido:', id);
      alert('No se recibió un identificador válido de planificación.');
      return;
    }

    //$('#id_project_plans_alcance').val(id);

    // Limpiar campos antes de consultar.
    //$('#proy_plan_alcance_incluido').val('');
    //$('#proy_plan_alcance_excluido').val('');

    $.ajax({

      url: './consultas/consul_obtener_alcance_plan.php',
      type: 'GET',
      data: {
        id: idPlan
      },
      dataType: 'json',

      success: function(respuesta) {

        console.log("Respuesta del servidor:", respuesta);

        if (!respuesta.success) {

          alert(respuesta.message);
          return;
        }
        const plan = respuesta.data;

        $('#id_project_plans_alcance').val(plan.id_project_plans);
        $('#proy_plan_alcance_incluido').val(plan.alcance_incluido);
        $('#proy_plan_alcance_excluido').val(plan.alcance_excluido);

      },

      error: function(xhr, estado, error) {

        console.error("Error AJAX:");
        console.error("Estado:", estado);
        console.error("Error:", error);
        console.error("Respuesta PHP:", xhr.responseText);

        alert('Error al obtener los datos del alcance.');

      }

    });

  }

  function abrirModal_componente(idModal) {

    const submodal = submodalesPlanMenu[idModal];

    if (!submodal || !submodal.elemento) {

      console.error('El submodal no existe:', idModal);
      return;
    }

    const idPlan = parseInt(
      document.getElementById('id_project_plans_menu').value,
      10
    );

    const idProyecto = parseInt(
      document.getElementById('id_proyecto_menu').value,
      10
    );

    if (
      !Number.isInteger(idPlan) || idPlan <= 0 ||
      !Number.isInteger(idProyecto) || idProyecto <= 0
    ) {

      alert('Primero debe seleccionar una planificación y un proyecto.');
      return;
    }

    console.log('ID de planificación:', idPlan);
    console.log('ID de proyecto:', idProyecto);


    submodal.elemento.dataset.idProjectPlans = idPlan;
    submodal.elemento.dataset.idProyecto = idProyecto;

    submodal.elemento.querySelectorAll(
      'input[name="id_project_plans"]'
    ).forEach(function(input) {

      input.value = idPlan;

    });

    submodal.elemento.querySelectorAll(
      'input[name="id_proyecto"]'
    ).forEach(function(input) {

      input.value = idProyecto;

    });


    modalMenuMultipleElemento.addEventListener(
      'hidden.bs.modal',
      function() {

        submodal.instancia.show();

        if (idModal === 'modalAlcancePlan') {

          cargarAlcancePlan(idPlan);
          cargarEntregablesPlan(idPlan);

        }

        if (idModal === 'modalActividadesPlan') {

          submodal.elemento.addEventListener('shown.bs.modal', function() {
            cargaractividadestareasPlan(idPlan, idProyecto);
            cargarhitosPlan(idPlan);
          }, {
            once: true
          });

        }

        if (idModal === 'modalRecursosPresupuestoPlan') {

          cargarpresupuestosPlan(idPlan, idProyecto);
          cargarrecursosPlan(idPlan);

          submodal.elemento.addEventListener('shown.bs.modal', function() {
            cargarGraficaDistribucionPresupuesto(idPlan);
            cargarGraficaViabilidadRecursos(idPlan)
          }, {
            once: true
          });

        }

        if (idModal === 'modalRiesgosPlan') {

          cargarRiesgosPlan(idPlan, idProyecto);
          cargarSupuestosPlan(idPlan, idProyecto);
          cargarRestriccionesPlan(idPlan, idProyecto);

        }

        if (idModal === 'modalSeguimientoPlan') {

          cargarSeguimientoPlan(idPlan, idProyecto);
          cargarFechaCalendarioPlan(idPlan, idProyecto);

        }

      }, {
        once: true
      }
    );

    modalMenuMultiple.hide();

  }
</script>

<script>
  var win = navigator.platform.indexOf('Win') > -1;
  if (win && document.querySelector('#sidenav-scrollbar')) {
    var options = {
      damping: '0.5'
    }
    Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
  }
</script>

<script>
  const checkboxes = document.querySelectorAll('.form-check-input');

  checkboxes.forEach(checkbox => {
    const fileInputId = checkbox.id.replace('check_', '');
    const fileInput = document.getElementById(fileInputId);

    fileInput.style.display = checkbox.checked ? 'none' : 'block';

    checkbox.addEventListener('change', () => {
      if (checkbox.checked) {
        fileInput.style.display = 'none';
      } else {
        fileInput.style.display = 'block';
      }
    });
  });
</script>

<script>
  const asignSelect = document.getElementById('Asign');
  const estadoSelect = document.getElementById('estado');

  asignSelect.addEventListener('change', () => {
    const previousEstado = estadoSelect.value;
    const selectedUser = asignSelect.options[asignSelect.selectedIndex].value;

    if (previousEstado === 'Por Asignar' || previousEstado === '' || previousEstado === 'En Espera') {
      if (selectedUser !== '') {
        estadoSelect.value = 'Asignado';
      }
    }
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_data_proyValid');
    const contenedor = document.getElementById('data_proy_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".closeAndRedirect").forEach(function(boton) {
      boton.addEventListener("click", function() {
        window.location.href = "./project_gen_tables_jef.php";
      });
    });
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_ver_riesgos');
    const contenedor = document.getElementById('ver_riesgos_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_entregable');
    const contenedor = document.getElementById('ver_form_entregables_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_actividades_tareas');
    const contenedor = document.getElementById('ver_form_act_tar_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_recursos_nuevos');
    const contenedor = document.getElementById('ver_form_recursos_new_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_nuevo_presupuesto');
    const contenedor = document.getElementById('ver_form_nuevo_presupuesto_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_hitos_tareas');
    const contenedor = document.getElementById('ver_form_nuevo_hito_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_riesgos_nuevos');
    const contenedor = document.getElementById('ver_form_nuevos_riesgos_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_supuestos_nuevos');
    const contenedor = document.getElementById('ver_form_nuevos_supuestos_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_resticciones_nuevos');
    const contenedor = document.getElementById('ver_form_nuevos_restricc_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_seguimiento_nuevos');
    const contenedor = document.getElementById('ver_form_nuevos_seguimiento_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_fech_calend_nuevos');
    const contenedor = document.getElementById('ver_form_nuevas_fech_calend_container');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.getElementById('check_form_edit_new_resp');
    const contenedor = document.getElementById('ver_input_multi_nuevos_resp');

    function toggle() {
      contenedor.style.display = checkbox.checked ? 'none' : 'block';
    }

    toggle(); // estado inicial
    checkbox.addEventListener('change', toggle);
  });
</script>

<!-- ------------------ Codigo JS para obtener la cantidad de tiempo del modal Actividades y Tareas ------------------ -->

<script>
  document.addEventListener('DOMContentLoaded', function() {

    const fechaInicio = document.getElementById('fecha_ini_actividad_proy');
    const fechaFin = document.getElementById('fecha_fin_actividad_proy');
    const duracion = document.getElementById('durac_actividad_proy');

    function convertirFecha(valor) {

      const [anio, mes, dia] = valor.split('-').map(Number);

      return new Date(Date.UTC(anio, mes - 1, dia));
    }

    function sumarMeses(fecha, cantidad) {

      const anio = fecha.getUTCFullYear();
      const mes = fecha.getUTCMonth();
      const dia = fecha.getUTCDate();

      const indiceMes = anio * 12 + mes + cantidad;

      const nuevoAnio = Math.floor(indiceMes / 12);
      const nuevoMes = indiceMes % 12;

      const ultimoDia = new Date(
        Date.UTC(nuevoAnio, nuevoMes + 1, 0)
      ).getUTCDate();

      return new Date(
        Date.UTC(nuevoAnio, nuevoMes, Math.min(dia, ultimoDia))
      );
    }

    function calcularDuracion() {

      const inicioValor = fechaInicio.value;
      const finValor = fechaFin.value;

      duracion.value = '';

      fechaFin.setCustomValidity('');

      if (!inicioValor || !finValor) {
        return;
      }

      const inicio = convertirFecha(inicioValor);
      const fin = convertirFecha(finValor);

      if (fin < inicio) {

        fechaFin.setCustomValidity(
          'La fecha de finalización no puede ser anterior a la fecha de inicio.'
        );

        return;
      }

      let mesesTotales =
        (fin.getUTCFullYear() - inicio.getUTCFullYear()) * 12 +
        (fin.getUTCMonth() - inicio.getUTCMonth());

      let fechaBase = sumarMeses(inicio, mesesTotales);

      if (fechaBase > fin) {

        mesesTotales--;

        fechaBase = sumarMeses(inicio, mesesTotales);
      }

      const dias = Math.round(
        (fin.getTime() - fechaBase.getTime()) / 86400000
      );

      const anios = Math.floor(mesesTotales / 12);
      const meses = mesesTotales % 12;
      const resultado = [];

      if (anios > 0) {
        resultado.push(anios + (anios === 1 ? ' año' : ' años'));
      }

      if (meses > 0) {
        resultado.push(meses + (meses === 1 ? ' mes' : ' meses'));
      }

      if (dias > 0 || resultado.length === 0) {
        resultado.push(dias + (dias === 1 ? ' día' : ' días'));
      }

      duracion.value = resultado.join(' y ');
    }

    fechaInicio.addEventListener('change', function() {

      fechaFin.min = fechaInicio.value;

      calcularDuracion();

    });

    fechaFin.addEventListener('change', calcularDuracion);

  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {

    const modal = document.getElementById('modalEditActividadPlan');

    const fechaInicio = document.getElementById('edit_fecha_inicio_plan_actividad');
    const fechaFin = document.getElementById('edit_fecha_fin_plan_actividad');
    const duracion = document.getElementById('edit_durac_actividad_proy');

    if (!modal || !fechaInicio || !fechaFin || !duracion) {
      console.error('No se encontraron los elementos del modal de actividades.');
      return;
    }

    function convertirFecha(valor) {
      const [anio, mes, dia] = valor.split('-').map(Number);
      return new Date(Date.UTC(anio, mes - 1, dia));
    }

    function sumarMeses(fecha, cantidad) {
      const anio = fecha.getUTCFullYear();
      const mes = fecha.getUTCMonth();
      const dia = fecha.getUTCDate();

      const indiceMes = anio * 12 + mes + cantidad;
      const nuevoAnio = Math.floor(indiceMes / 12);
      const nuevoMes = indiceMes % 12;

      const ultimoDia = new Date(
        Date.UTC(nuevoAnio, nuevoMes + 1, 0)
      ).getUTCDate();

      return new Date(
        Date.UTC(nuevoAnio, nuevoMes, Math.min(dia, ultimoDia))
      );
    }

    function calcularDuracion() {

      const inicioValor = fechaInicio.value;
      const finValor = fechaFin.value;

      duracion.value = '';
      fechaFin.setCustomValidity('');

      if (!inicioValor || !finValor) return;

      const inicio = convertirFecha(inicioValor);
      const fin = convertirFecha(finValor);

      if (fin < inicio) {
        fechaFin.setCustomValidity(
          'La fecha de finalización no puede ser anterior a la fecha de inicio.'
        );
        return;
      }

      let mesesTotales =
        (fin.getUTCFullYear() - inicio.getUTCFullYear()) * 12 +
        (fin.getUTCMonth() - inicio.getUTCMonth());

      let fechaBase = sumarMeses(inicio, mesesTotales);

      if (fechaBase > fin) {
        mesesTotales--;
        fechaBase = sumarMeses(inicio, mesesTotales);
      }

      const dias = Math.round(
        (fin.getTime() - fechaBase.getTime()) / 86400000
      );

      const anios = Math.floor(mesesTotales / 12);
      const meses = mesesTotales % 12;
      const resultado = [];

      if (anios > 0) {
        resultado.push(anios + (anios === 1 ? ' año' : ' años'));
      }

      if (meses > 0) {
        resultado.push(meses + (meses === 1 ? ' mes' : ' meses'));
      }

      if (dias > 0 || resultado.length === 0) {
        resultado.push(dias + (dias === 1 ? ' día' : ' días'));
      }

      duracion.value = resultado.join(' y ');
    }

    // Actualizar fecha mínima y recalcular
    fechaInicio.addEventListener('change', function() {
      fechaFin.min = fechaInicio.value;
      calcularDuracion();
    });

    fechaFin.addEventListener('change', calcularDuracion);

    // Ejecutar automáticamente al abrir el modal
    modal.addEventListener('shown.bs.modal', function() {
      fechaFin.min = fechaInicio.value;
      calcularDuracion();
    });

  });
</script>

<!-- ------------------ Codigo JS para evitar choques de fecha del modal Seguimiento y Comunicacion ------------------ -->


<script>
  document.addEventListener('DOMContentLoaded', function() {

    const fechaInicio = document.getElementById('fech_corte_calendario_proy');
    const fechaFin = document.getElementById('fech_entrega_calendario_proy');

    fechaInicio.addEventListener('change', function() {
      fechaFin.min = fechaInicio.value;

      if (fechaFin.value && fechaFin.value < fechaInicio.value) {
        fechaFin.value = '';
      }
    });

  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {

    const fechaInicio = document.getElementById('edit_fecha_corte');
    const fechaFin = document.getElementById('edit_fecha_entrega');

    fechaInicio.addEventListener('change', function() {

      fechaFin.min = fechaInicio.value;

      if (fechaFin.value && fechaFin.value < fechaInicio.value) {
        fechaFin.value = '';
      }

    });

  });
</script>

<script>
  function confirmarValidacion_plan_proyecto() {

    const idPlan = document.getElementById('id_project_plans_menu').value;
    const idProyecto = document.getElementById('id_proyecto_menu').value;

    if (!idPlan || Number(idPlan) <= 0) {
      Swal.fire({
        title: 'Error',
        text: 'No se pudo identificar el plan de planificación.',
        icon: 'error'
      });
      return;
    }

    Swal.fire({
      title: "¿Solicitar evaluación?",
      text: "El plan del proyecto será enviado para su revisión.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Sí, solicitar evaluación",
      cancelButtonText: "Cancelar"

    }).then((result) => {

      if (result.isConfirmed) {

        const formulario = document.createElement("form");

        formulario.method = "POST";
        formulario.action = "./proses_plan_project.php?act=solic_valid_plan_proyecto";

        const campoPlan = document.createElement("input");
        campoPlan.type = "hidden";
        campoPlan.name = "id_project_plans";
        campoPlan.value = idPlan;

        const campoProyecto = document.createElement("input");
        campoProyecto.type = "hidden";
        campoProyecto.name = "id_proyecto";
        campoProyecto.value = idProyecto;

        formulario.appendChild(campoPlan);
        formulario.appendChild(campoProyecto);

        document.body.appendChild(formulario);

        formulario.submit();
      }
    });
  }
</script>

<script>
  function limitarTextarea(idTextarea, idContador, maximoCaracteres = 300) {
    const textarea = document.getElementById(idTextarea);
    const contador = document.getElementById(idContador);

    const mensajeError = document.createElement('p');
    mensajeError.classList.add('text-danger');
    mensajeError.textContent = 'Has superado el límite de caracteres (Reiniciar el Registro).';
    mensajeError.style.display = 'none';
    textarea.parentNode.appendChild(mensajeError);

    const actualizarContador = () => {
      const restantes = maximoCaracteres - textarea.value.length;
      contador.textContent = restantes;

      if (restantes < 0) {
        mensajeError.style.display = 'block';
        textarea.disabled = true;
      } else {
        mensajeError.style.display = 'none';
        textarea.disabled = false;
      }
    };

    textarea.addEventListener('input', actualizarContador);
    actualizarContador();
  }

  limitarTextarea("just_eval_proy_valid", "contador_just_eval_proy_valid", 300);
  limitarTextarea("recur_requer_proy_valid", "contador_recur_requer_proy_valid", 300);
  limitarTextarea("observa_eval_proy_valid", "contador_observa_eval_proy_valid", 300);
  limitarTextarea("descripcion_actividad_proy", "contador_descripcion_actividad_proy", 300);
  limitarTextarea("observacion_actividad_proy", "contador_observacion_actividad_proy", 300);
  limitarTextarea("descripcion_hito_proy", "contador_descripcion_hito_proy", 300);
  limitarTextarea("descripcion_presup_proy", "contador_descripcion_presup_proy", 300);
  limitarTextarea("descripcion_recurso_proy", "contador_descripcion_recurso_proy", 300);
  limitarTextarea("edit_descripcion_proy_2", "contador_edit_descripcion_proy_2", 300);
  limitarTextarea("edit_problema_proy_2", "contador_edit_problema_proy_2", 300);
  limitarTextarea("edit_objetivos_proy_2", "contador_edit_objetivos_proy_2", 300);
  limitarTextarea("edit_beneficios_proy_2", "contador_edit_beneficios_proy_2", 300);
  limitarTextarea("impacto_supest_proy", "contador_impacto_supest_proy", 300);
  limitarTextarea("descripcion_supuesto_nuevo_proy", "contador_descripcion_supuesto_nuevo_proy", 300);
</script>

<script>
  function limitarTextarea(idTextarea, idContador, maximoCaracteres = 300) {
    const textarea = document.getElementById(idTextarea);
    const contador = document.getElementById(idContador);

    const mensajeError = document.createElement('p');
    mensajeError.classList.add('text-danger');
    mensajeError.textContent = 'Has superado el límite de caracteres (Reiniciar el Registro).';
    mensajeError.style.display = 'none';
    textarea.parentNode.appendChild(mensajeError);

    const actualizarContador = () => {
      const restantes = maximoCaracteres - textarea.value.length;
      contador.textContent = restantes;

      if (restantes < 0) {
        mensajeError.style.display = 'block';
        textarea.disabled = true;
      } else {
        mensajeError.style.display = 'none';
        textarea.disabled = false;
      }
    };

    textarea.addEventListener('input', actualizarContador);
    actualizarContador();
  }

  limitarTextarea("impacto_supest_proy", "contador_impacto_supest_proy", 300);
  limitarTextarea("descripcion_supuesto_nuevo_proy", "contador_descripcion_supuesto_nuevo_proy", 300);
  limitarTextarea("descripcion_restricc_nuevo_proy", "contador_descripcion_restricc_nuevo_proy", 300);
  limitarTextarea("impacto_restricc_proy", "contador_impacto_restricc_proy", 300);
  limitarTextarea("descripcion_seguimiento_nuevo_proy", "contador_descripcion_seguimiento_nuevo_proy", 300);
  limitarTextarea("edit_descripcion_tracing", "contador_edit_descripcion_tracing", 300);
  limitarTextarea("edit_descripcion_supuesto", "contador_edit_descripcion_supuesto", 300);
  limitarTextarea("edit_impacto_supuestos", "contador_edit_impacto_supuestos", 300);
  limitarTextarea("edit_descripcion_recurso", "contador_edit_descripcion_recurso", 300);
  limitarTextarea("edit_descripcion_actividad", "contador_edit_descripcion_actividad", 300);
  limitarTextarea("edit_descripcion_hitos", "contador_edit_descripcion_hitos", 300);
  limitarTextarea("proy_plan_alcance_incluido", "contador_proy_plan_alcance_incluido", 300);
  limitarTextarea("proy_plan_alcance_excluido", "contador_proy_plan_alcance_excluido", 300);
</script>

<script>
  let graficaViabilidadRecursos = null;

  function cargarGraficaViabilidadRecursos(idPlan) {

    $.ajax({

      url: "./consultas/consul_graf_recursos.php",

      type: "GET",

      dataType: "json",

      data: {
        id_project_plans: idPlan
      },

      success: function(respuesta) {

        console.log("Respuesta de consul_graf_recursos.php:");
        console.log(respuesta);

        if (!respuesta.success) {
          console.error(respuesta.message);
          return;
        }

        const estados = [];
        const cantidades = [];

        respuesta.data.forEach(function(item) {

          estados.push(item.estatus);
          cantidades.push(parseInt(item.Cantidad, 10) || 0);

        });

        const canvas = document.getElementById(
          "chart_disponibilidad_recursos"
        );

        if (!canvas) {
          console.error("No se encontró el canvas de recursos.");
          return;
        }

        // Destruir gráfica anterior antes de crear otra.
        if (graficaViabilidadRecursos) {
          graficaViabilidadRecursos.destroy();
        }

        const colores = [
          'rgba(22, 163, 74, 0.85)',
          'rgba(255, 193, 7, 0.85)',
          'rgba(220, 53, 69, 0.85)'
        ];

        graficaViabilidadRecursos = new Chart(
          canvas.getContext('2d'), {
            type: 'doughnut',

            data: {
              labels: estados,

              datasets: [{
                label: 'Cantidad de recursos',
                data: cantidades,
                backgroundColor: colores,
                borderColor: '#ffffff',
                borderWidth: 2,
                borderRadius: 5
              }]
            },

            options: {

              responsive: true,
              maintainAspectRatio: false,

              plugins: {

                legend: {
                  position: 'right',

                  labels: {
                    font: {
                      size: 12
                    },
                    usePointStyle: true,
                    padding: 15
                  }
                },

                tooltip: {
                  callbacks: {
                    label: function(context) {
                      return context.label + ': ' +
                        context.raw + ' recursos';
                    }
                  }
                }

              }

            }

          }
        );

        console.log('Gráfica de disponibilidad actualizada.');

      },

      error: function(xhr, estado, error) {

        console.error("Error al cargar la gráfica de recursos:");
        console.error("Estado:", estado);
        console.error("Error:", error);
        console.error("Respuesta PHP:", xhr.responseText);

      }

    });

  }
</script>

<script>
  let graficaDistribucionPresupuesto = null;

  function cargarGraficaDistribucionPresupuesto(idPlan) {

    const canvas = document.getElementById(
      'chart_distribucion_presupuesto'
    );

    if (!canvas) {
      console.error('No se encontró el canvas de distribución del presupuesto.');
      return;
    }

    const id = Number(idPlan);

    if (!Number.isInteger(id) || id <= 0) {
      console.error('Identificador de planificación inválido:', idPlan);
      return;
    }

    if (graficaDistribucionPresupuesto) {
      graficaDistribucionPresupuesto.destroy();
      graficaDistribucionPresupuesto = null;
    }

    $.ajax({

      url: './consultas/consul_graf_presupuesto.php',

      type: 'GET',

      data: {
        id_project_plans: idPlan
      },

      dataType: 'json',

      success: function(respuesta) {

        console.log('Respuesta de distribución del presupuesto:');
        console.log(respuesta);

        if (!respuesta.success) {

          console.error(respuesta.message);
          return;
        }

        const presupuestos = respuesta.data || [];

        const presupuestoTotal = Number(
          respuesta.valor_total_presupuesto
        ) || 0;

        const categorias = presupuestos.map(function(item) {
          return item.categoria_presupuesto;
        });

        const porcentajes = presupuestos.map(function(item) {
          return Number(item.porcentaje_presupuesto) || 0;
        });

        console.log('Categorías:', categorias);
        console.log('Porcentajes:', porcentajes);
        console.log('Presupuesto global:', presupuestoTotal);


        if (presupuestos.length === 0) {

          console.warn('No hay categorías de presupuesto registradas.');

          return;
        }

        const colores = [
          'rgba(37, 99, 235, 1)',
          'rgba(54, 191, 166, 1)',
          'rgba(255, 193, 7, 1)',
          'rgba(239, 68, 68, 1)',
          'rgba(96, 165, 250, 1)',
          'rgba(139, 92, 246, 1)',
          'rgba(249, 115, 22, 1)',
          'rgba(20, 184, 166, 1)'
        ];

        const coloresGrafica = categorias.map(function(categoria, index) {
          return colores[index % colores.length];
        });

        const formatoMoneda = presupuestoTotal.toLocaleString('en-US', {
          minimumFractionDigits: 0,
          maximumFractionDigits: 2
        });
        const textoCentroPresupuesto = {

          id: 'textoCentroPresupuesto',

          afterDraw: function(chart) {

            const ctx = chart.ctx;

            const centroX =
              (chart.chartArea.left + chart.chartArea.right) / 2;

            const centroY =
              (chart.chartArea.top + chart.chartArea.bottom) / 2;

            ctx.save();

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.font = 'bold 19px Arial';
            ctx.fillStyle = '#0b1648';

            ctx.fillText(
              '$ ' + formatoMoneda,
              centroX,
              centroY - 7
            );
            ctx.font = '12px Arial';
            ctx.fillStyle = '#0b1648';

            ctx.fillText(
              'USD',
              centroX,
              centroY + 15
            );

            ctx.restore();

          }

        };

        graficaDistribucionPresupuesto = new Chart(
          canvas.getContext('2d'), {
            type: 'doughnut',

            data: {

              labels: categorias,

              datasets: [{

                label: 'Distribución del presupuesto',
                data: porcentajes,
                backgroundColor: coloresGrafica,
                borderColor: '#ffffff',
                borderWidth: 2,
                borderRadius: 3,
                hoverOffset: 6

              }]

            },

            plugins: [
              textoCentroPresupuesto
            ],

            options: {

              responsive: true,

              maintainAspectRatio: false,

              cutout: '62%',

              plugins: {

                legend: {

                  position: 'right',

                  labels: {

                    usePointStyle: true,

                    pointStyle: 'circle',

                    padding: 15,

                    font: {
                      size: 12
                    }

                  }

                },

                tooltip: {

                  callbacks: {

                    label: function(context) {

                      const porcentaje = Number(context.raw);

                      return ' ' +
                        context.label + ': ' +
                        porcentaje.toLocaleString('es-VE') + '%';

                    }

                  }

                }

              }

            }

          }
        );

        console.log('Gráfica de distribución creada correctamente.');

      },

      error: function(xhr, estado, error) {

        console.error('Error al consultar la distribución del presupuesto:');
        console.error('Estado:', estado);
        console.error('Error:', error);
        console.error('Respuesta PHP:', xhr.responseText);

      }

    });

  }
</script>

<script>
  let graficaGanttActividades = null;

  function cargarGraficaGanttActividades(actividades) {

    const canvas = document.getElementById('chart_gantt_actividades');
    const mensaje = document.getElementById('mensaje_gantt_actividades');
    const contenedor = canvas.parentElement;

    if (!canvas) {
      console.error('No se encontró el canvas del Gantt.');
      return;
    }

    // Destruir gráfica anterior
    if (graficaGanttActividades) {
      graficaGanttActividades.destroy();
      graficaGanttActividades = null;
    }

    // Validar registros
    if (!actividades || actividades.length === 0) {

      canvas.style.display = 'none';
      mensaje.style.display = 'block';
      mensaje.textContent = 'No hay actividades registradas.';

      return;
    }

    function convertirFecha(valor) {

      if (!valor) return null;

      const coincidencia = String(valor)
        .substring(0, 10)
        .match(/^(\d{4})-(\d{2})-(\d{2})$/);

      if (!coincidencia) return null;

      return Date.UTC(
        Number(coincidencia[1]),
        Number(coincidencia[2]) - 1,
        Number(coincidencia[3])
      );
    }


    function formatearFecha(fecha) {

      return new Date(fecha).toLocaleDateString('es-VE', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        timeZone: 'UTC'
      });

    }

    const unDia = 86400000;

    const actividadesValidas = actividades.map(function(actividad) {

      return {
        nombre: actividad.nombre_actividad,
        inicio: convertirFecha(actividad.fecha_inicio_plan_actividad),
        fin: convertirFecha(actividad.fecha_fin_plan_actividad)
      };

    }).filter(function(actividad) {

      return actividad.inicio !== null &&
        actividad.fin !== null &&
        actividad.fin >= actividad.inicio;

    });


    if (actividadesValidas.length === 0) {

      canvas.style.display = 'none';
      mensaje.style.display = 'block';

      mensaje.textContent =
        'No existen actividades con fechas válidas para generar el Gantt.';

      return;
    }

    canvas.style.display = 'block';
    mensaje.style.display = 'none';


    // ==================================================
    // CALCULAR RANGO DE FECHAS
    // ==================================================

    const fechaMinima = Math.min(
      ...actividadesValidas.map(a => a.inicio)
    );

    const fechaMaxima = Math.max(
      ...actividadesValidas.map(a => a.fin)
    );

    // Primer día del mes inicial
    const inicioRango = Date.UTC(
      new Date(fechaMinima).getUTCFullYear(),
      new Date(fechaMinima).getUTCMonth(),
      1
    );

    // Primer día del mes posterior al último
    const finRango = Date.UTC(
      new Date(fechaMaxima).getUTCFullYear(),
      new Date(fechaMaxima).getUTCMonth() + 1,
      1
    );

    const diasTotales = (finRango - inicioRango) / unDia;


    // ==================================================
    // GENERAR MESES DEL EJE HORIZONTAL
    // ==================================================

    const meses = [];

    let fechaMes = inicioRango;

    while (fechaMes < finRango) {

      const fecha = new Date(fechaMes);

      meses.push({
        offset: (fechaMes - inicioRango) / unDia,
        nombre: fecha.toLocaleDateString('es-VE', {
          month: 'short',
          year: 'numeric',
          timeZone: 'UTC'
        })
      });

      fechaMes = Date.UTC(
        fecha.getUTCFullYear(),
        fecha.getUTCMonth() + 1,
        1
      );

    }

    const etiquetas = actividadesValidas.map(function(a, indice) {
      return 'A' + String(indice + 1).padStart(2, '0') + ' - ' + a.nombre;
    });

    const datosGantt = actividadesValidas.map(function(a) {

      const inicio = (a.inicio - inicioRango) / unDia;

      // Se suma un día para incluir la fecha final
      const fin = (a.fin - inicioRango) / unDia + 1;

      return [
        inicio,
        Math.max(fin, inicio + 1)
      ];

    });

    contenedor.style.height = Math.max(
      280,
      actividadesValidas.length * 42 + 100
    ) + 'px';

    const pluginMeses = {

      id: 'ganttMeses',

      afterBuildTicks: function(chart, args) {

        if (args.scale.id !== 'x') return;

        args.scale.ticks = meses.map(function(mes) {

          return {
            value: mes.offset
          };

        });

      }

    };

    graficaGanttActividades = new Chart(

      canvas.getContext('2d'),

      {

        type: 'bar',

        data: {

          labels: etiquetas,

          datasets: [{

            label: 'Duración de la actividad',

            data: datosGantt,

            backgroundColor: 'rgba(54, 145, 235, 0.85)',

            borderColor: 'rgba(35, 115, 210, 1)',

            borderWidth: 1,

            borderRadius: 4,

            barThickness: 18,

            maxBarThickness: 22

          }]

        },

        plugins: [pluginMeses],

        options: {

          indexAxis: 'y',

          responsive: true,

          maintainAspectRatio: false,

          interaction: {
            intersect: false,
            mode: 'nearest'
          },

          plugins: {

            legend: {
              display: false
            },

            tooltip: {

              callbacks: {

                label: function(context) {

                  const actividad =
                    actividadesValidas[context.dataIndex];

                  const duracion =
                    Math.round(
                      (actividad.fin - actividad.inicio) / unDia
                    ) + 1;

                  return [
                    'Inicio: ' + formatearFecha(actividad.inicio),
                    'Finalización: ' + formatearFecha(actividad.fin),
                    'Duración: ' + duracion + ' días'
                  ];

                }

              }

            }

          },

          scales: {

            x: {

              type: 'linear',

              min: 0,

              max: diasTotales,

              grid: {
                color: '#e5eaf0'
              },

              ticks: {

                autoSkip: false,

                callback: function(valor) {

                  const fecha = new Date(
                    inicioRango + Number(valor) * unDia
                  );

                  return fecha.toLocaleDateString('es-VE', {
                    month: 'short',
                    year: 'numeric',
                    timeZone: 'UTC'
                  });

                },

                font: {
                  size: 11
                }

              }

            },

            y: {

              grid: {
                color: '#e5eaf0'
              },

              ticks: {

                autoSkip: false,

                font: {
                  size: 11
                }

              }

            }

          }

        }

      }

    );

    console.log('Diagrama Gantt generado correctamente.');

  }
</script>