/* CABEÇALHO – coloca o cabecalho.html em todas as páginas.
   Cada página tem apenas <header class="cabecalho" id="cabecalho"></header>;
   este código vai buscar o cabecalho.html ao servidor (fetch) e põe-no lá dentro. */

async function carregarCabecalho() {
  // 1. Vai buscar o HTML do cabeçalho e coloca-o dentro do <header>
  const resposta = await fetch("cabecalho.html");      // está na mesma pasta que as páginas (html/)
  document.getElementById("cabecalho").innerHTML = await resposta.text();     // .text(): o ficheiro vem como texto (HTML)

  // 2. Marca no menu a página onde estamos
  //    ex.: endereço ".../html/cavalos.html#item-3" -> nome do ficheiro "cavalos.html"
  let paginaAtual = window.location.pathname.split("/").pop();
  if (paginaAtual === "") {
    paginaAtual = "index.html";        // endereço sem nome de ficheiro = página principal
  }
  for (const link of document.querySelectorAll(".menu a")) {
    if (link.getAttribute("href") === paginaAtual) {
      link.setAttribute("aria-current", "page");     // o CSS pinta este link de castanho
    }
  }

  // 3. Menu ☰ no telemóvel: cada clique abre ou fecha o menu
  //    (só pode ser feito depois do passo 1, porque antes o botão ainda não existe na página)
  document.getElementById("btn-menu").addEventListener("click", function () {
    document.getElementById("menu").classList.toggle("aberto");
  });
}

carregarCabecalho();
