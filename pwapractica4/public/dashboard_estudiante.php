<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Verificar que el usuario sea un estudiante
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 2) {
    header('Location: index.php');
    exit;
}

// Obtener el id del estudiante
$usuario_id = $_SESSION['user']['id'];

// Consultar las notas del estudiante
$sql = "SELECT a.nombre AS asignatura, n.parcial, n.teoria, n.practica, n.fecha_creacion
        FROM notas n
        JOIN asignaturas a ON a.id = n.asignatura_id
        WHERE n.usuario_id = :uid
        ORDER BY n.fecha_creacion DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':uid' => $usuario_id]);
$notas = $stmt->fetchAll();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Panel Estudiante</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #28a745;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            margin: 40px auto;
            width: 80%;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #28a745;
            color: white;
        }

        .logout {
            background: red;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: white;
        }

        .no-notas {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>
<body>

<header>
    <h2>Panel del Estudiante</h2>
    <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['user']['nombre']) ?></strong></p>
    <form action="logout.php" method="post" style="display:inline;">
        <button class="logout">Cerrar sesión</button>
    </form>
</header>

<div class="container">
    <h3>Mis Calificaciones</h3>

    <?php if (count($notas) > 0): ?>
        <table>
            <tr>
                <th>Asignatura</th>
                <th>Parcial</th>
                <th>Teoría</th>
                <th>Práctica</th>
                <th>Fecha de Registro</th>
            </tr>
            <?php foreach ($notas as $n): ?>
                <tr>
                    <td><?= htmlspecialchars($n['asignatura']) ?></td>
                    <td><?= htmlspecialchars($n['parcial']) ?></td>
                    <td><?= htmlspecialchars($n['teoria']) ?></td>
                    <td><?= htmlspecialchars($n['practica']) ?></td>
                    <td><?= htmlspecialchars($n['fecha_creacion']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="no-notas">📋 Aún no tienes notas registradas.</p>
    <?php endif; ?>
</div>

</body>
</html>
