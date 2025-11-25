<?php
// ruta: /scripts/get_alumnos.php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

// Recibimos curso por GET (ej. curso='5A')
$curso = isset($_GET['curso']) ? trim($_GET['curso']) : '5A';

try {
    // 1) Obtener todos los alumnos de ese curso
    $stmt = $pdo->prepare("
        SELECT id, nombre
        FROM alumnos
        WHERE curso = ?
        ORDER BY nombre
    ");
    $stmt->execute([$curso]);
    $alumnosRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $resultado = [];
    foreach ($alumnosRaw as $alumno) {
        $alumnoId = (int)$alumno['id'];

        // 2) Obtener todas las tareas de ese alumno
        $stmt2 = $pdo->prepare("
            SELECT tarea_num, hecha
            FROM tareas
            WHERE alumno_id = ?
            ORDER BY tarea_num ASC
        ");
        $stmt2->execute([$alumnoId]);

        // Para saber cuántas filas hay en total (siempre que no existan tareas insertadas,
        // rowCount() podrá servir; en MySQL/PDO funciona bien para SELECT sin cursor dinámico)
        $tareasCount = $stmt2->rowCount();

        // Inicializamos array de 20 posiciones con 0 (si tu numTareas = 20)
        $tareas = array_fill(1, 20, 0);
        while ($fila = $stmt2->fetch(PDO::FETCH_ASSOC)) {
            $num = (int)$fila['tarea_num'];
            $tareas[$num] = (int)$fila['hecha'];
        }

        // 3) Obtener las 8 notas parciales desde notas_parciales
        $stmt3 = $pdo->prepare("
            SELECT indice, valor
            FROM notas_parciales
            WHERE alumno_id = ? AND curso = ?
        ");
        $stmt3->execute([$alumnoId, $curso]);
        // Inicializamos array de 8 posiciones con ''
        $notasArray = array_fill(0, 8, '');
        while ($filaNota = $stmt3->fetch(PDO::FETCH_ASSOC)) {
            $idx = (int)$filaNota['indice'];
            if ($idx >= 0 && $idx < 8) {
                $notasArray[$idx] = (float)$filaNota['valor'];
            }
        }

        $resultado[] = [
            'id'           => $alumnoId,
            'nombre'       => $alumno['nombre'],
            'tareas'       => array_values($tareas),
            'tareasCount'  => $tareasCount,   // <--- Indicamos cuántas filas efectivas hay en la tabla `tareas`
            'notas'        => $notasArray
        ];
    }

    echo json_encode(['status' => 'ok', 'alumnos' => $resultado]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}


