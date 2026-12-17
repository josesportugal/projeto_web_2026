/* ADMINISTRAÇÃO */

const filtroTexto = document.getElementById("filtro-texto");
const filtroData = document.getElementById("filtro-data");
const filtroEstado = document.getElementById("filtro-estado");


/*  Enviar um pedido ao PHP  */

async function enviar(ficheiro, dados) {
  try {
    const resposta = await fetch(ficheiro, { method: "POST", body: new URLSearchParams(dados) });
    const json = await resposta.json();

    if (resposta.status === 401) {
      alert(json.erro);
      window.location.href = "login.php";
      return null;
    }
    if (!resposta.ok) {
      alert(json.erro);
      return null;
    }
    return json;
  } catch (erro) {
    alert("Não foi possível ligar ao servidor. Tenta outra vez.");
    return null;
  }
}


/*  1. Filtrar as reservas  */

function filtrarReservas() {
  const texto = filtroTexto.value.trim().toLowerCase();
  let visiveis = 0;

  for (const linha of document.querySelectorAll(".linha-reserva")) {
    let mostrar = linha.dataset.pesquisa.toLowerCase().includes(texto);

    if (filtroData.value !== "" && linha.dataset.data !== filtroData.value) {
      mostrar = false;
    }
    if (filtroEstado.value !== "" && linha.dataset.estado !== filtroEstado.value) {
      mostrar = false;
    }

    linha.hidden = !mostrar;
    if (mostrar) visiveis++;
  }

  document.getElementById("contador-reservas").textContent = visiveis + " reservas";
  document.getElementById("sem-reservas").hidden = (visiveis > 0);
}

filtroTexto.addEventListener("input", filtrarReservas);
filtroData.addEventListener("input", filtrarReservas);
filtroEstado.addEventListener("change", filtrarReservas);

document.getElementById("limpar-filtros").addEventListener("click", function () {
  filtroTexto.value = "";
  filtroData.value = "";
  filtroEstado.value = "";
  filtrarReservas();
});


/*  2. Mudar o estado de uma reserva  */

for (const select of document.querySelectorAll("select.estado")) {
  select.addEventListener("change", async function () {
    const linha = select.closest("tr");
    const dados = await enviar("gerir_reserva.php", { acao: "estado", id: linha.dataset.id, estado: select.value });

    if (dados) {
      linha.dataset.estado = select.value;
      select.className = "estado " + select.value.toLowerCase();
      filtrarReservas();
    } else {
      select.value = linha.dataset.estado;
    }
  });
}


/*  3. Cancelar uma reserva  */

for (const botao of document.querySelectorAll(".cancelar-reserva")) {
  botao.addEventListener("click", async function () {
    const linha = botao.closest("tr");
    if (!confirm("Cancelar a reserva n.º " + linha.dataset.id + "? A reserva vai ser apagada.")) {
      return;
    }

    const dados = await enviar("gerir_reserva.php", { acao: "cancelar", id: linha.dataset.id });
    if (dados) {
      linha.remove();
      filtrarReservas();
    }
  });
}


/*  4. Mensagens por responder (número no menu)  */

function contarPorResponder() {
  const total = document.querySelectorAll(".mensagem-admin:not(.respondida)").length;
  document.getElementById("por-responder").textContent = total;
  document.getElementById("sem-mensagens").hidden = (document.querySelector(".mensagem-admin") !== null);
}


/*  5. Responder a uma mensagem  */

for (const form of document.querySelectorAll(".form-resposta")) {
  form.addEventListener("submit", async function (evento) {
    evento.preventDefault();
    const cartao = form.closest(".mensagem-admin");
    const resposta = form.resposta.value.trim();

    const dados = await enviar("gerir_mensagem.php", { acao: "responder", id: cartao.dataset.id, resposta: resposta });
    if (!dados) {
      return;
    }

    const caixa = document.createElement("div");
    caixa.className = "resposta";
    caixa.innerHTML = "<strong>Respondida em " + dados.data + "</strong><p class='texto-mensagem'></p>";
    caixa.querySelector("p").textContent = resposta;
    form.replaceWith(caixa);
    cartao.classList.add("respondida");
    contarPorResponder();

    window.location.href = "mailto:" + cartao.dataset.email +
      "?subject=" + encodeURIComponent("Re: " + cartao.dataset.assunto) +
      "&body=" + encodeURIComponent(resposta);
  });
}


/*  6. Apagar uma mensagem  */

for (const botao of document.querySelectorAll(".apagar-mensagem")) {
  botao.addEventListener("click", async function () {
    const cartao = botao.closest(".mensagem-admin");
    if (!confirm("Apagar esta mensagem?")) {
      return;
    }

    const dados = await enviar("gerir_mensagem.php", { acao: "apagar", id: cartao.dataset.id });
    if (dados) {
      cartao.remove();
      contarPorResponder();
    }
  });
}
