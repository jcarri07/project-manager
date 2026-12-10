    <!-- ------------------Codigo del modal para seleccionar un evaluador de proyecto ------------------ -->

    <div class="modal w3-container" id="Modal_Select_Eval" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <div class="modal-content w3-animate-opacity">
          <div class="w3-container w3-teal">
            <br>

            <div class="w3-container w3-teal modal-header">

              <div>
                <p class="modal-title" style="color: black;">Nuevo Proyecto Pendiente de Evaluación</p>
              </div>
              <button type="button" class="btn-close w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

            </div>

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
                  <textarea name="edit_problema_proy_2" id="edit_problema_proy_2" cols="40" maxlength="300" rows="4" class="form-control" readonly></textarea>
                  <div id="contador_edit_problema_proy_2"></div>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Grafica" class="form-label">Objetivos del Proyecto: </label>
                  <textarea name="edit_objetivos_proy_2" id="edit_objetivos_proy_2" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
                  <div id="contador_edit_objetivos_proy_2"></div>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Grafica" class="form-label">Beneficios del Proyecto: </label>
                  <textarea name="edit_beneficios_proy_2" id="edit_beneficios_proy_2" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
                  <div id="contador_edit_beneficios_proy_2"></div>
                </div>

                <div class="col-md-3" style="color:black">
                  <label for="Grafica" class="form-label">Descripción del Proyecto: </label>
                  <textarea name="edit_descripcion_proy_2" id="edit_descripcion_proy_2" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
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
          <div class="w3-container w3-teal">
            <br>
            <p class="modal-title" style="color: black;">Evaluación</p>
            <br>
            <div class="w3-center">
              <span
                class="closeAndRedirect w3-button w3-xlarge w3-hover-red w3-display-topright"
                title="Cerrar modal">
                &times;
              </span>
            </div>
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

                  <div class="col-md-12" style="color:black">
                    <label for="Grafica" class="form-label">Problematica: </label>
                    <textarea name="edit_problema_proy_3" id="edit_problema_proy_3" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
                    <div id="contador_edit_problema_proy_3"></div>
                  </div>

                  <div class="col-md-12" style="color:black">
                    <label for="Grafica" class="form-label">Objetivos del Proyecto: </label>
                    <textarea name="edit_objetivos_proy_3" id="edit_objetivos_proy_3" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
                    <div id="contador_edit_objetivos_proy_3"></div>
                  </div>

                  <div class="col-md-12" style="color:black">
                    <label for="Grafica" class="form-label">Beneficios del Proyecto: </label>
                    <textarea name="edit_beneficios_proy_2" id="edit_beneficios_proy_3" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
                    <div id="contador_edit_beneficios_proy_3"></div>
                  </div>

                  <div class="col-md-12" style="color:black">
                    <label for="Grafica" class="form-label">Descripción del Proyecto: </label>
                    <textarea name="edit_descripcion_proy_3" id="edit_descripcion_proy_3" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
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
                    <textarea name="ver_observa_eval_proy_valid" id="ver_observa_eval_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
                  </div>

                  <div class="col-md-4" style="color:black">
                    <label for="Grafica" class="form-label">Recursos Requeridos: </label>
                    <textarea name="ver_recur_requer_proy_valid" id="ver_recur_requer_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
                  </div>

                  <div class="col-md-4" style="color:black">
                    <label for="Grafica" class="form-label">Justificación del Evaluador: </label>
                    <textarea name="ver_just_eval_proy_valid" id="ver_just_eval_proy_valid" maxlength="300" cols="40" rows="4" class="form-control" readonly></textarea>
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

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>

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
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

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
      function cargarEntregablesPlan(idPlan) {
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
      function cargarVerAlcancePlan(id) {

        console.log("ID de planificación seleccionado:", id);

        const idPlan = Number(id);

        console.log('ID recibido en cargarVerAlcancePlan:', id);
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
      let idProjectPlansSeleccionado = 0;
      let idProyectoSeleccionado = 0;

      const modalMenuMultipleElemento = document.getElementById('modal_validar_plan_proy_menu_multiple');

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

            if (idModal === 'modalVerAlcancePlanProyecto') {

              cargarVerAlcancePlan(idPlan);
              cargarEntregablesPlan(idPlan);

            }

            if (idModal === 'modalVerActividadesPlanProyecto') {

              submodal.elemento.addEventListener('shown.bs.modal', function() {
                cargaractividadestareasPlan(idPlan, idProyecto);
                cargarhitosPlan(idPlan);
              }, {
                once: true
              });

            }

            if (idModal === 'modalVerRecursosPresupuestoPlanProyecto') {

              cargarpresupuestosPlan(idPlan, idProyecto);
              cargarrecursosPlan(idPlan);

              submodal.elemento.addEventListener('shown.bs.modal', function() {
                cargarGraficaDistribucionPresupuesto(idPlan);
                cargarGraficaViabilidadRecursos(idPlan)
              }, {
                once: true
              });

            }

            if (idModal === 'modalVerRiesgosPlanProyecto') {

              cargarRiesgosPlan(idPlan, idProyecto);
              cargarSupuestosPlan(idPlan, idProyecto);
              cargarRestriccionesPlan(idPlan, idProyecto);

            }

            if (idModal === 'modalVerSeguimientoPlanProyecto') {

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