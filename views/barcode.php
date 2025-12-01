<?php
require __DIR__ . '/../vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;

// Obtener el código desde la URL
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '000000';

$generator = new BarcodeGeneratorPNG();

// Mostrar directamente en el navegador
header('Content-Type: image/png');
echo $generator->getBarcode($codigo, $generator::TYPE_CODE_128);
