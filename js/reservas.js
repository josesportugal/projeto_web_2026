/* RESERVAS */

const MESES = ["janeiro", "fevereiro", "março", "abril", "maio", "junho", "julho", "agosto", "setembro", "outubro", "novembro", "dezembro"];
const DIAS_SEMANA = ["Seg", "Ter", "Qua", "Qui", "Sex", "Sáb", "Dom"];

const amanha = new Date();
amanha.setHours(0, 0, 0, 0);
amanha.setDate(amanha.getDate() + 1);

let mesVisivel = new Date(amanha.getFullYear(), amanha.getMonth(), 1);
let agenda = null;
let dataEscolhida = null;
let horaEscolhida = null;

const form = document.getElementById("form-reserva");
const zonaDias = document.getElementById("cal-dias");
const zonaHoras = document.getElementById("horas");
const selectCampo = document.getElementById("campo");
const selectCavalo = document.getElementById("cavalo");
const erroEnvio = document.getElementById("erro-envio");


/* ---------- Funções auxiliares ---------- */

function doisDigitos(numero) {
  return String(numero).padStart(2, "0");
}

function dataLegivel(texto) {
  const partes = texto.split("-");
  return Number(partes[2]) + " de " + MESES[Number(partes[1]) - 1] + " de " + partes[0];
}

function ocupacaoDe(data, hora) {
  const dia = agenda.ocupacao[data];
  if (dia && dia[hora]) {
    return dia[hora];
  }
  return { reservas: 0, cheia: false, campos: [], cavalos: [] };
}

function horasLivres(data) {
  let livres = 0;
  for (const hora of agenda.horas) {
    if (!ocupacaoDe(data, hora).cheia) livres++;
  }
  return livres;
}


/* ---------- 1. Campos, cavalos e material ---------- */

async function carregarServicos() {
  let resposta = await fetch(PASTA_PHP + "campos.php");
  const campos = await resposta.json();
  for (const campo of campos) {
    selectCampo.innerHTML += `<option value="${campo.id}" data-preco="${campo.preco}" data-nome="${campo.nome}">${campo.nome} · ${campo.preco} €/hora</option>`;
  }

  resposta = await fetch(PASTA_PHP + "cavalos.php");
  const cavalos = await resposta.json();
  for (const cavalo of cavalos) {
    selectCavalo.innerHTML += `<option value="${cavalo.id}" data-preco="${cavalo.preco}" data-nome="${cavalo.nome}">${cavalo.nome} – ${cavalo.etiquetas.join(", ")} · ${cavalo.preco} €/hora</option>`;
  }

  resposta = await fetch(PASTA_PHP + "equipamento.php");
  const equipamento = await resposta.json();
  let html = "";
  for (const item of equipamento) {
    html += `<label class="opcao"><input type="checkbox" id="material-${item.id}" name="material[]" value="${item.id}" data-preco="${item.preco}" data-nome="${item.nome}"> ${item.nome} (${item.preco} €/dia)</label>`;
  }
  document.getElementById("extra-material").innerHTML = html;
}


/* ---------- 2. Agenda do mês ---------- */

async function carregarAgenda() {
  const mes = mesVisivel.getFullYear() + "-" + doisDigitos(mesVisivel.getMonth() + 1);
  try {
    const resposta = await fetch(PASTA_PHP + "agenda.php?mes=" + mes);
    agenda = await resposta.json();
  } catch (erro) {
    document.getElementById("erro-data").textContent = "Não foi possível ver a disponibilidade. Tenta outra vez.";
    return;
  }

  document.getElementById("preco-aula").textContent = agenda.precoAula;
  document.getElementById("servico-aula").dataset.preco = agenda.precoAula;

  if (dataEscolhida !== null && horaEscolhida !== null && ocupacaoDe(dataEscolhida, horaEscolhida).cheia) {
    horaEscolhida = null;
    document.getElementById("hora").value = "";
  }

  desenharCalendario();
  desenharHoras();
  atualizarOcupados();
}


/* ---------- 3. Calendário ---------- */

function desenharCalendario() {
  document.getElementById("cal-titulo").textContent = MESES[mesVisivel.getMonth()] + " " + mesVisivel.getFullYear();

  document.getElementById("cal-anterior").disabled = (mesVisivel <= new Date(amanha.getFullYear(), amanha.getMonth(), 1));

  let html = "";

  for (const nome of DIAS_SEMANA) {
    html += `<div class="dia-semana">${nome}</div>`;
  }

  const diaSemanaDoDia1 = (mesVisivel.getDay() + 6) % 7;
  for (let i = 0; i < diaSemanaDoDia1; i++) {
    html += `<div class="cal-vazio"></div>`;
  }

  const ano = mesVisivel.getFullYear();
  const mes = mesVisivel.getMonth();
  const diasNoMes = new Date(ano, mes + 1, 0).getDate();

  for (let dia = 1; dia <= diasNoMes; dia++) {
    const data = new Date(ano, mes, dia);
    const texto = ano + "-" + doisDigitos(mes + 1) + "-" + doisDigitos(dia);
    const livres = horasLivres(texto);
    const indisponivel = (data < amanha || data.getDay() === 0);

    let classes = "cal-dia";
    if (indisponivel) classes += " indisponivel";
    else if (livres === 0) classes += " lotado";
    else if (livres <= 3) classes += " poucos";
    if (texto === dataEscolhida) classes += " selecionado";

    let desativado = "";
    if (indisponivel || livres === 0) desativado = "disabled";

    html += `<button type="button" class="${classes}" data-data="${texto}" ${desativado}>${dia}</button>`;
  }

  zonaDias.innerHTML = html;
}

zonaDias.addEventListener("click", function (evento) {
  const botao = evento.target;
  if (botao.classList.contains("cal-dia")) {
    dataEscolhida = botao.dataset.data;
    document.getElementById("data").value = dataEscolhida;
    escolherHora(null);
    document.getElementById("erro-data").textContent = "";
    desenharCalendario();
  }
});

document.getElementById("cal-anterior").addEventListener("click", function () {
  mesVisivel = new Date(mesVisivel.getFullYear(), mesVisivel.getMonth() - 1, 1);
  limparEscolha();
  carregarAgenda();
});
document.getElementById("cal-seguinte").addEventListener("click", function () {
  mesVisivel = new Date(mesVisivel.getFullYear(), mesVisivel.getMonth() + 1, 1);
  limparEscolha();
  carregarAgenda();
});

function limparEscolha() {
  dataEscolhida = null;
  document.getElementById("data").value = "";
  escolherHora(null);
}


/* ---------- 4. Horas ---------- */

function desenharHoras() {
  if (dataEscolhida === null) {
    zonaHoras.innerHTML = "<p>Escolhe primeiro um dia no calendário.</p>";
    return;
  }

  let html = "";
  for (const hora of agenda.horas) {
    if (ocupacaoDe(dataEscolhida, hora).cheia) {
      continue;
    }

    let classes = "hora";
    if (hora === horaEscolhida) classes += " selecionada";
    html += `<button type="button" class="${classes}">${hora}</button>`;
  }

  if (html === "") {
    html = "<p>Já não há horas livres neste dia. Escolhe outro dia.</p>";
  }
  zonaHoras.innerHTML = html;
}

zonaHoras.addEventListener("click", function (evento) {
  const botao = evento.target;
  if (botao.classList.contains("hora")) {
    escolherHora(botao.textContent);
    document.getElementById("erro-hora").textContent = "";
  }
});

function escolherHora(hora) {
  horaEscolhida = hora;
  document.getElementById("hora").value = hora || "";
  desenharHoras();
  atualizarOcupados();
}


/* ---------- 5. Campos e cavalos já reservados à hora escolhida ---------- */

function atualizarOcupados() {
  let ocupados = { campos: [], cavalos: [] };
  if (dataEscolhida !== null && horaEscolhida !== null) {
    ocupados = ocupacaoDe(dataEscolhida, horaEscolhida);
  }

  for (const opcao of selectCampo.options) {
    opcao.disabled = ocupados.campos.includes(Number(opcao.value));
  }
  for (const opcao of selectCavalo.options) {
    opcao.disabled = ocupados.cavalos.includes(Number(opcao.value));
  }

  if (selectCampo.options[selectCampo.selectedIndex].disabled) {
    selectCampo.value = "";
    document.getElementById("erro-servico").textContent = "O campo que tinhas escolhido já está reservado a essa hora. Escolhe outro.";
  }
  if (selectCavalo.options[selectCavalo.selectedIndex].disabled) {
    selectCavalo.value = "";
    document.getElementById("erro-servico").textContent = "O cavalo que tinhas escolhido já está reservado a essa hora. Escolhe outro.";
  }

  atualizarResumo();
}


/* ---------- 6. Serviços e resumo ---------- */

function atualizarExtras() {
  const livreMarcado = document.getElementById("servico-livre").checked;
  document.getElementById("extra-livre").hidden = !livreMarcado;
  selectCampo.required = livreMarcado;

  const cavaloMarcado = document.getElementById("servico-cavalo").checked;
  document.getElementById("extra-cavalo").hidden = !cavaloMarcado;
  selectCavalo.required = cavaloMarcado;

  document.getElementById("extra-material").hidden = !document.getElementById("servico-material").checked;
}

function calcularReserva() {
  const servicos = [];
  let total = 0;

  for (const caixa of form.querySelectorAll('input[name="servico[]"]:checked')) {
    if (caixa.value === "livre") {
      const opcao = selectCampo.options[selectCampo.selectedIndex];
      total += Number(opcao.dataset.preco);
      servicos.push(caixa.dataset.nome + " (" + opcao.dataset.nome + ")");

    } else if (caixa.value === "cavalo") {
      const opcao = selectCavalo.options[selectCavalo.selectedIndex];
      total += Number(opcao.dataset.preco);
      servicos.push(caixa.dataset.nome + " (" + opcao.dataset.nome + ")");

    } else if (caixa.value === "material") {
      const nomes = [];
      for (const item of form.querySelectorAll('input[name="material[]"]:checked')) {
        total += Number(item.dataset.preco);
        nomes.push(item.dataset.nome);
      }
      servicos.push(caixa.dataset.nome + " (" + nomes.join(", ") + ")");

    } else {
      total += Number(caixa.dataset.preco);
      servicos.push(caixa.dataset.nome);
    }
  }

  return { servicos: servicos, total: total };
}

function atualizarResumo() {
  const reserva = calcularReserva();
  document.getElementById("res-nome").textContent = document.getElementById("nome").value.trim() || "—";
  document.getElementById("res-data").textContent = dataEscolhida ? dataLegivel(dataEscolhida) : "—";
  document.getElementById("res-hora").textContent = horaEscolhida || "—";
  document.getElementById("res-servicos").textContent = reserva.servicos.join("; ") || "—";
  document.getElementById("res-total").textContent = reserva.total + " €";
}

form.addEventListener("input", atualizarResumo);
form.addEventListener("change", function () {
  atualizarExtras();
  atualizarResumo();
});


/* ---------- 7. Validação e envio ---------- */

function validar() {
  let valido = true;
  const erroServico = document.getElementById("erro-servico");
  erroServico.textContent = "";

  if (calcularReserva().servicos.length === 0) {
    erroServico.textContent = "Escolhe pelo menos um serviço.";
    valido = false;
  } else if (document.getElementById("servico-material").checked && form.querySelectorAll('input[name="material[]"]:checked').length === 0) {
    erroServico.textContent = "Escolhe pelo menos um item de material.";
    valido = false;
  }

  if (dataEscolhida === null) {
    document.getElementById("erro-data").textContent = "Escolhe um dia no calendário.";
    valido = false;
  }

  if (horaEscolhida === null) {
    document.getElementById("erro-hora").textContent = "Escolhe uma hora disponível.";
    valido = false;
  }

  return valido;
}

form.addEventListener("submit", async function (evento) {
  evento.preventDefault();
  erroEnvio.textContent = "";

  if (!validar()) {
    return;
  }

  const botao = document.getElementById("botao-reservar");
  botao.disabled = true;

  try {
    const resposta = await fetch(PASTA_PHP + "reservar.php", { method: "POST", body: new FormData(form) });
    const dados = await resposta.json();

    if (resposta.ok) {
      document.getElementById("confirmacao-texto").textContent = dados.mensagem;
      document.getElementById("confirmacao").hidden = false;
      document.getElementById("confirmacao").scrollIntoView();
      form.reset();
      limparEscolha();
      atualizarExtras();
    } else {
      erroEnvio.textContent = dados.erro;
    }
  } catch (erro) {
    erroEnvio.textContent = "Não foi possível ligar ao servidor. Tenta outra vez.";
  }

  await carregarAgenda();
  botao.disabled = false;
});


/* ---------- 8. Ao abrir a página ---------- */

async function iniciar() {
  try {
    await carregarServicos();
  } catch (erro) {
    erroEnvio.textContent = "Não foi possível ligar ao servidor. Tenta mais tarde.";
    return;
  }

  const parametros = new URLSearchParams(window.location.search);
  const servico = parametros.get("servico");
  const item = parametros.get("item");
  const caixaServico = document.getElementById("servico-" + servico);

  if (caixaServico) {
    caixaServico.checked = true;
    if (servico === "livre" && item) selectCampo.value = item;
    if (servico === "cavalo" && item) selectCavalo.value = item;
    if (servico === "material" && item) document.getElementById("material-" + item).checked = true;
  }

  atualizarExtras();
  await carregarAgenda();
}

iniciar();
