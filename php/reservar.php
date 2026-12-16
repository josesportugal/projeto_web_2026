<?php
/* RESERVAR */

require "funcoes.php";


/*  1. Dados recebidos  */

$nome     = trim($_POST["nome"] ?? "");
$email    = trim($_POST["email"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$data     = $_POST["data"] ?? "";
$hora     = $_POST["hora"] ?? "";
$servicos = $_POST["servico"] ?? [];
$campoId  = (int) ($_POST["campo"] ?? 0);
$cavaloId = (int) ($_POST["cavalo"] ?? 0);
$material = $_POST["material"] ?? [];


/* 2. Dados do cliente  */

if (strlen($nome) < 3) {
  erro("Escreve o teu nome (mínimo 3 letras).");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  erro("Escreve um e-mail válido.");
}
if (!preg_match('/^[0-9]{9}$/', $telefone)) {
  erro("O telefone tem de ter 9 algarismos, sem espaços.");
}


/*  3. Dia e hora  */

$amanha = date("Y-m-d", strtotime("+1 day"));

if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $data)) {
  erro("Escolhe um dia no calendário.");
}
if ($data < $amanha) {
  erro("Só é possível reservar a partir de amanhã.");
}
if (date("w", strtotime($data)) == 0) {
  erro("Ao domingo o centro só faz trilhos com marcação por telefone.");
}
if (!in_array($hora, HORAS)) {
  erro("Escolhe uma hora disponível.");
}

$reservasNessaHora = consultarUma("SELECT COUNT(*) AS total FROM reservas WHERE data = ? AND hora = ?", [$data, $hora]);
if ($reservasNessaHora["total"] >= VAGAS_POR_HORA) {
  erro("Essa hora já foi reservada. Escolhe outra hora.");
}


/*  4. Serviços e total  */

if (count($servicos) === 0) {
  erro("Escolhe pelo menos um serviço.");
}

$total = 0;

// 4.1 Aula acompanhada
$aula = 0;
if (in_array("aula", $servicos)) {
  $aula = 1;
  $total += PRECO_AULA;
}

// 4.2 Utilização livre de um campo
$campoGuardar = null;
if (in_array("livre", $servicos)) {
  $campo = consultarUma("SELECT * FROM campos WHERE id = ?", [$campoId]);
  if (!$campo) {
    erro("Escolhe o campo.");
  }
  if (consultarUma("SELECT id FROM reservas WHERE data = ? AND hora = ? AND campo_id = ?", [$data, $hora, $campoId])) {
    erro("O campo " . $campo["nome"] . " já está reservado a essa hora. Escolhe outro campo ou outra hora.");
  }
  $campoGuardar = $campoId;
  $total += $campo["preco_hora"];
}

// 4.3 Aluguer de cavalo
$cavaloGuardar = null;
if (in_array("cavalo", $servicos)) {
  $cavalo = consultarUma("SELECT * FROM cavalos WHERE id = ?", [$cavaloId]);
  if (!$cavalo) {
    erro("Escolhe o cavalo.");
  }
  if (consultarUma("SELECT id FROM reservas WHERE data = ? AND hora = ? AND cavalo_id = ?", [$data, $hora, $cavaloId])) {
    erro("O cavalo " . $cavalo["nome"] . " já está reservado a essa hora. Escolhe outro cavalo ou outra hora.");
  }
  $cavaloGuardar = $cavaloId;
  $total += $cavalo["preco_hora"];
}

// 4.4 Material
$materialGuardar = [];
if (in_array("material", $servicos)) {
  if (count($material) === 0) {
    erro("Escolhe pelo menos um item de material.");
  }
  foreach ($material as $id) {
    $item = consultarUma("SELECT * FROM equipamento WHERE id = ?", [(int) $id]);
    if (!$item) {
      erro("Item de material inválido.");
    }
    $alugados = consultarUma(
      "SELECT COUNT(*) AS total
       FROM reserva_equipamento re
       JOIN reservas r ON r.id = re.reserva_id
       WHERE r.data = ? AND re.equipamento_id = ?",
      [$data, $item["id"]]
    );
    if ($alugados["total"] >= $item["stock"]) {
      erro("Já não há " . $item["nome"] . " disponível nesse dia.");
    }
    $materialGuardar[] = $item["id"];
    $total += $item["preco_dia"];
  }
}


/*  5. Guardar na base de dados  */

try {
  $bd->beginTransaction();

  // 5.1 Cliente
  $cliente = consultarUma("SELECT id FROM clientes WHERE email = ?", [$email]);
  if ($cliente) {
    $clienteId = $cliente["id"];
    executar("UPDATE clientes SET nome = ?, telefone = ? WHERE id = ?", [$nome, $telefone, $clienteId]);
  } else {
    executar("INSERT INTO clientes (nome, email, telefone) VALUES (?, ?, ?)", [$nome, $email, $telefone]);
    $clienteId = $bd->lastInsertId();
  }

  // 5.2 Reserva
  executar(
    "INSERT INTO reservas (cliente_id, data, hora, aula, campo_id, cavalo_id, total) VALUES (?, ?, ?, ?, ?, ?, ?)",
    [$clienteId, $data, $hora, $aula, $campoGuardar, $cavaloGuardar, $total]
  );
  $reservaId = $bd->lastInsertId();

  // 5.3 Material da reserva
  foreach ($materialGuardar as $equipamentoId) {
    executar("INSERT INTO reserva_equipamento (reserva_id, equipamento_id) VALUES (?, ?)", [$reservaId, $equipamentoId]);
  }

  $bd->commit();

} catch (PDOException $e) {
  $bd->rollBack();
  erro("Não foi possível guardar a reserva. Tenta outra vez.");
}


/*  6. Resposta para o JavaScript mostrar ao cliente  */

responder([
  "mensagem" => "Obrigado, " . $nome . "! A tua reserva n.º " . $reservaId . " para " . date("d/m/Y", strtotime($data)) .
                " às " . $hora . " ficou registada. Total: " . $total . " €, a pagar no centro hípico."
]);
