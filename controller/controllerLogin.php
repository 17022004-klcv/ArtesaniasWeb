<?php
// controller/controllerLogin.php
session_start();
require_once '../config/db.php';
require_once '../model/modelUsuario.php';


class LoginController
{
    private $db;
    private $usuario;

    public function __construct()
    {
        // Inicializar la conexión a la base de datos
        $database = new Database();
        $this->db = $database->conectar();

        // Pasar la conexión al modelo
        $this->usuario = new Usuario($this->db);
    }

    public function procesarLogin()
    {
        $errores = [];

        // Verificar que sea una petición POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../views/login/login.php");
            exit();
        }

        // Obtener y sanitizar datos
        $usuario = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validaciones
        if (empty($usuario)) {
            $errores[] = "El usuario es requerido";
        }

        if (empty($password)) {
            $errores[] = "La contraseña es requerida";
        }

        // Si hay errores, redirigir con mensaje
        if (!empty($errores)) {
            $_SESSION['error_login'] = implode(". ", $errores);
            header("Location: ../views/login/login.php");
            exit();
        }

        // Intentar autenticar
        $resultado = $this->usuario->login($usuario, $password);

        if ($resultado) {
            // Login exitoso - Crear sesión
            $_SESSION['usuario_id'] = $resultado['id'];
            $_SESSION['usuario'] = $resultado['usuario'];
            $_SESSION['nombre'] = $resultado['nombres'];
            $_SESSION['foto_perfil'] = $resultado['foto_perfil'];
            $_SESSION['rol'] = $resultado['rol'];

            // Regenerar ID de sesión por seguridad
            session_regenerate_id(true);

            // Redirigir al index principal
            header("Location: /artesanias/index.php");
            exit();
        } else {
            // Login fallido
            $_SESSION['error_login'] = "Usuario o contraseña incorrectos";
            header("Location: ../views/login/login.php");
            exit();
        }
    }

    public function logout()
    {
        // Destruir todas las variables de sesión
        $_SESSION = array();

        // Destruir la cookie de sesión
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // Destruir la sesión
        session_destroy();

        // Redirigir al login
        header("Location: /artesanias/views/login/login.php");
        exit();
    }
}

// Procesar la acción solicitada
if (isset($_GET['action'])) {
    $controller = new LoginController();

    switch ($_GET['action']) {
        case 'login':
            $controller->procesarLogin();
            break;
        case 'logout':
            $controller->logout();
            break;
        default:
            header("Location: ../views/login/login.php");
            break;
    }
} else {
    header("Location: artesanias/views/login/login.php");
}
