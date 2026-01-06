<?php
session_start();
header('Content-Type: application/json');

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'marvannss_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Validar datos requeridos
    $required = ['nombres_remitente', 'apellidos_remitente', 'telefono', 'email', 'producto', 'direccion_recogida', 'direccion_entrega', 'ciudad_origen', 'ciudad_destino', 'peso', 'tipo_servicio', 'metodo_pago'];
    
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "El campo $field es obligatorio"]);
            exit;
        }
    }
    
    // Insertar en la base de datos
    $sql = "INSERT INTO pedidos (
        nombres_remitente, apellidos_remitente, telefono, email, producto, 
        fecha_envio, direccion_recogida, direccion_entrega, ciudad_origen, 
        ciudad_destino, alto, ancho, largo, peso, tipo_servicio, 
        valor_contenido, metodo_pago, notas, estado, fecha_creacion
    ) VALUES (
        :nombres_remitente, :apellidos_remitente, :telefono, :email, :producto,
        :fecha_envio, :direccion_recogida, :direccion_entrega, :ciudad_origen,
        :ciudad_destino, :alto, :ancho, :largo, :peso, :tipo_servicio,
        :valor_contenido, :metodo_pago, :notas, 'Pendiente', NOW()
    )";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombres_remitente' => $_POST['nombres_remitente'],
        ':apellidos_remitente' => $_POST['apellidos_remitente'],
        ':telefono' => $_POST['telefono'],
        ':email' => $_POST['email'],
        ':producto' => $_POST['producto'],
        ':fecha_envio' => $_POST['fecha_envio'] ?? date('Y-m-d'),
        ':direccion_recogida' => $_POST['direccion_recogida'],
        ':direccion_entrega' => $_POST['direccion_entrega'],
        ':ciudad_origen' => $_POST['ciudad_origen'],
        ':ciudad_destino' => $_POST['ciudad_destino'],
        ':alto' => $_POST['alto'] ?? null,
        ':ancho' => $_POST['ancho'] ?? null,
        ':largo' => $_POST['largo'] ?? null,
        ':peso' => $_POST['peso'],
        ':tipo_servicio' => $_POST['tipo_servicio'],
        ':valor_contenido' => $_POST['valor_contenido'] ?? null,
        ':metodo_pago' => $_POST['metodo_pago'],
        ':notas' => $_POST['notas'] ?? null
    ]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Pedido enviado correctamente',
        'tracking_code' => 'MV' . str_pad($pdo->lastInsertId(), 6, '0', STR_PAD_LEFT)
    ]);
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error al procesar el pedido: ' . $e->getMessage()
    ]);
}