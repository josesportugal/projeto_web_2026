<?php
require __DIR__ . '/bd/ligacao.php';

// Todos os campos (cartões da lista)
$sql = "SELECT * FROM campos ORDER BY id";
$stmt = $bd->query($sql);
$campos = $stmt->fetchAll();

// Tipos que existem (opções do filtro)
$sql = "SELECT DISTINCT tipo FROM campos ORDER BY tipo";
$stmt = $bd->query($sql);
$tipos = $stmt->fetchAll();

// Preço mais alto (máximo da barra do preço)
$sql = "SELECT MAX(preco_hora) FROM campos";
$stmt = $bd->query($sql);
$precoMaximo = $stmt->fetchColumn();

// Detalhe de um campo (ex.: campos.php?id=2)
$escolhido = false;
if (isset($_GET['id'])) {
  $sql = "SELECT * FROM campos WHERE id = ?";
  $stmt = $bd->prepare($sql);
  $stmt->execute([$_GET['id']]);
  $escolhido = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Campos – Equora, centro hípico">
  <title>Campos · Equora</title>
  <link rel="icon" href="images/logo.png">
  <link rel="stylesheet" href="css/equora.css">
  <link rel="stylesheet" href="css/campos.css">
</head>
<body>
<?php require __DIR__ . '/cabecalho.php'; ?>

  <main>
    <div class="container">

      <!-- VISTA 1: lista com filtros (escondida quando se está a ver um campo) -->
      <div id="vista-lista" <?= $escolhido ? 'hidden' : '' ?>>
        <div class="titulo-pagina">
          <h1>Campos</h1>
          <p>Picadeiros, pistas de saltos e trilhos. Filtra por tipo e preço.</p>
        </div>

        <div class="filtros">
          <div class="campo">
            <label for="pesquisa">Pesquisar</label>
            <input type="search" id="pesquisa" placeholder="Escreve um nome…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          </div>
          <div class="campo">
            <label for="filtro-tipo">Tipo</label>
            <select id="filtro-tipo" data-filtro="tipo">
              <option value="">Todos</option>
              <?php foreach ($tipos as $tipo): ?>
              <option><?= $tipo['tipo'] ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="campo">
            <label for="filtro-preco">Preço máximo: <span id="valor-preco"><?= $precoMaximo ?> €/hora</span></label>
            <input type="range" id="filtro-preco" min="0" max="<?= $precoMaximo ?>" value="<?= $precoMaximo ?>" data-unidade="€/hora">
          </div>
          <button type="button" class="btn btn-claro btn-pequeno" id="limpar">Limpar filtros</button>
        </div>

        <p class="contador" id="contador" aria-live="polite"><?= count($campos) ?> resultados</p>

        <div class="grelha" id="lista">
          <?php foreach ($campos as $campo): ?>
          <article class="cartao" data-preco="<?= $campo['preco_hora'] ?>" data-tipo="<?= $campo['tipo'] ?>">
            <img src="images/campos/<?= $campo['imagem'] ?>" alt="<?= $campo['nome'] ?>">
            <div class="cartao-corpo">
              <h2><?= $campo['nome'] ?></h2>
              <div class="etiquetas">
                <span class="etiqueta"><?= $campo['tipo'] ?></span>
                <span class="etiqueta"><?= $campo['dimensoes'] ?></span>
              </div>
              <span class="preco"><?= $campo['preco_hora'] ?> € <small>/ hora</small></span>
              <a class="btn btn-pequeno" href="campos.php?id=<?= $campo['id'] ?>">Ver detalhes</a>
            </div>
          </article>
          <?php endforeach ?>
        </div>
        <p class="sem-resultados" id="sem-resultados" hidden>😕 Não encontrámos nada com esses filtros. Experimenta limpar os filtros.</p>
      </div>

      <!-- VISTA 2: detalhe de um campo (só aparece com ?id=) -->
      <div id="vista-detalhe" class="seccao" <?= $escolhido ? '' : 'hidden' ?>>
        <?php if ($escolhido): ?>
        <div class="grelha-2">
          <div class="detalhe-foto">
            <img src="images/campos/<?= $escolhido['imagem'] ?>" alt="<?= $escolhido['nome'] ?>">
          </div>
          <div class="detalhe-info">
            <h2><?= $escolhido['nome'] ?></h2>
            <p><?= $escolhido['descricao'] ?></p>
            <span class="preco"><?= $escolhido['preco_hora'] ?> € / hora</span>
            <table class="tabela-info"><tbody>
              <tr><th>Tipo</th><td><?= $escolhido['tipo'] ?></td></tr>
              <tr><th>Dimensões</th><td><?= $escolhido['dimensoes'] ?></td></tr>
              <tr><th>Disponibilidade</th><td><?= $escolhido['disponibilidade'] ?></td></tr>
            </tbody></table>
            <a class="btn btn-verde" href="reservas.php?servico=livre&item=<?= $escolhido['id'] ?>">Reservar</a>
          </div>
        </div>
        <?php endif ?>
      </div>

    </div>
  </main>
  <footer class="rodape">
    <div class="container">
      <div>
        <h3>Equora</h3>
        <p>Por cima dos que voam há os que galgam.</p>
      </div>
      <div>
        <h3>Páginas</h3>
        <a href="index.php">Início</a>
        <a href="sobre.php">Sobre nós</a>
        <a href="sobre.php#contactos">Contactos</a>
        <a href="admin/login.php">Área reservada</a>
      </div>
      <div>
        <h3>Reservar</h3>
        <a href="campos.php">Campos</a>
        <a href="cavalos.php">Cavalos</a>
        <a href="equipamento.php">Equipamento</a>
        <a href="reservas.php">Fazer reserva</a>
      </div>
      <p class="direitos">© <span id="ano">2026</span> Equora · Projeto académico de Desenvolvimento para a Web</p>
    </div>
  </footer>
  <button class="voltar-topo" id="voltar-topo" aria-label="Voltar ao topo">↑</button>

  <script src="js/comum.js"></script>
  <script src="js/filtros.js"></script>
</body>
</html>
