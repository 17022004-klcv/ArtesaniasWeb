 <link rel="stylesheet" href="./assets/css/usuarios.css">
 <div class="container" style=" margin-top: 2%;">
     <div class="d-flex justify-content-start mb-5 mt-3" style="gap: 10px;">
         <button type="button" id="btnAgregar" class="btn reporte-general" data-toggle="modal" data-target="#ReporteModal" style="background-color: #e6a23cd3;">
             <i class="bi bi-file-pdf-fill" aria-hidden="true"></i> Reporte General
         </button>
         <button type="button" id="btnAgregar" class="btn" data-toggle="modal" data-target="#agregar" style="background-color: #ffa600df;">
             <i class="bi bi-plus-circle-dotted" aria-hidden="true"></i> Registrar Producto
         </button>
     </div>
 </div>
 <hr>
 <hr class="mt-3" style="background-color: gray; width: 95%; position: center;">

 <div class="container table-responsive">
     <div class="container mb-1">

         <!-- Modal para agregar -->
         <div class="modal fade" id="agregar" tabindex="-1" aria-labelledby="agregarModalLabel" aria-hidden="true">
             <div class="modal-dialog modal-lg">
                 <div class="modal-content">
                     <!-- Header -->
                     <div class="modal-header text-white" style="background-color: #E6A23C;">
                         <h5 class="modal-title" id="agregarModalLabel">
                             <i class="bi bi-plus-circle-dotted"></i> Registrar Nuevo Producto Artesanal
                         </h5>
                         <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                         <style>
                             .custom-x {
                                 background: none;
                                 border: none;
                                 font-size: 2rem;
                                 /* tamaño de la X */
                                 font-weight: bold;
                                 /* la X será blanca */
                                 line-height: 1;
                                 cursor: pointer;
                             }
                         </style>
                     </div>

                     <!-- Body -->
                     <div class="modal-body">
                         <form action="./controller/controllerProducto.php" method="POST" id="productoForm" enctype="multipart/form-data">
                             <input type="hidden" name="accion" value="agregar">

                             <div class="row">
                                 <!-- Columna Izquierda -->
                                 <div class="col-md-6">
                                     <!-- Nombre -->
                                     <div class="form-group">
                                         <label for="nombreProducto">Nombre del Producto</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                             </div>
                                             <input type="text" class="form-control" id="nombreProducto" name="nombre" placeholder="Ej: Jarrón pintado a mano" required>
                                         </div>
                                     </div>

                                     <!-- Modelo -->
                                     <div class="form-group">
                                         <label for="modelo">Modelo</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text"><i class="bi bi-upc"></i></span>
                                             </div>
                                             <input type="text" class="form-control" id="modelo" name="modelo" placeholder="Ej: JR-2024">
                                         </div>
                                     </div>

                                     <!-- Marca -->
                                     <div class="form-group">
                                         <label for="marca">Marca / Artesano</label>
                                         <select id="marca" name="artesano" class="selectpicker form-control" data-live-search="true" title="Seleccionar artesano..." required>
                                             <option value="Nayik Bukele">Nayik Bukele</option>
                                             <option value="Karla Trigueros">Karla Trigueros</option>
                                             <option value="Francisco Anani">Francisco Anani</option>
                                         </select>
                                     </div>

                                     <!-- Categoría -->
                                     <div class="form-group">
                                         <label for="categoria">Categoría</label>
                                         <select id="categoria" name="categoria" class="selectpicker form-control" data-live-search="true" title="Seleccione categoría" required>
                                             <option value="accesorios">Accesorios</option>
                                             <option value="hogar">Hogar</option>
                                             <option value="ropa">Ropa</option>
                                             <option value="zapatos">Zapatos</option>
                                         </select>
                                     </div>
                                 </div>

                                 <!-- Columna Derecha -->
                                 <div class="col-md-6">
                                     <!-- Talla -->
                                     <div class="form-group">
                                         <label for="talla">Talla</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text"><i class="bi bi-rulers"></i></span>
                                             </div>
                                             <input type="text" class="form-control" name="talla" id="talla" placeholder="Ej: M, L, XL o único">
                                         </div>
                                     </div>

                                     <!-- Color -->
                                     <div class="form-group">
                                         <label for="color">Color</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text"><i class="bi bi-palette"></i></span>
                                             </div>
                                             <input type="text" class="form-control" name="color" id="color" placeholder="Ej: Azul, multicolor">
                                         </div>
                                     </div>

                                     <!-- Precio -->
                                     <div class="form-group">
                                         <label for="precio">Precio ($)</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                             </div>
                                             <input type="number" name="precio" class="form-control" id="precio" min="1" step="0.01" required>
                                         </div>
                                     </div>

                                     <!-- Stock -->
                                     <div class="form-group">
                                         <label for="stock">Stock Disponible</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                                             </div>
                                             <input type="number" name="stock" class="form-control" id="stock" min="10" value="10" required>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             <!-- Elementos fuera de las columnas -->
                             <div class="row">
                                 <div class="col-12">
                                     <!-- Detalles -->
                                     <div class="form-group">
                                         <label for="detalles">Detalles del producto</label>
                                         <textarea id="detalles" name="detalles" class="form-control"></textarea>
                                     </div>

                                     <!-- Imágenes -->
                                     <div class="form-group">
                                         <label for="imagenes">Imágenes del producto (Máx. 5 imágenes, 2MB c/u)</label>
                                         <input type="file"
                                             class="form-control"
                                             id="imagenes"
                                             name="imagenes[]"
                                             multiple
                                             accept="image/jpeg,image/png,image/jpg,image/webp"
                                             onchange="previewImages(this)">
                                         <small class="form-text text-muted">Formatos permitidos: JPG, PNG, WEBP</small>
                                         <div id="imagePreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                     </div>
                                 </div>
                             </div>

                             <!-- Footer -->
                             <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                 <button type="submit" class="btn btn-primary" style="background-color: #E6A23C;">
                                     <i class="bi bi-save"></i> Registrar Producto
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
                             <i class="bi bi-pencil"></i> Editar Producto Artesanal
                         </h5>
                         <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                     </div>

                     <!-- Body -->
<div class="modal-body">
    <form action="./controller/controllerProducto.php" method="POST" id="editproductoForm" enctype="multipart/form-data">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" id="editarId">
        <input type="hidden" id="imagenesEliminar" name="imagenesEliminar" value="">

        <div class="row">
            <!-- Columna Izquierda -->
            <div class="col-md-6">
                <!-- Nombre -->
                <div class="form-group">
                    <label for="editarnombreProducto">Nombre del Producto</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                        </div>
                        <input type="text" class="form-control" name="nombre" id="editarnombreProducto" placeholder="Ej: Jarrón pintado a mano" required>
                    </div>
                </div>

                <!-- Modelo -->
                <div class="form-group">
                    <label for="editarmodelo">Modelo</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-upc"></i></span>
                        </div>
                        <input type="text" name="modelo" class="form-control" id="editarmodelo" placeholder="Ej: JR-2024">
                    </div>
                </div>

                <!-- Marca -->
                <div class="form-group">
                    <label for="editarmarca">Marca / Artesano</label>
                    <select id="editarmarca" name="artesano" class="selectpicker form-control" data-live-search="true" title="Seleccionar artesano..." required>
                        <option value="Nayik Bukele">Nayik Bukele</option>
                        <option value="Karla Trigueros">Karla Trigueros</option>
                        <option value="Francisco Anani">Francisco Anani</option>
                    </select>
                </div>

                <!-- Categoría -->
                <div class="form-group">
                    <label for="editarcategoria">Categoría</label>
                    <select id="editarcategoria" name="categoria" class="selectpicker form-control" data-live-search="true" title="Seleccione categoría" required>
                        <option value="accesorios">Accesorios</option>
                        <option value="hogar">Hogar</option>
                        <option value="ropa">Ropa</option>
                        <option value="zapatos">Zapatos</option>
                    </select>
                </div>
            </div>

            <!-- Columna Derecha -->
            <div class="col-md-6">
                <!-- Talla -->
                <div class="form-group">
                    <label for="editartalla">Talla</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-rulers"></i></span>
                        </div>
                        <input type="text" name="talla" class="form-control" id="editartalla" placeholder="Ej: M, L, XL o único">
                    </div>
                </div>

                <!-- Color -->
                <div class="form-group">
                    <label for="editarcolor">Color</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-palette"></i></span>
                        </div>
                        <input type="text" class="form-control" name="color" id="editarcolor" placeholder="Ej: Azul, multicolor">
                    </div>
                </div>

                <!-- Precio -->
                <div class="form-group">
                    <label for="editarprecio">Precio ($)</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                        </div>
                        <input type="number" name="precio" class="form-control" id="editarprecio" min="1" step="0.01" required>
                    </div>
                </div>

                <!-- Stock -->
                <div class="form-group">
                    <label for="editarstock">Stock Disponible</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                        </div>
                        <input type="number" name="stock" class="form-control" id="editarstock" min="10" value="10" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Elementos fuera de las columnas -->
        <div class="row">
            <div class="col-12">
                <!-- Detalles -->
                <div class="form-group">
                    <label for="editardetalles">Detalles del producto</label>
                    <textarea id="editardetalles" name="detalles" class="form-control"></textarea>
                </div>

                <!-- SECCIÓN DE IMÁGENES -->
                <div class="form-group">
                    <hr>
                    <h6><i class="bi bi-images"></i> Gestión de Imágenes</h6>

                    <!-- Imágenes actuales -->
                    <label>Imágenes actuales</label>
                    <div id="imagenesActuales" class="d-flex flex-wrap gap-2 mb-3 p-2 border rounded" style="min-height: 100px; background-color: #f8f9fa;"></div>

                    <!-- Agregar nuevas imágenes -->
                    <label for="nuevasImagenes">
                        <i class="bi bi-plus-circle"></i> Agregar nuevas imágenes (Máx. 5 imágenes, 2MB c/u)
                    </label>
                    <input type="file"
                        class="form-control"
                        id="nuevasImagenes"
                        name="imagenes[]"
                        multiple
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        onchange="previewImages(this, 'editImagePreview')">
                    <small class="form-text text-muted">Formatos permitidos: JPG, PNG, WEBP</small>

                    <!-- Preview de nuevas imágenes -->
                    <div id="editImagePreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                </div>
            </div>
        </div>

                     <!-- Footer -->
                     <div class="modal-footer">
                         <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                         <button type="submit" class="btn btn-warning">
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
                         <i class="bi bi-trash3"></i> Eliminar Producto
                     </h5>
                     <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                 </div>

                 <form action="./controller/controllerProducto.php" method="POST" id="eliminarproducto">
                     <input type="hidden" name="accion" value="eliminar">
                     <input type="hidden" name="id" id="deleteId">

                     <div class="modal-body">
                         <div class="alert alert-warning">
                             <i class="bi bi-exclamation-triangle"></i> Esta acción no se puede deshacer
                         </div>
                         <p>¿Estás seguro de eliminar este producto?</p>
                         <ul id="deleteInfo">
                             <li><strong>Producto:</strong> <span id="deleteNombre"></span></li>
                             <li><strong>Modelo:</strong> <span id="deleteModelo"></span></li>
                             <li><strong>Artesano:</strong> <span id="deleteArtesano"></span></li>
                             <li><strong>Categoría:</strong> <span id="deleteCategoria"></span></li>
                             <li><strong>Talla:</strong> <span id="deleteTalla"></span></li>
                             <li><strong>Color:</strong> <span id="deleteColor"></span></li>
                             <li><strong>Precio:</strong> $<span id="deletePrecio"></span></li>
                             <li><strong>Stock:</strong> <span id="deleteStock"></span></li>
                         </ul>
                         <div class="form-check mt-3">
                             <input class="form-check-input" type="checkbox" id="confirmarEliminacion" required>
                             <label class="form-check-label" for="confirmarEliminacion">
                                 Confirmo que quiero eliminar este producto
                             </label>
                         </div>
                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                         <button type="submit" class="btn btn-danger">
                             <i class="bi bi-trash"></i> Eliminar Producto
                         </button>
                     </div>
                 </form>
             </div>
         </div>
     </div>
     <!-- modal de detalles producto-->
     <div class="modal fade" id="detallesModal" tabindex="-1">
         <div class="modal-dialog modal-lg">
             <div class="modal-content">
                 <div class="modal-header bg-warning text-white">
                     <h5 class="modal-title"><i class="bi bi-eye"></i> Detalles del Producto</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                 </div>
                 <div class="modal-body d-flex ">
                     <div class="container">
                         <p><b>Nombre:</b> <span id="detalleNombre"></span></p>
                         <p><b>Modelo:</b> <span id="detalleModelo"></span></p>
                         <p><b>Categoría:</b> <span id="detalleCategoria"></span></p>
                     </div>
                     <div class="container">
                         <p><b>Precio:</b> $<span id="detallePrecio"></span></p>
                         <p><b>Stock:</b> <span id="detalleStock"></span></p>
                         <p><b>Detalles:</b> <span id="detalleDescripcion"></span></p>

                     </div>
                 </div>
                 <div class="modal-body " style="margin-top: -2rem;">
                     <div class="container">
                         <p><b>Imagenes:</b></p>
                         <div id="detalleImagen"></div>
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

 <div class="container">
     <table id="example" class="table table-striped table-bordered">
         <thead>
             <tr class="fila">
                 <th>ID</th>
                 <th>Nombre</th>
                 <th>Modelo</th>
                 <th>Categoría</th>
                 <th>Talla</th>
                 <th>Precio</th>
                 <th>Stock</th>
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
                 <th>Modelo</th>
                 <th>Categoría</th>
                 <th>Talla</th>
                 <th>Precio</th>
                 <th>Stock</th>
                 <th>Acciones</th>
             </tr>
         </tfoot>
     </table>
 </div>
 </div>

 <!-- CKEditor -->
 <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>

 <script>
     document.addEventListener('DOMContentLoaded', function() {
    
    // 🔥 NO inicializar globalmente - solo en eventos de modal
    
    // Inicializar CKEditor
    if (typeof CKEDITOR !== 'undefined') {
        CKEDITOR.replace('detalles');
        CKEDITOR.replace('editardetalles');
    }

    // 🔥 MODAL AGREGAR - Inicializar selectpicker cuando se ABRE
    $("#agregar").on("shown.bs.modal", function() {
        // Solo refrescar las instancias ya inicializadas (evita recrearlas y duplicados)
        setTimeout(function() {
            if ($('#marca').data('selectpicker')) $('#marca').selectpicker('refresh');
            if ($('#categoria').data('selectpicker')) $('#categoria').selectpicker('refresh');
        }, 60);
    });

    // 🔥 MODAL EDITAR - Inicializar selectpicker cuando se ABRE
    $("#editar").on("shown.bs.modal", function() {
        // Solo refrescar las instancias ya inicializadas (evita recrearlas y duplicados)
        setTimeout(function() {
            if ($('#editarmarca').data('selectpicker')) $('#editarmarca').selectpicker('refresh');
            if ($('#editarcategoria').data('selectpicker')) $('#editarcategoria').selectpicker('refresh');
        }, 60);
    });

    // Limpiar al CERRAR los modales
    $("#agregar").on("hidden.bs.modal", function() {
        // No destruimos la instancia global; solo limpiamos opciones dinámicas si se añadieron
        $('#marca option[data-dynamic="1"]').remove();
        $('#categoria option[data-dynamic="1"]').remove();
    });
    // Remover opciones dinámicas añadidas en modal agregar si las hubiera
    $("#agregar").on("hidden.bs.modal", function() {
        $('#marca option[data-dynamic="1"]').remove();
        $('#categoria option[data-dynamic="1"]').remove();
    });
    $("#editar").on("hidden.bs.modal", function() {
        // Limpiar opciones dinámicas añadidas temporalmente
        $('#editarmarca option[data-dynamic="1"]').remove();
        $('#editarcategoria option[data-dynamic="1"]').remove();
    });

    // Remover opciones dinámicas añadidas en modal editar
    $("#editar").on("hidden.bs.modal", function() {
        $('#editarmarca option[data-dynamic="1"]').remove();
        $('#editarcategoria option[data-dynamic="1"]').remove();
    });

    // Prevenir warnings de aria-hidden
    $("#agregar, #editar, #eliminar").on('hide.bs.modal', function() {
        try {
            var active = document.activeElement;
            if (active && this.contains(active)) {
                active.blur();
            }
        } catch (e) {
            // ignore
        }
    });

    // Inicializar DataTable
    const table = $('#example').DataTable({
        "ajax": "./controller/controllerProducto.php?accion=listar",
        "columns": [
            { "data": "id" },
            { "data": "nombre" },
            { "data": "modelo" },
            { "data": "categoria" },
            { "data": "talla" },
            { "data": "precio", "render": data => `$${parseFloat(data).toFixed(2)}` },
            { "data": "stock" },
            {
                "data": null,
                "render": function(data, type, row) {
                    return `
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-info detalle-btn" data-id="${row.id}" title="Ver detalles" style="background-color: #cc8400;">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning editar-btn" data-id="${row.id}" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-info reporte-btn" data-id="${row.id}" title="Reporte" style="background-color: #ffa500;">
                                <i class="bi bi-file-pdf-fill fs-8" style="color: #fff;"></i>
                            </button>
                            <button class="btn btn-sm btn-danger eliminar-btn" data-id="${row.id}" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>`;
                },
                "width": "140px",
                "orderable": false
            }
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
        },
        "columnDefs": [{
            "className": "text-center",
            "targets": [0, 4, 5, 6, 7]
        }],
        initComplete: function() {
            let $lengthContainer = $('#example').closest('.dataTables_wrapper').find('.dataTables_length');

            if ($lengthContainer.length === 0) {
                if ($('#example_length').length) {
                    $lengthContainer = $('#example_length');
                }
            }

            const filterHtml = `
                <label class="ms-3 small text-muted">Categoria:</label>
                <select class="form-select form-select-sm ms-2" id="filterCategoria" style="display:inline-block; width:auto;">
                    <option value="">Todos</option>
                    <option value="accesorios">Accesorios</option>
                    <option value="hogar">Hogar</option>
                    <option value="ropa">Ropa</option>
                    <option value="zapatos">Zapatos</option>
                </select>
            `;

            $lengthContainer.append(filterHtml);

            const $filter = $('#filterCategoria');
            if ($filter.length) {
                $filter.css({
                    display: 'inline-block',
                    visibility: 'visible',
                    opacity: 1
                });
            }

            $('#filterCategoria').on('change', function() {
                const val = $(this).val();
                if (val === '') {
                    table.column(3).search('').draw();
                } else {
                    table.column(3).search('^' + $.fn.dataTable.util.escapeRegex(val) + '$', true, false).draw();
                }
            });
        }
    });

    asignarEventosFormularios(table);
    configurarLimpiezaModales();

    // Evento para el botón de reporte individual
    $(document).on('click', '.reporte-btn', function() {
        const id = $(this).data('id');
        const productoNombre = $(this).closest('tr').find('td:eq(1)').text();

        Swal.fire({
            title: 'Generar Reporte',
            text: `¿Deseas generar el reporte para "${productoNombre}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#eebc58ef',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, generar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(`./controller/controllerProducto.php?accion=reporte&id=${id}`, '_blank');
            }
        });
    });

    // Evento para el botón de reporte general
    $(document).on('click', '.reporte-general', function() {
        const inputOptions = {
            '': 'Todos',
            'Accesorios': 'Accesorios',
            'Hogar': 'Hogar',
            'Ropa': 'Ropa',
            'Zapatos': 'Zapatos',
            'Joyeria': 'Joyería'
        };

        Swal.fire({
            title: 'Generar Reporte',
            text: 'Selecciona la categoría para el reporte (o Todos):',
            input: 'select',
            inputOptions: inputOptions,
            inputPlaceholder: 'Selecciona categoría',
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
                const categoria = result.value || '';
                const url = './PDF/productoGeneral.php' + (categoria ? '?categoria=' + encodeURIComponent(categoria) : '');
                window.open(url, '_blank');
            }
        });
    });
});

// 🔥 FUNCIONES AUXILIARES
function previewImages(input, previewId = 'imagePreview') {
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';

    if (input.files && input.files.length > 0) {
        if (input.files.length > 5) {
            Swal.fire('Error', 'Máximo 5 imágenes permitidas', 'error');
            input.value = '';
            return;
        }

        Array.from(input.files).forEach((file, index) => {
            if (file.size > 5000000) {
                Swal.fire('Error', `"${file.name}" supera los 5MB`, 'error');
                input.value = '';
                preview.innerHTML = '';
                return;
            }

            if (!file.type.match('image.*')) {
                Swal.fire('Error', `"${file.name}" no es una imagen válida`, 'error');
                input.value = '';
                preview.innerHTML = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'position-relative';
                div.style.cssText = 'display: inline-block;';
                div.innerHTML = `
                    <img src="${e.target.result}" 
                         class="img-thumbnail" 
                         style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #28a745; border-radius: 8px;">
                    <button type="button" 
                            class="btn btn-danger btn-sm position-absolute top-0 end-0"
                            onclick="removePreviewImage('${input.id}', ${index}, '${previewId}')"
                            style="padding: 2px 6px; margin: 2px; border-radius: 50%;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <small class="d-block text-center badge bg-success mt-1" style="font-size: 0.65rem;">
                        NUEVA
                    </small>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}

// Inicializar los selectpickers UNA sola vez al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    try {
        const initIfNeeded = selector => {
            const $el = $(selector);
            if ($el.length && !$el.data('selectpicker')) {
                $el.selectpicker({
                    liveSearch: true,
                    style: 'btn-light',
                    size: 5,
                    width: '100%',
                    container: 'body'
                });
            }
        };

        initIfNeeded('#marca');
        initIfNeeded('#categoria');
        initIfNeeded('#editarmarca');
        initIfNeeded('#editarcategoria');
    } catch (e) {
        // ignore if plugin not loaded yet
        console.warn('selectpicker init skipped:', e && e.message);
    }
});

function removePreviewImage(inputId, indexToRemove, previewId) {
    const input = document.getElementById(inputId);
    if (!input || !input.files) return;

    const dt = new DataTransfer();
    Array.from(input.files).forEach((file, index) => {
        if (index !== indexToRemove) {
            dt.items.add(file);
        }
    });

    input.files = dt.files;
    previewImages(input, previewId);
}

function marcarImagenParaEliminar(nombreImagen, button) {
    Swal.fire({
        title: '¿Eliminar imagen?',
        text: 'Se eliminará al guardar los cambios',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const input = document.getElementById('imagenesEliminar');
            let imagenes = input.value ? input.value.split(',') : [];

            if (!imagenes.includes(nombreImagen)) {
                imagenes.push(nombreImagen);
                input.value = imagenes.filter(img => img).join(',');
            }

            const imgContainer = button.closest('.position-relative');
            imgContainer.style.transition = 'opacity 0.3s, transform 0.3s';
            imgContainer.style.opacity = '0';
            imgContainer.style.transform = 'scale(0.8)';

            setTimeout(() => {
                imgContainer.remove();
                const imagenesActuales = document.getElementById('imagenesActuales');
                if (imagenesActuales.children.length === 0) {
                    imagenesActuales.innerHTML = '<p class="text-muted m-2">No hay imágenes actuales</p>';
                }
            }, 300);

            Swal.fire({
                icon: 'info',
                title: 'Imagen marcada',
                text: 'Se eliminará al guardar',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        }
    });
}

function cargarDatosDetalle(id) {
    fetch(`./controller/controllerProducto.php?accion=obtener&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const producto = data.data;

                document.getElementById('detalleNombre').textContent = producto.nombre;
                document.getElementById('detalleModelo').textContent = producto.modelo;
                document.getElementById('detalleCategoria').textContent = producto.categoria;
                document.getElementById('detallePrecio').textContent = parseFloat(producto.precio).toFixed(2);
                document.getElementById('detalleStock').textContent = producto.stock;

                const imagenes = JSON.parse(producto.imagenes || '[]');
                let htmlImagenes = imagenes.length > 0 ?
                    imagenes.map(img => `
                        <img src="./uploads/${img}" 
                             alt="Imagen" 
                             class="img-thumbnail me-2" 
                             style="width: 150px; height: 150px; object-fit: cover; cursor: pointer;"
                             onclick="window.open('./uploads/${img}', '_blank')">
                    `).join('') :
                    '<p class="text-muted">Sin imágenes</p>';

                const codigoBarras = `${producto.id}-${producto.modelo || 'PROD'}`;

                document.getElementById('detalleDescripcion').innerHTML = producto.detalles || 'Sin detalles';

                document.getElementById('detalleImagen').innerHTML = `
                    <div class="d-flex flex-wrap gap-2">${htmlImagenes}</div>
                    
                    <div class="mt-4 p-3 border rounded bg-light text-center">
                        <h6 class="mb-3"><i class="bi bi-upc-scan"></i> Código de Barras</h6>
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
                    </div>
                `;

                $('#detallesModal').modal('show');
            }
        });
}

// 🔥 CARGAR DATOS EDITAR - CORREGIDO
function cargarDatosEditar(id) {
    fetch(`./controller/controllerProducto.php?accion=obtener&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const producto = data.data;

                // Llenar campos básicos
                document.getElementById('editarId').value = producto.id;
                document.getElementById('editarnombreProducto').value = producto.nombre;
                document.getElementById('editarmodelo').value = producto.modelo;
                document.getElementById('editartalla').value = producto.talla || '';
                document.getElementById('editarcolor').value = producto.color || '';
                document.getElementById('editarprecio').value = producto.precio;
                document.getElementById('editarstock').value = producto.stock;

                // 🔥 IMPORTANTE: Establecer valores en los <select> ANTES de mostrar el modal
                // Asegurar que la opción exista (coincidencia por value o por texto, insensible a mayúsculas)
                function ensureOptionExists($select, value) {
                    if (value === null || value === undefined) return null;
                    const valStr = String(value).trim();
                    if (valStr === '') return null;

                    // Buscar coincidencia exacta por value
                    let $opt = $select.find('option').filter(function() { return String($(this).val()).trim() === valStr; });
                    if ($opt.length) return $opt.first().val();

                    // Buscar coincidencia por texto (insensible a mayúsculas)
                    $opt = $select.find('option').filter(function() { return String($(this).text()).toLowerCase().trim() === valStr.toLowerCase(); });
                    if ($opt.length) return $opt.first().val();

                    // No existe: comprobar si ya añadimos una dinámica igual
                    $opt = $select.find('option[data-dynamic="1"]').filter(function() { return String($(this).val()).trim() === valStr; });
                    if ($opt.length) return $opt.first().val();

                    // Añadir opción dinámica (se limpiará al cerrar el modal)
                    const safeVal = $('<div>').text(valStr).html();
                    const safeText = $('<div>').text(valStr).html();
                    $select.append(`<option value="${safeVal}" data-dynamic="1">${safeText}</option>`);
                    return valStr;
                }

                const marcaVal = ensureOptionExists($('#editarmarca'), producto.artesano);
                if (marcaVal !== null) {
                    // Usar selectpicker API para setear valor y refrescar
                    if ($('#editarmarca').data('selectpicker')) {
                        $('#editarmarca').selectpicker('val', marcaVal);
                        $('#editarmarca').selectpicker('refresh');
                    } else {
                        $('#editarmarca').val(marcaVal);
                    }
                }

                const categoriaVal = ensureOptionExists($('#editarcategoria'), producto.categoria);
                if (categoriaVal !== null) {
                    if ($('#editarcategoria').data('selectpicker')) {
                        $('#editarcategoria').selectpicker('val', categoriaVal);
                        $('#editarcategoria').selectpicker('refresh');
                    } else {
                        $('#editarcategoria').val(categoriaVal);
                    }
                }

                // CKEditor
                if (CKEDITOR.instances['editardetalles']) {
                    CKEDITOR.instances['editardetalles'].setData(producto.detalles || '');
                }

                // Imágenes actuales
                const imagenesActuales = document.getElementById('imagenesActuales');
                imagenesActuales.innerHTML = '';

                let imagenes = [];
                try {
                    imagenes = JSON.parse(producto.imagenes || '[]');
                } catch (e) {
                    imagenes = [];
                }

                if (imagenes.length > 0) {
                    imagenes.forEach((img) => {
                        const div = document.createElement('div');
                        div.className = 'position-relative';
                        div.style.cssText = 'display: inline-block;';
                        div.innerHTML = `
                            <img src="./uploads/${img}" 
                                 class="img-thumbnail" 
                                 style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #dee2e6; border-radius: 8px;"
                                 title="${img}">
                            <button type="button" 
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                    onclick="marcarImagenParaEliminar('${img}', this)"
                                    style="padding: 2px 6px; margin: 2px; border-radius: 50%;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        `;
                        imagenesActuales.appendChild(div);
                    });
                } else {
                    imagenesActuales.innerHTML = '<p class="text-muted m-2">No hay imágenes</p>';
                }

                // Limpiar campos de nuevas imágenes
                document.getElementById('nuevasImagenes').value = '';
                document.getElementById('editImagePreview').innerHTML = '';
                document.getElementById('imagenesEliminar').value = '';

                // 🔥 Mostrar modal (el selectpicker se inicializará automáticamente con el evento shown.bs.modal)
                $('#editar').modal('show');
            }
        });
}

function cargarDatosEliminar(id) {
    fetch(`./controller/controllerProducto.php?accion=obtener&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const producto = data.data;
                document.getElementById('deleteId').value = producto.id;
                document.getElementById('deleteNombre').textContent = producto.nombre;
                document.getElementById('deleteModelo').textContent = producto.modelo || 'N/A';
                document.getElementById('deleteArtesano').textContent = producto.artesano || 'N/A';
                document.getElementById('deleteCategoria').textContent = producto.categoria || 'N/A';
                document.getElementById('deleteTalla').textContent = producto.talla || 'N/A';
                document.getElementById('deleteColor').textContent = producto.color || 'N/A';
                document.getElementById('deletePrecio').textContent = parseFloat(producto.precio).toFixed(2);
                document.getElementById('deleteStock').textContent = producto.stock;
                document.getElementById('confirmarEliminacion').checked = false;

                $('#eliminar').modal('show');
            }
        });
}

function asignarEventosFormularios(table) {
    // Formulario agregar
    document.getElementById('productoForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        if (CKEDITOR.instances['detalles']) {
            formData.set('detalles', CKEDITOR.instances['detalles'].getData());
        }

        fetch("./controller/controllerProducto.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Éxito', data.message, 'success');
                    $('#agregar').modal('hide');
                    this.reset();
                    document.getElementById('imagePreview').innerHTML = '';
                    table.ajax.reload();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(err => Swal.fire('Error', 'Problema de conexión', 'error'));
    });

    // Formulario editar
    document.getElementById('editproductoForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        if (CKEDITOR.instances['editardetalles']) {
            formData.set('detalles', CKEDITOR.instances['editardetalles'].getData());
        }

        Swal.fire({
            title: 'Guardando...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        fetch("./controller/controllerProducto.php", {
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
    document.getElementById('eliminarproducto').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        fetch("./controller/controllerProducto.php", {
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
    // Modal AGREGAR
    document.getElementById('agregar').addEventListener('hidden.bs.modal', function() {
        document.getElementById('productoForm').reset();
        document.getElementById('imagePreview').innerHTML = '';

        if (CKEDITOR.instances['detalles']) {
            CKEDITOR.instances['detalles'].setData('');
        }
    });

    // Modal EDITAR
    document.getElementById('editar').addEventListener('hidden.bs.modal', function() {
        document.getElementById('editproductoForm').reset();
        document.getElementById('editImagePreview').innerHTML = '';
        document.getElementById('imagenesEliminar').value = '';
        document.getElementById('imagenesActuales').innerHTML = '';

        if (CKEDITOR.instances['editardetalles']) {
            CKEDITOR.instances['editardetalles'].setData('');
        }
    });

    // Modal ELIMINAR
    document.getElementById('eliminar').addEventListener('hidden.bs.modal', function() {
        document.getElementById('eliminarproducto').reset();
    });
}
 </script>

 <style>
     .btn-naranja-custom {
         background-color: #cc8400 !important;
         border-color: #cc8400 !important;
     }

     .btn-naranja-custom:hover,
     .btn-naranja-custom:focus {
         background-color: #a66d00 !important;
         border-color: #a66d00 !important;
     }
 </style>