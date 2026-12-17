<?php
session_start();
if (!isset($_SESSION["admin"])) {
  header("Location: login.php");
  exit;
}

require __DIR__ . '/../bd/ligacao.php';

// 1. Reservas (próximas primeiro, depois as que já passaram)
$sql = "SELECT r.id, r.data, r.hora, r.aula, r.total, r.estado,
               cl.nome AS cliente, cl.email, cl.telefone,
               ca.nome AS campo, cv.nome AS cavalo,
               GROUP_CONCAT(e.nome, ', ') AS material
        FROM reservas r
        JOIN clientes cl                 ON cl.id = r.cliente_id
        LEFT JOIN campos ca              ON ca.id = r.campo_id
        LEFT JOIN cavalos cv             ON cv.id = r.cavalo_id
        LEFT JOIN reserva_equipamento re ON re.reserva_id = r.id
        LEFT JOIN equipamento e          ON e.id = re.equipamento_id
        GROUP BY r.id
        ORDER BY r.data < date('now'), r.data, r.hora";
$stmt = $bd->query($sql);
$reservas = $stmt->fetchAll();

// 2. Mensagens (por responder primeiro)
$sql = "SELECT * FROM mensagens ORDER BY resposta IS NOT NULL, enviada_em DESC";
$stmt = $bd->query($sql);
$mensagens = $stmt->fetchAll();

$sql = "SELECT COUNT(*) FROM mensagens WHERE resposta IS NULL";
$stmt = $bd->query($sql);
$porResponder = $stmt->fetchColumn();

$hoje = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administração · Equora</title>
  <link rel="icon" href="../images/logo.png">
  <link rel="stylesheet" href="../css/equora.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <header class="cabecalho">
    <div class="container">
      <a class="logo" href="../index.php"><img src="../images/logo.png" alt="Equora"></a>
      <nav class="menu-admin">
        <a href="#reservas">Reservas</a>
        <a href="#mensagens">Mensagens <span class="contagem" id="por-responder"><?= $porResponder ?></span></a>
        <a href="../index.php">Ver site</a>
        <a href="sair.php">Sair</a>
      </nav>
    </div>
  </header>

  <main>
    <div class="container">
      <div class="titulo-pagina">
        <h1>Administração</h1>
        <p>Olá, <?= htmlspecialchars($_SESSION["admin"]) ?>. Aqui podes gerir as reservas e responder às mensagens.</p>
      </div>

      <!-- RESERVAS -->
      <section class="seccao-admin" id="reservas">
        <h2>Reservas</h2>

        <div class="filtros">
          <div class="campo">
            <label for="filtro-texto">Pesquisar</label>
            <input type="search" id="filtro-texto" placeholder="Nome, e-mail, telefone ou n.º">
          </div>
          <div class="campo">
            <label for="filtro-data">Dia</label>
            <input type="date" id="filtro-data">
          </div>
          <div class="campo">
            <label for="filtro-estado">Estado</label>
            <select id="filtro-estado">
              <option value="">Todos</option>
              <?php foreach (ESTADOS_RESERVA as $estado): ?>
              <option><?= $estado ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <button type="button" class="btn btn-claro btn-pequeno" id="limpar-filtros">Limpar filtros</button>
        </div>

        <p class="contador" id="contador-reservas" aria-live="polite"><?= count($reservas) ?> reservas</p>

        <div class="tabela-scroll">
          <table class="tabela-admin">
            <thead>
              <tr><th>N.º</th><th>Dia e hora</th><th>Cliente</th><th>Serviços</th><th>Total</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
              <?php foreach ($reservas as $r): ?>
              <tr class="linha-reserva <?= $r['data'] < $hoje ? 'passada' : '' ?>" data-id="<?= $r['id'] ?>" data-data="<?= $r['data'] ?>" data-estado="<?= $r['estado'] ?>" data-pesquisa="<?= htmlspecialchars($r['id'] . ' ' . $r['cliente'] . ' ' . $r['email'] . ' ' . $r['telefone']) ?>">
                <td><?= $r['id'] ?></td>
                <td><?= date("d/m/Y", strtotime($r['data'])) ?><small><?= $r['hora'] ?><?= $r['data'] == $hoje ? ' · hoje' : '' ?></small></td>
                <td><?= htmlspecialchars($r['cliente']) ?><small><?= htmlspecialchars($r['email']) ?> · <?= htmlspecialchars($r['telefone']) ?></small></td>
                <td>
                  <?php if ($r['aula']): ?>Aula acompanhada<br><?php endif ?>
                  <?php if ($r['campo']): ?>Campo: <?= $r['campo'] ?><br><?php endif ?>
                  <?php if ($r['cavalo']): ?>Cavalo: <?= $r['cavalo'] ?><br><?php endif ?>
                  <?php if ($r['material']): ?>Material: <?= $r['material'] ?><?php endif ?>
                </td>
                <td><?= $r['total'] ?> €</td>
                <td>
                  <select class="estado <?= strtolower($r['estado']) ?>" aria-label="Estado da reserva <?= $r['id'] ?>">
                    <?php foreach (ESTADOS_RESERVA as $estado): ?>
                    <option <?= $estado == $r['estado'] ? 'selected' : '' ?>><?= $estado ?></option>
                    <?php endforeach ?>
                  </select>
                </td>
                <td><button type="button" class="btn btn-perigo btn-pequeno cancelar-reserva">Cancelar</button></td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
        <p class="sem-resultados" id="sem-reservas" <?= count($reservas) > 0 ? 'hidden' : '' ?>>Não há reservas para mostrar.</p>
      </section>

      <!-- MENSAGENS -->
      <section class="seccao-admin" id="mensagens">
        <h2>Mensagens</h2>
        <p class="subtitulo">Pedidos enviados pelo formulário de contactos. As que faltam responder aparecem primeiro.</p>

        <div class="lista-mensagens">
          <?php foreach ($mensagens as $m): ?>
          <article class="mensagem-admin <?= $m['resposta'] !== null ? 'respondida' : '' ?>" data-id="<?= $m['id'] ?>" data-email="<?= htmlspecialchars($m['email']) ?>" data-assunto="<?= htmlspecialchars($m['assunto']) ?>">
            <div class="mensagem-topo">
              <div>
                <h3><?= htmlspecialchars($m['assunto']) ?></h3>
                <small><?= htmlspecialchars($m['nome']) ?> · <?= htmlspecialchars($m['email']) ?> · <?= date("d/m/Y H:i", strtotime($m['enviada_em'] . " UTC")) ?></small>
              </div>
              <button type="button" class="btn btn-claro btn-pequeno apagar-mensagem">Apagar</button>
            </div>
            <p class="texto-mensagem"><?= htmlspecialchars($m['mensagem']) ?></p>

            <?php if ($m['resposta'] !== null): ?>
            <div class="resposta">
              <strong>Respondida em <?= date("d/m/Y H:i", strtotime($m['respondida_em'] . " UTC")) ?></strong>
              <p class="texto-mensagem"><?= htmlspecialchars($m['resposta']) ?></p>
            </div>
            <?php else: ?>
            <form class="form-resposta">
              <label for="resposta-<?= $m['id'] ?>">Resposta</label>
              <textarea id="resposta-<?= $m['id'] ?>" name="resposta" required minlength="5"></textarea>
              <button class="btn btn-verde btn-pequeno" type="submit">Responder por e-mail</button>
            </form>
            <?php endif ?>
          </article>
          <?php endforeach ?>
        </div>
        <p class="sem-resultados" id="sem-mensagens" <?= count($mensagens) > 0 ? 'hidden' : '' ?>>Ainda não chegaram mensagens.</p>
      </section>
    </div>
  </main>
  <footer class="rodape">
    <div class="container">
      <p class="direitos">© <span id="ano">2026</span> Equora · Área de administração</p>
    </div>
  </footer>
  <button class="voltar-topo" id="voltar-topo" aria-label="Voltar ao topo">↑</button>

  <script src="../js/comum.js"></script>
  <script src="admin.js"></script>
</body>
</html>
