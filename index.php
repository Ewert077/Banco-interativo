<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Banco Interativo</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="aos/aos.css" />
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
  <div class="container" data-aos="fade-up">
    <h1>💳 Banco Interativo</h1>
    <p>Bem-vindo, Ewerton Gabriel!</p>

    <form action="banco.php" method="post">
      <label for="opcao">Escolha uma operação:</label>
      <select name="opcao" id="opcao" required>
        <option value="1">Consultar saldo</option>
        <option value="2">Sacar</option>
        <option value="3">Depositar</option>
        <option value="4">Sair</option>
      </select>

      <label for="valor">Valor:</label>
      <input type="number" name="valor" id="valor" placeholder="Digite o valor" step="0.01" />

      <button type="submit">Executar</button>
    </form>
  </div>
  

  <footer data-aos="fade-up">
    <p>&copy; 2025 Banco Interativo - Todos os direitos reservados</p>
  </footer>

  <script src="aos/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
