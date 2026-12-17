<?php
require __DIR__ . '/../bd/ligacao.php';
session_start();

$utilizador = "";
$erro = "";

// 1. Verificar o utilizador e a palavra-passe
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $utilizador = trim($_POST["utilizador"] ?? "");
  $palavraPasse = $_POST["palavra_passe"] ?? "";

  $sql = "SELECT * FROM administradores WHERE utilizador = ?";
  $stmt = $bd->prepare($sql);
  $stmt->execute([$utilizador]);
  $admin = $stmt->fetch();

  if ($admin && password_verify($palavraPasse, $admin["palavra_passe"])) {
    session_regenerate_id(true);
    $_SESSION["admin"] = $admin["nome"];
  } else {
    $erro = "Utilizador ou palavra-passe errados.";
  }
}

// 2. Se já entrou, vai para o painel
if (isset($_SESSION["admin"])) {
  header("Location: admin.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Área reservada · Equora</title>
  <link rel="icon" href="../images/logo.png">
  <link rel="stylesheet" href="../css/equora.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <header class="cabecalho">
    <div class="container">
      <a class="logo" href="../index.php"><img src="../images/logo.png" alt="Equora"></a>
      <nav class="menu-admin">
        <a href="../index.php">Voltar ao site</a>
      </nav>
    </div>
  </header>

  <main>
    <div class="container">
      <form class="formulario caixa-login" method="post">
        <h1>Área reservada</h1>
        <p class="subtitulo">Entrada só para a equipa do centro hípico.</p>
        <div class="linha-form">
          <label for="utilizador">Utilizador</label>
          <input type="text" id="utilizador" name="utilizador" autocomplete="username" required value="<?= htmlspecialchars($utilizador) ?>">
        </div>
        <div class="linha-form">
          <label for="palavra-passe">Palavra-passe</label>
          <input type="password" id="palavra-passe" name="palavra_passe" autocomplete="current-password" required>
        </div>
        <button class="btn" type="submit">Entrar</button>
        <p class="erro" role="alert"><?= $erro ?></p>
      </form>
    </div>
  </main>
  <footer class="rodape">
    <div class="container">
      <p class="direitos">© <span id="ano">2026</span> Equora · Área de administração</p>
    </div>
  </footer>
  <button class="voltar-topo" id="voltar-topo" aria-label="Voltar ao topo">↑</button>

  <script src="../js/comum.js"></script>
</body>
</html>
