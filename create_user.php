<?php
require __DIR__ . '/config.php';

$u = trim($_GET['u'] ?? 'admin');
$p = trim($_GET['p'] ?? '123456');

if ($u === '' || $p === '') {
  die('Informe u e p, ex: create_user.php?u=admin&p=123456');
}

$hash = password_hash($p, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
$stmt->bind_param('ss', $u, $hash);

if ($stmt->execute()) {
  echo 'Usuário criado com sucesso: ' . htmlspecialchars($u);
} else {
  if ($mysqli->errno === 1062) {
    echo 'Nome de usuário já existe.';
  } else {
    echo 'Erro: ' . $mysqli->error;
  }
}
