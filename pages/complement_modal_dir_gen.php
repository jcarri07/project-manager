    <!-- ------------------Codigo del modal para seleccionar un evaluador de proyecto ------------------ -->

    <div class="modal w3-container" id="Modal_Select_Eval" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <div class="modal-content w3-animate-opacity">

          <div class="w3-container w3-teal modal-header">

            <div>
              <p class="modal-title" style="color: black;">Nuevo Proyecto Pendiente de Evaluación</p>
            </div>
            <button type="button" class="btn-close w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

          </div>


          <div class="w3-container modal-body" id="modalBody">

            <form class="row g-3" action="./proses_proyecto.php?act=update_asig_eval" id="form-upload" enctype="multipart/form-data" method="POST">

              <input type="hidden" style="display:none" class="form-control" id="edit_id_Proy_2" name="edit_id_Proy_2" readonly>

              <div class="row g-3">

                <div class="col-md-4" style="color:black">
                  <label for="Comando" class="form-label">Nombre del Proyecto: </label>
                  <input type="text" class="form-control" id="edit_nombre_proy_2" name="edit_nombre_proy_2" disabled>
                </div>

                <div class="col-md-4" style="color:black">
                  <label for="Cond" class="form-label">Solicitante: </label>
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
                  <label for="Cond" class="form-label">Unidad: </label>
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
                  <label for="Comando" class="form-label">Tipo: </label>
                  <input type="text" class="form-control" id="edit_tipo_proy_2" name="edit_tipo_proy_2" disabled>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Comando" class="form-label">Prioridad: </label>
                  <input type="text" class="form-control" id="edit_prioridad_proy_2" name="edit_prioridad_proy_2" disabled>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Comando" class="form-label">Sponsor: </label>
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
                    <span class="input-group-text">%</span>
                  </div>
                </div>

              </div>

              <div class="row g-3">

                <div class="col-md-3" style="color:black">
                  <label for="Grafica" class="form-label">Problematica: </label>
                  <textarea name="edit_problema_proy_2" id="edit_problema_proy_2" cols="40" maxlength="300" rows="4" class="form-control" disabled></textarea>
                  <div id="contador_edit_problema_proy_2"></div>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Grafica" class="form-label">Objetivos del Proyecto: </label>
                  <textarea name="edit_objetivos_proy_2" id="edit_objetivos_proy_2" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                  <div id="contador_edit_objetivos_proy_2"></div>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Grafica" class="form-label">Beneficios del Proyecto: </label>
                  <textarea name="edit_beneficios_proy_2" id="edit_beneficios_proy_2" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                  <div id="contador_edit_beneficios_proy_2"></div>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Grafica" class="form-label">Descripción del Proyecto: </label>
                  <textarea name="edit_descripcion_proy_2" id="edit_descripcion_proy_2" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                  <div id="contador_edit_descripcion_proy_2"></div>
                </div>

              </div>


              <br>

              <div class="row g-3">

                <div class="col-md-6" style="color:black">
                  <label class="form-label">Asignar Evaluador:</label>
                  <select class="form-select" id="select_id_eval_proy" name="select_id_eval_proy" required>
                    <option value="">Seleccione un evaluador</option>
                  </select>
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

    <!-- ------------------Codigo del modal para aprobar el proyecto ------------------ -->

    <div class="modal w3-container" id="Modal_Decision_Proy" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <div class="modal-content w3-animate-opacity">

          <div class="w3-container w3-teal modal-header">
            <div>
              <p class="modal-title" style="color: black;">Evaluación</p>
            </div>
            <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

          </div>

          <div class="w3-container modal-body" id="modalBody">

            <form class="row g-3" action="./proses_proyecto.php?act=insert_decision_proy" id="form-upload" enctype="multipart/form-data" method="POST">

              <input type="hidden" style="display:none" class="form-control" id="edit_id_Proy_3" name="edit_id_Proy_3" readonly>

              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="check_data_propuesta" checked>
                <label class="form-check-label" for="check_data_propuesta">Información de la Propusta</label>
              </div>

              <div id="data_proy_conten_pro">

                <div class="row g-3">

                  <div class="col-md-4" style="color:black">
                    <label for="Comando" class="form-label">Nombre del Proyecto: </label>
                    <input type="text" class="form-control" id="edit_nombre_proy_3" name="edit_nombre_proy_3" disabled>
                  </div>

                  <div class="col-md-4" style="color:black">
                    <label for="Cond" class="form-label">Solicitante: </label>
                    <select class="form-select" id="edit_id_solic_proy_3" name="edit_id_solic_proy_3" disabled>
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
                    <label for="Cond" class="form-label">Unidad: </label>
                    <select class="form-select" id="edit_unidad_proy_3" name="edit_unidad_proy_3" disabled>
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
                    <label for="Comando" class="form-label">Tipo: </label>
                    <input type="text" class="form-control" id="edit_tipo_proy_3" name="edit_tipo_proy_3" disabled>
                  </div>

                  <div class="col-md-3" style="color:black">
                    <label for="Comando" class="form-label">Prioridad: </label>
                    <input type="text" class="form-control" id="edit_prioridad_proy_3" name="edit_prioridad_proy_3" disabled>
                  </div>

                  <div class="col-md-3" style="color:black">
                    <label for="Comando" class="form-label">Sponsor: </label>
                    <input type="text" class="form-control" id="edit_sponsor_proy_3" name="edit_sponsor_proy_3" disabled>
                  </div>

                </div>

                <br>

                <div class="row g-3">

                  <div class="col-md-3" style="color:black">
                    <label class="form-label">Inicio estimado</label>
                    <input type="date" name="edit_fecha_inicio_proy_3" id="edit_fecha_inicio_proy_3" class="form-control border px-3" disabled>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Final estimado</label>
                    <input type="date" name="edit_fecha_fin_proy_3" id="edit_fecha_fin_proy_3" class="form-control border px-3" disabled>
                  </div>

                  <div class="col-md-3" style="color:black">
                    <label for="Comando" class="form-label">Presupesto: </label>
                    <div class="input-group col-md-">
                      <input type="number" class="form-control" id="edit_presupuesto_est_proy_3" name="edit_presupuesto_est_proy_3" disabled>
                      <span class="input-group-text">$</span>
                    </div>
                  </div>

                  <div class="col-md-3" style="color:black">
                    <label for="Comando" class="form-label">Avance: </label>
                    <div class="input-group col-md-">
                      <input type="number" class="form-control" id="edit_avance_proy_3" name="edit_avance_proy_3" disabled>
                      <span class="input-group-text">%</span>
                    </div>
                  </div>

                </div>

                <div class="row g-3">

                  <div class="col-md-6" style="color:black">
                    <label for="Grafica" class="form-label">Problematica: </label>
                    <textarea name="edit_problema_proy_3" id="edit_problema_proy_3" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                    <div id="contador_edit_problema_proy_3"></div>
                  </div>

                  <div class="col-md-6" style="color:black">
                    <label for="Grafica" class="form-label">Objetivos del Proyecto: </label>
                    <textarea name="edit_objetivos_proy_3" id="edit_objetivos_proy_3" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                    <div id="contador_edit_objetivos_proy_3"></div>
                  </div>

                  <div class="col-md-6" style="color:black">
                    <label for="Grafica" class="form-label">Beneficios del Proyecto: </label>
                    <textarea name="edit_beneficios_proy_2" id="edit_beneficios_proy_3" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                    <div id="contador_edit_beneficios_proy_3"></div>
                  </div>

                  <div class="col-md-6" style="color:black">
                    <label for="Grafica" class="form-label">Descripción del Proyecto: </label>
                    <textarea name="edit_descripcion_proy_3" id="edit_descripcion_proy_3" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                    <div id="contador_edit_descripcion_proy_3"></div>
                  </div>

                </div>

              </div>

              <br>

              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="check_data_eval" checked>
                <label class="form-check-label" for="check_data_eval">Información de la Evaluacion</label>
              </div>

              <div id="data_proy_conten_eval">

                <div class="row g-3">

                  <div class="col-md-4" style="color:black">
                    <label for="Comando" class="form-label">Técnica: </label>
                    <div class="input-group col-md-4">
                      <input type="text" class="form-control" id="ver_tecnica_proy_valid" name="ver_tecnica_proy_valid" disabled>
                    </div>
                  </div>

                  <div class="col-md-4" style="color:black">
                    <label for="Grafica" class="form-label">Operativa: </label>
                    <div class="input-group col-md-4">
                      <input type="text" class="form-control" id="ver_operativa_proy_valid" name="ver_operativa_proy_valid" disabled>
                    </div>
                  </div>

                  <div class="col-md-4" style="color:black">
                    <label for="Grafica" class="form-label">Financiera: </label>
                    <div class="input-group col-md-4">
                      <input type="text" class="form-control" id="ver_financiera_proy_valid" name="ver_financiera_proy_valid" disabled>
                    </div>
                  </div>

                </div>

                <div class="row g-3">

                  <div class="col-md-3" style="color:black">
                    <label for="Grafica" class="form-label">Organizacional: </label>
                    <div class="input-group col-md-4">
                      <input type="text" class="form-control" id="ver_organizacional_proy_valid" name="ver_organizacional_proy_valid" disabled>
                    </div>
                  </div>

                  <div class="col-md-3" style="color:black">
                    <label for="Grafica" class="form-label">Areas de impacto: </label>
                    <div class="input-group col-md-4">
                      <input type="text" class="form-control" id="ver_areas_imp_proy_valid" name="ver_areas_imp_proy_valid" disabled>
                    </div>
                  </div>

                  <div class="col-md-3" style="color:black">
                    <label for="Grafica" class="form-label">Nivel de impacto: </label>
                    <div class="input-group col-md-4">
                      <input type="text" class="form-control" id="ver_nivel_imp_proy_valid" name="ver_nivel_imp_proy_valid" disabled>
                    </div>
                  </div>

                  <div class="col-md-3" style="color:black">
                    <label for="Grafica" class="form-label">Duracion estimada: </label>
                    <div class="input-group col-md-4">
                      <input type="text" class="form-control" id="ver_dur_est_proy_valid" name="ver_dur_est_proy_valid" disabled>
                    </div>
                  </div>

                </div>

                <div class="row g-3">

                  <div class="col-md-4" style="color:black">
                    <label for="Grafica" class="form-label">Observacion: </label>
                    <textarea name="ver_observa_eval_proy_valid" id="ver_observa_eval_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                  </div>

                  <div class="col-md-4" style="color:black">
                    <label for="Grafica" class="form-label">Recursos Requeridos: </label>
                    <textarea name="ver_recur_requer_proy_valid" id="ver_recur_requer_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                  </div>

                  <div class="col-md-4" style="color:black">
                    <label for="Grafica" class="form-label">Justificación del Evaluador: </label>
                    <textarea name="ver_just_eval_proy_valid" id="ver_just_eval_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" disabled></textarea>
                  </div>

                </div>

                <div class="row g-3">
                  <div class="col-md-12" style="color:black">

                    <label class="form-label">Posibles riesgos:</label>
                    <br>

                    <div class="table-responsive">
                      <table class="table table-hover table-striped align-middle">

                        <thead class="table-light">
                          <tr>
                            <th class="text-center">Riesgo</th>
                            <th class="text-center">Probabilidad</th>
                            <th class="text-center">Impacto</th>
                            <th class="text-center">Acciones</th>
                          </tr>
                        </thead>

                        <tbody id="tabla_riesgos_proy_3">
                          <tr>
                            <td colspan="4" class="text-center text-secondary">
                              Seleccione un proyecto para consultar sus riesgos.
                            </td>
                          </tr>
                        </tbody>

                      </table>
                    </div>

                  </div>
                </div>

              </div>

              <br>

              <div class="row g-3">

                <div class="col-md-12" style="color:black">
                  <label for="Grafica" class="form-label">Justificacion del director: </label>
                  <textarea name="justificacion_proy_3" id="justificacion_proy_3" maxlength="300" cols="40" rows="4" class="form-control"></textarea>
                  <div id="contador_justificacion_proy_3">300</div>
                </div>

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

                  limitarTextarea("justificacion_proy_3", "contador_justificacion_proy_3", 300);
                </script>

              </div>

              <div class="row g-3">

                <div class="col-12">
                  <p class="form-label fw-semibold mb-2" style="color:#194070;">Decisión <span class="text-danger">*</span></p>
                  <div class="decision-card-group">

                    <div class="decision-card decision-card--aprobar">
                      <input class="decision-card__input" type="radio"
                        name="decision_proy" id="flexRadioDefault1"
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
                        name="decision_proy" id="flexRadioDefault2"
                        value="2">
                      <label class="decision-card__label" for="flexRadioDefault2">
                        <span class="decision-card__icon">
                          <i class="fa-solid fa-circle-exclamation"></i>
                        </span>
                        <span class="decision-card__title">Solicitar información adicional</span>
                        <span class="decision-card__desc">Regresar al evaluador.</span>
                      </label>
                    </div>

                    <div class="decision-card decision-card--rechazar">
                      <input class="decision-card__input" type="radio"
                        name="decision_proy" id="flexRadioDefault3"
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

                <div class="col-md-6" style="color:black">
                  <label for="Cond" class="form-label">Progect Manager: </label>
                  <select class="form-select" id="PM_proy" name="PM_proy" disabled>
                    <?php
                    $query_data = mysqli_query($conn, "SELECT * FROM users WHERE users.id_user_type != '3'");
                    while ($miembro = mysqli_fetch_assoc($query_data)) {
                      $id = $miembro['id_usuario'];
                      $nombre = ($miembro['nombre_user']);
                      $apell = ($miembro['apellido_user']);
                      echo "<option value=\"$id\">$nombre $apell</option>";
                    }
                    ?>
                  </select>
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


    <!-- ------------------Codigo del modal menu para visualizar el plan de proyecto ------------------ -->

    <div class="modal fade" id="modal_validar_plan_proy_menu_multiple" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_menu_multiple" aria-hidden="true">

      <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

          <div class="w3-container w3-teal modal-header">

            <div>
              <h5 class="modal-title" id="titulo_menu_multiple">
                Visualizar la planificación
              </h5>

              <p class="modal-title">
                Seleccione el componente que desea ver.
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

                    <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalVerAlcancePlanProyecto')">
                      <i class="fa-solid fa-eye me-1"></i>
                      Visualizar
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

                    <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalVerActividadesPlanProyecto')">
                      <i class="fa-solid fa-eye me-1"></i>
                      Visualizar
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

                    <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalVerRecursosPresupuestoPlanProyecto')">
                      <i class="fa-solid fa-eye me-1"></i>
                      Visualizar
                    </button>

                  </div>
                </div>
              </div>

              <div class="col-md-6 col-sm-6">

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
                      onclick="abrirModal_componente('modalVerRiesgosPlanProyecto')">
                      <i class="fa-solid fa-eye me-1"></i>
                      Visualizar
                    </button>

                  </div>
                </div>
              </div>

              <div class="col-md-6 col-sm-6">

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

                    <button type="button" class="btn btn-outline-primary btn-sm mb-0" onclick="abrirModal_componente('modalVerSeguimientoPlanProyecto')"> <i class="fa-solid fa-eye me-1"></i> Visualizar </button>

                  </div>
                </div>
              </div>

              <form action="./proses_plan_project.php?act=update_decision_plan_proy" id="form-upload" enctype="multipart/form-data" method="POST">

                <input type="hidden"
                  id="decision_id_project_plans"
                  name="id_project_plans_menu">

                <input type="hidden"
                  id="decision_id_proyecto"
                  name="id_proyecto_menu">

                <br><br>

                <div class="col-12">

                  <p class="form-label fw-semibold mb-3" style="color:#194070;"> Decisión <span class="text-danger">*</span> </p>

                  <div class="decision-card-group">

                    <div class="decision-card decision-card--aprobar">

                      <input class="decision-card__input" type="radio" name="decision_plan_proy" id="decision_plan_aprobar" value="1" required>
                      <label class="decision-card__label" for="decision_plan_aprobar"> <span class="decision-card__icon"> <i class="fa-solid fa-circle-check"></i> </span>
                        <span class="decision-card__title">Aprobar</span>
                        <span class="decision-card__desc">
                          El plan del proyecto queda autorizado para continuar.
                        </span>

                      </label>
                    </div>

                    <div class="decision-card decision-card--info">

                      <input class="decision-card__input" type="radio" name="decision_plan_proy" id="decision_plan_informacion" value="2">
                      <label class="decision-card__label" for="decision_plan_informacion"> <span class="decision-card__icon"> <i class="fa-solid fa-circle-exclamation"></i> </span>
                        <span class="decision-card__title">
                          Solicitar información adicional
                        </span>
                        <span class="decision-card__desc">
                          Regresar al PM.
                        </span>
                      </label>
                    </div>

                    <div class="decision-card decision-card--rechazar">

                      <input class="decision-card__input" type="radio" name="decision_plan_proy" id="decision_plan_rechazar" value="3">
                      <label class="decision-card__label" for="decision_plan_rechazar">
                        <span class="decision-card__icon">
                          <i class="fa-solid fa-circle-xmark"></i>
                        </span>
                        <span class="decision-card__title">No aprobar</span>
                        <span class="decision-card__desc">
                          La iniciativa del proyecto será cancelada.
                        </span>
                      </label>
                    </div>

                  </div>
                </div>

                <br><br>

                <div class="col-md-12">
                  <label for="alcance_incluido" class="form-label">Agregar un comentario: <span class="text-danger">*</span> </label>
                  <textarea class="form-control" id="proy_plan_coment_decis" name="proy_plan_coment_decis" maxlength="300" rows="3" required></textarea>
                </div>

                <input type="datetime-local" class="form-control" id="fecha_aut_plan_proy" name="fecha_aut_plan_proy" style="display:none" readonly>
                <script>
                  var fechaActual = new Date();
                  var formattedDateTime = fechaActual.getFullYear() + '-' + ('0' + (fechaActual.getMonth() + 1)).slice(-2) + '-' + ('0' + fechaActual.getDate()).slice(-2) + 'T' + ('0' + fechaActual.getHours()).slice(-2) + ':' + ('0' + fechaActual.getMinutes()).slice(-2);
                  document.getElementById('fecha_aut_plan_proy').value = formattedDateTime;
                </script>

                <br><br>

                <div class="col-md-4">
                  <button type="submit" class="btn btn-primary">Guardar Decisión</button>
                </div>

              </form>

            </div>

          </div>

        </div>
      </div>
    </div>

    <!--  MODAL: ALCANCE Y ENTREGABLES -->

    <div class="modal fade" id="modalVerAlcancePlanProyecto" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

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

            <form id="formAlcancePlan">

              <div class="row g-3">

                <div class="col-md-4" style="color:black">
                  <label for="Comando" class="form-label">Nombre del Proyecto: </label>
                  <input type="text" class="form-control" id="project_nombre" name="project_nombre" disabled>
                </div>

                <div class="col-md-4" style="color:black">
                  <label for="Comando" class="form-label">Versión: </label>
                  <input type="text" class="form-control" id="proy_plan_version_num_may_men" name="proy_plan_version_num_may_men" disabled>
                </div>

                <div class="col-md-4" style="color:black">
                  <label for="Cond" class="form-label">PM: </label>
                  <select class="form-select" id="proy_plan_id_project_manager" name="proy_plan_id_project_manager" disabled>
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

                <div class="col-md-4">
                  <label for="alcance_incluido" class="form-label">Resumen Ejectivo: </label>
                  <textarea class="form-control" id="proy_plan_resumen_ejecutivo" name="proy_plan_resumen_ejecutivo" rows="3" disabled></textarea>
                </div>

                <div class="col-md-4">
                  <label for="alcance_incluido" class="form-label">Alcance incluido: </label>
                  <textarea class="form-control" id="proy_plan_alcance_incluido" name="proy_plan_alcance_incluido" rows="3" disabled></textarea>
                </div>

                <div class="col-md-4">
                  <label for="alcance_excluido" class="form-label"> Alcance excluido: </label>
                  <textarea class="form-control" id="proy_plan_alcance_excluido" name="proy_plan_alcance_excluido" rows="3" disabled></textarea>
                </div>

                <div class="col-md-4" style="color:black">
                  <label for="Comando" class="form-label">Fecha inicio: </label>
                  <input type="text" class="form-control" id="proy_plan_fecha_inicio_plan" name="proy_plan_fecha_inicio_plan" disabled>
                </div>

                <div class="col-md-4" style="color:black">
                  <label for="Comando" class="form-label">Fecha de termino: </label>
                  <input type="text" class="form-control" id="proy_plan_fecha_fin_plan" name="proy_plan_fecha_fin_plan" disabled>
                </div>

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

                  </div>

                  <div class="card-body pt-2">
                    <div class="table-responsive">
                      <table id="tabla_data_entregables_plan" class="table table-hover table-striped align-middle">

                        <thead class="table-light">
                          <tr>
                            <th class="text-center">ID</th>
                            <th class="text-center">Entregable</th>
                            <th class="text-center">Descripción</th>
                            <th class="text-center">Crit. Aceptacion</th>
                            <th class="text-center">Fecha Estimada</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Responsable</th>
                            <th class="text-center">Fecha de Registro</th>
                          </tr>
                        </thead>

                        <tbody id="tbody_entregables_plan">
                          <tr>
                            <td colspan="8" class="text-center text-secondary">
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


            <div class="modal-footer">

              <br><br><br>

            </div>

          </div>


        </div>

      </div>

    </div>

    <!--  MODAL: ACTVIDADES Y PERSONAL -->

    <div class="modal fade" id="modalVerActividadesPlanProyecto" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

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

                <div class="card h-100 mb-0">

                  <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div>
                      <h6 class="mb-1">
                        Tareas registrados
                      </h6>
                    </div>
                  </div>

                  <div class="card-body pt-2">
                    <div class="table-responsive">
                      <table id="tabla_data_actividades_tareas_plan" class="table table-hover table-striped align-middle">

                        <thead class="table-light">
                          <tr>
                            <th class="text-center">ID</th>
                            <th class="text-center">Actividad</th>
                            <th class="text-center">Descripción</th>
                            <th class="text-center">Fecha Inicio</th>
                            <th class="text-center">Fecha Fin</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Observación</th>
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
                          </tr>
                        </thead>

                        <tbody id="tbody_hitos_ocurr_plan">
                          <tr>
                            <td colspan="5" class="text-center text-secondary">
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

            <br><br>

            <div class="modal-footer">

              <br><br><br>

            </div>

          </div>


        </div>

      </div>

    </div>

    <!--  MODAL: RECURSOS Y PRESUPUESTO -->

    <div class="modal fade" id="modalVerRecursosPresupuestoPlanProyecto" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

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
                          </tr>
                        </thead>

                        <tbody id="tbody_recursos_regist_plan">

                          <tr>
                            <td colspan="7" class="text-center text-secondary">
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
                          </tr>

                        </thead>

                        <tbody id="tbody_presupuestos_plan">

                          <tr>
                            <td colspan="4" class="text-center text-secondary">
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

            <br><br>

            <div class="modal-footer">

              <br><br><br>

            </div>

          </div>


        </div>

      </div>

    </div>

    <!--  MODAL: RIESGOS Y SUPUESTOS -->

    <div class="modal fade" id="modalVerRiesgosPlanProyecto" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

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
                          </tr>
                        </tfoot>

                      </table>

                    </div>

                  </div>

                </div>

              </div>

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
                          </tr>
                        </thead>

                        <tbody id="tbody_supestos_regist_proy">

                          <tr>
                            <td colspan="5" class="text-center text-secondary">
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
                          </tr>
                        </tfoot>

                      </table>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <br><br>

            <div class="row g-3 align-items-stretch mb-3">

              <div class="col-12 col-xl-12">

                <div class="card h-100 mb-0">

                  <div class="card-header pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div>
                      <h6 class="mb-1">
                        Restricciones del Proyecto
                      </h6>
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
                          </tr>
                        </thead>

                        <tbody id="tbody_restricciones_regist_proy">

                          <tr>
                            <td colspan="4" class="text-center text-secondary">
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
                          </tr>
                        </tfoot>

                      </table>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

          <div class="modal-footer">

            <br><br><br>

          </div>

        </div>



      </div>


    </div>

    <!--  MODAL: SEGUIMIENTO Y CALENDARIO -->

    <div class="modal fade" id="modalVerSeguimientoPlanProyecto" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="titulo_modal_alcance" aria-hidden="true">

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
                          </tr>
                        </thead>

                        <tbody id="tbody_seguimiento_regist_plan">

                          <tr>
                            <td colspan="8" class="text-center text-secondary">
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
                          </tr>
                        </tfoot>

                      </table>

                    </div>

                  </div>

                </div>

              </div>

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
                          </tr>
                        </thead>

                        <tbody id="tbody_fech_calend_regist_plan">

                          <tr>
                            <td colspan="8" class="text-center text-secondary">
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
                          </tr>
                        </tfoot>

                      </table>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <br>

            <br>

          </div>

          <div class="modal-footer">

            <br><br><br>

          </div>

        </div>



      </div>


    </div>

    <script>
      function abrirModalSelectEval(id) {


        console.log("ID seleccionado:", id);

        document.getElementById('edit_id_Proy_2').value = id;

        const modalElement = document.getElementById('Modal_Select_Eval');
        const modal = new bootstrap.Modal(modalElement);

        modal.show();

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
              console.log("Prueba");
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
            $('#edit_beneficios_proy_2').val(proyecto.beneficios);
            $('#edit_avance_proy_2').val(proyecto.avance);
            $('#edit_est_proy_2').val(proyecto.estatus);
            $('#edit_salud_proy_2').val(proyecto.salud);

            $.ajax({
              url: './consultas/consul_evaluadores.php',
              type: 'GET',
              dataType: 'json',
              data: {
                id_excluir: proyecto.id_solicitante,
                id_proyecto: proyecto.id_proyecto
              },
              success: function(usuarios) {
                const select = $('#select_id_eval_proy');

                select.empty();
                select.append(
                  $('<option>', {
                    value: '',
                    text: 'Seleccione un evaluador'
                  })
                );

                usuarios.forEach(function(usuario) {
                  select.append(
                    $('<option>', {
                      value: usuario.id_usuario,
                      text: usuario.nombre_user + ' ' + usuario.apellido_user + '| Especialidad: ' + usuario.especialidad
                    })
                  );
                });
              },
              error: function(xhr) {
                console.error('Error al cargar evaluadores:', xhr.responseText);
              }
            });

          },

          error: function(xhr) {

            console.error("Error AJAX:");
            console.error(xhr.responseText);

            alert('Error al obtener los datos del proyecto.');

          }
        });
      }
    </script>

    <script>
      function abrirModalEvaluacion(id) {

        console.log("ID seleccionado:", id);

        document.getElementById('edit_id_Proy_3').value = id;

        const modalElement = document.getElementById('Modal_Decision_Proy');
        const modal = new bootstrap.Modal(modalElement);

        modal.show();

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
            $('#edit_id_Proy_3').val(proyecto.id_proyecto);
            $('#edit_nombre_proy_3').val(proyecto.nombre);
            $('#edit_id_solic_proy_3').val(proyecto.id_solicitante);
            $('#edit_descripcion_proy_3').val(proyecto.descripcion);
            $('#edit_unidad_proy_3').val(proyecto.unidad);
            $('#edit_tipo_proy_3').val(proyecto.tipo);
            $('#edit_prioridad_proy_3').val(proyecto.prioridad);
            $('#edit_sponsor_proy_3').val(proyecto.sponsor);
            $('#edit_fecha_inicio_proy_3').val(proyecto.fecha_inicio);
            $('#edit_fecha_fin_proy_3').val(proyecto.fecha_fin);
            $('#edit_presupuesto_est_proy_3').val(proyecto.presupuesto_est);
            $('#edit_problema_proy_3').val(proyecto.problema);
            $('#edit_objetivos_proy_3').val(proyecto.objetivos);
            $('#edit_beneficios_proy_3').val(proyecto.objetivos);
            $('#edit_avance_proy_3').val(proyecto.avance);
            $('#edit_est_proy_3').val(proyecto.estatus);
            $('#edit_salud_proy_3').val(proyecto.salud);

            $('#ver_tecnica_proy_valid').val(proyecto.tecnica);
            $('#ver_operativa_proy_valid').val(proyecto.operativa);
            $('#ver_financiera_proy_valid').val(proyecto.financiera);
            $('#ver_organizacional_proy_valid').val(proyecto.organizacional);
            $('#ver_areas_imp_proy_valid').val(proyecto.areas_impacto);
            $('#ver_nivel_imp_proy_valid').val(proyecto.nivel_impacto);
            $('#ver_observa_eval_proy_valid').val(proyecto.observaciones_eval);
            $('#ver_dur_est_proy_valid').val(proyecto.duracion_estimada);
            $('#ver_recur_requer_proy_valid').val(proyecto.recursos_requeridos);
            $('#ver_just_eval_proy_valid').val(proyecto.justificacion_eval);

          },

          error: function(xhr) {

            console.error("Error AJAX:");
            console.error(xhr.responseText);

            alert('Error al obtener los datos del proyecto.');

          }
        });

        $.ajax({

          url: './consultas/consul_riesgos_deci_proyecto.php',

          type: 'GET',

          data: {
            id: id
          },

          dataType: 'json',

          success: function(respuesta) {

            console.log("Riesgos del proyecto:", respuesta);

            const tbody = document.getElementById('tabla_riesgos_proy_3');

            tbody.innerHTML = '';

            if (!respuesta.success || !respuesta.data || respuesta.data.length === 0) {

              tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-secondary">
                        Este proyecto no tiene riesgos asociados.
                    </td>
                </tr>
            `;

              return;
            }

            respuesta.data.forEach(function(riesgo) {

              const fila = document.createElement('tr');

              const columnas = [
                riesgo.riesgo,
                riesgo.probabilidad,
                riesgo.impacto,
                riesgo.acciones
              ];

              columnas.forEach(function(dato) {

                const td = document.createElement('td');

                td.className = 'text-center';
                td.textContent = dato ?? '';

                fila.appendChild(td);

              });

              tbody.appendChild(fila);

            });

          },

          error: function(xhr) {

            console.error("Error al consultar riesgos:");
            console.error(xhr.responseText);

            document.getElementById('tabla_riesgos_proy_3').innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-danger">
                    Error al cargar los riesgos.
                </td>
            </tr>
        `;

          }

        });

      }
    </script>

    <script>
      function cargarVerEntregablesPlan(idPlan) {
        const tabla = $('#tabla_data_entregables_plan');
        const tbody = document.getElementById('tbody_entregables_plan');

        if ($.fn.DataTable.isDataTable('#tabla_data_entregables_plan')) {
          tabla.DataTable().destroy();
        }

        tbody.innerHTML = `
        <tr>
          <td colspan="8" class="text-center text-secondary">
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
                <td colspan="8" class="text-center text-danger">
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
                <td colspan="8" class="text-center text-secondary">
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
                entregable.descripcion_entregable,
                entregable.criterio_aceptacion_entregable,
                entregable.fecha_objetivo_entregable,
                entregable.estado_entregable,
                entregable.nombre_resp_entre,
                entregable.fecha_creacion_entregable
              ];

              valores.forEach(function(valor) {
                const celda = document.createElement('td');
                celda.className = 'text-center';
                celda.textContent = valor ?? '';
                fila.appendChild(celda);
              });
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
              <td colspan="8" class="text-center text-danger">
                Error al obtener los entregables.
              </td>
            </tr>
          `;
          }
        });
      }
    </script>

    <script>
      function cargarVerAlcanceyResumenPlan(id) {

        console.log("ID de planificación seleccionado:", id);

        const idPlan = Number(id);

        console.log('ID recibido en cargarVerAlcanceyResumenPlan:', id);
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

          url: './consultas/consul_obtener_alcance_y_plan_proy.php',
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

            $('#project_nombre').val(plan.nombre);
            $('#proy_plan_version_num_may_men').val(`${plan.n_version_mayor}.${plan.n_version_menor}`);
            $('#proy_plan_resumen_ejecutivo').val(plan.resumen_ejecutivo);
            $('#proy_plan_alcance_incluido').val(plan.alcance_incluido);
            $('#proy_plan_alcance_excluido').val(plan.alcance_excluido);
            $('#proy_plan_fecha_inicio_plan').val(plan.fecha_inicio_plan);
            $('#proy_plan_fecha_fin_plan').val(plan.fecha_fin_plan);
            $('#proy_plan_id_project_manager ').val(plan.id_project_manager);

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
    </script>

    <script>
      function cargarVerActividadesTareasPlan(idPlan, idProyecto) {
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
                actividad.estado_actividad,
                actividad.observaciones_actividad
              ];

              valores.forEach(function(valor) {
                const celda = document.createElement('td');
                celda.className = 'text-center';
                celda.textContent = valor ?? '';
                fila.appendChild(celda);
              });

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
              }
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
      function cargarVerhitosPlan(idPlan) {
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
              }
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
      function cargarVerRecursosPlan(idPlan) {

        const tabla = $('#tabla_data_recursos_plan');
        const tbody = document.getElementById('tbody_recursos_regist_plan');

        if ($.fn.DataTable.isDataTable('#tabla_data_recursos_plan')) {
          tabla.DataTable().destroy();
        }

        tbody.innerHTML = `
      <tr>
        <td colspan="7" class="text-center text-secondary">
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
              }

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
            <td colspan="7" class="text-center text-danger">
              Error al obtener los recursos.
            </td>
          </tr>
        `;

          }

        });

      }
    </script>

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
            if (pie && pie.cells.length === 4) {
              pie.cells[0].textContent = 'TOTAL DEL PRESUPUESTO';
              pie.cells[1].textContent = '';
              pie.cells[2].textContent = (presupuestoTotal === null || !Number.isFinite(presupuestoTotal)) ?
                'No definido' :
                formatearPresupuesto(presupuestoTotal) + ' $';

              const celdaPorcentaje = pie.cells[3];
              celdaPorcentaje.innerHTML = '';
              const porcentaje = document.createElement('div');
              porcentaje.textContent = formatearPorcentaje(totalPorcentaje);
              const detalle = document.createElement('small');
              detalle.className = claseAviso;
              detalle.textContent = aviso;
              celdaPorcentaje.appendChild(porcentaje);
              celdaPorcentaje.appendChild(detalle);
              celdaPorcentaje.className = 'text-center fw-bold';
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
              <td colspan="4" class="text-center text-danger py-3">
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
      function cargarVerRiesgosPlan(idPlan, idProyecto) {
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
              }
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
              <td colspan="7" class="text-center text-danger">
                Error al obtener los riesgos.
              </td>
            </tr>
          `;
          }
        });
      }
    </script>

    <script>
      function cargarVerSupuestosPlan(idPlan, idProyecto) {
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
              }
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
              <td colspan="5" class="text-center text-danger">
                Error al obtener los supuestos.
              </td>
            </tr>
          `;
          }
        });
      }
    </script>

    <script>
      function cargarVerRestriccionesPlan(idPlan, idProyecto) {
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
              }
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

    <script>
      function cargarVerSeguimientoPlan(idPlan, idProyecto) {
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
              }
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

    <script>
      function cargarVerFechaCalendarioPlan(idPlan, idProyecto) {

        const tabla = $('#tabla_data_fech_calend_plan');
        const tbody = document.getElementById('tbody_fech_calend_regist_plan');

        if ($.fn.DataTable.isDataTable('#tabla_data_fech_calend_plan')) {
          tabla.DataTable().clear().destroy();
        }

        tbody.innerHTML = `
      <tr>
        <td colspan="5" class="text-center text-secondary">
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
              <td colspan="5" class="text-center text-danger">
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
              <td colspan="5" class="text-center text-secondary">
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
              }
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
            <td colspan="5" class="text-center text-danger">
              Error al obtener los calendarios.
            </td>
          </tr>
        `;
          }
        });
      }
    </script>


    <script>
      let idProjectPlansSeleccionado = 0;
      let idProyectoSeleccionado = 0;

      const modalMenuMultipleElemento = document.getElementById(
        'modal_validar_plan_proy_menu_multiple'
      );

      const modalMenuMultiple = bootstrap.Modal.getOrCreateInstance(
        modalMenuMultipleElemento
      );

      const submodalesPlanMenu = {};

      const idsSubmodalesPlan = [
        'modalVerAlcancePlanProyecto',
        'modalVerActividadesPlanProyecto',
        'modalVerRecursosPresupuestoPlanProyecto',
        'modalVerRiesgosPlanProyecto',
        'modalVerSeguimientoPlanProyecto'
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

      function abrirModal_ver_plan_proy_multiple(idPlan, idProyecto) {

        idPlan = parseInt(idPlan, 10);
        idProyecto = parseInt(idProyecto, 10);

        if (
          !Number.isInteger(idPlan) || idPlan <= 0 ||
          !Number.isInteger(idProyecto) || idProyecto <= 0
        ) {
          console.error('Identificadores inválidos:', {
            idPlan,
            idProyecto
          });

          alert('No se pudo identificar la planificación o el proyecto.');
          return;
        }

        idProjectPlansSeleccionado = idPlan;
        idProyectoSeleccionado = idProyecto;

        document.getElementById('id_project_plans_menu').value = idPlan;
        document.getElementById('id_proyecto_menu').value = idProyecto;

        document.getElementById('decision_id_project_plans').value = idPlan;
        document.getElementById('decision_id_proyecto').value = idProyecto;

        document.getElementById('numero_plan_seleccionado').textContent = idPlan;

        console.log('ID Plan:', idPlan);
        console.log('ID Proyecto:', idProyecto);

        modalMenuMultiple.show();

      }



      function abrirModal_componente(idModal) {

        const submodal = submodalesPlanMenu[idModal];

        if (!submodal || !submodal.elemento) {

          console.error('El submodal no existe:', idModal);
          return;
        }

        // Recuperar identificadores almacenados
        const idPlan = idProjectPlansSeleccionado;
        const idProyecto = idProyectoSeleccionado;

        if (
          idPlan <= 0 ||
          idProyecto <= 0
        ) {

          alert('Primero debe seleccionar una planificación y un proyecto.');
          return;
        }

        console.log('Componente seleccionado:', idModal);
        console.log('ID de planificación:', idPlan);
        console.log('ID de proyecto:', idProyecto);

        // Guardar identificadores en el submodal
        submodal.elemento.dataset.idProjectPlans = idPlan;
        submodal.elemento.dataset.idProyecto = idProyecto;

        // Actualizar campos ocultos de los formularios del submodal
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

            submodal.elemento.addEventListener(
              'shown.bs.modal',
              function() {

                if (idModal === 'modalVerAlcancePlanProyecto') {

                  cargarVerAlcanceyResumenPlan(idPlan);

                  cargarVerEntregablesPlan(idPlan);

                } else if (idModal === 'modalVerActividadesPlanProyecto') {

                  cargarVerActividadesTareasPlan(idPlan, idProyecto);

                  cargarVerhitosPlan(idPlan);
                } else if (idModal === 'modalVerRecursosPresupuestoPlanProyecto') {

                  cargarpresupuestosPlan(idPlan, idProyecto);

                  cargarVerRecursosPlan(idPlan);

                  cargarGraficaDistribucionPresupuesto(idPlan);

                  cargarGraficaViabilidadRecursos(idPlan);
                } else if (idModal === 'modalVerRiesgosPlanProyecto') {

                  cargarVerRiesgosPlan(idPlan, idProyecto);

                  cargarVerSupuestosPlan(idPlan, idProyecto);

                  cargarVerRestriccionesPlan(idPlan, idProyecto);
                } else if (idModal === 'modalVerSeguimientoPlanProyecto') {

                  cargarVerSeguimientoPlan(idPlan, idProyecto);

                  cargarVerFechaCalendarioPlan(idPlan, idProyecto);
                }

              }, {
                once: true
              }
            );

            submodal.instancia.show();

          }, {
            once: true
          }
        );

        modalMenuMultiple.hide();

      }
    </script>



    <script>
      $(document).ready(function() {

        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {

          const destino = e.target.getAttribute('data-bs-target');
          const tabla = document.querySelector(destino + ' table');

          if (
            tabla &&
            $.fn.DataTable.isDataTable(tabla)
          ) {
            const dt = $(tabla).DataTable();

            dt.columns.adjust();
            if (dt.responsive) {
              dt.responsive.recalc();
            }
          }

        });

      });
    </script>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".closeAndRedirect").forEach(function(boton) {
          boton.addEventListener("click", function() {
            window.location.href = "./project_gen_tables_direct.php";
          });
        });
      });
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', function() {

        const selectPM = document.getElementById('PM_proy');

        const decisiones = document.querySelectorAll(
          'input[name="decision_proy"]'
        );

        function actualizarProjectManager() {

          const decisionSeleccionada = document.querySelector(
            'input[name="decision_proy"]:checked'
          );

          const aprobado = decisionSeleccionada !== null &&
            decisionSeleccionada.value === '1';

          selectPM.disabled = !aprobado;

          if (!aprobado) {
            selectPM.value = '';
          }
        }

        decisiones.forEach(function(radio) {
          radio.addEventListener('change', actualizarProjectManager);
        });
        actualizarProjectManager();

      });
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', function() {

        const checkbox2 = document.getElementById('check_data_eval');
        const contenedor2 = document.getElementById('data_proy_conten_eval');

        function toggle() {
          contenedor2.style.display = checkbox2.checked ? 'none' : 'block';
        }

        toggle();
        checkbox2.addEventListener('change', toggle);

      });
    </script>

    <script>
      const checkbox1 = document.getElementById('check_data_propuesta');
      const contenedor1 = document.getElementById('data_proy_conten_pro');

      function toggle() {
        contenedor1.style.display = checkbox1.checked ? 'none' : 'block';
      }

      toggle();
      checkbox1.addEventListener('change', toggle);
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