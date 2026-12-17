<?php
require __DIR__ . '/bd/ligacao.php';

// Em destaque: campos, cavalos e equipamento com destaque = 1
// (pasta = pasta das imagens dentro de images/; pagina = página do detalhe)
$sql = "SELECT id, nome, imagem, preco_hora AS preco, 'hora' AS unidade, 'Campo' AS categoria, 'campos' AS pasta, 'campos.php' AS pagina
          FROM campos WHERE destaque = 1
        UNION ALL
        SELECT id, nome, imagem, preco_hora, 'hora', 'Cavalo', 'cavalos', 'cavalos.php'
          FROM cavalos WHERE destaque = 1
        UNION ALL
        SELECT id, nome, imagem, preco_dia, 'dia', 'Equipamento', 'equipamento', 'equipamento.php'
          FROM equipamento WHERE destaque = 1";
$stmt = $bd->query($sql);
$destaques = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Equora – reserva aulas, campos, cavalos e equipamento num único site.">
  <title>Início · Equora</title>
  <link rel="icon" href="images/logo.png">
  <link rel="stylesheet" href="css/equora.css">
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
<?php require __DIR__ . '/cabecalho.php'; ?>

  <main>
    <section class="hero">
      <div class="container">
        <h1>Vive a aventura de cavalo</h1>
        <p>Experiências únicas em Portugal: aulas, passeios e aluguer de cavalos e equipamento.</p>
        <a class="btn btn-verde" href="reservas.php">Fazer Reserva</a>
      </div>
    </section>

    <div class="container">
      <form class="pesquisa-rapida" id="pesquisa-rapida">
        <input type="search" id="pr-texto" aria-label="O que procuras?" placeholder="O que procuras? Ex.: lusitano, capacete…">
        <select id="pr-categoria" aria-label="Categoria">
          <option value="cavalos">Cavalos</option>
          <option value="campos">Campos</option>
          <option value="equipamento">Equipamento</option>
        </select>
        <button class="btn" type="submit">Pesquisar</button>
      </form>
    </div>

    <section class="seccao alt">
      <div class="container">
        <h2>Em destaque</h2>
        <p class="subtitulo">Os favoritos dos nossos clientes.</p>
        <div class="grelha" id="destaques">
          <?php foreach ($destaques as $item): ?>
          <article class="cartao">
            <img src="images/<?= $item['pasta'] ?>/<?= $item['imagem'] ?>" alt="<?= $item['nome'] ?>">
            <div class="cartao-corpo">
              <h3><?= $item['nome'] ?></h3>
              <div class="etiquetas"><span class="etiqueta"><?= $item['categoria'] ?></span></div>
              <span class="preco"><?= $item['preco'] ?> € <small>/ <?= $item['unidade'] ?></small></span>
              <a class="btn btn-pequeno" href="<?= $item['pagina'] ?>?id=<?= $item['id'] ?>">Ver detalhes</a>
            </div>
          </article>
          <?php endforeach ?>
        </div>
      </div>
    </section>

    <section class="seccao">
      <div class="container">
        <h2>Os nossos serviços</h2>
        <p class="subtitulo">Escolhe um serviço e vai diretamente para a reserva.</p>
        <div class="grelha">
          <a class="cartao cartao-link cartao-categoria" href="reservas.php?servico=aula"><span class="icone">🎓</span><h3>Aula acompanhada</h3><p>Aula de 1 hora com instrutor certificado, para todos os níveis.</p></a>
          <a class="cartao cartao-link cartao-categoria" href="reservas.php?servico=livre"><span class="icone">🌳</span><h3>Utilização livre do espaço</h3><p>Acesso aos picadeiros para treinares com o teu próprio cavalo.</p></a>
          <a class="cartao cartao-link cartao-categoria" href="reservas.php?servico=cavalo"><span class="icone">🐎</span><h3>Aluguer de cavalo</h3><p>Escolhe um dos nossos cavalos para a tua sessão.</p></a>
          <a class="cartao cartao-link cartao-categoria" href="reservas.php?servico=material"><span class="icone">🪖</span><h3>Aluguer de material</h3><p>Capacete, botas, colete e outros equipamentos.</p></a>
        </div>
      </div>
    </section>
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
  <script>
    /* Pesquisa rápida: abre a página escolhida já filtrada (ex.: cavalos.php?q=lusitano) */
    document.getElementById("pesquisa-rapida").addEventListener("submit", function (evento) {
      evento.preventDefault();

      const texto = document.getElementById("pr-texto").value.trim();
      const pagina = document.getElementById("pr-categoria").value;

      window.location.href = pagina + ".php?q=" + encodeURIComponent(texto);
    });
  </script>
</body>
</html>
