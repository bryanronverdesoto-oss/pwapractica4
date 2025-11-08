<?php
require_once __DIR__ . '/includes/db.php';

$h1 = password_hash('docente123', PASSWORD_DEFAULT);
$h2 = password_hash('est123', PASSWORD_DEFAULT);

$pdo->prepare("INSERT INTO usuarios (nombre,email,rol,contrasena) VALUES ('Profesor Prueba','docente@prueba.com',1,:p)")->execute([':p'=>$h1]);
$pdo->prepare("INSERT INTO usuarios (nombre,email,rol,contrasena) VALUES ('Alumno Prueba','estudiante@prueba.com',2,:p)")->execute([':p'=>$h2]);

echo 'Usuarios creados correctamente';
