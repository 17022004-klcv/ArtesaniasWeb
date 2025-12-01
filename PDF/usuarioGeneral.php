<?php
require_once __DIR__ . '/../config/db.php'; 
require_once __DIR__ . '/../vendor/autoload.php';

try {
    // Instanciar base de datos y modelo Usuario
    $database = new Database();
    $db = $database->conectar();

    // Soporta filtro por rol via GET ?rol=
    $rol = $_GET['rol'] ?? '';

    if (!empty($rol)) {
        $sql = "SELECT id, nombres, email, usuario, rol, fecha_registro, updated_at
                FROM usuarios
                WHERE LOWER(rol) = LOWER(:rol)
                ORDER BY id ASC";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':rol', $rol, PDO::PARAM_STR);
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $db->query("SELECT id, nombres, email, usuario, rol, fecha_registro, updated_at FROM usuarios ORDER BY id ASC");
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}


$mpdf = new \Mpdf\Mpdf(['format' => 'A4-L']); // PDF en horizontal para que se vea mejor la tabla
// Preparar título y totales
$tituloRol = !empty($rol) ? $rol : 'Todos los usuarios';
$tituloRolHtml = htmlspecialchars($tituloRol, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$totalUsuarios = count($usuarios);

$html = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/x-icon" href="./../assets/img/logo.ico">
<title>Reporte de Usuarios</title>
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
            <h1>REPORTE DE USUARIOS</h1>
            <p style="margin:0; font-weight:600;">Filtro: ' . $tituloRolHtml . ' &nbsp; | &nbsp; Total: ' . $totalUsuarios . '</p>
            <p>Sistema de Gestión</p>
        </div>
    </header>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombres</th>
                <th>Email</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Fecha de Registro</th>
                <th>Última Actualización</th>
            </tr>
        </thead>
        <tbody>';

foreach ($usuarios as $u) {
    $html .= '
        <tr>
            <td>' . htmlspecialchars($u['id']) . '</td>
            <td>' . htmlspecialchars($u['nombres']) . '</td>
            <td>' . htmlspecialchars($u['email']) . '</td>
            <td>' . htmlspecialchars($u['usuario']) . '</td>
            <td>' . htmlspecialchars($u['rol'] ?? '') . '</td>
            <td>' . date("d/m/Y H:i:s", strtotime($u['fecha_registro'])) . '</td>
            <td>' . date("d/m/Y H:i:s", strtotime($u['updated_at'])) . '</td>
        </tr>';
}

$html .= '
        </tbody>
    </table>

    <div class="footer">
        REPORTE GENERADO EL ' . date("d/m/Y H:i:s") . ' - SISTEMA DE GESTIÓN DE USUARIOS
    </div>
</div>
</body>
</html>';

try {
    $mpdf->WriteHTML($html);

    // Nombre de archivo que incluya rol (limpio)
    $safeRol = $rol ? preg_replace('/[^A-Za-z0-9_\-]/', '_', str_replace(' ', '_', $rol)) : 'Todos';
    $fileName = 'Reporte_Usuarios_' . $safeRol . '.pdf';
    $mpdf->Output($fileName, "I"); // "I" = mostrar en navegador, "D" = descargar
} catch (\Mpdf\MpdfException $e) {
    // Log y salida legible para depuración (devuelve HTML en lugar de PDF)
    error_log("mPDF error en usuarioGeneral.php: " . $e->getMessage());
    header('Content-Type: text/html; charset=utf-8');
    echo '<h2>Error generando PDF</h2>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    exit;
} catch (Exception $e) {
    error_log("Error inesperado en usuarioGeneral.php: " . $e->getMessage());
    header('Content-Type: text/html; charset=utf-8');
    echo '<h2>Error inesperado generando el PDF</h2>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    exit;
}
?>