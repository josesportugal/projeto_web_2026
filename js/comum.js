/* COMUM */


const PASTA_PHP = "php/";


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
