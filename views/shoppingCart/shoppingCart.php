<main class=" bg-light py-5">
    <div class="container px-4">
        <div class="container row g-4 p-4">
            <!-- Carrito de Compras -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="h4 mb-0 fw-normal text-dark">Carrito de Compras</h2>
                            <span class="text-muted fs-6" id="itemsCount">3 Artículos</span>
                        </div>

                        <!-- Header de la tabla -->
                        <div class="row d-none d-md-flex text-muted small text-uppercase fw-bold border-bottom pb-3 mb-3" style="font-size: 0.813rem; letter-spacing: 0.5px;">
                            <div class="col-md-5">DETALLES DEL PRODUCTO</div>
                            <div class="col-md-3 text-center">CANTIDAD</div>
                            <div class="col-md-2 text-center">PRECIO</div>
                            <div class="col-md-2 text-center">TOTAL</div>
                        </div>

                        <!-- Lista de productos -->
                        <div id="cartItems" class="cart-items" style="min-height: 400px;">
                            <!-- Los productos se cargarán dinámicamente aquí -->
                        </div>

                        <a href="/artesanias/index.php?ruta=./views/productos/productos" class="btn btn-link text-decoration-none px-0 mt-4 d-inline-flex align-items-center" style="color: #5b68e8;">
                            <i class="bi bi-arrow-left me-2 mr-2"></i> Continuar Comprando
                        </a>
                    </div>
                </div>
            </div>

            <!-- Resumen de Orden -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0" style="background-color: #fff;">
                    <div class="card-body p-4">
                        <h3 class="h5 mb-4 fw-normal text-dark">Resumen del Pedido</h3>

                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted small">ARTÍCULOS <span id="summaryItemsCount">3</span></span>
                            <span class="fw-medium" id="summaryItemsTotal">$457.98</span>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small text-uppercase text-muted fw-bold mb-2" style="font-size: 0.813rem; letter-spacing: 0.5px;">ENVÍO</label>
                            <select id="shippingSelect" class="form-select" style="padding: 0.875rem; border-color: #d1d5db;">
                                <option value="5.00">Cargo Express - $5.00</option>
                                <option value="10.00">AliExpress - $10.00</option>
                                <option value="0">Envío Gratis - $0.00</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4 mb-4 fw-bold" style="font-size: 1.063rem;">
                            <span>COSTO TOTAL</span>
                            <span id="totalCost">$462.98</span>
                        </div>

                        <button class="btn w-100 text-white fw-bold py-3" style="background-color: #f3b842d9;; border: none; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.938rem;">
                            FINALIZAR COMPRA
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- JS libraries loaded globally in php/links/links.php -->

<style>
    /* Estilos adicionales para mantener el diseño */
    .card {
        border-radius: 8px;
    }

    .cart-items .cart-item {
        padding: 2rem 0;
        border-bottom: 1px solid #ecf0f1;
        
    }

    .cart-items .cart-item:last-child {
        border-bottom: none;
    }

    .product-image {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e8e8e8;
        margin-right: 20px;
    }

    .product-platform {
        color: #e74c3c;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .product-remove {
        color: #95a5a6;
        font-size: 0.875rem;
        text-decoration: none;
        transition: color 0.2s;
    }

    .product-remove:hover {
        color: #e74c3c;
    }

    .quantity-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #d1d5db;
        background: white;
        cursor: pointer;
        border-radius: 4px;
        font-size: 1.125rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        color: #6b7280;
    }

    .quantity-btn:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    .quantity-input {
        width: 45px;
        text-align: center;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 0.375rem;
        font-size: 0.938rem;
        color: #2c3e50;
    }

    .btn:hover {
        opacity: 0.9;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cart-items .row > div:not(:first-child) {
            margin-top: 0.75rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        // Cargar productos del carrito
        cargarCarrito();

        // Cambio en envío
        $('#shippingSelect').on('change', function() {
            calcularTotales();
        });

        // Checkout
        $('.btn-primary, .btn.w-100').on('click', function() {
            Swal.fire({
                icon: 'success',
                title: '¡Pedido realizado!',
                text: 'Su orden ha sido procesada exitosamente',
                confirmButtonColor: '#5b68e8'
            });
        });
    });

    function cargarCarrito() {
        // Simulación de datos - Reemplaza esto con tu llamada AJAX real
        const productos = [{
                id: 1,
                nombre: 'Collar Artesanal',
                plataforma: 'Joyeria Mujer',
                imagen: './assets/img/product1.jpg',
                cantidad: 2,
                precio: 44.00
            },
            {
                id: 2,
                nombre: 'Camisa de Manta',
                plataforma: 'Ropa',
                imagen: './assets/img/camisa1.jpg',
                cantidad: 1,
                precio: 249.99
            },
            {
                id: 3,
                nombre: 'Zapato de Mimbre',
                plataforma: 'Zapato',
                imagen: './assets/img/zapato3.jpg',
                cantidad: 1,
                precio: 119.99
            }
        ];

        // Llamada AJAX real (comentada)
        /*
        $.ajax({
            url: './controller/controllerCarrito.php?accion=listar',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    renderizarCarrito(data.productos);
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'No se pudo cargar el carrito', 'error');
            }
        });
        */

        // Usar datos de simulación
        renderizarCarrito(productos);
    }

    function renderizarCarrito(productos) {
        const container = $('#cartItems');
        container.empty();

        if (productos.length === 0) {
            container.html('<div class="text-center p-5"><p class="text-muted">Tu carrito está vacío</p></div>');
            return;
        }

        productos.forEach(producto => {
            const total = (producto.precio * producto.cantidad).toFixed(2);

            const html = `
                <div class="row align-items-center cart-item" data-id="${producto.id}">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <div class="d-flex align-items-center">
                            <img src="${producto.imagen}" alt="${producto.nombre}" class="product-image me-3">
                            <div>
                                <h5 class="mb-2 fw-medium" style="font-size: 1.063rem;">${producto.nombre}</h5>
                                <div class="product-platform mb-2">${producto.plataforma}</div>
                                <a href="#" class="product-remove" onclick="eliminarProducto(${producto.id}); return false;">Eliminar</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-center gap-2">
                            <button class="quantity-btn" onclick="cambiarCantidad(${producto.id}, -1)">−</button>
                            <input type="text" class="quantity-input" value="${producto.cantidad}" readonly>
                            <button class="quantity-btn" onclick="cambiarCantidad(${producto.id}, 1)">+</button>
                        </div>
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0 text-center fw-medium" style="font-size: 1.063rem;">$${producto.precio.toFixed(2)}</div>
                    <div class="col-md-2 text-center fw-medium" style="font-size: 1.063rem;">$${total}</div>
                </div>
            `;

            container.append(html);
        });

        actualizarContadores(productos);
        calcularTotales(productos);
    }

    function cambiarCantidad(id, cambio) {
        // Aquí harías la llamada AJAX para actualizar la cantidad
        /*
        $.ajax({
            url: './controller/controllerCarrito.php',
            method: 'POST',
            data: {
                accion: 'actualizar',
                id: id,
                cambio: cambio
            },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    cargarCarrito();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'No se pudo actualizar la cantidad', 'error');
            }
        });
        */

        // Simulación
        Swal.fire({
            icon: 'success',
            title: 'Cantidad actualizada',
            timer: 1000,
            showConfirmButton: false
        }).then(() => {
            cargarCarrito();
        });
    }

    function eliminarProducto(id) {
        Swal.fire({
            title: '¿Eliminar producto?',
            text: "Este producto será removido del carrito",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#95a5a6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Aquí harías la llamada AJAX para eliminar
                /*
                $.ajax({
                    url: './controller/controllerCarrito.php',
                    method: 'POST',
                    data: {
                        accion: 'eliminar',
                        id: id
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Producto eliminado',
                                timer: 1000,
                                showConfirmButton: false
                            }).then(() => {
                                cargarCarrito();
                            });
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudo eliminar el producto', 'error');
                    }
                });
                */

                // Simulación
                Swal.fire({
                    icon: 'success',
                    title: 'Producto eliminado',
                    timer: 1000,
                    showConfirmButton: false
                }).then(() => {
                    cargarCarrito();
                });
            }
        });
    }

    function actualizarContadores(productos) {
        const totalItems = productos.length;
        $('#itemsCount').text(`${totalItems} Artículo${totalItems !== 1 ? 's' : ''}`);
        $('#summaryItemsCount').text(totalItems);
    }

    function calcularTotales(productos) {
        // Calcular subtotal de los productos
        let subtotal = 0;
        if (productos && productos.length > 0) {
            subtotal = productos.reduce((sum, prod) => sum + (prod.precio * prod.cantidad), 0);
        } else {
            subtotal = 457.98; // Valor por defecto para la simulación
        }

        const shipping = parseFloat($('#shippingSelect').val());
        const total = subtotal + shipping;

        $('#summaryItemsTotal').text(`$${subtotal.toFixed(2)}`);
        $('#totalCost').text(`$${total.toFixed(2)}`);
    }
</script>