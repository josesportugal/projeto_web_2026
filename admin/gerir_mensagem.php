<?php
/* GERIR MENSAGENS */

require __DIR__ . "/../php/funcoes.php";

session_start();
if (!isset($_SESSION["admin"])) {
  responder(["erro" => "A sessão terminou. Entra outra vez como administrador."], 401);
}

$acao = $_POST["acao"] ?? "";
$id   = (int) ($_POST["id"] ?? 0);

if (!consultarUma("SELECT id FROM mensagens WHERE id = ?", [$id])) {
  erro("Essa mensagem já não existe.");
}


/* 1. Responder */

if ($acao === "responder") {
  $resposta = trim($_POST["resposta"] ?? "");
  if (strlen($resposta) < 5) {
    erro("Escreve a resposta (mínimo 5 caracteres).");
  }
  executar("UPDATE mensagens SET resposta = ?, respondida_em = datetime('now') WHERE id = ?", [$resposta, $id]);
  responder(["mensagem" => "Resposta guardada.", "data" => date("d/m/Y H:i")]);
}


/* 2. Apagar */

if ($acao === "apagar") {
  executar("DELETE FROM mensagens WHERE id = ?", [$id]);
  responder(["mensagem" => "Mensagem apagada."]);
}

erro("Ação inválida.");
