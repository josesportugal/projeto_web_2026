<?php
/* GERIR RESERVAS */

require __DIR__ . "/../php/funcoes.php";

session_start();
if (!isset($_SESSION["admin"])) {
  responder(["erro" => "A sessão terminou. Entra outra vez como administrador."], 401);
}

$acao = $_POST["acao"] ?? "";
$id   = (int) ($_POST["id"] ?? 0);

if (!consultarUma("SELECT id FROM reservas WHERE id = ?", [$id])) {
  erro("A reserva n.º " . $id . " já não existe.");
}


/* 1. Mudar o estado */

if ($acao === "estado") {
  $estado = $_POST["estado"] ?? "";
  if (!in_array($estado, ESTADOS_RESERVA)) {
    erro("Estado inválido.");
  }
  executar("UPDATE reservas SET estado = ? WHERE id = ?", [$estado, $id]);
  responder(["mensagem" => "Reserva n.º " . $id . ": " . $estado . "."]);
}


/* 2. Cancelar */

if ($acao === "cancelar") {
  executar("DELETE FROM reservas WHERE id = ?", [$id]);
  responder(["mensagem" => "Reserva n.º " . $id . " cancelada."]);
}

erro("Ação inválida.");
