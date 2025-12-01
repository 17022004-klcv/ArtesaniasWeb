<?php
// Verificar si la variable existe
if (!isset($productoData)) {
    error_log("❌ productData NO está definida");
    die("Error: productData no está definida");
} else {
    error_log("✅ productData definida. ID: " . $productoData['id']);
}

// Corrige la ruta del autoload
require_once __DIR__ . '/../vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;

// El controlador pasa $productoData, así que usamos esa variable
$producto = $productoData;

// Generar el código de barras como base64
$codigoBarras = $producto['id'] . '-' . $producto['modelo'];
$generator = new BarcodeGeneratorPNG();
try {
    $barcodeImage = $generator->getBarcode($codigoBarras, $generator::TYPE_CODE_128);
    $barcodeBase64 = base64_encode($barcodeImage);
} catch (Exception $e) {
    error_log("Error generando código de barras: " . $e->getMessage());
    $barcodeBase64 = '';
}

$mpdf = new \Mpdf\Mpdf();

$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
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

    

        .producto-id {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            padding: 10px;
            border: 1px solid #ccc;
            background-color: #E6A23C33;
            border-radius: 6px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <img class="logo" src="./../assets/img/logo.png" alt="Logo del Sistema">
            <div class="header-text">
                <h1>REPORTE DE PRODUCTO</h1>
                <p>Sistema de Gestión</p>
            </div>
        </header>

        <div class="producto-id">
            Producto ID: ' . $producto['id'] . '
        </div>

        <table class="info-table">
            <tr>
                <td>Nombre:</td>
                <td>' . htmlspecialchars($producto['nombre']) . '</td>
            </tr>
            <tr>
                <td>Modelo:</td>
                <td>' . htmlspecialchars($producto['modelo']) . '</td>
            </tr>
            <tr>
                <td>Artesano:</td>
                <td>' . htmlspecialchars($producto['artesano']) . '</td>
            </tr>
            <tr>
                <td>Categoría:</td>
                <td>' . htmlspecialchars($producto['categoria']) . '</td>
            </tr>
            <tr>
                <td>Talla:</td>
                <td>' . htmlspecialchars($producto['talla']) . '</td>
            </tr>
            <tr>
                <td>Color:</td>
                <td>' . htmlspecialchars($producto['color']) . '</td>
            </tr>
            <tr>
                <td>Precio:</td>
                <td>$' . number_format($producto['precio'], 2) . '</td>
            </tr>
            <tr>
                <td>Stock:</td>
                <td>' . htmlspecialchars($producto['stock']) . ' unidades</td>
            </tr>
            <tr>
                <td>Detalles:</td>
                <td>' . htmlspecialchars($producto['detalles']) . '</td>
            </tr>
        </table>

        <div class="barcode-section">
            <h3>Código de Producto</h3>';

// Agregar el código de barras solo si se generó correctamente
if (!empty($barcodeBase64)) {
    $html .= '<img src="data:image/png;base64,' . $barcodeBase64 . '" style="max-width: 400px;" alt="Código de barras">';
} else {
    $html .= '<p style="color: red;">Error al generar código de barras</p>';
}

$html .= '
            <p><strong>Código:</strong> ' . $producto['id'] . '-' . htmlspecialchars($producto['modelo']) . '</p>
        </div>

        <div class="footer">
            REPORTE GENERADO EL ' . date("d/m/Y") . ' - SISTEMA DE INVENTARIO
        </div>
    </div>
</body>
</html>';

$mpdf->WriteHTML($html);
$mpdf->Output();
?>