<?php
require_once __DIR__ . '/../config/db.php'; 
require_once __DIR__ . '/../vendor/autoload.php';

try {
    // Instanciar base de datos
    $database = new Database();
    $db = $database->conectar();

    // Obtener categoría por GET (vacío = todos)
    $categoria = $_GET['categoria'] ?? '';

    if (!empty($categoria)) {
        // Filtrar por categoría (case-insensitive)
        $sql = "SELECT id, nombre, modelo, artesano, categoria, talla, color, precio, stock
                FROM producto
                WHERE LOWER(categoria) = LOWER(:categoria)
                ORDER BY id ASC";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':categoria', $categoria, PDO::PARAM_STR);
        $stmt->execute();
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Sin filtro
        $stmt = $db->query("SELECT id, nombre, modelo, artesano, categoria, talla, color, precio, stock FROM producto ORDER BY id ASC");
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}


    $mpdf = new \Mpdf\Mpdf(['format' => 'A4-L']); // PDF horizontal

    // Preparar título según categoría
    $tituloCategoria = !empty($categoria) ? $categoria : 'Todos los productos';
    $tituloCategoriaHtml = htmlspecialchars($tituloCategoria, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $totalProductos = count($productos);

    $html = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/x-icon" href="./../assets/img/logo.ico">
<title>Reporte de Productos</title>
<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        color: #333;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 100%;
        margin: auto;
        padding: 20px;
    }
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #E6A23C;
        padding: 1rem 1rem;
        margin-bottom: 20px;
    }
    .logo {
        width: 6rem;
        height: 6rem;
        object-fit: contain;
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
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }
    th {
        background-color: #E6A23C;
        color: white;
        font-weight: bold;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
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
<div class="container">
    <header>
        <img class="logo" src="./../assets/img/logo.png" alt="Logo del Sistema">
        <div class="header-text">
            <h1>REPORTE DE PRODUCTOS</h1>
            <p style="margin:0; font-weight:600;">Filtro: ' . $tituloCategoriaHtml . ' &nbsp; | &nbsp; Total: ' . $totalProductos . '</p>
            <p>Sistema de Gestión</p>
        </div>
    </header>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Modelo</th>
                <th>Artesano</th>
                <th>Categoría</th>
                <th>Talla</th>
                <th>Color</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>';

foreach ($productos as $p) {
    $html .= '
        <tr>
            <td>' . htmlspecialchars($p['id']) . '</td>
            <td>' . htmlspecialchars($p['nombre']) . '</td>
            <td>' . htmlspecialchars($p['modelo']) . '</td>
            <td>' . htmlspecialchars($p['artesano']) . '</td>
            <td>' . htmlspecialchars($p['categoria']) . '</td>
            <td>' . htmlspecialchars($p['talla']) . '</td>
            <td>' . htmlspecialchars($p['color']) . '</td>
            <td>$' . number_format($p['precio'], 2) . '</td>
            <td>' . htmlspecialchars($p['stock']) . '</td>
        </tr>';
}

$html .= '
        </tbody>
    </table>

    <div class="footer">
        REPORTE GENERADO EL ' . date("d/m/Y H:i:s") . ' - SISTEMA DE GESTIÓN DE PRODUCTOS
    </div>
</div>
</body>
</html>';

$mpdf->WriteHTML($html);

// Generar nombre de archivo seguro que incluya la categoría (o Todos)
$safeCategory = $categoria ? preg_replace('/[^A-Za-z0-9_\-]/', '_', str_replace(' ', '_', $categoria)) : 'Todos';
$fileName = 'Reporte_Productos_' . $safeCategory . '.pdf';
$mpdf->Output($fileName, "I"); // "I" = ver en navegador, "D" = descargar
?>
