    <!-- ------------------Codigo del modal para seleccionar un evaluador de proyecto ------------------ -->

    <div class="modal w3-container" id="Modal_Select_Eval" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <div class="modal-content w3-animate-opacity">
          <div class="w3-container w3-teal">
            <br>
            <p class="modal-title" style="color: black;">Nuevo Proyecto Pendiente de Evaluación</p>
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

