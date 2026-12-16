<?php
/* CABEÇALHO – incluído em todas as páginas com require */

$paginas = [
  "index.php"       => "Início",
  "campos.php"      => "Campos",
  "cavalos.php"     => "Cavalos",
  "equipamento.php" => "Equipamento",
  "reservas.php"    => "Reservas",
  "sobre.php"       => "Sobre nós"
];

// Página onde estamos (ex.: "cavalos.php"), para a marcar no menu
$paginaAtual = basename($_SERVER['SCRIPT_NAME']);
?>
<header class="cabecalho" id="cabecalho">
  <div class="container">
    <a class="logo" href="index.php"><img src="images/logo.png" alt="Equora"></a>
    <button class="btn-menu" id="btn-menu" aria-label="Abrir menu">☰</button>
    <nav class="menu" id="menu">
      <ul>
        <?php foreach ($paginas as $ficheiro => $nome): ?>
        <li><a href="<?= $ficheiro ?>" <?= $ficheiro == $paginaAtual ? 'aria-current="page"' : '' ?>><?= $nome ?></a></li>
        <?php endforeach ?>
      </ul>
    </nav>
  </div>
</header>
<script>
  /* Menu ☰ no telemóvel */
  document.getElementById("btn-menu").addEventListener("click", function () {
    document.getElementById("menu").classList.toggle("aberto");
  });
</script>
