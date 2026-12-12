/* CABEÇALHO */

async function carregarCabecalho() {
  // 1. Vai buscar o HTML do cabeçalho e coloca-o dentro do <header>
  const resposta = await fetch("cabecalho.html");
  document.getElementById("cabecalho").innerHTML = await resposta.text();

  // 2. Marca no menu a página onde estamos
  let paginaAtual = window.location.pathname.split("/").pop();
  if (paginaAtual === "") {
    paginaAtual = "index.html";
  }
  for (const link of document.querySelectorAll(".menu a")) {
    if (link.getAttribute("href") === paginaAtual) {
      link.setAttribute("aria-current", "page");
    }
  }

  // 3. Menu ☰ no telemóvel
  document.getElementById("btn-menu").addEventListener("click", function () {
    document.getElementById("menu").classList.toggle("aberto");
  });
}

carregarCabecalho();
