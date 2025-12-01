<?php
ob_start();

// Iniciar sesión SOLO si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /artesanias/views/login/login.php");
    ob_end_flush();
    exit();
}

require_once __DIR__ . '/../../controller/controllerUsuario.php';

$controller = new UsuarioController();
$datos_usuario = $controller->mostrarPerfil();

// Ruta de la imagen de perfil
$foto_perfil = !empty($datos_usuario['foto_perfil'])
    ? '/artesanias/assets/uploads/' . $datos_usuario['foto_perfil']
    : '/artesanias/assets/img/accesorio2.jpg';


?>

<style>
    body {
        background: #f8e7c4d9;
        background-size: 150% 150%;
        animation: backgroundAnimation 10s ease infinite;
        min-height: 100vh;
    }

    #profile-main {
        animation: loadProfile 0.6s ease-in-out;
        animation-fill-mode: both;
        font-size: 0.95rem;
        position: relative;
        max-width: 1100px;
        margin: auto;
        padding: 40px 20px;
    }

    #profile-bg {
        position: absolute;
        bottom: 0;
        right: 0;
        border-radius: 20px;
        background: #fff;
        box-shadow: -10px -15px 30px -20px rgba(255, 207, 86, 0.85);
        width: 100%;
        height: 100%;
        z-index: -1;
    }

    #profile-image-section {
        background-color: #f8e7c4d9;
        border-radius: 20px;
        padding: 30px;
        animation: loadProfileImage 1s ease-in-out 0.3s;
        animation-fill-mode: both;
    }

    .imagen {
        width: 230px;
        height: 230px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff3cd;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
        animation: fadeInScale 1.2s ease-in-out;
    }

    .profile-camera {
        color: #fff;
        font-size: 1.2rem;
        background: #f4c97b;
        padding: 15px;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        transition: background 0.4s ease;
        position: relative;
        top: -40px;
        display: inline-block;
        cursor: pointer;
    }

    .profile-camera:hover {
        background: #f5b74f;
    }

    #profile-info-section {
        border-radius: 20px;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
        animation: fadeInRight 1s ease-in-out 0.6s;
        animation-fill-mode: both;
        background-color: #fceac8e6;
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #f0d89e;
        transition: border 0.3s ease, box-shadow 0.3s ease;
        background-color: #ffffff !important;
    }

    .form-control:focus {
        border-color: #f7b733;
        box-shadow: 0 0 10px rgba(247, 183, 51, 0.3);
        background-color: #ffffff !important;
    }

    .btn-primary {
        background-color: #f7b733;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-primary:hover {
        background-color: #f8a600;
        transform: scale(1.05);
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .alert {
        border-radius: 12px;
        animation: slideDown 0.5s ease;
        margin-bottom: 20px;
        padding: 15px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    @keyframes backgroundAnimation {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @keyframes loadProfile {
        from {
            transform: translateY(100px);
            opacity: 0;
        }

        to {
            transform: translateY(0px);
            opacity: 1;
        }
    }

    @keyframes loadProfileImage {
        from {
            transform: translateY(40px);
            opacity: 0;
        }

        to {
            transform: translateY(0px);
            opacity: 1;
        }
    }

    @keyframes fadeInRight {
        from {
            transform: translateX(50px);
            opacity: 0;
        }

        to {
            transform: translateX(0px);
            opacity: 1;
        }
    }

    @keyframes fadeInScale {
        from {
            transform: scale(0.8);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes slideDown {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>

<div class="d-flex align-items-center justify-content-center min-vh-100 py-5">
    <main id="profile-main" class="w-100">
        <div id="profile-bg"></div>

        <?php
        // Mostrar mensajes
        if (isset($_SESSION['mensaje'])) {
            $tipo = $_SESSION['tipo_mensaje'] === 'success' ? 'success' : 'danger';
            echo '<div class="alert alert-' . $tipo . ' position-relative" style="z-index: 2;">' . $_SESSION['mensaje'] . '</div>';
            unset($_SESSION['mensaje']);
            unset($_SESSION['tipo_mensaje']);
        }
        ?>

        <div class="row g-4 position-relative" style="z-index: 1;">
            <!-- Imagen y Formulario -->
            <div class="col-lg-5">
                <aside id="profile-image-section" class="d-flex flex-column align-items-center">
                    <img class="imagen mb-3"
                        src="<?php echo htmlspecialchars($foto_perfil); ?>"
                        alt="Foto de Perfil"
                        id="profileImg">

                    <a class="profile-camera" href="#" onclick="document.getElementById('avatarInput').click(); return false;">
                        <i class="bi bi-camera h3" ></i>
                    </a>

                    <h2 class="mt-3 mb-4 fw-bold text-center">Edita tus Datos</h2>

                    <form action="/artesanias/controller/controllerUsuario.php?action=actualizar"
                        method="POST"
                        enctype="multipart/form-data"
                        class="w-100">

                        <input type="file"
                            accept="image/*"
                            id="avatarInput"
                            name="foto_perfil"
                            style="display: none;">

                        <div class="mb-3">
                            <label for="nombres" class="form-label fw-semibold">Nombre</label>
                            <input type="text"
                                id="nombres"
                                name="nombres"
                                class="form-control"
                                value="<?php echo htmlspecialchars($datos_usuario['nombres']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                            <input type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="<?php echo htmlspecialchars($datos_usuario['email']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="usuario" class="form-label fw-semibold">Usuario</label>
                            <input type="text"
                                id="usuario"
                                name="usuario"
                                class="form-control"
                                value="<?php echo htmlspecialchars($datos_usuario['usuario']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Nueva Contraseña</label>
                            <input type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Dejar en blanco para no cambiar">
                            <small class="text-muted">Mínimo 6 caracteres</small>
                        </div>

                        <div class="mb-3">
                            <label for="registro" class="form-label fw-semibold">Fecha de Registro</label>
                            <input type="text"
                                id="registro"
                                class="form-control"
                                value="<?php echo date('d/m/Y', strtotime($datos_usuario['fecha_registro'])); ?>"
                                disabled>
                        </div>

                        <div class="text-center d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 py-2 flex-fill">
                                <i class="bi bi-save"></i> Guardar Cambios
                            </button>

                        </div>
                    </form>
                </aside>
            </div>

            <!-- Reseñas -->
            <div class="col-lg-7">
                <section id="profile-info-section" class="p-4 h-100">
                    <h1 class="text-center mb-4 fw-bold">Reseñas y Comentarios</h1>

                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div>
                                    <h5 class="mb-1 fw-bold">Brian Chavez</h5>
                                    <small class="text-warning">⭐️⭐️⭐️⭐️⭐️</small>
                                </div>
                            </div>
                            <p class="card-text mb-0">
                                Me encantaron las artesanías, los colores son preciosos y la calidad excelente. 🌸
                            </p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div>
                                    <h5 class="mb-1 fw-bold">Brian Chavez</h5>
                                    <small class="text-warning">⭐️⭐️⭐️⭐️</small>
                                </div>
                            </div>
                            <p class="card-text mb-0">
                                Los productos son muy bonitos, pero el envío tardó un poco más de lo esperado.
                            </p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div>
                                    <h5 class="mb-1 fw-bold">Brian Chavez</h5>
                                    <small class="text-warning">⭐️⭐️⭐️⭐️⭐️</small>
                                </div>
                            </div>
                            <p class="card-text mb-0">
                                Me fascinó la atención al cliente y el empaque artesanal 💛. Todo llegó perfecto.
                            </p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div>
                                    <h5 class="mb-1 fw-bold">Brian Chavez</h5>
                                    <small class="text-warning">⭐️⭐️⭐️⭐️</small>
                                </div>
                            </div>
                            <p class="card-text mb-0">
                                Hermosas artesanías. Volveré a comprar seguro. ❤️
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>


<script>
    // Cambiar imagen de perfil con vista previa
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validar tamaño (5MB máximo)
            if (file.size > 5000000) {
                alert('La imagen es muy grande. Máximo 5MB permitido.');
                this.value = '';
                return;
            }

            // Validar tipo
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('Formato no válido. Solo se permiten JPG, PNG y GIF.');
                this.value = '';
                return;
            }

            // Vista previa
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImg').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    document.addEventListener("DOMContentLoaded", () => {
        const form = document.querySelector('form[action*="controllerUsuario.php"]');

        if (!form) return;

        form.addEventListener("submit", async function(e) {
            e.preventDefault(); // Evita recargar de inmediato

            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "¡Cambios guardados!",
                        text: data.message || "Tu perfil se ha actualizado correctamente.",
                        confirmButtonColor: "#f7b733",
                        timer: 2000, // 🔹 Se cierra en 2 segundos
                        showConfirmButton: false
                    }).then(() => {
                        // 🔹 Recargar la página automáticamente
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error al guardar",
                        html: data.message || "Ocurrió un problema al actualizar tu perfil.",
                        confirmButtonColor: "#f7b733"
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: "error",
                    title: "Error inesperado",
                    text: "No se pudo conectar con el servidor.",
                    confirmButtonColor: "#f7b733"
                });
                console.error("Error:", error);
            }
        });
    });
</script>

<?php
// Incluir footer si existe
if (file_exists('../footer/footer.php')) {
    include '../footer/footer.php';
}
ob_end_flush();
?>