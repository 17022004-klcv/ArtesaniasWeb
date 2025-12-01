<?php

error_reporting(E_ALL);
ini_set('display_errors', 1); 
ini_set('log_errors', 1);
ini_set('error_log', '../logs/php_errors.log');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/modelProducto.php';


$response = [
    "success" => false,
    "message" => "Error desconocido"
];

try {
    // Crear conexión
    $database = new Database();
    $db = $database->conectar();

    if (!$db) {
        throw new Exception("No se pudo establecer conexión con la base de datos");
    }

    // Crear objeto del modelo
    $producto = new Producto($db);

    // Detectar acción tanto por GET como por POST
    $accion = $_POST['accion'] ?? $_GET['accion'] ?? null;

    if (!$accion) {
        throw new Exception("No se recibió ninguna acción");
    }

    // Establecer header según la acción
    if ($accion !== 'reporte') {
        header("Content-Type: application/json");
    }

    switch ($accion) {
        case 'agregar':
    // Validar datos
    $nombre     = trim($_POST['nombre'] ?? '');
    $modelo     = trim($_POST['modelo'] ?? '');
    $artesano   = trim($_POST['artesano'] ?? '');
    $categoria  = trim($_POST['categoria'] ?? '');
    $talla      = trim($_POST['talla'] ?? '');
    $color      = trim($_POST['color'] ?? '');
    $precio     = floatval($_POST['precio'] ?? 0);
    $stock      = intval($_POST['stock'] ?? 0);
    $detalles   = $_POST['detalles'] ?? '';
    // Quitar etiquetas <p> que algunos editores añaden al pegar/usar comentarios
    // Por ejemplo: <p>texto</p> -> texto
    $detalles = trim(preg_replace('#</?p[^>]*>#i', '', $detalles));

    if (empty($nombre) || empty($categoria) || $precio <= 0 || $stock < 10) {
        throw new Exception("Datos incompletos o inválidos");
    }

    // Insertar producto
    $producto_id = $producto->insertarProducto(
        $nombre, $modelo, $artesano, $categoria, 
        $talla, $color, $precio, $stock, $detalles
    );

    if (!$producto_id) {
        throw new Exception("Error al insertar el producto");
    }

    // LOG PARA DEBUG
    error_log("Producto insertado con ID: " . $producto_id);

    // Procesar imágenes
    $imagenesGuardadas = [];
    $carpetaDestino = "../uploads/";
    
    if (!is_dir($carpetaDestino)) {
        mkdir($carpetaDestino, 0755, true);
    }

    // LOG PARA VER SI HAY IMÁGENES
    error_log("Archivos recibidos: " . print_r($_FILES, true));

    if (!empty($_FILES['imagenes']['name'][0])) {
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
        $maxTamano = 2 * 1024 * 1024;

        foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
            // ✅ LOG DE CADA IMAGEN
            error_log("Procesando imagen $key: " . $_FILES['imagenes']['name'][$key]);
            
            if ($_FILES['imagenes']['error'][$key] !== UPLOAD_ERR_OK) {
                error_log("Error en upload de imagen $key: " . $_FILES['imagenes']['error'][$key]);
                continue;
            }

            if ($_FILES['imagenes']['size'][$key] > $maxTamano) {
                throw new Exception("⚠️ Imagen muy grande: " . $_FILES['imagenes']['name'][$key]);
            }

            $extension = strtolower(pathinfo($_FILES['imagenes']['name'][$key], PATHINFO_EXTENSION));
            if (!in_array($extension, $extensionesPermitidas)) {
                throw new Exception("⚠️ Extensión no permitida: $extension");
            }

            $nombreUnico = uniqid('prod_', true) . '.' . $extension;
            $rutaCompleta = $carpetaDestino . $nombreUnico;

            if (move_uploaded_file($tmp_name, $rutaCompleta)) {
                error_log("✅ Archivo movido a: $rutaCompleta");
                
                // Insertar en tabla imagenes_productos
                $insertado = $producto->insertarImagen($producto_id, $nombreUnico);
                
                if ($insertado) {
                    error_log("✅ Imagen insertada en BD: $nombreUnico");
                    $imagenesGuardadas[] = $nombreUnico;
                } else {
                    error_log("❌ Error al insertar imagen en BD: $nombreUnico");
                }
            } else {
                error_log("❌ Error al mover archivo: " . $_FILES['imagenes']['name'][$key]);
            }
        }
    } else {
        error_log(" No se recibieron imágenes en el formulario");
    }

    error_log("Total de imágenes guardadas: " . count($imagenesGuardadas));

    $response = [
        "success" => true,
        "message" => "Producto agregado correctamente",
        "producto_id" => $producto_id,
        "imagenes_guardadas" => count($imagenesGuardadas)
    ];
    break;
        case "editar":
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        throw new Exception("ID de producto no válido");
    }

    //Actualizar datos del producto
    // Sanitize detalles para evitar que se guarden <p> innecesarios
    $detalles = $_POST['detalles'] ?? '';
    $detalles = trim(preg_replace('#</?p[^>]*>#i', '', $detalles));

    $data = [
        "id"       => $id,
        "nombre"   => trim($_POST['nombre'] ?? ''),
        "modelo"   => trim($_POST['modelo'] ?? ''),
        "artesano" => trim($_POST['artesano'] ?? ''),
        "categoria"=> trim($_POST['categoria'] ?? ''),
        "talla"    => trim($_POST['talla'] ?? ''),
        "color"    => trim($_POST['color'] ?? ''),
        "precio"   => floatval($_POST['precio'] ?? 0),
        "stock"    => intval($_POST['stock'] ?? 0),
        "detalles" => $detalles
    ];

    if (!$producto->actualizar($data)) {
        throw new Exception("Error al actualizar datos del producto");
    }

    //Eliminar imágenes marcadas
    if (!empty($_POST['imagenesEliminar'])) {
        $imagenesEliminar = explode(',', $_POST['imagenesEliminar']);
        foreach ($imagenesEliminar as $img) {
            $img = trim($img);
            if (!empty($img)) {
                // Eliminar de la BD
                $producto->eliminarImagenPorRuta($id, $img);

                // Eliminar archivo físico
                $rutaArchivo = "../uploads/" . $img;
                if (file_exists($rutaArchivo)) {
                    unlink($rutaArchivo);
                }
            }
        }
    }

    //Subir nuevas imágenes (si existen)
    if (!empty($_FILES['imagenes']['name'][0])) {
        $carpetaDestino = "../uploads/";
        if (!file_exists($carpetaDestino)) {
            mkdir($carpetaDestino, 0755, true);
        }

        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
        $maxTamano = 2 * 1024 * 1024;

        foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['imagenes']['error'][$key] !== UPLOAD_ERR_OK) {
                continue;
            }

            if ($_FILES['imagenes']['size'][$key] > $maxTamano) {
                throw new Exception("Imagen muy grande: " . $_FILES['imagenes']['name'][$key]);
            }

            $extension = strtolower(pathinfo($_FILES['imagenes']['name'][$key], PATHINFO_EXTENSION));
            if (!in_array($extension, $extensionesPermitidas)) {
                throw new Exception("Extensión no permitida: $extension");
            }

            $nombreUnico = uniqid('prod_', true) . '.' . $extension;
            $rutaCompleta = $carpetaDestino . $nombreUnico;

            if (move_uploaded_file($tmp_name, $rutaCompleta)) {
                // Insertar en la tabla imagenes_productos
                $producto->insertarImagen($id, $nombreUnico);
            }
        }
    }

    $response = [
        "success" => true,
        "message" => "Producto actualizado correctamente con sus imágenes"
    ];
    break;


        case "eliminar":
            $id = intval($_POST['id'] ?? 0);
            
            if ($id <= 0) {
                throw new Exception("ID no válido");
            }

            // Obtener producto para eliminar sus imágenes
            $productoData = $producto->obtenerPorId($id);
            if ($productoData) {
                $imagenes = json_decode($productoData['imagenes'] ?? '[]', true);
                $carpetaDestino = "../uploads/";
                
                // Eliminar archivos físicos
                if (is_array($imagenes)) {
                    foreach ($imagenes as $img) {
                        $rutaArchivo = $carpetaDestino . $img;
                        if (file_exists($rutaArchivo)) {
                            unlink($rutaArchivo);
                        }
                    }
                }
            }

            // Eliminar producto de BD
            if ($producto->eliminar($id)) {
                $response = [
                    "success" => true,
                    "message" => "Producto eliminado correctamente"
                ];
            } else {
                throw new Exception("Error al eliminar el producto");
            }
            break;

        case 'listar':
            $productos = $producto->obtenerTodos(); 
            echo json_encode(["data" => $productos], JSON_UNESCAPED_UNICODE);
            exit;

        case 'obtener':
            $id = intval($_GET['id'] ?? 0);
            
            if ($id <= 0) {
                throw new Exception("ID no válido");
            }

            $productoData = $producto->obtenerPorId($id);
            
            if ($productoData) {
                $response = [
                    "success" => true,
                    "data" => $productoData
                ];
            } else {
                throw new Exception("Producto no encontrado");
            }
            break;

        case 'reporte':
            try {
                $id = intval($_GET['id'] ?? 0);
                
                error_log("🔍 Iniciando reporte - ID: " . $id);
                
                if ($id <= 0) {
                    throw new Exception("ID de producto no válido");
                }

                // Obtener datos del producto
                $productoData = $producto->obtenerPorId($id);
                
                if (!$productoData) {
                    throw new Exception("Producto no encontrado para ID: " . $id);
                }

                error_log("✅ Producto encontrado: " . $productoData['nombre']);
                
                // Verificar que factura.php existe
                $rutaFactura = "../views/factura.php";
                if (!file_exists($rutaFactura)) {
                    throw new Exception("Archivo factura.php no encontrado. Ruta: " . realpath($rutaFactura));
                }

                error_log("✅ factura.php encontrado, incluyendo...");
                
                // Incluir y ejecutar la vista del reporte
                require_once $rutaFactura;
                exit;
                
            } catch (Exception $e) {
                error_log("❌ ERROR en reporte: " . $e->getMessage());
                http_response_code(500);
                echo "Error generando reporte: " . $e->getMessage();
                exit;
            }
            break;

                    case 'porCategoria':
            $categoria = $_GET['categoria'] ?? '';
            if (empty($categoria)) {
                throw new Exception("Categoría no especificada");
            }

            $productos = $producto->obtenerPorCategoria($categoria);
            echo json_encode(["data" => $productos], JSON_UNESCAPED_UNICODE);
            exit;

        case 'masVendidos':
            $productos = $producto->obtenerMasVendidos();
            echo json_encode(["data" => $productos], JSON_UNESCAPED_UNICODE);
            exit;


        default:
            throw new Exception("Acción no válida: $accion");
    }

} catch (Exception $e) {
    $response = [
        "success" => false,
        "message" => $e->getMessage(),
        "file" => basename($e->getFile()),
        "line" => $e->getLine()
    ];
    
    // Log del error
    error_log("Error en controllerProducto.php: " . $e->getMessage());
}

// Solo enviar JSON si no es reporte
if ($accion !== 'reporte') {
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}


?>