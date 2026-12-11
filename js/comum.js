/* COMUM – código usado em todas as páginas
   (o cabeçalho e o menu estão no cabecalho.js) */


/* Caminho até à pasta do PHP.
   As páginas estão na pasta html/ e o PHP em back-end/php/; "../" = sobe uma pasta.
   Os caminhos do fetch contam a partir da página que está aberta, não a partir deste ficheiro. */
const PASTA_PHP = "../back-end/php/";


/* Ano atual no rodapé */
document.getElementById("ano").textContent = new Date().getFullYear();


/* Botão ↑ "voltar ao topo" */
const botaoTopo = document.getElementById("voltar-topo");

// aparece depois de descer 400px na página
window.addEventListener("scroll", function () {
  if (window.scrollY > 400) {
    botaoTopo.classList.add("visivel");
  } else {
    botaoTopo.classList.remove("visivel");
  }
});

// ao clicar, sobe até ao topo
botaoTopo.addEventListener("click", function () {
  window.scrollTo(0, 0);
});


/* HTML de um cartão (campo, cavalo ou equipamento)
   Usado pelas listas (lista.js) e pelos destaques da página inicial (principal.js).
   - item:   um objeto que veio do servidor, ex.: { id: 1, nome: "Trovão", preco: 30, ... }
   - pagina: página do detalhe, ex.: "cavalos.html"
   - titulo: "h2" nas listas, "h3" na página inicial (lá os cartões estão dentro da secção "Em destaque", que é h2)

   O texto entre ` ` é um "template": o que está dentro de ${ } é substituído pelo valor. */
function htmlCartao(item, pagina, titulo) {
  let etiquetas = "";
  for (const etiqueta of item.etiquetas) {
    etiquetas += `<span class="etiqueta">${etiqueta}</span>`;
  }

  // atributos data-… usados pelos filtros (ex.: data-raca="Lusitano" data-nivel="Avançado")
  let atributos = `data-preco="${item.preco}"`;
  for (const filtro in item.filtros) {
    atributos += ` data-${filtro}="${item.filtros[filtro]}"`;
  }

  // a base de dados guarda as imagens a partir da raiz do site (ex.: "images/cavalos/andaluz.jpeg");
  // como as páginas estão na pasta html/, é preciso subir uma pasta: "../"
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
