/* CONTACTOS */

const formContacto = document.getElementById("form-contacto");
const caixaMensagem = document.getElementById("mensagem");
const botaoEnviar = document.getElementById("botao-enviar");
const erroEnvio = document.getElementById("erro-envio");


formContacto.addEventListener("submit", async function (evento) {
  evento.preventDefault();
  erroEnvio.textContent = "";
  botaoEnviar.disabled = true;

  try {
    const resposta = await fetch(PASTA_PHP + "contacto.php", { method: "POST", body: new FormData(formContacto) });
    const dados = await resposta.json();

    if (resposta.ok) {
      document.getElementById("confirmacao-texto").textContent = dados.mensagem;
      document.getElementById("confirmacao").hidden = false;
      document.getElementById("confirmacao").scrollIntoView();
      formContacto.reset();
      document.getElementById("contador-msg").textContent = "0 / 500";
    } else {
      erroEnvio.textContent = dados.erro;
    }
  } catch (erro) {
    erroEnvio.textContent = "Não foi possível ligar ao servidor. Tenta outra vez.";
  }

  botaoEnviar.disabled = false;
});


/* Contador de caracteres da mensagem */
caixaMensagem.addEventListener("input", function () {
  document.getElementById("contador-msg").textContent = caixaMensagem.value.length + " / 500";
});
