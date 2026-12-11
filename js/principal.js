/* PÁGINA INICIAL – destaques e pesquisa rápida */


/* ---------- Em destaque ----------
   Vai buscar os campos, os cavalos e o equipamento ao servidor
   e mostra os que têm destaque = 1 na base de dados. */

const categorias = [
  { tipo: "campos",      nome: "Campo" },
  { tipo: "cavalos",     nome: "Cavalo" },
  { tipo: "equipamento", nome: "Equipamento" }
];

async function carregarDestaques() {
  let html = "";

  try {
    for (const categoria of categorias) {
      const resposta = await fetch(PASTA_PHP + categoria.tipo + ".php");    // PASTA_PHP está no comum.js
      const itens = await resposta.json();

      for (const item of itens) {
        if (item.destaque) {
          item.etiquetas = [categoria.nome];       // na página inicial a etiqueta diz só "Campo", "Cavalo" ou "Equipamento"
          html += htmlCartao(item, categoria.tipo + ".html", "h3");    // função do comum.js
        }
      }
    }
  } catch (erro) {
    html = "<p>Não foi possível carregar os destaques.</p>";
  }

  document.getElementById("destaques").innerHTML = html;
}

carregarDestaques();


/* ---------- Pesquisa rápida ----------
   Vai para a página escolhida com o texto no endereço.
   Ex.: escolher "Cavalos" e escrever "lusitano" abre cavalos.html?q=lusitano
   (depois o lista.js lê esse texto e filtra a lista) */
document.getElementById("pesquisa-rapida").addEventListener("submit", function (evento) {
  evento.preventDefault();      // impede o formulário de recarregar a página

  const texto = document.getElementById("pr-texto").value.trim();
  const pagina = document.getElementById("pr-categoria").value;    // "cavalos", "campos" ou "equipamento"

  window.location.href = pagina + ".html?q=" + texto;
});
