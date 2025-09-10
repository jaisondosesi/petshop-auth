<?php
require __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
  $next = urlencode('dashboard.php');
  header('Location: login.php?next=' . $next);
  exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'usuário');
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PetShop • Dashboard</title>
<style>
  body{ margin:0; font-family: Arial, Helvetica, sans-serif; background:#0b0f19; color:#e6e6e6; }
  header{ display:flex; justify-content:space-between; align-items:center; padding:14px 20px; background:#11172a; position:sticky; top:0; }
  a{ color:#9bb4ff; text-decoration:none; }
  .wrap{ max-width:920px; margin:30px auto; padding:0 20px; }
  .card{ background:#11172a; padding:18px; border-radius:12px; margin-bottom:16px; }
</style>
</head>
<body>
  <header>
    <strong>PetShop • Dashboard</strong>
    <nav>
      Olá, <?= $username ?> • <a href="login.php?logout=1">Sair</a>
    </nav>
  </header>
  <div class="wrap">
    <div class="card">
      <h2>Bem-vindo(a)!</h2>
      <p>Sua autentificação foi realizada com sucesso, muito bem.</p>
      <p>Saia da sua sessão em 'Sair' no canto superior direito da tela. </p>
    </div>
  </div>
</body>
</html>
