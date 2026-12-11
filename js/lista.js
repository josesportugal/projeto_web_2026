/* LISTAS COM FILTROS – Campos, Cavalos e Equipamento
   1. Vai buscar os itens ao servidor (fetch → back-end/php/campos.php, cavalos.php ou equipamento.php)
   2. Cria os cartões e as opções dos filtros
   3. Mostra ou esconde os cartões conforme os filtros
   4. Mostra a lista ou o detalhe de um item (…#item-3) */

const lista = document.getElementById("lista");
const tipo = lista.dataset.tipo;          // "campos", "cavalos" ou "equipamento" (vem do data-tipo no HTML)
const servico = lista.dataset.servico;    // serviço usado no botão Reservar: "livre", "cavalo" ou "material"
const pagina = tipo + ".html";            // ex.: "cavalos.html"

const campoPesquisa = document.getElementById("pesquisa");
const campoPreco = document.getElementById("filtro-preco");
const selects = document.querySelectorAll("select[data-filtro]");   // filtros de escolha (tipo, raça, nível…)

let itens = [];     // os itens que vieram do servidor


/* ---------- 1. Carregar os dados do servidor ---------- */

// async/await: o "await" espera pela resposta do servidor sem bloquear a página
async function carregar() {
  try {
    const resposta = await fetch(PASTA_PHP + tipo + ".php");    // PASTA_PHP está no comum.js
    itens = await resposta.json();               // converte o JSON numa lista de objetos
  } catch (erro) {
    document.getElementById("contador").textContent = "Não foi possível carregar os dados. Tenta mais tarde.";
    return;
  }

  // cartões
  let html = "";
  for (const item of itens) {
    html += htmlCartao(item, pagina, "h2");      // função do comum.js
  }
  lista.innerHTML = html;

  prepararFiltros();

  // se a página foi aberta pela pesquisa da página inicial (ex.: …?q=lusitano), escreve esse texto na pesquisa
  const textoDoEndereco = new URLSearchParams(window.location.search).get("q");
  if (textoDoEndereco) {
    campoPesquisa.value = textoDoEndereco;
  }

  filtrar();
  mostrarVista();
}


/* ---------- 2. Opções dos filtros, a partir dos dados ----------
   Assim, se a base de dados tiver uma raça nova, ela aparece logo no filtro. */

function prepararFiltros() {
  for (const select of selects) {
    const valores = [];
    for (const item of itens) {
      const valor = item.filtros[select.dataset.filtro];     // ex.: item.filtros["raca"] -> "Lusitano"
      if (!valores.includes(valor)) {
        valores.push(valor);                                 // guarda cada valor só uma vez
      }
    }
    valores.sort();
    for (const valor of valores) {
      select.innerHTML += `<option>${valor}</option>`;
    }
  }

  // a barra do preço vai de 0 até ao preço mais alto
  let maisCaro = 0;
  for (const item of itens) {
    if (item.preco > maisCaro) maisCaro = item.preco;
  }
  campoPreco.max = maisCaro;
  campoPreco.value = maisCaro;
}


/* ---------- 3. Filtrar ---------- */

function filtrar() {
  const texto = campoPesquisa.value.trim().toLowerCase();
  const precoMaximo = Number(campoPreco.value);

  // mostra o valor escolhido na barra do preço (ex.: "20 €/hora")
  document.getElementById("valor-preco").textContent = precoMaximo + " " + campoPreco.dataset.unidade;

  let visiveis = 0;

  for (const cartao of lista.querySelectorAll(".cartao")) {
    let mostrar = true;

    // preço acima do máximo -> esconde
    if (Number(cartao.dataset.preco) > precoMaximo) {
      mostrar = false;
    }

    // o texto do cartão não tem o que foi escrito -> esconde
    if (!cartao.textContent.toLowerCase().includes(texto)) {
      mostrar = false;
    }

    // cada select compara o seu valor com o data-… do cartão (ex.: data-filtro="raca" com data-raca)
    for (const select of selects) {
      const atributo = select.dataset.filtro;
      if (select.value !== "" && cartao.dataset[atributo] !== select.value) {
        mostrar = false;
      }
    }

    cartao.hidden = !mostrar;
    if (mostrar) {
      visiveis++;
    }
  }

  if (visiveis === 1) {
    document.getElementById("contador").textContent = "1 resultado";
  } else {
    document.getElementById("contador").textContent = visiveis + " resultados";
  }
  document.getElementById("sem-resultados").hidden = (visiveis > 0);
}

campoPesquisa.addEventListener("input", filtrar);
campoPreco.addEventListener("input", filtrar);
for (const select of selects) {
  select.addEventListener("change", filtrar);
}

document.getElementById("limpar").addEventListener("click", function () {
  campoPesquisa.value = "";
  for (const select of selects) {
    select.value = "";
  }
  campoPreco.value = campoPreco.max;
  filtrar();
});


/* ---------- 4. Lista ou detalhe ----------
   endereço sem nada      -> mostra a lista
   endereço com #item-3   -> mostra o detalhe do item com id 3 */

function mostrarVista() {
  const id = Number(window.location.hash.replace("#item-", ""));    // "#item-3" -> 3

  let escolhido = null;
  for (const item of itens) {
    if (item.id === id) {
      escolhido = item;
    }
  }

  if (escolhido !== null) {
    document.getElementById("vista-detalhe").innerHTML = htmlDetalhe(escolhido);
  }
  document.getElementById("vista-lista").hidden = (escolhido !== null);
  document.getElementById("vista-detalhe").hidden = (escolhido === null);
  window.scrollTo(0, 0);
}

// HTML do detalhe de um item
function htmlDetalhe(item) {
  let linhas = "";
  for (const titulo in item.detalhes) {           // ex.: titulo = "Raça", item.detalhes["Raça"] = "Lusitano"
    linhas += `<tr><th>${titulo}</th><td>${item.detalhes[titulo]}</td></tr>`;
  }

  return `
    <div class="grelha-2">
      <div class="detalhe-foto">
        <img src="../${item.imagem}" alt="${item.nome}">
      </div>
      <div class="detalhe-info">
        <h2>${item.nome}</h2>
        <p>${item.descricao}</p>
        <span class="preco">${item.preco} € / ${item.unidade}</span>
        <table class="tabela-info"><tbody>${linhas}</tbody></table>
        <a class="btn btn-verde" href="reservas.html?servico=${servico}&item=${item.id}">Reservar</a>
      </div>
    </div>`;
}

// sempre que o #… do endereço muda (ex.: ao clicar "Ver detalhes")
window.addEventListener("hashchange", mostrarVista);


carregar();
