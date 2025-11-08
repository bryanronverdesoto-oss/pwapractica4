<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Verificar que es docente
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 1) {
    header('Location: index.php');
    exit;
}

// Obtener parámetros
$usuario_id = $_GET['usuario'] ?? 0;
$asignatura_id = $_GET['asignatura'] ?? 0;

if (!$usuario_id || !$asignatura_id) {
    die("Faltan parámetros necesarios.");
}

// Cargar datos del estudiante
$stmt = $pdo->prepare("SELECT nombre, email FROM usuarios WHERE id = :uid");
$stmt->execute([':uid' => $usuario_id]);
$estudiante = $stmt->fetch();

// Verificar si ya existe una nota
$stmt = $pdo->prepare("SELECT * FROM notas WHERE usuario_id = :uid AND asignatura_id = :aid LIMIT 1");
$stmt->execute([':uid' => $usuario_id, ':aid' => $asignatura_id]);
$nota = $stmt->fetch();

// Guardar cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $parcial = $_POST['parcial'] ?? 0;
    $teoria = $_POST['teoria'] ?? 0;
    $practica = $_POST['practica'] ?? 0;

    if ($nota) {
        // Actualizar
        $sql = "UPDATE notas 
                SET parcial = :parcial, teoria = :teoria, practica = :practica 
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':parcial' => $parcial,
            ':teoria' => $teoria,
            ':practica' => $practica,
            ':id' => $nota['id']
        ]);
        $mensaje = "✅ Nota actualizada correctamente";
    } else {
        // Insertar
        $sql = "INSERT INTO notas (asignatura_id, usuario_id, parcial, teoria, practica, fecha_creacion)
                VALUES (:asig, :user, :parcial, :teoria, :practica, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':asig' => $asignatura_id,
            ':user' => $usuario_id,
            ':parcial' => $parcial,
            ':teoria' => $teoria,
            ':practica' => $practica
        ]);
        $mensaje = "✅ Nota registrada correctamente";
    }

    // Recargar la nota actualizada
    $stmt = $pdo->prepare("SELECT * FROM notas WHERE usuario_id = :uid AND asignatura_id = :aid LIMIT 1");
    $stmt->execute([':uid' => $usuario_id, ':aid' => $asignatura_id]);
    $nota = $stmt->fetch();
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registrar Nota</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            width: 400px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            text-align: center;
        }

        h2 {
            color: #007BFF;
        }

        form {
            margin-top: 20px;
        }

        input {
            width: 80%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            background: #007BFF;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        a {
            display: inline-block;
            margin-top: 10px;
            color: #007BFF;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .msg {
            color: green;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="card">
    <h2>Registrar Nota</h2>

    <p><strong>Estudiante:</strong> <?= htmlspecialchars($estudiante['nombre']) ?><br>
    <strong>Email:</strong> <?= htmlspecialchars($estudiante['email']) ?></p>

    <?php if (!empty($mensaje)): ?>
        <p class="msg"><?= $mensaje ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="number" name="parcial" step="1" placeholder="Parcial (1 o 2)" value="<?= htmlspecialchars($nota['parcial'] ?? '') ?>"><br>
        <input type="number" name="teoria" step="0.01" placeholder="Nota Teoría" value="<?= htmlspecialchars($nota['teoria'] ?? '') ?>"><br>
        <input type="number" name="practica" step="0.01" placeholder="Nota Práctica" value="<?= htmlspecialchars($nota['practica'] ?? '') ?>"><br>
        <button type="submit">Guardar Nota</button>
    </form>

    <a href="dashboard_docente.php">⬅ Volver al Panel</a>
</div>
</body>
</html>
