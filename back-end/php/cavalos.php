<?php
/* CAVALOS */

require "ligacao.php";

$cavalos = [];

foreach (consultar("SELECT * FROM cavalos ORDER BY id") as $cavalo) {
  $cavalos[] = [
    "id"        => (int) $cavalo["id"],
    "nome"      => $cavalo["nome"],
    "descricao" => $cavalo["descricao"],
    "imagem"    => $cavalo["imagem"],
    "preco"     => (float) $cavalo["preco_hora"],
    "unidade"   => "hora",
    "destaque"  => (bool) $cavalo["destaque"],
    "etiquetas" => [$cavalo["raca"], $cavalo["nivel"]],
    "filtros"   => ["raca" => $cavalo["raca"], "nivel" => $cavalo["nivel"]],
    "detalhes"  => [
      "Raça"            => $cavalo["raca"],
      "Idade"           => $cavalo["idade"] . " anos",
      "Nível"           => $cavalo["nivel"],
      "Temperamento"    => $cavalo["temperamento"],
      "Disponibilidade" => $cavalo["disponibilidade"]
    ]
  ];
}

responder($cavalos);
