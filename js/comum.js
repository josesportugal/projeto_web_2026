/* COMUM */


const PASTA_PHP = "../back-end/php/";


/* Ano atual no rodapé */
document.getElementById("ano").textContent = new Date().getFullYear();


/* Botão ↑ "voltar ao topo" */
const botaoTopo = document.getElementById("voltar-topo");

window.addEventListener("scroll", function () {
  if (window.scrollY > 400) {
    botaoTopo.classList.add("visivel");
  } else {
    botaoTopo.classList.remove("visivel");
  }
});

botaoTopo.addEventListener("click", function () {
  window.scrollTo(0, 0);
});


/* HTML de um cartão */
function htmlCartao(item, pagina, titulo) {
  let etiquetas = "";
  for (const etiqueta of item.etiquetas) {
    etiquetas += `<span class="etiqueta">${etiqueta}</span>`;
  }

  let atributos = `data-preco="${item.preco}"`;
  for (const filtro in item.filtros) {
    atributos += ` data-${filtro}="${item.filtros[filtro]}"`;
  }

  return `
    <article class="cartao" ${atributos}>
      <img src="../${item.imagem}" alt="${item.nome}">
      <div class="cartao-corpo">
        <${titulo}>${item.nome}</${titulo}>
        <div class="etiquetas">${etiquetas}</div>
        <span class="preco">${item.preco} € <small>/ ${item.unidade}</small></span>
        <a class="btn btn-pequeno" href="${pagina}#item-${item.id}">Ver detalhes</a>
      </div>
    </article>`;
}
