<?php
require __DIR__ . '/bd/ligacao.php';

// Todo o equipamento (cartões da lista)
$sql = "SELECT * FROM equipamento ORDER BY id";
$stmt = $bd->query($sql);
$equipamento = $stmt->fetchAll();

// Categorias que existem (opções do filtro)
$sql = "SELECT DISTINCT categoria FROM equipamento ORDER BY categoria";
$stmt = $bd->query($sql);
$categorias = $stmt->fetchAll();

// Preço mais alto (máximo da barra do preço)
$sql = "SELECT MAX(preco_dia) FROM equipamento";
$stmt = $bd->query($sql);
$precoMaximo = $stmt->fetchColumn();

// Detalhe de um item (ex.: equipamento.php?id=4)
$escolhido = false;
if (isset($_GET['id'])) {
  $sql = "SELECT * FROM equipamento WHERE id = ?";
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
  <meta name="description" content="Equipamento – Equora, centro hípico">
  <title>Equipamento · Equora</title>
  <link rel="icon" href="images/logo.png">
  <link rel="stylesheet" href="css/equora.css">
  <link rel="stylesheet" href="css/equipamento.css">
</head>
<body>
<?php require __DIR__ . '/cabecalho.php'; ?>

  <main>
    <div class="container">

      <!-- VISTA 1: lista com filtros (escondida quando se está a ver um item) -->
      <div id="vista-lista" <?= $escolhido ? 'hidden' : '' ?>>
        <div class="titulo-pagina">
          <h1>Equipamento</h1>
          <p>Capacetes, selas, botas e acessórios para alugar.</p>
        </div>

        <div class="filtros">
          <div class="campo">
            <label for="pesquisa">Pesquisar</label>
            <input type="search" id="pesquisa" placeholder="Escreve um nome…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          </div>
          <div class="campo">
            <label for="filtro-categoria">Categoria</label>
            <select id="filtro-categoria" data-filtro="categoria">
              <option value="">Todos</option>
              <?php foreach ($categorias as $categoria): ?>
              <option><?= $categoria['categoria'] ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="campo">
            <label for="filtro-preco">Preço máximo: <span id="valor-preco"><?= $precoMaximo ?> €/dia</span></label>
            <input type="range" id="filtro-preco" min="0" max="<?= $precoMaximo ?>" value="<?= $precoMaximo ?>" data-unidade="€/dia">
          </div>
          <button type="button" class="btn btn-claro btn-pequeno" id="limpar">Limpar filtros</button>
        </div>

        <p class="contador" id="contador" aria-live="polite"><?= count($equipamento) ?> resultados</p>

        <div class="grelha" id="lista">
          <?php foreach ($equipamento as $item): ?>
          <article class="cartao" data-preco="<?= $item['preco_dia'] ?>" data-categoria="<?= $item['categoria'] ?>">
            <img src="images/equipamento/<?= $item['imagem'] ?>" alt="<?= $item['nome'] ?>">
            <div class="cartao-corpo">
              <h2><?= $item['nome'] ?></h2>
              <div class="etiquetas">
                <span class="etiqueta"><?= $item['categoria'] ?></span>
                <span class="etiqueta"><?= $item['tamanhos'] ?></span>
              </div>
              <span class="preco"><?= $item['preco_dia'] ?> € <small>/ dia</small></span>
              <a class="btn btn-pequeno" href="equipamento.php?id=<?= $item['id'] ?>">Ver detalhes</a>
            </div>
          </article>
          <?php endforeach ?>
        </div>
        <p class="sem-resultados" id="sem-resultados" hidden>😕 Não encontrámos nada com esses filtros. Experimenta limpar os filtros.</p>
      </div>

      <!-- VISTA 2: detalhe de um item (só aparece com ?id=) -->
      <div id="vista-detalhe" class="seccao" <?= $escolhido ? '' : 'hidden' ?>>
        <?php if ($escolhido): ?>
        <div class="grelha-2">
          <div class="detalhe-foto">
            <img src="images/equipamento/<?= $escolhido['imagem'] ?>" alt="<?= $escolhido['nome'] ?>">
          </div>
          <div class="detalhe-info">
            <h2><?= $escolhido['nome'] ?></h2>
            <p><?= $escolhido['descricao'] ?></p>
            <span class="preco"><?= $escolhido['preco_dia'] ?> € / dia</span>
            <table class="tabela-info"><tbody>
              <tr><th>Categoria</th><td><?= $escolhido['categoria'] ?></td></tr>
              <tr><th>Tamanhos</th><td><?= $escolhido['tamanhos'] ?></td></tr>
              <tr><th>Em stock</th><td><?= $escolhido['stock'] ?></td></tr>
            </tbody></table>
            <a class="btn btn-verde" href="reservas.php?servico=material&item=<?= $escolhido['id'] ?>">Reservar</a>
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
