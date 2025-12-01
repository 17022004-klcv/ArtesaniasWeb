<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
error_reporting(1);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Incluir archivos necesarios
include_once __DIR__ . '/../config/db.php';
include_once __DIR__ . '/../model/modelAddUsuario.php';


// Instanciar base de datos y usuario
$database = new Database();
$db = $database->conectar();
$usuario = new Usuario($db);

// Obtener la acción
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

// Si es POST, la acción viene en el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = isset($_POST['accion']) ? $_POST['accion'] : $accion;
}

try {
    switch ($accion) {

        // ==================== LISTAR USUARIOS ====================
        case 'listar':
            $stmt = $usuario->leer();
            $usuarios_arr = array();
            $usuarios_arr["data"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $usuarios_arr["data"][] = array(
                    "id" => $row['id'],
                    "nombre" => $row['nombres'],
                    "email" => $row['email'],
                    "usuario" => $row['usuario'],
                    "rol" => $row['rol'],
                    "foto_perfil" => $row['foto_perfil'],
                    "registro" => $row['registro']
                );
            }

            echo json_encode($usuarios_arr);
            break;



        // ==================== OBTENER UN USUARIO ====================
        case 'obtener':
            if (isset($_GET['id'])) {
                $usuario->id = $_GET['id'];

                if ($usuario->leerUno()) {
                    $usuario_arr = array(
                        "id" => $usuario->id,
                        "nombre" => $usuario->nombres,
                        "email" => $usuario->email,
                        "usuario" => $usuario->usuario,
                        "rol" => $usuario->rol,
                        "foto_perfil" => $usuario->foto_perfil,
                        "registro" => $usuario->fecha_registro,
                        "creado" => $usuario->created_at,
                        "actualizado" => $usuario->updated_at
                    );

                    echo json_encode([
                        "success" => true,
                        "data" => $usuario_arr
                    ]);
                } else {
                    echo json_encode([
                        "success" => false,
                        "message" => "Usuario no encontrado"
                    ]);
                }
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "ID no proporcionado"
                ]);
            }
            break;

        // ==================== AGREGAR USUARIO ====================
        case 'agregar':
            // Validar campos requeridos
            if (
                empty($_POST['nombres']) || empty($_POST['email']) ||
                empty($_POST['usuario']) || empty($_POST['password'])
            ) {
                echo json_encode([
                    "success" => false,
                    "message" => "Todos los campos son obligatorios"
                ]);
                break;
            }

            // Validar formato de email
            if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                echo json_encode([
                    "success" => false,
                    "message" => "El formato del email no es válido"
                ]);
                break;
            }

            // Validar longitud de contraseña
            if (strlen($_POST['password']) < 6) {
                echo json_encode([
                    "success" => false,
                    "message" => "La contraseña debe tener al menos 6 caracteres"
                ]);
                break;
            }

            // Asignar valores
            $usuario->nombres = $_POST['nombres'];
            $usuario->email = $_POST['email'];
            $usuario->usuario = $_POST['usuario'];
            $usuario->password = $_POST['password'];
            $usuario->rol = !empty($_POST['rol']) ? $_POST['rol'] : 'Cliente Contado';
            $usuario->foto_perfil = NULL; // Se establece como NULL
            $usuario->id = 0; // Para validaciones de existencia

            // Verificar si el email ya existe
            if ($usuario->emailExiste()) {
                echo json_encode([
                    "success" => false,
                    "message" => "El email ya está registrado"
                ]);
                break;
            }

            // Verificar si el usuario ya existe
            if ($usuario->usuarioExiste()) {
                echo json_encode([
                    "success" => false,
                    "message" => "El nombre de usuario ya está en uso"
                ]);
                break;
            }

            // Crear usuario
            if ($usuario->crear()) {
                echo json_encode([
                    "success" => true,
                    "message" => "Usuario registrado exitosamente"
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "No se pudo registrar el usuario"
                ]);
            }
            break;
            
        // ==================== EDITAR USUARIO ====================
        case 'editar':
            // Validar campos requeridos
            if (
                empty($_POST['id']) || empty($_POST['nombres']) ||
                empty($_POST['email']) || empty($_POST['usuario'])
            ) {
                echo json_encode([
                    "success" => false,
                    "message" => "Todos los campos son obligatorios"
                ]);
                break;
            }

            // Validar formato de email
            if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                echo json_encode([
                    "success" => false,
                    "message" => "El formato del email no es válido"
                ]);
                break;
            }

            // Validar contraseña si se proporcionó
            if (!empty($_POST['password']) && strlen($_POST['password']) < 6) {
                echo json_encode([
                    "success" => false,
                    "message" => "La contraseña debe tener al menos 6 caracteres"
                ]);
                break;
            }

            // Asignar valores
            $usuario->id = $_POST['id'];
            $usuario->nombres = $_POST['nombres'];
            $usuario->email = $_POST['email'];
            $usuario->usuario = $_POST['usuario'];
            $usuario->password = !empty($_POST['password']) ? $_POST['password'] : '';
            $usuario->rol = !empty($_POST['rol']) ? $_POST['rol'] : 'Cliente Contado';

            // Verificar si el email ya existe (excepto el mismo usuario)
            if ($usuario->emailExiste()) {
                echo json_encode([
                    "success" => false,
                    "message" => "El email ya está registrado por otro usuario"
                ]);
                break;
            }

            // Verificar si el usuario ya existe (excepto el mismo usuario)
            if ($usuario->usuarioExiste()) {
                echo json_encode([
                    "success" => false,
                    "message" => "El nombre de usuario ya está en uso"
                ]);
                break;
            }

            // Actualizar usuario
            if ($usuario->actualizar()) {
                echo json_encode([
                    "success" => true,
                    "message" => "Usuario actualizado exitosamente"
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "No se pudo actualizar el usuario"
                ]);
            }
            break;

        // ==================== ELIMINAR USUARIO ====================
        case 'eliminar':
            if (empty($_POST['id'])) {
                echo json_encode([
                    "success" => false,
                    "message" => "ID no proporcionado"
                ]);
                break;
            }

            $usuario->id = $_POST['id'];

            if ($usuario->eliminar()) {
                echo json_encode([
                    "success" => true,
                    "message" => "Usuario eliminado exitosamente"
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "No se pudo eliminar el usuario"
                ]);
            }
            break;

        // ==================== GENERAR REPORTE PDF ====================
        case 'reporte':
            if (!isset($_GET['id'])) {
                echo json_encode([
                    "success" => false,
                    "message" => "ID no proporcionado"
                ]);
                break;
            }

            require_once __DIR__ . '/../vendor/autoload.php';

            $usuario->id = $_GET['id'];

            if (!$usuario->leerUno()) {
                die("Usuario no encontrado");
            }

            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => 'Letter',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 20,
                'margin_bottom' => 15,
            ]);

            // Generar código de barras
            $barcodeGenerator = new \Picqer\Barcode\BarcodeGeneratorPNG();
            $codigoBarras = "USR-{$usuario->id}-{$usuario->usuario}";
            $barcodeImage = base64_encode($barcodeGenerator->getBarcode($codigoBarras, $barcodeGenerator::TYPE_CODE_128));

            // Manejar foto de perfil
            $fotoPerfil = $usuario->foto_perfil ? $usuario->foto_perfil : 'Sin foto';

            $html = "
            <html>
<head>
    <meta charset='UTF-8'>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #eee;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #E6A23C;
            padding: 1rem 1rem;
            margin-bottom: 20px;
            height: auto;
        }

        .logo {
            width: 6rem;
    height: 6rem; /* Misma altura que el ancho para consistencia */
    object-fit: contain; /* Mantiene la proporción de la imagen */
    margin-bottom: 0;
        }
        
        .header-text {
            text-align: right;
            flex-grow: 1;
        }

        .header-text h1 {
            margin: 0;
            font-size: 22px;
            color: #444;
        }

        .header-text p {
            font-size: 14px;
            color: #777;
            margin: 3px 2px 5px 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .info-table td {
            padding: 10px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .info-table td:first-child {
            background-color: #f8f9fa;
            font-weight: bold;
            width: 30%;
        }

        .barcode-section {
            text-align: center;
            margin: 30px 0;
            padding: 15px;
            border: 2px solid #E6A23C;
            border-radius: 8px;
            background-color: #fff8ec;
        }

        .barcode-section h3 {
            margin-top: 0;
            color: #444;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            background: #E6A23C33;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            color: #444;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class='container'>
        <header>
            <img class='logo' src='./../assets/img/logo.png' alt='Logo del Sistema'>
            <div class='header-text'>
                <h1>INFORMACIÓN DE USUARIO</h1>
                <p>Sistema de Gestión</p>
            </div>
        </header>

        <table class='info-table'>
            <tr>
                <td>ID Usuario</td>
                <td>{$usuario->id}</td>
            </tr>
            <tr>
                <td>Nombre Completo</td>
                <td>{$usuario->nombres}</td>
            </tr>
            <tr>
                <td>Correo Electrónico</td>
                <td>{$usuario->email}</td>
            </tr>
            <tr>
                <td>Nombre de Usuario</td>
                <td>{$usuario->usuario}</td>
            </tr>
            <tr>
                <td>Rol</td>
                <td>{$usuario->rol}</td>
            </tr>
            <tr>
                <td>Foto de Perfil</td>
                <td>{$fotoPerfil}</td>
            </tr>
            <tr>
                <td>Fecha de Registro</td>
                <td>{$usuario->fecha_registro}</td>
            </tr>
            <tr>
                <td>Fecha de Creación</td>
                <td>{$usuario->created_at}</td>
            </tr>
            <tr>
                <td>Última Actualización</td>
                <td>{$usuario->updated_at}</td>
            </tr>
        </table>

        <div class='barcode-section'>
            <h3>Código de Usuario</h3>
            <img src='data:image/png;base64,{$barcodeImage}' style='max-width: 400px;' alt='Código de barras'>
            <p><strong>Código:</strong> {$codigoBarras}</p>
        </div>

        <div class='footer'>
             <p>Documento generado el " . date('d/m/Y') . "</p>
            <p>Sistema de Gestión de Usuarios</p>
        </div>
    </div>
</body>
</html>

            ";

            $mpdf->WriteHTML($html);
            $mpdf->Output("Usuario_{$usuario->usuario}_{$usuario->id}.pdf", 'I');
            break;

    
        // ==================== LOGIN ====================
        case 'login':
            if (empty($_POST['usuario']) || empty($_POST['password'])) {
                echo json_encode([
                    "success" => false,
                    "message" => "Usuario y contraseña son requeridos"
                ]);
                break;
            }

            $usuario->usuario = $_POST['usuario'];
            $usuario->password = $_POST['password'];

            if ($usuario->login()) {
                // Iniciar sesión
                session_start();
                $_SESSION['user_id'] = $usuario->id;
                $_SESSION['user_nombre'] = $usuario->nombres;
                $_SESSION['user_rol'] = $usuario->rol;
                $_SESSION['user_foto'] = $usuario->foto_perfil;

                echo json_encode([
                    "success" => true,
                    "message" => "Login exitoso",
                    "data" => [
                        "id" => $usuario->id,
                        "nombre" => $usuario->nombres,
                        "email" => $usuario->email,
                        "usuario" => $usuario->usuario,
                        "rol" => $usuario->rol,
                        "foto_perfil" => $usuario->foto_perfil
                    ]
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Usuario o contraseña incorrectos"
                ]);
            }
            break;

        default:
            echo json_encode([
                "success" => false,
                "message" => "Acción no válida"
            ]);
            break;
    }
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}