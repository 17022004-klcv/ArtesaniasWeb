<link rel="stylesheet" href="./assets/css/usuarios.css">
<div class="container" style="margin-top: 2%;">
    <div class="d-flex justify-content-start mb-3" style="gap: 10px;">
        <button type="button" id="btnAgregar" class="btn reporte-general" data-toggle="modal" style="background-color: #e6a23cd3;">
            <i class="bi bi-file-pdf-fill" aria-hidden="true"></i> Reporte General
        </button>
        <button type="button" id="btnAgregar" class="btn" data-toggle="modal" data-target="#agregar" style="background-color: #ffa600df;">
            <i class="bi bi-plus-circle-dotted" aria-hidden="true"></i> Registrar Usuario
        </button>
    </div>
</div>

<hr class="mt-3" style="background-color: gray; width: 95%; position: center;">

<div class="container table-responsive">
    <div class="container mb-3">
        <hr>

        <!-- Modal para agregar -->
        <div class="modal fade" id="agregar" tabindex="-1" aria-labelledby="agregarModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Header -->
                    <div class="modal-header text-white" style="background-color: #E6A23C;">
                        <h5 class="modal-title" id="agregarModalLabel">
                            <i class="bi bi-plus-circle-dotted"></i> Registrar Nuevo Usuario
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body">
                        <form action="./controller/controllerAddUsuario.php" method="POST" id="usuarioForm">
                            <input type="hidden" name="accion" value="agregar">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nombres" class="form-label">
                                            <i class="bi bi-person-fill text-primary"></i> Nombre Completo
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-person"></i>
                                            </span>
                                            <input type="text" class="form-control" id="nombres" name="nombres"
                                                placeholder="Ej: Juan Pérez" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">
                                            <i class="bi bi-envelope-fill text-info"></i> Correo Electrónico
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-envelope"></i>
                                            </span>
                                            <input type="email" class="form-control" id="email" name="email"
                                                placeholder="correo@ejemplo.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="usuario" class="form-label">
                                            <i class="bi bi-at text-success"></i> Nombre de Usuario
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-at"></i>
                                            </span>
                                            <input type="text" class="form-control" id="usuario" name="usuario"
                                                placeholder="nombre_usuario" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">
                                            <i class="bi bi-key-fill text-warning"></i> Contraseña
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-key"></i>
                                            </span>
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Mínimo 6 caracteres" minlength="6" required>
                                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                <i class="bi bi-eye" id="toggleIcon"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="rol" class="form-label">
                                            <i class="bi bi-shield-fill-check text-danger"></i> Rol del Usuario
                                        </label>
                                        <select id="rol" name="rol" class="selectpicker form-control"
                                            data-live-search="true"
                                            data-style="btn-light"
                                            data-size="5"
                                            data-width="100%"
                                            title="Seleccione un rol...">
                                            <option value="Cliente Contado" selected>Cliente Contado</option>
                                            <option value="Administrador">Administrador</option>
                                            <option value="Artesano">Artesano</option>
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="bi bi-info-circle"></i> Por defecto: Cliente Contado
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="modal-footer border-top mt-3">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary" style="background-color: #cc8400; border-color: #cc8400;">
                                    <i class="bi bi-save"></i> Registrar Usuario
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para editar -->
        <div class="modal fade" id="editar" tabindex="-1" aria-labelledby="editarModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Header -->
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title" id="editarModalLabel">
                            <i class="bi bi-pencil"></i> Editar Usuario
                        </h5>
                        <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body">
                        <form action="./controller/controllerAddUsuario.php" method="POST" id="editusuarioForm">
                            <input type="hidden" name="accion" value="editar">
                            <input type="hidden" name="id" id="editarId">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="editarNombres" class="form-label">Nombre Completo</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" class="form-control" name="nombres" id="editarNombres" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="editarEmail" class="form-label">Correo Electrónico</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input type="email" name="email" class="form-control" id="editarEmail" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="editarUsuario" class="form-label">Nombre de Usuario</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-at"></i></span>
                                            <input type="text" name="usuario" class="form-control" id="editarUsuario" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="editarPassword" class="form-label">Nueva Contraseña (dejar vacío para no cambiar)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                                            <input type="password" name="password" class="form-control" id="editarPassword" minlength="6" placeholder="Solo si desea cambiarla">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="editarRol" class="form-label">Rol del Usuario</label>
                                        <select id="editarRol" name="rol" class="selectpicker form-control"
                                            data-live-search="true"
                                            data-width="100%">
                                            <option value="Cliente Contado">Cliente Contado</option>
                                            <option value="Administrador">Administrador</option>
                                            <option value="Artesano">Artesano</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-warning" style="background-color: #cc8400; border-color: #cc8400;">
                                    <i class="bi bi-save"></i> Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para eliminar -->
        <div class="modal fade" id="eliminar" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="eliminarModalLabel">
                            <i class="bi bi-trash3"></i> Eliminar Usuario
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>

                    <form action="./controller/controllerAddUsuario.php" method="POST" id="eliminarusuario">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" id="deleteId">

                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> Esta acción no se puede deshacer
                            </div>
                            <p>¿Estás seguro de eliminar este usuario?</p>
                            <ul id="deleteInfo">
                                <li><strong>Nombre:</strong> <span id="deleteNombre"></span></li>
                                <li><strong>Email:</strong> <span id="deleteEmail"></span></li>
                                <li><strong>Usuario:</strong> <span id="deleteUsuario"></span></li>
                                <li><strong>Rol:</strong> <span id="deleteRol"></span></li>
                                <li><strong>Registrado:</strong> <span id="deleteRegistro"></span></li>
                            </ul>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="confirmarEliminacion" required>
                                <label class="form-check-label" for="confirmarEliminacion">
                                    Confirmo que quiero eliminar este usuario
                                </label>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal de detalles usuario -->
        <div class="modal fade" id="detallesModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title"><i class="bi bi-eye"></i> Detalles del Usuario</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><b>ID:</b> <span id="detalleId"></span></p>
                                <p><b>Nombre:</b> <span id="detalleNombre"></span></p>
                                <p><b>Email:</b> <span id="detalleEmail"></span></p>
                                <p><b>Usuario:</b> <span id="detalleUsuario"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><b>Rol:</b> <span id="detalleRol"></span></p>
                                <p><b>Foto de Perfil:</b> <span id="detalleFoto"></span></p>
                                <p><b>Fecha de Registro:</b> <span id="detalleRegistro"></span></p>
                                <p><b>Creado:</b> <span id="detalleCreado"></span></p>
                                <p><b>Última Actualización:</b> <span id="detalleActualizado"></span></p>
                            </div>
                        </div>

                        <!-- Código de barras del usuario -->
                        <div class="mt-4 p-3 border rounded bg-light text-center">
                            <h6 class="mb-3"><i class="bi bi-upc-scan"></i> Código de Usuario</h6>
                            <div id="detalleBarcode"></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de usuarios -->
<div class="container">
    <table id="example" class="table table-striped table-bordered">
        <thead>
            <tr class="fila">
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Los datos se cargarán dinámicamente -->
        </tbody>
        <tfoot>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Registro</th>
                <th>Acciones</th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Global JS libraries are loaded in php/links/links.php (Bootstrap, jQuery, DataTables, Bootstrap Select, SweetAlert2) -->
<!-- CKEditor (kept here) -->
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    
    // 🔥 INICIALIZACIÓN ÚNICA DE SELECTPICKER
    function initSelectPicker(selector, modalId) {
        const $select = $(selector);
        
        // Destruir instancia anterior si existe
        if ($select.data('selectpicker')) {
            $select.selectpicker('destroy');
        }
        
        // Inicializar con configuración correcta
        $select.selectpicker({
            liveSearch: true,
            style: 'btn-light',
            size: 5,
            width: '100%',
            dropupAuto: false,
            container: modalId // 🔥 Contenedor = el modal específico
        });
    }

    // Inicializar selectpicker cuando se ABRE el modal de AGREGAR (usuarios)
    $("#agregar").on("shown.bs.modal", function () {
        // Asegurarse de destruir cualquier instancia anterior
        $('#rol').selectpicker('destroy');

        // Inicializar dentro del body para evitar recorte por el modal
        setTimeout(function() {
            console.log('Initializing selectpicker for #agregar (crudUser) - select #rol exists:', $('#rol').length);
            $('#rol').selectpicker({
                liveSearch: true,
                style: 'btn-light',
                size: 5,
                container: 'body'
            });
            $('#rol').selectpicker('refresh');
        }, 40);
    });

    // Inicializar selectpicker cuando se ABRE el modal de EDITAR
    $("#editar").on("shown.bs.modal", function () {
        console.log('Initializing selectpicker for #editar (crudUser) - select #editarRol exists:', $('#editarRol').length);
        initSelectPicker('#editarRol', 'body');
    });

    // Limpiar selectpicker cuando se CIERRA el modal de AGREGAR
    $("#agregar").on("hidden.bs.modal", function () {
        $('#rol').selectpicker('destroy');
    });

    // Limpiar selectpicker cuando se CIERRA el modal de EDITAR
    $("#editar").on("hidden.bs.modal", function () {
        $('#editarRol').selectpicker('destroy');
    });

    // Evitar focus dentro de un modal oculto (previene el warning de aria-hidden)
    $("#agregar, #editar, #eliminar").on('hide.bs.modal', function () {
        try {
            var active = document.activeElement;
            if (active && this.contains(active)) {
                active.blur();
            }
        } catch (e) {
            // no-op
        }
    });

    // Inicializar DataTable
    const table = $('#example').DataTable({
        ajax: "./controller/controllerAddUsuario.php?accion=listar",
        columns: [
            { data: 'id' },
            { data: 'nombre' },
            { data: 'email' },
            { data: 'usuario' },
            { data: 'rol' },
            { data: 'registro' },
            {
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-info detalle-btn" data-id="${row.id}" style="background-color: #cc8400;"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-warning editar-btn" data-id="${row.id}"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-success reporte-btn" data-id="${row.id}" style="background-color: #ffa500;"><i class="bi bi-file-pdf-fill"></i></button>
                            <button class="btn btn-sm btn-danger eliminar-btn" data-id="${row.id}"><i class="bi bi-trash"></i></button>
                        </div>`;
                },
                orderable: false,
                width: "160px"
            }
        ],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        },
        columnDefs: [{
            className: "text-center",
            targets: [0, 4, 5, 6]
        }],
        initComplete: function() {
            let $lengthContainer = $('#example').closest('.dataTables_wrapper').find('.dataTables_length');

            if ($lengthContainer.length === 0) {
                if ($('#example_length').length) {
                    $lengthContainer = $('#example_length');
                }
            }

            const filterHtml = `
                <label class="ms-3 small text-muted">Filtrar por:</label>
                <select class="form-select form-select-sm ms-2" id="filterRol" style="display:inline-block; width:auto;">
                    <option value="">Todos</option>
                    <option value="Cliente Contado">Cliente Contado</option>
                    <option value="Administrador">Administrador</option>
                    <option value="Artesano">Artesano</option>
                </select>
            `;

            $lengthContainer.append(filterHtml);

            const $filter = $('#filterRol');
            if ($filter.length) {
                $filter.css({
                    display: 'inline-block',
                    visibility: 'visible',
                    opacity: 1
                });
            }

            $('#filterRol').on('change', function() {
                const val = $(this).val();
                if (val === '') {
                    table.column(4).search('').draw();
                } else {
                    table.column(4).search('^' + $.fn.dataTable.util.escapeRegex(val) + '$', true, false).draw();
                }
            });
        }
    });

    // Asignar eventos
    asignarEventosFormularios(table);
    configurarLimpiezaModales();

    // Evento para el botón de reporte individual
    $(document).on('click', '.reporte-btn', function() {
        const id = $(this).data('id');
        const usuarioNombre = $(this).closest('tr').find('td:eq(1)').text();

        Swal.fire({
            title: 'Generar Reporte',
            text: `¿Deseas generar el reporte para "${usuarioNombre}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#eebc58ef',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, generar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(`./controller/controllerAddUsuario.php?accion=reporte&id=${id}`, '_blank');
            }
        });
    });

    // Evento para el botón de reporte general
    $(document).on('click', '.reporte-general', function() {
        const inputOptions = {
            '': 'Todos',
            'Cliente Contado': 'Cliente Contado',
            'Administrador': 'Administrador',
            'Artesano': 'Artesano'
        };

        Swal.fire({
            title: 'Generar Reporte de Usuarios',
            text: 'Selecciona el tipo de usuario para el reporte (o Todos):',
            input: 'select',
            inputOptions: inputOptions,
            inputPlaceholder: 'Selecciona tipo de usuario',
            showCancelButton: true,
            confirmButtonColor: '#cc8400',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Generar',
            cancelButtonText: 'Cancelar',
            customClass: {
                confirmButton: 'btn-naranja-custom'
            },
            didOpen: () => {
                const confirmButton = Swal.getConfirmButton();
                confirmButton.style.backgroundColor = '#cc8400';
                confirmButton.style.borderColor = '#cc8400';
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const rol = result.value || '';
                const url = './PDF/usuarioGeneral.php' + (rol ? '?rol=' + encodeURIComponent(rol) : '');
                window.open(url, '_blank');
            }
        });
    });

    // Toggle para mostrar/ocultar contraseña en modal AGREGAR
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'password') {
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        });
    }
});

function cargarDatosDetalle(id) {
    fetch(`./controller/controllerAddUsuario.php?accion=obtener&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const usuario = data.data;

                document.getElementById('detalleId').textContent = usuario.id;
                document.getElementById('detalleNombre').textContent = usuario.nombre;
                document.getElementById('detalleEmail').textContent = usuario.email;
                document.getElementById('detalleUsuario').textContent = usuario.usuario;
                document.getElementById('detalleRol').textContent = usuario.rol;
                document.getElementById('detalleFoto').textContent = usuario.foto_perfil || 'Sin foto';
                document.getElementById('detalleRegistro').textContent = usuario.registro;
                document.getElementById('detalleCreado').textContent = usuario.creado || 'N/A';
                document.getElementById('detalleActualizado').textContent = usuario.actualizado || 'N/A';

                const codigoBarras = `USR-${usuario.id}-${usuario.usuario}`;

                document.getElementById('detalleBarcode').innerHTML = `
                    <img src="./views/barcode.php?codigo=${encodeURIComponent(codigoBarras)}" 
                         alt="Código de barras" 
                         class="img-fluid mb-2"
                         style="max-width: 300px; border: 2px solid #dee2e6; padding: 10px; background: white;">
                    <p class="mb-0 text-muted small">
                        <strong>Código:</strong> ${codigoBarras}
                    </p>
                    <button class="btn btn-sm btn-primary mt-2" 
                            onclick="window.open('./views/barcode.php?codigo=${encodeURIComponent(codigoBarras)}', '_blank')">
                        <i class="bi bi-download"></i> Descargar Código
                    </button>
                `;

                $('#detallesModal').modal('show');
            }
        });
}

function cargarDatosEditar(id) {
    fetch(`./controller/controllerAddUsuario.php?accion=obtener&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const usuario = data.data;

                document.getElementById('editarId').value = usuario.id;
                document.getElementById('editarNombres').value = usuario.nombre;
                document.getElementById('editarEmail').value = usuario.email;
                document.getElementById('editarUsuario').value = usuario.usuario;
                document.getElementById('editarPassword').value = '';

                // 🔥 IMPORTANTE: Establecer el valor ANTES de mostrar el modal
                $('#editarRol').val(usuario.rol);

                // Mostrar el modal
                $('#editar').modal('show');
                
                // El selectpicker se inicializará automáticamente cuando se abra el modal
                // gracias al evento "shown.bs.modal"
            }
        });
}

function cargarDatosEliminar(id) {
    fetch(`./controller/controllerAddUsuario.php?accion=obtener&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const usuario = data.data;
                document.getElementById('deleteId').value = usuario.id;
                document.getElementById('deleteNombre').textContent = usuario.nombre;
                document.getElementById('deleteEmail').textContent = usuario.email;
                document.getElementById('deleteUsuario').textContent = usuario.usuario;
                document.getElementById('deleteRol').textContent = usuario.rol;
                document.getElementById('deleteRegistro').textContent = usuario.registro;
                document.getElementById('confirmarEliminacion').checked = false;

                $('#eliminar').modal('show');
            }
        });
}

function asignarEventosFormularios(table) {
    // Formulario agregar
    document.getElementById('usuarioForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        fetch("./controller/controllerAddUsuario.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Éxito', data.message, 'success');
                $('#agregar').modal('hide');
                this.reset();
                table.ajax.reload();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(err => Swal.fire('Error', 'Problema de conexión', 'error'));
    });

    // Formulario editar
    document.getElementById('editusuarioForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        Swal.fire({
            title: 'Guardando...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        fetch("./controller/controllerAddUsuario.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Éxito', data.message, 'success');
                $('#editar').modal('hide');
                table.ajax.reload();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(err => Swal.fire('Error', 'Problema de conexión', 'error'));
    });

    // Formulario eliminar
    document.getElementById('eliminarusuario').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        fetch("./controller/controllerAddUsuario.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Éxito', data.message, 'success');
                $('#eliminar').modal('hide');
                this.reset();
                table.ajax.reload();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        });
    });

    // Eventos de botones
    $('#example tbody').on('click', '.detalle-btn', function() {
        cargarDatosDetalle($(this).data('id'));
    });

    $('#example tbody').on('click', '.editar-btn', function() {
        cargarDatosEditar($(this).data('id'));
    });

    $('#example tbody').on('click', '.eliminar-btn', function() {
        cargarDatosEliminar($(this).data('id'));
    });
}

function configurarLimpiezaModales() {
    // Modal AGREGAR - Limpiar al cerrar
    document.getElementById('agregar').addEventListener('hidden.bs.modal', function() {
        document.getElementById('usuarioForm').reset();
    });

    // Modal EDITAR - Limpiar al cerrar
    document.getElementById('editar').addEventListener('hidden.bs.modal', function() {
        document.getElementById('editusuarioForm').reset();
    });

    // Modal ELIMINAR - Limpiar al cerrar
    document.getElementById('eliminar').addEventListener('hidden.bs.modal', function() {
        document.getElementById('eliminarusuario').reset();
    });
}
</script>
<style>
/* ============================================
   ESTILOS PARA BOOTSTRAP SELECT
   ============================================ */

/* 🔥 SOLUCIÓN: El selectpicker debe ocupar el 100% de su CONTENEDOR padre */
.bootstrap-select {
    width: 100% !important;
    max-width: 100% !important;
}

/* El botón toggle debe ocupar el 100% del contenedor */
.bootstrap-select .dropdown-toggle {
    width: 100% !important;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    padding: 0.6rem 1rem;
    transition: all 0.3s ease;
    text-align: left;
}

/* Dropdown menu: permitir que el plugin establezca el ancho adecuado en escritorio
   Evitar forzar 100% que hacía que el menú ocupara toda la pantalla. */
.bootstrap-select .dropdown-menu {
    width: auto !important;
    min-width: 180px !important;
    max-width: 720px !important;
    left: auto !important;
    right: auto !important;
    box-sizing: border-box;
    z-index: 3000 !important; /* mantener encima de modales/backdrop */
}

/* 🔥 IMPORTANTE: Cuando está dentro de un modal */
.modal-body .bootstrap-select {
    position: relative !important;
}

.modal-body .bootstrap-select .dropdown-menu {
    position: absolute !important;
    /* cuando el dropdown se inserte dentro del modal, ocupar el 100% del contenedor padre */
    width: 100% !important;
    max-width: 100% !important;
    left: 0 !important;
    right: auto !important;
    transform: none !important;
}

/* Focus styling */
.bootstrap-select .dropdown-toggle:focus {
    border-color: #E6A23C;
    box-shadow: 0 0 0 0.2rem rgba(230, 162, 60, 0.25);
    outline: none;
}

/* Estilo de items del dropdown */
.bootstrap-select .dropdown-menu {
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border: 1px solid #dee2e6;
    margin-top: 4px;
}

.bootstrap-select .dropdown-item {
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
}

.bootstrap-select .dropdown-item.active,
.bootstrap-select .dropdown-item:active {
    background-color: #E6A23C !important;
    color: white;
}

.bootstrap-select .dropdown-item:hover {
    background-color: #f8f9fa;
}

/* Search input dentro del dropdown */
.bootstrap-select .bs-searchbox {
    padding: 8px 12px;
}

.bootstrap-select .bs-searchbox .form-control {
    border-radius: 6px;
    border: 1px solid #dee2e6;
    padding: 0.5rem;
}

.bootstrap-select .bs-searchbox .form-control:focus {
    border-color: #E6A23C;
    box-shadow: 0 0 0 0.2rem rgba(230, 162, 60, 0.25);
}

/* Texto de "No se encontraron resultados" */
.bootstrap-select .no-results {
    padding: 0.5rem 1rem;
    color: #6c757d;
    font-style: italic;
}

/* ============================================
   ESTILOS PARA MODALES
   ============================================ */


.modal-content {
    overflow: visible !important;
}

.modal-header {
    border-radius: 15px 15px 0 0;
    padding: 1.2rem 1.5rem;
}

.modal-body {
    overflow: visible !important;
}

.form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #495057;
}

.input-group-text {
    border-right: none;
    background-color: #f8f9fa;
}

.input-group .form-control {
    border-left: none;
}

.input-group:focus-within .input-group-text {
    border-color: #86b7fe;
    background-color: #e7f1ff;
}

.input-group:focus-within .form-control {
    border-color: #86b7fe;
}

.btn {
    padding: 0.5rem 1.5rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.modal-footer {
    padding: 1rem 2rem 1.5rem;
    border-top: 1px solid #dee2e6;
}

/* ============================================
   ESTILOS ADICIONALES
   ============================================ */

/* Botón naranja personalizado para SweetAlert */
.btn-naranja-custom {
    background-color: #cc8400 !important;
    border-color: #cc8400 !important;
}

.btn-naranja-custom:hover,
.btn-naranja-custom:focus {
    background-color: #a66d00 !important;
    border-color: #a66d00 !important;
}

/* Animación del modal */
.modal.fade .modal-dialog {
    transition: transform 0.3s ease-out;
    transform: translate(0, -50px);
}

.modal.show .modal-dialog {
    transform: none;
}

/* ============================================
   FIX PARA EVITAR DUPLICACIÓN VISUAL
   ============================================ */

/* Asegurar que el select original esté oculto */
.bootstrap-select > select {
    position: absolute !important;
    bottom: 0;
    left: 50%;
    display: block !important;
    width: 0.5px !important;
    height: 100% !important;
    padding: 0 !important;
    opacity: 0 !important;
    border: none;
    z-index: -1 !important;
}

/* ============================================
   RESPONSIVE
   ============================================ */

@media (max-width: 768px) {
    .bootstrap-select .dropdown-menu {
        max-height: 250px;
    }
    
    .modal-body {
        padding: 1.5rem 1rem;
    }
}

/* ============================================
   MEJORAS VISUALES ADICIONALES
   ============================================ */

/* Input group hover effect */
.input-group {
    transition: all 0.3s ease;
}

/* Mensaje de validación */
.invalid-feedback {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
}

.valid-feedback {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #28a745;
}

/* Estilo para campos requeridos */
.form-label.required::after {
    content: " *";
    color: #dc3545;
}

/* Alert en modal eliminar */
.alert {
    border-radius: 8px;
    border-left: 4px solid;
}

.alert-warning {
    border-left-color: #ffc107;
    background-color: #fff3cd;
}

/* Checkbox de confirmación */
.form-check-input:checked {
    background-color: #E6A23C;
    border-color: #E6A23C;
}

.form-check-input:focus {
    border-color: #E6A23C;
    box-shadow: 0 0 0 0.2rem rgba(230, 162, 60, 0.25);
}
</style>