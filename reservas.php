<?php
require __DIR__ . '/bd/ligacao.php';

// Campos, cavalos e material para escolher no formulário
$sql = "SELECT * FROM campos ORDER BY id";
$stmt = $bd->query($sql);
$campos = $stmt->fetchAll();

$sql = "SELECT * FROM cavalos ORDER BY id";
$stmt = $bd->query($sql);
$cavalos = $stmt->fetchAll();

$sql = "SELECT * FROM equipamento ORDER BY id";
$stmt = $bd->query($sql);
$equipamento = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Reservas – Equora, centro hípico">
  <title>Reservas · Equora</title>
  <link rel="icon" href="images/logo.png">
  <link rel="stylesheet" href="css/equora.css">
  <link rel="stylesheet" href="css/reservas.css">
</head>
<body>
<?php require __DIR__ . '/cabecalho.php'; ?>

  <main>
    <div class="container">
      <div class="titulo-pagina">
        <h1>Fazer reserva</h1>
        <p>Preenche os teus dados, escolhe os serviços e seleciona o dia e a hora no calendário.</p>
      </div>

      <div class="mensagem-ok" id="confirmacao" role="status" hidden>
        <h2>✅ Reserva registada!</h2>
        <p id="confirmacao-texto"></p>
      </div>

      <div class="grelha-2">
        <form class="formulario" id="form-reserva">
          <div class="linha-form">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" autocomplete="name" placeholder="O teu nome completo" required minlength="3">
          </div>
          <div class="linha-form">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" autocomplete="email" placeholder="nome@exemplo.pt" required>
          </div>
          <div class="linha-form">
            <label for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone" autocomplete="tel" placeholder="912345678" required pattern="[0-9]{9}" title="9 algarismos, sem espaços (ex.: 912345678)">
          </div>

          <fieldset>
            <legend>Serviços</legend>
            <label class="opcao"><input type="checkbox" id="servico-aula" name="servico[]" value="aula" data-nome="Aula acompanhada" data-preco="<?= PRECO_AULA ?>"> <span>Aula acompanhada (<span id="preco-aula"><?= PRECO_AULA ?></span> €)</span></label>
            <label class="opcao"><input type="checkbox" id="servico-livre" name="servico[]" value="livre" data-nome="Utilização livre do espaço"> Utilização livre do espaço</label>
            <div class="extra-servico" id="extra-livre" hidden>
              <select id="campo" name="campo" aria-label="Escolher campo">
                <option value="" data-preco="0" data-nome="campo por escolher">Escolhe o campo…</option>
                <?php foreach ($campos as $campo): ?>
                <option value="<?= $campo['id'] ?>" data-preco="<?= $campo['preco_hora'] ?>" data-nome="<?= $campo['nome'] ?>"><?= $campo['nome'] ?> · <?= $campo['preco_hora'] ?> €/hora</option>
                <?php endforeach ?>
              </select>
            </div>
            <label class="opcao"><input type="checkbox" id="servico-cavalo" name="servico[]" value="cavalo" data-nome="Aluguer de cavalo"> Aluguer de cavalo</label>
            <div class="extra-servico" id="extra-cavalo" hidden>
              <select id="cavalo" name="cavalo" aria-label="Escolher cavalo">
                <option value="" data-preco="0" data-nome="cavalo por escolher">Escolhe o cavalo…</option>
                <?php foreach ($cavalos as $cavalo): ?>
                <option value="<?= $cavalo['id'] ?>" data-preco="<?= $cavalo['preco_hora'] ?>" data-nome="<?= $cavalo['nome'] ?>"><?= $cavalo['nome'] ?> – <?= $cavalo['raca'] ?>, <?= $cavalo['nivel'] ?> · <?= $cavalo['preco_hora'] ?> €/hora</option>
                <?php endforeach ?>
              </select>
            </div>
            <label class="opcao"><input type="checkbox" id="servico-material" name="servico[]" value="material" data-nome="Aluguer de material"> Aluguer de material</label>
            <div class="extra-servico" id="extra-material" hidden>
              <?php foreach ($equipamento as $item): ?>
              <label class="opcao"><input type="checkbox" id="material-<?= $item['id'] ?>" name="material[]" value="<?= $item['id'] ?>" data-preco="<?= $item['preco_dia'] ?>" data-nome="<?= $item['nome'] ?>"> <?= $item['nome'] ?> (<?= $item['preco_dia'] ?> €/dia)</label>
              <?php endforeach ?>
            </div>
            <span class="erro" id="erro-servico"></span>
          </fieldset>

          <input type="hidden" id="data" name="data">
          <input type="hidden" id="hora" name="hora">

          <div class="linha-form">
            <strong>Dia</strong>
            <div class="calendario">
              <div class="cal-topo">
                <button type="button" id="cal-anterior" aria-label="Mês anterior">◀</button>
                <strong id="cal-titulo"></strong>
                <button type="button" id="cal-seguinte" aria-label="Mês seguinte">▶</button>
              </div>
              <div class="cal-grelha" id="cal-dias"></div>
              <div class="legenda-cal">
                <span><i class="livre"></i>Muitas vagas</span>
                <span><i class="poucos"></i>Poucas vagas</span>
                <span><i class="lotado"></i>Lotado</span>
                <span><i class="indisponivel"></i>Indisponível (domingos e dias passados)</span>
              </div>
            </div>
            <span class="erro" id="erro-data"></span>
          </div>

          <div class="linha-form">
            <strong>Hora</strong>
            <div class="horas" id="horas"></div>
            <span class="erro" id="erro-hora"></span>
          </div>

          <button class="btn btn-verde" type="submit" id="botao-reservar">Fazer Reserva</button>
          <p class="erro" id="erro-envio"></p>
        </form>

        <aside class="resumo">
          <h2>Resumo</h2>
          <dl>
            <dt>Nome</dt><dd id="res-nome">—</dd>
            <dt>Data</dt><dd id="res-data">—</dd>
            <dt>Hora</dt><dd id="res-hora">—</dd>
            <dt>Serviços</dt><dd id="res-servicos">—</dd>
          </dl>
          <p>Total estimado: <span class="total" id="res-total">0 €</span></p>
          <p><small>Valores indicativos. O pagamento é feito no centro hípico.</small></p>
        </aside>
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
  <script src="js/reservas.js"></script>
</body>
</html>
