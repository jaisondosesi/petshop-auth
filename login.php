<?php
require __DIR__ . '/config.php';

$msg = '';

if (isset($_GET['logout'])) {
  session_destroy();
  header('Location: login.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = trim($_POST['password'] ?? '');

  if ($u === '' || $p === '') {
    $msg = 'Preencha usuário e senha.';
  } else {
    $stmt = $mysqli->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $u);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
      $stored = $row['password'];

      $isHash = str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2id$') || str_starts_with($stored, '$argon2$');

      $ok = $isHash ? password_verify($p, $stored) : hash_equals($stored, $p);

      if ($ok) {
        $_SESSION['user_id'] = (int)$row['id'];
        $_SESSION['username'] = $row['username'];

        $next = $_GET['next'] ?? 'dashboard.php';
        header('Location: ' . $next);
        exit;
      }
    }
    $msg = 'Usuário ou senha inválidos.';
  }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PetShop • Login</title>
<style>
  :root{ --bg:#0b0f19; --card:#11172a; --muted:#9bb4ff; --text:#e6e6e6; --field:#0f1424; --border:#2a3550; --brand:#3f71ff; }
  *{ box-sizing:border-box; }
  body { margin:0; font-family: Arial, Helvetica, sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; align-items:center; justify-content:center; }
  .card { width:340px; background:var(--card); padding:24px; border-radius:14px; box-shadow:0 12px 40px rgba(0,0,0,.35); }
  h1{ margin:0 0 10px; font-size:20px; }
  p.sub{ margin:0 0 18px; color:#c9d3ff; font-size:13px; }
  .msg{ background:#1c2540; padding:10px; border-radius:8px; margin:0 0 12px; font-size:13px; }
  label{ display:block; font-size:13px; margin:10px 0 6px; }
  input{ width:100%; padding:12px; border-radius:8px; border:1px solid var(--border); background:var(--field); color:var(--text); outline:none; }
  input:focus{ border-color:var(--muted); }
  button{ width:100%; margin-top:14px; padding:12px; border:none; border-radius:10px; background:var(--brand); color:#fff; font-weight:700; cursor:pointer; }
  .foot{ margin-top:14px; text-align:center; font-size:12px; color:#cbd2ff; }
  a{ color:var(--muted); text-decoration:none; }
</style>
</head>
<body>
  <div class="card">
    <?php if (isset($_SESSION['user_id'])): ?>
      <h1>Já logado</h1>
      <p class="sub">Você está autenticado como <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>.</p>
      <p><a href="dashboard.php">Ir para o dashboard</a> • <a href="login.php?logout=1">Sair</a></p>
    <?php else: ?>
      <h1>Login • PetShop</h1>
      <p class="sub">Acesse com seu usuário e senha.</p>
      <?php if ($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
      <form method="post" autocomplete="off">
        <label for="username">Usuário</label>
        <input id="username" name="username" type="text" required>
        <label for="password">Senha</label>
        <input id="password" name="password" type="password" required>
        <button type="submit">Entrar</button>
      </form>
      <div class="foot"> Insira suas credencias aqui nesse campo! </div>
    <?php endif; ?>
  </div>
</body>
</html>
