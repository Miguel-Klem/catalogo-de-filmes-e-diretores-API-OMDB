
<?php
// Bloqueia quem não fez login
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: cadastro.php');
    exit();
}
