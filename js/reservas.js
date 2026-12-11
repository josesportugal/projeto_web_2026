/* RESERVAS – formulário ligado ao servidor
   - os campos, cavalos e material vêm da base de dados (back-end/php/campos.php, cavalos.php, equipamento.php)
   - o calendário mostra o que está mesmo reservado (back-end/php/agenda.php)
   - a reserva é enviada com fetch para back-end/php/reservar.php, sem recarregar a página
   (PASTA_PHP, usada nos fetch, está no comum.js) */

const MESES = ["janeiro", "fevereiro", "março", "abril", "maio", "junho", "julho", "agosto", "setembro", "outubro", "novembro", "dezembro"];
const DIAS_SEMANA = ["Seg", "Ter", "Qua", "Qui", "Sex", "Sáb", "Dom"];

// só se pode reservar a partir de amanhã (o servidor também verifica)
const amanha = new Date();
amanha.setHours(0, 0, 0, 0);
amanha.setDate(amanha.getDate() + 1);

let mesVisivel = new Date(amanha.getFullYear(), amanha.getMonth(), 1);   // dia 1 do mês que aparece no calendário
let agenda = null;            // o que o php/agenda.php respondeu para o mês visível
let dataEscolhida = null;     // ex.: "2026-12-15"
let horaEscolhida = null;     // ex.: "10:00"

const form = document.getElementById("form-reserva");
const zonaDias = document.getElementById("cal-dias");
const zonaHoras = document.getElementById("horas");
const selectCampo = document.getElementById("campo");
const selectCavalo = document.getElementById("cavalo");
const erroEnvio = document.getElementById("erro-envio");


/* ---------- Funções auxiliares ---------- */

// 5 -> "05"  (padStart acrescenta zeros à esquerda até ter 2 caracteres)
function doisDigitos(numero) {
  return String(numero).padStart(2, "0");
}

// "2026-12-05" -> "5 de dezembro de 2026"
function dataLegivel(texto) {
  const partes = texto.split("-");          // ["2026", "12", "05"]
  return Number(partes[2]) + " de " + MESES[Number(partes[1]) - 1] + " de " + partes[0];
}

// O que se sabe de uma hora num dia: quantas reservas tem, se está cheia e que campos/cavalos estão ocupados.
// Se o servidor não disse nada sobre essa hora, é porque ainda não tem reservas.
function ocupacaoDe(data, hora) {
  const dia = agenda.ocupacao[data];
  if (dia && dia[hora]) {
    return dia[hora];
  }
  return { reservas: 0, cheia: false, campos: [], cavalos: [] };
}

// quantas horas de um dia ainda têm vagas
function horasLivres(data) {
  let livres = 0;
  for (const hora of agenda.horas) {
    if (!ocupacaoDe(data, hora).cheia) livres++;
  }
  return livres;
}


/* ---------- 1. Campos, cavalos e material (vêm da base de dados) ---------- */

async function carregarServicos() {
  let resposta = await fetch(PASTA_PHP + "campos.php");
  const campos = await resposta.json();
  for (const campo of campos) {
    selectCampo.innerHTML += `<option value="${campo.id}" data-preco="${campo.preco}" data-nome="${campo.nome}">${campo.nome} · ${campo.preco} €/hora</option>`;
  }

  resposta = await fetch(PASTA_PHP + "cavalos.php");
  const cavalos = await resposta.json();
  for (const cavalo of cavalos) {
    // etiquetas = [raça, nível] -> "Lusitano, Avançado"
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


/* ---------- 2. Agenda do mês: o que já está reservado ---------- */

async function carregarAgenda() {
  const mes = mesVisivel.getFullYear() + "-" + doisDigitos(mesVisivel.getMonth() + 1);    // ex.: "2026-12"
  try {
    const resposta = await fetch(PASTA_PHP + "agenda.php?mes=" + mes);
    agenda = await resposta.json();
  } catch (erro) {
    document.getElementById("erro-data").textContent = "Não foi possível ver a disponibilidade. Tenta outra vez.";
    return;
  }

  // preço da aula (está definido no servidor, em back-end/php/ligacao.php)
  document.getElementById("preco-aula").textContent = agenda.precoAula;
  document.getElementById("servico-aula").dataset.preco = agenda.precoAula;

  // se a hora escolhida ficou cheia entretanto (outra pessoa reservou), tem de se escolher outra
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

  // não deixa recuar para antes do mês atual
  document.getElementById("cal-anterior").disabled = (mesVisivel <= new Date(amanha.getFullYear(), amanha.getMonth(), 1));

  let html = "";

  // 1.ª linha: nomes dos dias da semana
  for (const nome of DIAS_SEMANA) {
    html += `<div class="dia-semana">${nome}</div>`;
  }

  // casas vazias antes do dia 1 (a semana começa à segunda-feira)
  const diaSemanaDoDia1 = (mesVisivel.getDay() + 6) % 7;     // getDay(): domingo = 0; aqui: segunda = 0
  for (let i = 0; i < diaSemanaDoDia1; i++) {
    html += `<div class="cal-vazio"></div>`;
  }

  // um botão por cada dia do mês
  const ano = mesVisivel.getFullYear();
  const mes = mesVisivel.getMonth();
  const diasNoMes = new Date(ano, mes + 1, 0).getDate();      // "dia 0" do mês seguinte = último dia deste mês

  for (let dia = 1; dia <= diasNoMes; dia++) {
    const data = new Date(ano, mes, dia);
    const texto = ano + "-" + doisDigitos(mes + 1) + "-" + doisDigitos(dia);     // ex.: "2026-12-05"
    const livres = horasLivres(texto);
    const indisponivel = (data < amanha || data.getDay() === 0);      // dia passado ou domingo

    // a classe dá a cor do dia (as mesmas cores da legenda)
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

// clicar num dia
zonaDias.addEventListener("click", function (evento) {
  const botao = evento.target;
  if (botao.classList.contains("cal-dia")) {
    dataEscolhida = botao.dataset.data;
    document.getElementById("data").value = dataEscolhida;     // campo escondido que vai para o servidor
    escolherHora(null);                                        // novo dia -> escolhe-se a hora outra vez
    document.getElementById("erro-data").textContent = "";
    desenharCalendario();
  }
});

// setas ◀ ▶ para mudar de mês (o dia escolhido é limpo, porque pode ser de outro mês)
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
    // hora já reservada: não aparece, para o cliente só ver as horas que pode escolher
    if (ocupacaoDe(dataEscolhida, hora).cheia) {
      continue;                                    // continue = salta para a hora seguinte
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

// clicar numa hora
zonaHoras.addEventListener("click", function (evento) {
  const botao = evento.target;
  if (botao.classList.contains("hora")) {
    escolherHora(botao.textContent);
    document.getElementById("erro-hora").textContent = "";
  }
});

function escolherHora(hora) {
  horaEscolhida = hora;
  document.getElementById("hora").value = hora || "";        // campo escondido que vai para o servidor
  desenharHoras();
  atualizarOcupados();
}


/* ---------- 5. Campos e cavalos já reservados à hora escolhida ----------
   Ficam desativados nas listas, para não se poder escolher um campo ou cavalo ocupado. */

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

  // se o que estava escolhido ficou ocupado, volta a "Escolhe…" e avisa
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

// mostra a lista de campos / de cavalos / de material só quando essa caixa está marcada
function atualizarExtras() {
  const livreMarcado = document.getElementById("servico-livre").checked;
  document.getElementById("extra-livre").hidden = !livreMarcado;
  selectCampo.required = livreMarcado;      // escolher o campo só é obrigatório (validação do HTML) se o serviço estiver marcado

  const cavaloMarcado = document.getElementById("servico-cavalo").checked;
  document.getElementById("extra-cavalo").hidden = !cavaloMarcado;
  selectCavalo.required = cavaloMarcado;    // o mesmo para o cavalo

  document.getElementById("extra-material").hidden = !document.getElementById("servico-material").checked;
}

// percorre os serviços marcados; nomes e preços vêm dos atributos data-nome e data-preco
// (este total é só uma estimativa para o cliente: o servidor calcula o total verdadeiro)
function calcularReserva() {
  const servicos = [];
  let total = 0;

  for (const caixa of form.querySelectorAll('input[name="servico[]"]:checked')) {
    if (caixa.value === "livre") {
      const opcao = selectCampo.options[selectCampo.selectedIndex];        // campo escolhido na lista
      total += Number(opcao.dataset.preco);
      servicos.push(caixa.dataset.nome + " (" + opcao.dataset.nome + ")");

    } else if (caixa.value === "cavalo") {
      const opcao = selectCavalo.options[selectCavalo.selectedIndex];      // cavalo escolhido na lista
      total += Number(opcao.dataset.preco);
      servicos.push(caixa.dataset.nome + " (" + opcao.dataset.nome + ")");

    } else if (caixa.value === "material") {
      const nomes = [];
      for (const item of form.querySelectorAll('input[name="material[]"]:checked')) {
        total += Number(item.dataset.preco);
        nomes.push(item.dataset.nome);
      }
      servicos.push(caixa.dataset.nome + " (" + nomes.join(", ") + ")");

    } else {                                   // aula acompanhada: preço fixo
      total += Number(caixa.dataset.preco);
      servicos.push(caixa.dataset.nome);
    }
  }

  return { servicos: servicos, total: total };
}

function atualizarResumo() {
  const reserva = calcularReserva();
  document.getElementById("res-nome").textContent = document.getElementById("nome").value.trim() || "—";   // || "—": se estiver vazio mostra um traço
  document.getElementById("res-data").textContent = dataEscolhida ? dataLegivel(dataEscolhida) : "—";
  document.getElementById("res-hora").textContent = horaEscolhida || "—";
  document.getElementById("res-servicos").textContent = reserva.servicos.join("; ") || "—";
  document.getElementById("res-total").textContent = reserva.total + " €";
}

// qualquer alteração no formulário atualiza o resumo
form.addEventListener("input", atualizarResumo);
form.addEventListener("change", function () {
  atualizarExtras();
  atualizarResumo();
});


/* ---------- 7. Validação e envio ----------
   Nome, e-mail, telefone, campo e cavalo são validados pelo próprio HTML (required, minlength, pattern):
   se estiverem mal, o browser mostra o aviso e o "submit" nem acontece.
   O HTML não consegue verificar "pelo menos um serviço", nem o dia e a hora
   (são botões criados pelo JavaScript), por isso isso é verificado aqui.
   No fim, o servidor volta a verificar tudo. */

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
  evento.preventDefault();      // impede o browser de enviar o formulário e recarregar a página
  erroEnvio.textContent = "";

  if (!validar()) {
    return;                     // falta o serviço, o dia ou a hora: pára aqui
  }

  const botao = document.getElementById("botao-reservar");
  botao.disabled = true;        // evita que a mesma reserva seja enviada duas vezes

  try {
    // FormData junta todos os campos do formulário que têm atributo name (incluindo os escondidos "data" e "hora")
    const resposta = await fetch(PASTA_PHP + "reservar.php", { method: "POST", body: new FormData(form) });
    const dados = await resposta.json();

    if (resposta.ok) {
      // correu bem: mostra a mensagem do servidor e limpa tudo para uma nova reserva
      document.getElementById("confirmacao-texto").textContent = dados.mensagem;
      document.getElementById("confirmacao").hidden = false;
      document.getElementById("confirmacao").scrollIntoView();
      form.reset();
      limparEscolha();
      atualizarExtras();
    } else {
      erroEnvio.textContent = dados.erro;          // o servidor recusou: mostra o motivo
    }
  } catch (erro) {
    erroEnvio.textContent = "Não foi possível ligar ao servidor. Tenta outra vez.";
  }

  await carregarAgenda();       // volta a pedir a agenda: a reserva nova (ou a de outra pessoa) já aparece como ocupada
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

  // Vindo do botão "Reservar" de uma página de detalhe, ex.:
  //   reservas.html?servico=cavalo&item=3 -> marca "Aluguer de cavalo" e escolhe o cavalo 3
  //   reservas.html?servico=livre&item=2  -> marca "Utilização livre do espaço" e escolhe o campo 2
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
