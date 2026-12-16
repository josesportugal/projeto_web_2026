<?php
/* AGENDA */

require "funcoes.php";

$mes = $_GET["mes"] ?? "";
if (!preg_match('/^[0-9]{4}-[0-9]{2}$/', $mes)) {
  erro("Mês inválido.");
}

$reservas = consultar("SELECT data, hora, campo_id, cavalo_id FROM reservas WHERE data LIKE ?", [$mes . "-%"]);

$ocupacao = [];

foreach ($reservas as $reserva) {
  $data = $reserva["data"];
  $hora = $reserva["hora"];

  if (!isset($ocupacao[$data][$hora])) {
    $ocupacao[$data][$hora] = ["reservas" => 0, "cheia" => false, "campos" => [], "cavalos" => []];
  }

  $ocupacao[$data][$hora]["reservas"]++;
  $ocupacao[$data][$hora]["cheia"] = ($ocupacao[$data][$hora]["reservas"] >= VAGAS_POR_HORA);

  if ($reserva["campo_id"] !== null) {
    $ocupacao[$data][$hora]["campos"][] = (int) $reserva["campo_id"];
  }
  if ($reserva["cavalo_id"] !== null) {
    $ocupacao[$data][$hora]["cavalos"][] = (int) $reserva["cavalo_id"];
  }
}

responder([
  "horas"     => HORAS,
  "precoAula" => PRECO_AULA,
  "ocupacao"  => $ocupacao
]);
