<?php
require __DIR__ . '/bd/ligacao.php';

// Todos os cavalos (cartões da lista)
$sql = "SELECT * FROM cavalos ORDER BY id";
$stmt = $bd->query($sql);
$cavalos = $stmt->fetchAll();

// Raças e níveis que existem (opções dos filtros)
$sql = "SELECT DISTINCT raca FROM cavalos ORDER BY raca";
$stmt = $bd->query($sql);
$racas = $stmt->fetchAll();

$sql = "SELECT DISTINCT nivel FROM cavalos ORDER BY nivel";
$stmt = $bd->query($sql);
$niveis = $stmt->fetchAll();

// Preço mais alto (máximo da barra do preço)
$sql = "SELECT MAX(preco_hora) FROM cavalos";
$stmt = $bd->query($sql);
$precoMaximo = $stmt->fetchColumn();

// Detalhe de um cavalo (ex.: cavalos.php?id=3)
$escolhido = false;
if (isset($_GET['id'])) {
  $sql = "SELECT * FROM cavalos WHERE id = ?";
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
  <meta name="description" content="Cavalos – Equora, centro hípico">
  <title>Cavalos · Equora</title>
  <link rel="icon" href="images/logo.png">
  <link rel="stylesheet" href="css/equora.css">
  <link rel="stylesheet" href="css/cavalos.css">
</head>
<body>
<?php require __DIR__ . '/cabecalho.php'; ?>

  <main>
    <div class="container">

      <!-- VISTA 1: lista com filtros (escondida quando se está a ver um cavalo) -->
      <div id="vista-lista" <?= $escolhido ? 'hidden' : '' ?>>
        <div class="titulo-pagina">
          <h1>Cavalos</h1>
          <p>Conheça os nossos cavalos. Filtra por raça, nível e preço.</p>
        </div>

        <div class="filtros">
          <div class="campo">
            <label for="pesquisa">Pesquisar</label>
            <input type="search" id="pesquisa" placeholder="Escreve um nome…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          </div>
          <div class="campo">
            <label for="filtro-raca">Raça</label>
            <select id="filtro-raca" data-filtro="raca">
              <option value="">Todos</option>
              <?php foreach ($racas as $raca): ?>
              <option><?= $raca['raca'] ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="campo">
            <label for="filtro-nivel">Nível</label>
            <select id="filtro-nivel" data-filtro="nivel">
              <option value="">Todos</option>
              <?php foreach ($niveis as $nivel): ?>
              <option><?= $nivel['nivel'] ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="campo">
            <label for="filtro-preco">Preço máximo: <span id="valor-preco"><?= $precoMaximo ?> €/hora</span></label>
            <input type="range" id="filtro-preco" min="0" max="<?= $precoMaximo ?>" value="<?= $precoMaximo ?>" data-unidade="€/hora">
          </div>
          <button type="button" class="btn btn-claro btn-pequeno" id="limpar">Limpar filtros</button>
        </div>

        <p class="contador" id="contador" aria-live="polite"><?= count($cavalos) ?> resultados</p>

        <div class="grelha" id="lista">
          <?php foreach ($cavalos as $cavalo): ?>
          <article class="cartao" data-preco="<?= $cavalo['preco_hora'] ?>" data-raca="<?= $cavalo['raca'] ?>" data-nivel="<?= $cavalo['nivel'] ?>">
            <img src="images/cavalos/<?= $cavalo['imagem'] ?>" alt="<?= $cavalo['nome'] ?>">
            <div class="cartao-corpo">
              <h2><?= $cavalo['nome'] ?></h2>
              <div class="etiquetas">
                <span class="etiqueta"><?= $cavalo['raca'] ?></span>
                <span class="etiqueta"><?= $cavalo['nivel'] ?></span>
              </div>
              <span class="preco"><?= $cavalo['preco_hora'] ?> € <small>/ hora</small></span>
              <a class="btn btn-pequeno" href="cavalos.php?id=<?= $cavalo['id'] ?>">Ver detalhes</a>
            </div>
          </article>
          <?php endforeach ?>
        </div>
        <p class="sem-resultados" id="sem-resultados" hidden> Não encontrámos nada com esses filtros. Experimenta limpar os filtros.</p>
      </div>

      <!-- VISTA 2: detalhe de um cavalo (só aparece com ?id=) -->
      <div id="vista-detalhe" class="seccao" <?= $escolhido ? '' : 'hidden' ?>>
        <?php if ($escolhido): ?>
        <div class="grelha-2">
          <div class="detalhe-foto">
            <img src="images/cavalos/<?= $escolhido['imagem'] ?>" alt="<?= $escolhido['nome'] ?>">
          </div>
          <div class="detalhe-info">
            <h2><?= $escolhido['nome'] ?></h2>
            <p><?= $escolhido['descricao'] ?></p>
            <span class="preco"><?= $escolhido['preco_hora'] ?> € / hora</span>
            <table class="tabela-info"><tbody>
              <tr><th>Raça</th><td><?= $escolhido['raca'] ?></td></tr>
              <tr><th>Idade</th><td><?= $escolhido['idade'] ?> anos</td></tr>
              <tr><th>Nível</th><td><?= $escolhido['nivel'] ?></td></tr>
              <tr><th>Temperamento</th><td><?= $escolhido['temperamento'] ?></td></tr>
              <tr><th>Disponibilidade</th><td><?= $escolhido['disponibilidade'] ?></td></tr>
            </tbody></table>
            <a class="btn btn-verde" href="reservas.php?servico=cavalo&item=<?= $escolhido['id'] ?>">Reservar</a>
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
