    <!-- ------------------Codigo del modal para editar las propuestas propias ------------------ -->

    <div class="modal w3-container" id="Modal_edit" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content w3-animate-opacity">

                <div class="w3-container w3-teal modal-header">
                    <div>
                        <h5 class="modal-title" id="titulo_modal_alcance">
                            <i class="fa-solid fa-pen-to-square fa-xl text-primary me-2"></i>
                            Propuesta Propia
                        </h5>
                    </div>
                    <button type="button" class="btn-close w3-xlarge w3-hover-red" data-bs-dismiss="modal" aria-label="Cerrar"> </button>

                </div>

                <div class="w3-container modal-body" id="modalBody">

                    <form class="row g-3" action="./proses_proyecto.php?act=update_proy_propio" id="form-upload" enctype="multipart/form-data" method="POST">

                        <input type="hidden" style="display:none" class="form-control" id="edit_id_Proy_1" name="edit_id_Proy_1" readonly>

                        <div class="row g-3">

                            <div class="col-md-3" style="color:black">
                                <label for="Comando" class="form-label">Nombre del Proyecto: </label>
                                <input type="text" class="form-control" id="edit_nombre_proy_1" name="edit_nombre_proy_1">
                            </div>

                            <div class="col-md-3" style="color:black">
                                <label for="Cond" class="form-label">Unidad: </label>
                                <select class="form-select" id="edit_unidad_proy_1" name="edit_unidad_proy_1">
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

                            <div class="col-md-3" style="color:black">
                                <label for="fecha" class="form-label">Agregar nuevos Co-Autores: </label>
                                <select class="form-multi-select" id="edit_new_co_autor_1" name="edit_new_co_autor_1[]" multiple data-coreui-search="global">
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

                            <div class="col-md-3" style="color:black">
                                <label for="fecha" class="form-label">Quitar Co-Autores: </label>
                                <select
                                    class="form-multi-select" id="edit_quitar_co_autor_1" name="edit_quitar_co_autor_1[]" multiple data-coreui-multi-select data-coreui-search="global">
                                </select>

                                <small class="text-muted">
                                    Selecciona únicamente los coautores que deseas quitar.
                                </small>
                            </div>

                        </div>

                        <br>

                        <div class="row g-3">

                            <div class="col-md-3" style="color:black">
                                <label for="Comando" class="form-label">Tipo: </label>
                                <input type="text" class="form-control" id="edit_tipo_proy_1" name="edit_tipo_proy_1">
                            </div>

                            <div class="col-md-3" style="color:black">
                                <label for="Comando" class="form-label">Prioridad: </label>
                                <input type="text" class="form-control" id="edit_prioridad_proy_1" name="edit_prioridad_proy_1">
                            </div>

                            <div class="col-md-3" style="color:black">
                                <label for="Comando" class="form-label">Sponsor: </label>
                                <input type="text" class="form-control" id="edit_sponsor_proy_1" name="edit_sponsor_proy_1">
                            </div>

                        </div>

                        <br>

                        <div class="row g-3">

                            <div class="col-md-3" style="color:black">
                                <label class="form-label">Inicio estimado</label>
                                <input type="date" name="edit_fecha_inicio_proy_1" id="edit_fecha_inicio_proy_1" class="form-control border px-3">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Final estimado</label>
                                <input type="date" name="edit_fecha_fin_proy_1" id="edit_fecha_fin_proy_1" class="form-control border px-3">
                            </div>

                            <div class="col-md-3" style="color:black">
                                <label for="Comando" class="form-label">Presupesto: </label>
                                <div class="input-group col-md-">
                                    <input type="number" class="form-control" id="edit_presupuesto_est_proy_1" name="edit_presupuesto_est_proy_1">
                                    <span class="input-group-text">$</span>
                                </div>
                            </div>

                        </div>

                        <div class="row g-3">

                            <div class="col-md-3" style="color:black">
                                <label for="Grafica" class="form-label">Problematica: </label>
                                <textarea name="edit_problema_proy_1" id="edit_problema_proy_1" maxlength="300" cols="40" rows="4" class="form-control"></textarea>
                                <div id="contador_edit_problema_proy_1"></div>
                            </div>

                            <div class="col-md-3" style="color:black">
                                <label for="Grafica" class="form-label">Objetivos del Proyecto: </label>
                                <textarea name="edit_objetivos_proy_1" id="edit_objetivos_proy_1" maxlength="300" cols="40" rows="4" class="form-control"></textarea>
                                <div id="contador_edit_objetivos_proy_1"></div>
                            </div>

                            <div class="col-md-3" style="color:black">
                                <label for="Grafica" class="form-label">Beneficios del Proyecto: </label>
                                <textarea name="edit_beneficios_proy_1" id="edit_beneficios_proy_1" maxlength="300" cols="40" rows="4" class="form-control"></textarea>
                                <div id="contador_edit_beneficios_proy_1"></div>
                            </div>

                            <div class="col-md-3" style="color:black">
                                <label for="Grafica" class="form-label">Descripción del Proyecto: </label>
                                <textarea name="edit_descripcion_proy_1" id="edit_descripcion_proy_1" maxlength="300" cols="40" rows="4" class="form-control"></textarea>
                                <div id="contador_edit_descripcion_proy_1"></div>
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

                                limitarTextarea("edit_descripcion_proy_1", "contador_edit_descripcion_proy_1", 300);
                                limitarTextarea("edit_problema_proy_1", "contador_edit_problema_proy_1", 300);
                                limitarTextarea("edit_objetivos_proy_1", "contador_edit_objetivos_proy_1", 300);
                                limitarTextarea("edit_beneficios_proy_1", "contador_edit_beneficios_proy_1", 300);
                            </script>

                        </div>


                        <br>

                        <br><br><br>

                        <div class="d-grid gap-2 col-6 mx-auto">

                            <button type="submit" class="btn btn-primary" id="Redirect" data-bs-dismiss="modal">Editar</button>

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
        function abrirModalEditar(id) {

            console.log("ID seleccionado:", id);

            document.getElementById('edit_id_Proy_1').value = id;

            const modalElement = document.getElementById('Modal_edit');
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
                    $('#edit_id_Proy_1').val(proyecto.id_proyecto);
                    $('#edit_nombre_proy_1').val(proyecto.nombre);
                    $('#edit_id_solic_proy_1').val(proyecto.id_solicitante);
                    $('#edit_descripcion_proy_1').val(proyecto.descripcion);
                    $('#edit_unidad_proy_1').val(proyecto.unidad);
                    $('#edit_tipo_proy_1').val(proyecto.tipo);
                    $('#edit_prioridad_proy_1').val(proyecto.prioridad);
                    $('#edit_sponsor_proy_1').val(proyecto.sponsor);
                    $('#edit_fecha_inicio_proy_1').val(proyecto.fecha_inicio);
                    $('#edit_fecha_fin_proy_1').val(proyecto.fecha_fin);
                    $('#edit_presupuesto_est_proy_1').val(proyecto.presupuesto_est);
                    $('#edit_problema_proy_1').val(proyecto.problema);
                    $('#edit_objetivos_proy_1').val(proyecto.objetivos);
                    $('#edit_beneficios_proy_1').val(proyecto.objetivos);
                    $('#edit_avance_proy_1').val(proyecto.avance);
                    $('#edit_est_proy_1').val(proyecto.estatus);
                    $('#edit_salud_proy_1').val(proyecto.salud);

                    cargarCoautoresParaQuitar(proyecto.id_proyecto);

                },

                error: function(xhr) {

                    console.error("Error AJAX:");
                    console.error(xhr.responseText);

                    alert('Error al obtener los datos del proyecto.');

                }
            });
        }

        function cargarCoautoresParaQuitar(idProyecto) {

            const elemento = document.getElementById('edit_quitar_co_autor_1');

            if (!elemento) {
                console.error(
                    'No existe el selector #edit_quitar_co_autor_1. Revisa el ID del HTML.'
                );
                return;
            }

            console.log('Cargando coautores del proyecto:', idProyecto);

            $.ajax({
                url: './consultas/consul_coautores_proy_elim.php',
                type: 'GET',
                data: {
                    id_proyecto: idProyecto
                },
                dataType: 'json',

                success: function(respuesta) {

                    console.log('Respuesta de coautores:', respuesta);

                    const coautores = Array.isArray(respuesta) ?
                        respuesta :
                        respuesta.data;

                    if (!Array.isArray(coautores)) {
                        console.error(
                            'La respuesta del servidor no contiene una lista de coautores.',
                            respuesta
                        );
                        return;
                    }

                    const opciones = coautores.map(function(usuario) {
                        return {
                            value: String(usuario.id_usuario),
                            text: usuario.nombre_user + ' ' +
                                usuario.apellido_user +
                                ' | Especialidad: ' +
                                (usuario.especialidad || 'No especificada')
                        };
                    });

                    const MultiSelect = window.coreui &&
                        window.coreui.MultiSelect;

                    if (!MultiSelect) {
                        console.error(
                            'CoreUI MultiSelect no está disponible. Revisa coreui_bundle_min_js.js.'
                        );
                        return;
                    }

                    const instancia = typeof MultiSelect.getInstance === 'function' ?
                        MultiSelect.getInstance(elemento) :
                        null;

                    if (instancia) {

                        if (typeof instancia.update === 'function') {

                            instancia.update({
                                options: opciones,
                                resetSelectionOnOptionsChange: true
                            });

                            console.log('Selector de coautores actualizado.');

                        } else {
                            console.error(
                                'La instancia de CoreUI no dispone del método update().',
                                instancia
                            );
                            return;
                        }

                    } else {

                        elemento.replaceChildren();

                        new MultiSelect(elemento, {
                            name: elemento.name,
                            multiple: true,
                            search: true,
                            options: opciones,
                            resetSelectionOnOptionsChange: true
                        });
                    }

                    console.log(
                        'Cantidad de coautores encontrados:',
                        coautores.length
                    );
                },

                error: function(xhr, estado, error) {

                    console.error('Error al cargar los coautores.');
                    console.error('Estado:', estado);
                    console.error('Error:', error);
                    console.error('Respuesta PHP:', xhr.responseText);

                    alert('No se pudieron cargar los coautores del proyecto.');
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
                    window.location.href = "./project_tables_trab.php";
                });
            });
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const fechaInicio = document.getElementById('edit_fecha_inicio_proy_1');
            const fechaFin = document.getElementById('edit_fecha_fin_proy_1');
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