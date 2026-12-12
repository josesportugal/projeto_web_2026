<?php
/* LIGAÇÃO À BASE DE DADOS + REGRAS DO CENTRO HÍPICO */


/*  1. Regras do centro hípico  */

const HORAS = ["09:00", "10:00", "11:00", "12:00", "14:00", "15:00", "16:00", "17:00", "18:00"];
const VAGAS_POR_HORA = 1;
const PRECO_AULA = 30;

date_default_timezone_set("Europe/Lisbon");


/* 2. Ligação à base de dados SQLite */

if (!extension_loaded("pdo_sqlite")) {
  responder(["erro" => "O PHP não tem a extensão pdo_sqlite ativa. Ativa a linha extension=pdo_sqlite no php.ini."], 500);
}

try {
  $bd = new PDO("sqlite:" . __DIR__ . "/../bd/equora.db");
  $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  $bd->exec("PRAGMA foreign_keys = ON");
} catch (PDOException $e) {
  responder(["erro" => "Não foi possível ligar à base de dados."], 500);
}


/* 3. Funções usadas pelos outros ficheiros */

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
