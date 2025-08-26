<?php
$conta = [
    "nome" => "Ewerton Gabriel",
    "saldo" => 1000
];

$opcao = $_POST['opcao'] ?? null;
$valor = floatval($_POST['valor'] ?? 0);
$mensagem = "";

switch ($opcao) {
    case 1:
        $mensagem = "Saldo atual de {$conta['nome']}: R$ {$conta['saldo']}";
        break;
    case 2:
        if ($valor > $conta["saldo"]) {
            $mensagem = "Saldo insuficiente para sacar R$ $valor.";
        } else {
            $conta["saldo"] -= $valor;
            $mensagem = "Saque de R$ $valor realizado. Saldo atual: R$ {$conta['saldo']}";
        }
        break;
    case 3:
        if ($valor > 0) {
            $conta["saldo"] += $valor;
            $mensagem = "Depósito de R$ $valor realizado. Saldo atual: R$ {$conta['saldo']}";
        } else {
            $mensagem = "Informe um valor válido para depósito.";
        }
        break;
    case 4:
        $mensagem = "Sessão encerrada. Volte sempre!";
        break;
    default:
        $mensagem = "Opção inválida.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Resultado</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
</head>
<body>
  <div class="container" data-aos="zoom-in">
    <h1>🏦 Resultado da Operação</h1>
    <p><?= $mensagem ?></p>
    <?php if ($opcao != 4): ?>
      <a href="index.php"><button>Voltar</button></a>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>AOS.init();</script>
</body>
</html>
