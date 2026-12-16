<?php
/* FUNÇÕES DO BACK-END (pedidos do JavaScript, respostas em JSON) */

// Ligação à base de dados e regras do centro hípico: estão só em bd/ligacao.php
require __DIR__ . "/../bd/ligacao.php";


/* Funções usadas pelos outros ficheiros */

function responder($dados, $codigo = 200) {
  http_response_code($codigo);
  header("Content-Type: application/json; charset=utf-8");
  echo json_encode($dados, JSON_UNESCAPED_UNICODE);
  exit;
}

function erro($mensagem) {
  responder(["erro" => $mensagem], 400);
}

function consultar($sql, $valores = []) {
  global $bd;
  $pedido = $bd->prepare($sql);
  $pedido->execute($valores);
  return $pedido->fetchAll();
}

function consultarUma($sql, $valores = []) {
  global $bd;
  $pedido = $bd->prepare($sql);
  $pedido->execute($valores);
  return $pedido->fetch();
}

function executar($sql, $valores = []) {
  global $bd;
  $pedido = $bd->prepare($sql);
  $pedido->execute($valores);
}
