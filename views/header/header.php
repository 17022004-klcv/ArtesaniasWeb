<?php
// Iniciar sesión solo si no está iniciada 
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// 🔥 LIMPIAR roles vacíos guardados como string vacío
if (isset($_SESSION['rol']) && trim($_SESSION['rol']) === '') {
    unset($_SESSION['rol']); // Eliminar para que se vuelva a cargar
}

// Detectar rol del usuario desde posibles claves de sesión
$role = null;
if (isset($_SESSION['rol'])) {
  $role = $_SESSION['rol'];
} elseif (isset($_SESSION['role'])) {
  $role = $_SESSION['role'];
} elseif (isset($_SESSION['tipo'])) {
  $role = $_SESSION['tipo'];
} elseif (isset($_SESSION['tipo_usuario'])) {
  $role = $_SESSION['tipo_usuario'];
} elseif (isset($_SESSION['user_role'])) {
  $role = $_SESSION['user_role'];
}

// 🔥 NORMALIZAR: quitar espacios, convertir a minúsculas, quitar acentos
$roleNormalized = '';
if (is_string($role)) {
    $roleNormalized = strtolower(trim($role));
    // Remover acentos comunes
    $roleNormalized = str_replace(
        ['á', 'é', 'í', 'ó', 'ú', 'ñ'],
        ['a', 'e', 'i', 'o', 'u', 'n'],
        $roleNormalized
    );
}

// 🔥 VERIFICAR si es administrador con múltiples variantes
$isAdmin = in_array($roleNormalized, [
    'administrador',
    'admin',
    'administrator',
    'administrador(a)',
    'administradora'
], true);




echo "</div>";
?>

<nav class="navbar navbar-expand-lg navbar-light modern-navbar">
  <div class="container-fluid px-4">
    <!-- Logo -->
    <a class="navbar-brand" href="/artesanias/index.php">
      <img src="/artesanias/assets/img/logo.png" alt="Logo" class="logo-img">
    </a>

    <!-- Toggle button para móvil - Bootstrap 4 -->
    <button class="navbar-toggler border-0 shadow-none" type="button" 
            data-toggle="collapse" 
            data-target="#navbarContent" 
            aria-controls="navbarContent" 
            aria-expanded="false" 
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Contenido del menú -->
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="/artesanias/index.php?ruta=./views/principal/pincipal">
            <i class="bi bi-house-fill"></i>
            <span>Inicio</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/artesanias/index.php?ruta=./views/productos/productos">
            <i class="bi bi-bag-check-fill"></i>
            <span>Productos</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/artesanias/index.php?ruta=./views/about/about">
            <i class="bi bi-file-person-fill"></i>
            <span>Nosotros</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/artesanias/index.php?ruta=./views/contacto/contacto">
            <i class="bi bi-telephone-fill"></i>
            <span>Contacto</span>
          </a>
        </li>
        
        <!-- 🔥 Dashboard solo para administradores -->
        <?php if ($isAdmin): ?>
        <li class="nav-item">
          <a class="nav-link" href="/artesanias/index.php?ruta=./views/dashboard/dashboard">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <?php endif; ?>
      </ul>

      <!-- Menú de usuario -->
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <?php if (isset($_SESSION['usuario_id'])): ?>
          
          <!-- 🔥 Dropdown CRUDS (solo visible para Administrador) -->
          <?php if ($isAdmin): ?>
          <li class="nav-item dropdown me-2">
            <a class="nav-link dropdown-toggle crud-dropdown" href="#" id="crudDropdown" 
               role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="bi bi-ui-checks-grid"></i>
              <span>CRUDS</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right modern-dropdown" aria-labelledby="crudDropdown">
              <a class="dropdown-item" href="/artesanias/index.php?ruta=./views/usuarios/usuarios">
                <i class="bi bi-bag-check-fill"></i> Productos
              </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="/artesanias/index.php?ruta=./views/crudUser/crudUser">
                <i class="bi bi-people-fill"></i> Usuarios
              </a>
            </div>
          </li>
          <?php endif; ?>

          <!-- Dropdown Usuario -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle user-dropdown" href="#" id="userDropdown" 
               role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <div class="user-avatar">
                <i class="bi bi-person-circle"></i>
              </div>
              <span class="user-name"><?php echo htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['usuario']); ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right modern-dropdown" aria-labelledby="userDropdown">
              <a class="dropdown-item" href="/artesanias/index.php?ruta=./views/perfil/perfil">
                <i class="bi bi-person-circle"></i> Ver Perfil
              </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="/artesanias/index.php?ruta=./views/shoppingCart/shoppingCart">
                <i class="bi bi-cart-plus-fill"></i> Carrito
              </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item text-danger" href="/artesanias/controller/controllerLogin.php?action=logout">
                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
              </a>
            </div>
          </li>

        <?php else: ?>
          <li class="nav-item">
            <a class="btn btn-login" href="/artesanias/views/login/login.php">
              <i class="bi bi-box-arrow-in-right"></i>
              Iniciar Sesión
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Botón flotante de WhatsApp -->
<a href="https://wa.me/50372405056?text=Hola!%20Quiero%20más%20información%20sobre%20sus%20servicios" 
   class="whatsapp-float" target="_blank" aria-label="Chat por WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

<style>
/* ============================================
   NAVBAR MODERNA - DISEÑO RESPONSIVE
   ============================================ */

:root {
  --primary-color: #d4a574;
  --primary-dark: #b8860b;
  --primary-light: #edc980;
  --text-dark: #333;
  --text-light: #ffffff;
  --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.1);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.15);
  --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Navbar principal */
.modern-navbar {
  background-color: #edc9808a;
  box-shadow: var(--shadow-sm);
  padding: 0.5rem 0;
  position: relative;
  z-index: 1000;
  transition: var(--transition);
}

.modern-navbar.scrolled {
  padding: 0.5rem 0;
  box-shadow: var(--shadow-md);
}

/* Logo */
.logo-img {
  width: 20%;
  height: auto;
  max-width: 150px;
  min-width: 80px;
  transition: var(--transition);
}

.logo-img:hover {
  transform: scale(1.05) rotate(-2deg);
}

/* Enlaces del menú */
.modern-navbar .nav-link {
  color: var(--text-dark);
  font-weight: 500;
  font-size: 0.95rem;
  padding: 0.6rem 1rem;
  margin: 0 0.2rem;
  border-radius: 8px;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.modern-navbar .nav-link::before {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  width: 0;
  height: 3px;
  background: var(--primary-dark);
  transform: translateX(-50%);
  transition: width 0.3s ease;
}

.modern-navbar .nav-link:hover {
  background: rgba(255, 255, 255, 0.3);
  color: var(--primary-dark);
  transform: translateY(-2px);
}

.modern-navbar .nav-link:hover::before {
  width: 80%;
}

.modern-navbar .nav-link i {
  font-size: 1.1rem;
  transition: var(--transition);
}

.modern-navbar .nav-link:hover i {
  transform: scale(1.2);
}

/* Dropdown toggles */
.crud-dropdown,
.user-dropdown {
  background: rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  padding: 0.5rem 1rem !important;
}

.crud-dropdown:hover,
.user-dropdown:hover {
  background: rgba(255, 255, 255, 0.4);
}

/* Avatar de usuario */
.user-avatar {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 35px;
  height: 35px;
  background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
  border-radius: 50%;
  margin-right: 0.5rem;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.user-avatar i {
  font-size: 1.3rem;
  color: white;
}

/* Dropdown menú */
.modern-dropdown {
  border: none;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  padding: 0.5rem;
  margin-top: 0.5rem;
  background: white;
  min-width: 220px;
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.modern-dropdown .dropdown-item {
  padding: 0.7rem 1rem;
  border-radius: 8px;
  font-weight: 500;
  transition: var(--transition);
  display: flex;
  align-items: center;
  gap: 0.7rem;
  color: var(--text-dark);
}

.modern-dropdown .dropdown-item:hover {
  background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
  color: var(--text-dark);
  transform: translateX(5px);
}

.modern-dropdown .dropdown-item.text-danger:hover {
  background: linear-gradient(135deg, #ff6b6b, #ff5252);
  color: white;
}

.modern-dropdown .dropdown-item i {
  font-size: 1.1rem;
  width: 20px;
  text-align: center;
}

.dropdown-divider {
  margin: 0.5rem 0;
  opacity: 0.2;
}

/* Botón de login */
.btn-login {
  background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
  color: white;
  border: none;
  padding: 0.6rem 1.5rem;
  border-radius: 25px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: var(--transition);
  box-shadow: 0 4px 12px rgba(184, 134, 11, 0.3);
}

.btn-login:hover {
  background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(184, 134, 11, 0.4);
}

/* Toggle button móvil */
.navbar-toggler {
  padding: 0.5rem;
  border-radius: 8px;
  transition: var(--transition);
}

.navbar-toggler:focus {
  box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.3);
}

.navbar-toggler-icon {
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2844, 62, 80, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* WhatsApp flotante */
.whatsapp-float {
  position: fixed;
  width: 55px;
  height: 55px;
  bottom: 25px;
  right: 25px;
  background: linear-gradient(135deg, #25d366, #20b358);
  color: white;
  border-radius: 50%;
  text-align: center;
  font-size: 28px;
  line-height: 55px;
  box-shadow: 0 4px 16px rgba(37, 211, 102, 0.4);
  z-index: 1050;
  transition: var(--transition);
  animation: pulse 2s infinite;
}

.whatsapp-float:hover {
  background: linear-gradient(135deg, #20b358, #1ea34c);
  color: white;
  transform: scale(1.1);
  box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
}

@keyframes pulse {
  0%, 100% {
    box-shadow: 0 4px 16px rgba(37, 211, 102, 0.4);
  }
  50% {
    box-shadow: 0 4px 24px rgba(37, 211, 102, 0.7);
  }
}

/* ============================================
   RESPONSIVE - MOBILE FIRST
   ============================================ */

/* Tablets y móviles */
@media (max-width: 991.98px) {
  .modern-navbar {
    padding: 0.5rem 0;
  }

  .logo-img {
    width: 100px;
  }

  .navbar-collapse {
    background: rgba(255, 255, 255, 0.98);
    margin-top: 1rem;
    padding: 1rem;
    border-radius: 12px;
    box-shadow: var(--shadow-md);
  }

  .modern-navbar .nav-link {
    margin: 0.3rem 0;
    justify-content: flex-start;
  }

  .crud-dropdown,
  .user-dropdown {
    width: 100%;
    justify-content: space-between;
  }

  .modern-dropdown {
    width: 100%;
    margin-top: 0.5rem;
  }

  .btn-login {
    width: 100%;
    justify-content: center;
    margin-top: 0.5rem;
  }

  .user-name {
    flex: 1;
    text-align: left;
  }

  .whatsapp-float {
    width: 50px;
    height: 50px;
    font-size: 24px;
    line-height: 50px;
    bottom: 20px;
    right: 20px;
  }
}

/* Móviles pequeños */
@media (max-width: 575.98px) {
  .logo-img {
    width: 90px;
  }

  .modern-navbar .nav-link {
    font-size: 0.9rem;
    padding: 0.5rem 0.8rem;
  }

  .user-avatar {
    width: 30px;
    height: 30px;
  }

  .user-avatar i {
    font-size: 1.1rem;
  }

  .whatsapp-float {
    width: 45px;
    height: 45px;
    font-size: 22px;
    line-height: 45px;
    bottom: 15px;
    right: 15px;
  }
}

/* Pantallas muy pequeñas */
@media (max-width: 360px) {
  .logo-img {
    width: 80px;
  }

  .modern-navbar .nav-link span {
    font-size: 0.85rem;
  }
}

/* Hover effects solo en pantallas grandes */
@media (hover: hover) {
  .modern-navbar .nav-link:hover {
    transform: translateY(-2px);
  }
  
  .btn-login:hover {
    transform: translateY(-2px);
  }
}
</style>

<script>
// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
  
  // Bootstrap 4 maneja dropdowns automáticamente con data-toggle="dropdown"
  // No requiere inicialización manual

  // Efecto scroll para navbar
  let lastScroll = 0;
  const navbar = document.querySelector('.modern-navbar');
  
  window.addEventListener('scroll', function() {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 100) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
    
    lastScroll = currentScroll;
  });

  // Cerrar menú móvil al hacer clic en un enlace (Bootstrap 4)
  const navLinks = document.querySelectorAll('.navbar-collapse .nav-link:not(.dropdown-toggle)');
  const navCollapse = document.querySelector('.navbar-collapse');
  
  navLinks.forEach(link => {
    link.addEventListener('click', function() {
      if (window.innerWidth < 992) {
        // Usando jQuery para Bootstrap 4
        if (typeof $ !== 'undefined') {
          $(navCollapse).collapse('hide');
        }
      }
    });
  });

  // Prevenir cierre del dropdown en móvil cuando se hace clic dentro
  const dropdownMenus = document.querySelectorAll('.dropdown-menu');
  dropdownMenus.forEach(menu => {
    menu.addEventListener('click', function(e) {
      if (window.innerWidth < 992) {
        e.stopPropagation();
      }
    });
  });

  console.log('✅ Navbar Bootstrap 4 inicializado correctamente');
});
</script>