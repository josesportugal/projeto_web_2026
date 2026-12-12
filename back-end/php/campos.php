<?php
/* CAMPOS */

require "ligacao.php";

$campos = [];

foreach (consultar("SELECT * FROM campos ORDER BY id") as $campo) {
  $campos[] = [
    "id"        => (int) $campo["id"],
    "nome"      => $campo["nome"],
    "descricao" => $campo["descricao"],
    "imagem"    => $campo["imagem"],
    "preco"     => (float) $campo["preco_hora"],
    "unidade"   => "hora",
    "destaque"  => (bool) $campo["destaque"],
    "etiquetas" => [$campo["tipo"], $campo["dimensoes"]],
    "filtros"   => ["tipo" => $campo["tipo"]],
    "detalhes"  => [
      "Tipo"            => $campo["tipo"],
      "Dimensões"       => $campo["dimensoes"],
      "Disponibilidade" => $campo["disponibilidade"]
    ]
  ];
}

responder($campos);
