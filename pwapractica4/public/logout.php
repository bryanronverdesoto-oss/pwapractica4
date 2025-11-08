<?php
session_start();        // Inicia la sesión actual
session_unset();        // Limpia todas las variables de sesión
session_destroy();      // Elimina la sesión actual

// Redirige al login
header("Location: index.php");
exit;
?>
