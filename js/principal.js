/* PÁGINA INICIAL */


/* ---------- Em destaque ---------- */

const categorias = [
  { tipo: "campos",      nome: "Campo" },
  { tipo: "cavalos",     nome: "Cavalo" },
  { tipo: "equipamento", nome: "Equipamento" }
];

async function carregarDestaques() {
  let html = "";

  try {
    for (const categoria of categorias) {
      const resposta = await fetch(PASTA_PHP + categoria.tipo + ".php");
      const itens = await resposta.json();

      for (const item of itens) {
        if (item.destaque) {
          item.etiquetas = [categoria.nome];
          html += htmlCartao(item, categoria.tipo + ".html", "h3");
        }
      }
    }
  } catch (erro) {
    html = "<p>Não foi possível carregar os destaques.</p>";
  }

  document.getElementById("destaques").innerHTML = html;
}

carregarDestaques();


/* ---------- Pesquisa rápida ---------- */
document.getElementById("pesquisa-rapida").addEventListener("submit", function (evento) {
  evento.preventDefault();

  const texto = document.getElementById("pr-texto").value.trim();
  const pagina = document.getElementById("pr-categoria").value;

  window.location.href = pagina + ".html?q=" + texto;
});
