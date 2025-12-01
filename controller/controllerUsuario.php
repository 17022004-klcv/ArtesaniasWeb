<?php
// controller/controllerUsuario.php

// Iniciar buffer de salida para evitar problemas con headers
ob_start();

// NO iniciar sesión aquí si ya se inició en la vista
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/modelUsuario.php';

class UsuarioController {
    private $db;
    private $usuario;
    
    public function __construct() {
        // Inicializar la conexión a la base de datos
        $database = new Database();
        $this->db = $database->conectar(); 
        
        // Pasar la conexión al modelo
        $this->usuario = new Usuario($this->db);
    }
    
    // Mostrar perfil
    public function mostrarPerfil() {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: /artesanias/views/login/login.php");
            exit();
        }

        $datos = $this->usuario->obtenerPorId($_SESSION['usuario_id']);
        return $datos;
    }

    // Actualizar perfil
    public function actualizarPerfil() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        header('Content-Type: application/json'); // 🔸 Importante para AJAX

        $this->usuario->id = $_SESSION['usuario_id'];
        $this->usuario->nombres = trim($_POST['nombres']);
        $this->usuario->email = trim($_POST['email']);
        $this->usuario->usuario = trim($_POST['usuario']);

        $errores = [];

        if (empty($this->usuario->nombres)) {
            $errores[] = "El nombre es requerido";
        }

        if (empty($this->usuario->email)) {
            $errores[] = "El email es requerido";
        } elseif (!filter_var($this->usuario->email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El email no es válido";
        }

        if (empty($this->usuario->usuario)) {
            $errores[] = "El usuario es requerido";
        }

        // Validar duplicados
        if ($this->usuario->emailExiste($this->usuario->email, $this->usuario->id)) {
            $errores[] = "El email ya está registrado";
        }

        if ($this->usuario->usuarioExiste($this->usuario->usuario, $this->usuario->id)) {
            $errores[] = "El nombre de usuario ya está en uso";
        }

        // Validar contraseña (si se cambió)
        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) < 6) {
                $errores[] = "La contraseña debe tener al menos 6 caracteres";
            } else {
                $this->usuario->password = $_POST['password'];
            }
        }

        // Subir imagen
        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == 0) {
            $resultado = $this->subirImagen($_FILES['foto_perfil']);
            if ($resultado['success']) {
                $this->usuario->foto_perfil = $resultado['filename'];
                $_SESSION['foto_perfil'] = $resultado['filename'];
            } else {
                $errores[] = $resultado['error'];
            }
        }

        // Si hay errores
        if (!empty($errores)) {
            echo json_encode([
                'success' => false,
                'message' => implode("<br>", $errores)
            ]);
            exit();
        }

        // Actualizar si todo está bien
        if ($this->usuario->actualizar()) {
            $_SESSION['usuario'] = $this->usuario->usuario;
            $_SESSION['nombre'] = $this->usuario->nombres;

            echo json_encode([
                'success' => true,
                'message' => 'Perfil actualizado correctamente'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar el perfil'
            ]);
        }
        exit();
    }
}


    // Subir imagen
    private function subirImagen($file) {
        // Ruta absoluta al directorio de uploads
        $directorio = __DIR__ . "/../assets/uploads/";
        
        // Crear directorio si no existe
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        // Validar tipo de archivo
        $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $tipos_permitidos)) {
            return ['success' => false, 'error' => 'Formato de imagen no válido'];
        }

        // Validar tamaño (máximo 5MB)
        if ($file['size'] > 5000000) {
            return ['success' => false, 'error' => 'La imagen es demasiado grande (máximo 5MB)'];
        }

        // Generar nombre único
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nombre_archivo = uniqid('perfil_') . '.' . $extension;
        $ruta_destino = $directorio . $nombre_archivo;

        // Mover archivo
        if (move_uploaded_file($file['tmp_name'], $ruta_destino)) {
            return ['success' => true, 'filename' => $nombre_archivo];
        } else {
            return ['success' => false, 'error' => 'Error al subir la imagen'];
        }
    }
}

// Procesar solicitudes
if (isset($_GET['action'])) {
    $controller = new UsuarioController();
    
    switch ($_GET['action']) {
        case 'actualizar':
            $controller->actualizarPerfil();
            break;
    }
}
?>