<?php
/* EQUIPAMENTO */

require "ligacao.php";

$equipamento = [];

foreach (consultar("SELECT * FROM equipamento ORDER BY id") as $item) {
  $equipamento[] = [
    "id"        => (int) $item["id"],
    "nome"      => $item["nome"],
    "descricao" => $item["descricao"],
    "imagem"    => $item["imagem"],
    "preco"     => (float) $item["preco_dia"],
    "unidade"   => "dia",
    "destaque"  => (bool) $item["destaque"],
    "etiquetas" => [$item["categoria"], $item["tamanhos"]],
    "filtros"   => ["categoria" => $item["categoria"]],
    "detalhes"  => [
      "Categoria" => $item["categoria"],
      "Tamanhos"  => $item["tamanhos"],
      "Em stock"  => $item["stock"]
    ]
  ];
}

responder($equipamento);
