<?php
$mysqli = new mysqli('localhost', 'root', '', 'petshop_db');
if ($mysqli->connect_errno) { die('Erro de conexão: ' . $mysqli->connect_error); }

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
