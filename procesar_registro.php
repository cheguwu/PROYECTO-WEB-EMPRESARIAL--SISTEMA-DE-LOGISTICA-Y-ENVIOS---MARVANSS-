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
    
    // Validar datos
    if (empty($_POST['email']) || empty($_POST['nombres']) || empty($_POST['apellidos']) || 
        empty($_POST['telefono']) || empty($_POST['password'])) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos con * son obligatorios']);
        exit;
    }
    
    if ($_POST['password'] !== $_POST['confirm_password']) {
        echo json_encode(['success' => false, 'message' => 'Las contraseñas no coinciden']);
        exit;
    }
    
    if (strlen($_POST['password']) < 6) {
        echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres']);
        exit;
    }
    
    // Verificar si el email ya existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'El correo electrónico ya está registrado']);
        exit;
    }
    
    // Insertar usuario
    $sql = "INSERT INTO usuarios (email, nombres, apellidos, telefono, password, fecha_registro) 
            VALUES (:email, :nombres, :apellidos, :telefono, :password, NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':email' => $_POST['email'],
        ':nombres' => $_POST['nombres'],
        ':apellidos' => $_POST['apellidos'],
        ':telefono' => $_POST['telefono'],
        ':password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
    ]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Cuenta creada exitosamente',
        'user_id' => $pdo->lastInsertId()
    ]);
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error al registrar: ' . $e->getMessage()
    ]);
}