/* CONTACTOS – envia a mensagem para o servidor (back-end/php/contacto.php) sem recarregar a página.
   A validação dos campos é feita pelo HTML (required, minlength, type="email"…):
   se algum campo estiver mal, o browser mostra o aviso e o "submit" nem acontece.
   O servidor volta a verificar tudo antes de guardar. */

const formContacto = document.getElementById("form-contacto");
const caixaMensagem = document.getElementById("mensagem");
const botaoEnviar = document.getElementById("botao-enviar");
const erroEnvio = document.getElementById("erro-envio");


/* Só chega aqui com o formulário todo válido */
formContacto.addEventListener("submit", async function (evento) {
  evento.preventDefault();        // impede o browser de enviar o formulário e recarregar a página
  erroEnvio.textContent = "";
  botaoEnviar.disabled = true;    // evita que a mensagem seja enviada duas vezes

  try {
    // FormData junta todos os campos do formulário que têm atributo name
    const resposta = await fetch(PASTA_PHP + "contacto.php", { method: "POST", body: new FormData(formContacto) });
    const dados = await resposta.json();

    if (resposta.ok) {
      // correu bem: mostra a mensagem do servidor e limpa o formulário
      document.getElementById("confirmacao-texto").textContent = dados.mensagem;
      document.getElementById("confirmacao").hidden = false;
      document.getElementById("confirmacao").scrollIntoView();
      formContacto.reset();
      document.getElementById("contador-msg").textContent = "0 / 500";
    } else {
      erroEnvio.textContent = dados.erro;          // o servidor recusou: mostra o motivo
    }
  } catch (erro) {
    erroEnvio.textContent = "Não foi possível ligar ao servidor. Tenta outra vez.";
  }

  botaoEnviar.disabled = false;
});


/* Contador de caracteres da mensagem (ex.: "120 / 500") */
caixaMensagem.addEventListener("input", function () {
  document.getElementById("contador-msg").textContent = caixaMensagem.value.length + " / 500";
});
