<?php
/* CONTACTO */

require "funcoes.php";

$nome          = trim($_POST["nome"] ?? "");
$email         = trim($_POST["email"] ?? "");
$assunto       = $_POST["assunto"] ?? "";
$mensagem      = trim($_POST["mensagem"] ?? "");
$consentimento = isset($_POST["consentimento"]);

$assuntos = ["Pedido de informação", "Pedido de dados pessoais", "Sugestão", "Outro assunto"];


/* Verificar outra vez no servidor */
if (strlen($nome) < 3) {
  erro("Escreve o teu nome (mínimo 3 letras).");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  erro("Escreve um e-mail válido.");
}
if (!in_array($assunto, $assuntos)) {
  erro("Escolhe o assunto.");
}
if (strlen($mensagem) < 10) {
  erro("A mensagem deve ter pelo menos 10 caracteres.");
}
if (!$consentimento) {
  erro("Tens de aceitar o tratamento dos dados para enviar.");
}


/* Guardar */
try {
  executar("INSERT INTO mensagens (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)", [$nome, $email, $assunto, $mensagem]);
} catch (PDOException $e) {
  erro("Não foi possível enviar a mensagem. Tenta outra vez.");
}

responder([
  "mensagem" => "Obrigado, " . $nome . "! Recebemos a tua mensagem e vamos responder para " . $email . " em breve."
]);
