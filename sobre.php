<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Sobre nós e contactos – Equora, centro hípico">
  <title>Sobre nós e contactos · Equora</title>
  <link rel="icon" href="images/logo.png">
  <link rel="stylesheet" href="css/equora.css">
  <link rel="stylesheet" href="css/sobre.css">
</head>
<body>
<?php require __DIR__ . '/cabecalho.php'; ?>

  <main>
    <div class="container">
      <div class="titulo-pagina">
        <h1>Sobre nós</h1>
        <p>Um centro hípico pensado para quem ama cavalos e quer tudo mais simples.</p>
      </div>

      <section class="seccao">
        <h2>A nossa história</h2>
        <p>A Equora nasceu da vontade de tornar as marcações de um centro hípico mais simples. Em vez de telefonemas e papéis,
        o cliente escolhe aulas, espaços e material numa única interface digital, e o centro organiza-se melhor.</p>
      </section>

      <section class="seccao alt">
        <h2>A nossa missão</h2>
        <div class="grelha grelha-3">
          <div class="cartao cartao-categoria"><span class="icone">🤝</span><h3>Aproximar</h3><p>Facilitar a relação entre o centro hípico e os seus clientes.</p></div>
          <div class="cartao cartao-categoria"><span class="icone">🛡️</span><h3>Segurança</h3><p>Equipamento certificado e cavalos adequados a cada nível.</p></div>
          <div class="cartao cartao-categoria"><span class="icone">🌱</span><h3>Bem-estar</h3><p>Respeito pelos animais e pela natureza.</p></div>
        </div>
      </section>

      <section class="seccao">
        <h2>A equipa</h2>
        <div class="grelha">
          <div class="cartao cartao-categoria"><span class="icone">👨‍💻</span><h3>Miguel Dias</h3><p>Fundador do projeto Equora</p></div>
          <div class="cartao cartao-categoria"><span class="icone">👨‍💻</span><h3>José Portugal</h3><p>Fundador do projeto Equora</p></div>
          <div class="cartao cartao-categoria"><span class="icone">🎓</span><h3>Instrutores</h3><p>Equipa certificada para todos os níveis.</p></div>
          <div class="cartao cartao-categoria"><span class="icone">🙋‍♂️</span><h3>Tratador Gonçalo</h3><p>Cuida dos cavalos todos os dias.</p></div>
        </div>
      </section>

      <section class="seccao" id="contactos">
        <h2>Contactos</h2>
        <p class="subtitulo">Tens dúvidas ou queres pedir informação? Fala connosco.</p>

        <div class="mensagem-ok" id="confirmacao" role="status" hidden>
          <h3>✅ Mensagem enviada!</h3>
          <p id="confirmacao-texto"></p>
          <p><a class="btn btn-pequeno" href="index.php">Voltar à página principal</a></p>
        </div>

        <div class="grelha-2">
          <div class="info-contactos">
            <h3>Onde estamos</h3>
            <p>📍 Estrada do Centro Hípico, Coimbra</p>
            <p>📞 +351 912 345 678</p>
            <p>✉️ geral@equora.pt</p>
            <h3>Horário</h3>
            <table class="tabela-info"><tbody>
              <tr><th>Terça a sexta</th><td>09:00 – 19:00</td></tr>
              <tr><th>Sábado</th><td>09:00 – 18:00</td></tr>
              <tr><th>Domingo</th><td>Apenas trilhos (marcação prévia)</td></tr>
            </tbody></table>
          </div>

          <form class="formulario" id="form-contacto">
            <div class="linha-form">
              <label for="nome">Nome</label>
              <input type="text" id="nome" name="nome" autocomplete="name" required minlength="3">
            </div>
            <div class="linha-form">
              <label for="email">E-mail</label>
              <input type="email" id="email" name="email" autocomplete="email" required>
            </div>
            <div class="linha-form">
              <label for="assunto">Assunto</label>
              <select id="assunto" name="assunto" required>
                <option value="">Escolhe…</option>
                <option>Pedido de informação</option>
                <option>Pedido de dados pessoais</option>
                <option>Sugestão</option>
                <option>Outro assunto</option>
              </select>
            </div>
            <div class="linha-form">
              <label for="mensagem">Mensagem</label>
              <textarea id="mensagem" name="mensagem" required minlength="10" maxlength="500"></textarea>
              <small id="contador-msg">0 / 500</small>
            </div>
            <div class="linha-form">
              <label class="opcao"><input type="checkbox" id="consentimento" name="consentimento" required> Aceito que os meus dados sejam usados para responder a este pedido.</label>
            </div>
            <button class="btn" type="submit" id="botao-enviar">Enviar mensagem</button>
            <p class="erro" id="erro-envio"></p>
          </form>
        </div>
      </section>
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
  <script src="js/contactos.js"></script>
</body>
</html>
