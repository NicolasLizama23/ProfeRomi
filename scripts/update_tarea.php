<?php
// update_tarea.php

header('Content-Type: application/json');

try {
    // 1) Conecta con las credenciales REALES:
    //    - Si en tu instalación de XAMPP/MAMP el usuario es "root" y no tiene contraseña, deja la contraseña vacía.
    $pdo = new PDO(
        "mysql:host=localhost;dbname=proferom_proferomi;charset=utf8",
        "root",   // <- aquí pon tu usuario real
        ""        // <- aquí pon tu contraseña real (o "" si no tiene)
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2) Obtener parámetros POST
    $alumnoId = isset($_POST['alumno_id']) ? intval($_POST['alumno_id']) : null;
    $tareaNum = isset($_POST['tarea_num'])  ? intval($_POST['tarea_num'])  : null;
    $hecha    = isset($_POST['hecha'])      ? intval($_POST['hecha'])      : 0;

    if ($alumnoId === null || $tareaNum === null) {
        throw new Exception("Faltan parámetros obligatorios (alumno_id o tarea_num).");
    }

    // 3) Insert o Update (upsert) en la tabla 'tareas'
    $stmt = $pdo->prepare("
        INSERT INTO tareas (alumno_id, tarea_num, hecha)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE hecha = VALUES(hecha)
    ");
    $stmt->execute([$alumnoId, $tareaNum, $hecha]);

    echo json_encode(['status' => 'ok']);
    exit;

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => "No se pudo actualizar la tarea: " . $e->getMessage()
    ]);
    exit;
}
?>


