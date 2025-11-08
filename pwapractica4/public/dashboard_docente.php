<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 1) {
    header('Location: index.php');
    exit;
}

// Cargar asignaturas
$asignaturas = $pdo->query("SELECT * FROM asignaturas ORDER BY nombre")->fetchAll();

// Obtener la asignatura seleccionada
$sel_asig = isset($_GET['asignatura']) ? intval($_GET['asignatura']) : 0;

$estudiantes = [];
if ($sel_asig > 0) {
    $sql = "SELECT u.id, u.nombre, u.email
            FROM usuarios u
            JOIN asignaturas_estudiante ae ON ae.usuario_id = u.id
            WHERE ae.asignatura_id = :aid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':aid' => $sel_asig]);
    $estudiantes = $stmt->fetchAll();
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Panel Docente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #007BFF;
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

        select, button {
            padding: 10px;
            font-size: 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th {
            background: #007BFF;
            color: white;
        }

        td, th {
            padding: 10px;
            text-align: center;
        }

        a {
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .logout {
            background: red;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<header>
    <h2>Panel del Docente</h2>
    <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['user']['nombre']) ?></strong></p>
    <form action="logout.php" method="post" style="display:inline;">
        <button class="logout">Cerrar sesión</button>
    </form>
</header>

<div class="container">
    <h3>Seleccionar Asignatura</h3>
    <form method="get">
        <select name="asignatura" onchange="this.form.submit()">
            <option value="0">-- Seleccione una asignatura --</option>
            <?php foreach($asignaturas as $a): ?>
                <option value="<?= $a['id'] ?>" <?= ($sel_asig == $a['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($sel_asig && count($estudiantes) > 0): ?>
        <h3>Estudiantes inscritos</h3>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Acción</th>
            </tr>
            <?php foreach ($estudiantes as $e): ?>
                <tr>
                    <td><?= htmlspecialchars($e['nombre']) ?></td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td>
                        <a href="notas_add.php?usuario=<?= $e['id'] ?>&asignatura=<?= $sel_asig ?>">Agregar / Editar Nota</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php elseif ($sel_asig): ?>
        <p>No hay estudiantes registrados en esta asignatura.</p>
    <?php endif; ?>
</div>

</body>
</html>
