    <style>
        /* Estilos base */
        #bar-chart-grouped,
        #doughnut-chart {
            width: 100% !important;
            height: auto !important;
            max-height: 450px;
        }

        #line-chart {
            width: 100% !important;
            height: auto !important;
            max-height: 400px;
        }

        .dashboard-card {
            border-radius: 16px;
            transition: transform 0.2s ease;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .dashboard-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
        }

        .icon-box {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.5rem;
        }

        .bg-light-purple {
            background-color: #f3e8ff;
        }

        .text-purple {
            color: #7c3aed;
        }

        .bg-light-success {
            background-color: #d1fae5;
        }

        .bg-light-danger {
            background-color: #fad1d1ff;
        }

        /* Animaciones para elementos específicos */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .progress {
            opacity: 0;
            transform: scaleX(0);
            transform-origin: left;
            transition: all 0.8s ease 0.3s;
        }

        .progress.visible {
            opacity: 1;
            transform: scaleX(1);
        }

        .chart-container {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .chart-container.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .table-container {
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.6s ease 0.4s;
        }

        .table-container.visible {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
    </head>


<!-- Global JS libraries are loaded in php/links/links.php (Bootstrap, jQuery, DataTables, Bootstrap Select, SweetAlert2) -->
<!-- CKEditor (kept here if needed) -->
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
    <body>
        <main class="content px-3 py-4">

            <div class="container-fluid">
                <div class="mb-3">
                    <h3 class="fw-bold fs-4 mb-3 fade-in">
                        Estadisticas Administrador
                    </h3>
                    <div class="row g-3 align-items-stretch">
                        <!-- Total de usuarios -->
                        <div class="col-12 col-md-3 d-flex">
                            <div class="card flex-fill dashboard-card shadow-sm border-0">
                                <div class="card-body d-flex align-items-center py-4">
                                    <div class="icon-box text-white me-3" style="background-color: #e1b04dcc;">
                                        <i class="bi bi-person-fill-add"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h6 class="fw-bold mb-1">Total de usuarios</h6>
                                        <p class="h5 fw-bold mb-0">189</p>
                                        <small class="text-muted">
                                            <span class="badge bg-light-success text-success me-1">+9.0%</span>
                                            Mes Anterior
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- total de productos vendidos bi bi-currency-dollar -->
                        <div class="col-12 col-md-3 d-flex">
                            <div class="card flex-fill dashboard-card shadow-sm border-0">
                                <div class="card-body d-flex align-items-center py-4">
                                    <div class="icon-box text-white me-3" style="background-color: #e1b04dcc;">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h6 class="fw-bold mb-1">Productos Vendidos</h6>
                                        <p class="h5 fw-bold mb-0">189</p>
                                        <small class="text-muted">
                                            <span class="badge bg-light-success text-success me-1">+9.0%</span>
                                            Mes Anterior
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- productos disponibles bi bi-bag-plus -->
                        <div class="col-12 col-md-3 d-flex">
                            <div class="card flex-fill dashboard-card shadow-sm border-0">
                                <div class="card-body d-flex align-items-center py-4">
                                    <div class="icon-box text-white me-3" style="background-color: #e1b04dcc;">
                                        <i class="bi bi-bag-plus"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h6 class="fw-bold mb-1">Productos Disponibles</h6>
                                        <p class="h5 fw-bold mb-0">189</p>
                                        <small class="text-muted">
                                            <span class="badge bg-light-success text-success me-1">+9.0%</span>
                                            Mes Anterior
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- nuevas ordenes bi bi-folder-plus -->
                        <div class="col-12 col-md-3 d-flex">
                            <div class="card flex-fill dashboard-card shadow-sm border-0">
                                <div class="card-body d-flex align-items-center py-4">
                                    <div class="icon-box text-white me-3" style="background-color: #e1b04dcc;">
                                        <i class="bi bi-folder-plus"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h6 class="fw-bold mb-1">Nuevas Ordenes</h6>
                                        <p class="h5 fw-bold mb-0">189</p>
                                        <small class="text-muted">
                                            <span class="badge bg-light-danger text-danger me-1">+9.0%</span>
                                            Mes Anterior
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="container">
                        <!--  barra de meta de usuarios -->
                        <div class="container-fluid mt-4 mb-4 fade-in">
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="fw-bold">Meta de Usuarios por Mes</h5>
                                    <div class="progress" style="height: 30px; background-color: #eda20bcc;">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: 70%; background-color: #edc9808a;">
                                            70%
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Graficas -->
                        <div class="row">
                            <!-- Gráfico de barras -->
                            <div class="col-12 col-md-7 chart-container">
                                <h3 class="fw-bold fs-5 my-3">Ventas Nacionales/Internacionales</h3>
                                <canvas id="bar-chart-grouped"></canvas>
                            </div>

                            <!-- Gráfico de pastel -->
                            <div class="col-12 col-md-5 chart-container">
                                <h3 class="fw-bold fs-5 my-3">Productos mas vendidos</h3>
                                <canvas id="doughnut-chart"></canvas>
                            </div>
                        </div>

                        <div class="row align-items-start">
                            <!-- Gráfico de línea-->
                            <div class="col-12 col-md-8 chart-container">
                                <canvas id="line-chart"></canvas>
                            </div>

                            <!-- Tabla 1-->
                            <div class="col-12 col-md-4 table-container">
                                <h3 class="fw-bold fs-5 my-3">Ultimos Usuarios</h3>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">First</th>
                                            <th scope="col">Last</th>
                                            <th scope="col">Handle</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>Brian</td>
                                            <td>Chavez</td>
                                            <td>elbrian34@gmail.com</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">2</th>
                                            <td>Javier</td>
                                            <td>Menjivar</td>
                                            <td>javi1234@gmail.com</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">3</th>
                                            <td>John</td>
                                            <td>Doe</td>
                                            <td>@social</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <script>
            // Función para verificar si un elemento está en el viewport
            function isElementInViewport(el) {
                const rect = el.getBoundingClientRect();
                return (
                    rect.top >= 0 &&
                    rect.left >= 0 &&
                    rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
                );
            }

            // Función para mostrar elementos cuando están en el viewport
            function showElementsOnScroll() {
                const elements = document.querySelectorAll('.fade-in, .dashboard-card, .progress, .chart-container, .table-container');

                elements.forEach(element => {
                    if (isElementInViewport(element)) {
                        element.classList.add('visible');
                    }
                });
            }

            // Inicializar gráficos después de que la página se haya cargado
            document.addEventListener('DOMContentLoaded', function() {
                // Mostrar elementos iniciales
                setTimeout(() => {
                    document.querySelector('.fw-bold.fs-4').classList.add('visible');
                }, 100);

                // Mostrar tarjetas con retraso escalonado
                const cards = document.querySelectorAll('.dashboard-card');
                cards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('visible');
                    }, 400 + (index * 100));
                });

                // Mostrar barra de progreso
                setTimeout(() => {
                    document.querySelector('.progress').classList.add('visible');
                }, 1000);

                // Inicializar gráficos
                initCharts();

                // Configurar el evento de scroll
                window.addEventListener('scroll', showElementsOnScroll);

                // Mostrar elementos visibles inicialmente
                showElementsOnScroll();
            });

            // Función para inicializar los gráficos
            function initCharts() {
                // Gráfica de barra
                new Chart(document.getElementById("bar-chart-grouped"), {
                    type: 'bar',
                    data: {
                        labels: ["Cerámica", "Textiles", "Joyería", "Madera", "Otros"],
                        datasets: [{
                            label: "Ventas Nacionales",
                            backgroundColor: "#edc9808a",
                            data: [120, 200, 150, 90, 50]
                        }, {
                            label: "Ventas Internacionales",
                            backgroundColor: "#feac07be",
                            data: [80, 120, 100, 60, 30]
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Productos vendidos en la tienda de artesanías'
                            },
                            legend: {
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Cantidad vendida'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Productos'
                                }
                            }
                        },
                        animation: {
                            duration: 1000,
                            easing: 'easeOutQuart'
                        }
                    }
                });

                // Gráfica de pastel
                new Chart(document.getElementById("doughnut-chart"), {
                    type: 'doughnut',
                    data: {
                        labels: ["Brazalete", "Camisa de Manta", "Vestido tradicional", "Jarron de Barro", "Espejo de Sol"],
                        datasets: [{
                            label: "Unidades vendidas",
                            backgroundColor: ["#edc9808a", "#c79f4e8a", "#c38e248a", "#eaa51bb8", "#edc9808a"],
                            data: [2478, 5267, 734, 784, 433]
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Productos más vendidos'
                            }
                        },
                        animation: {
                            duration: 1000,
                            easing: 'easeOutQuart'
                        }
                    }
                });

                // Gráfico de línea
                new Chart(document.getElementById("line-chart"), {
                    type: 'line',
                    data: {
                        labels: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
                        datasets: [{
                            data: [1250, 1380, 1420, 1560, 1480, 1550, 1520, 1525, null, null, null, null],
                            label: "Ventas 2025",
                            borderColor: "#edc9808a",
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: "#edc980c5",
                            spanGaps: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Ventas mensuales 2025'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Unidades vendidas'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Meses del año'
                                }
                            }
                        },
                        elements: {
                            line: {
                                borderWidth: 3
                            },
                            point: {
                                radius: 5,
                                hoverRadius: 7
                            }
                        },
                        animation: {
                            duration: 1000,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }
        </script>