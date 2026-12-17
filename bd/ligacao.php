<?php
/* LIGAÇÃO À BASE DE DADOS + REGRAS DO CENTRO HÍPICO */


/*  1. Regras do centro hípico  */

const HORAS = ["09:00", "10:00", "11:00", "12:00", "14:00", "15:00", "16:00", "17:00", "18:00"];
const VAGAS_POR_HORA = 1;
const PRECO_AULA = 30;
const ESTADOS_RESERVA = ["Pendente", "Confirmada", "Paga"];

date_default_timezone_set("Europe/Lisbon");


/* 2. Ligação à base de dados SQLite */

$ficheiroBD = __DIR__ . "/equora.db";

if (!extension_loaded("pdo_sqlite")) {
  die("Erro: o PHP não tem a extensão pdo_sqlite ativa. Ativa a linha extension=pdo_sqlite no php.ini.");
}

// Se o ficheiro não existir, o SQLite criava uma base de dados vazia (sem tabelas)
if (!file_exists($ficheiroBD)) {
  die("Erro: não foi encontrada a base de dados (bd/equora.db).");
}

try {
  $bd = new PDO("sqlite:" . $ficheiroBD);
  $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  $bd->exec("PRAGMA foreign_keys = ON");
} catch (PDOException $e) {
  die("Erro: não foi possível ligar à base de dados.");
}
