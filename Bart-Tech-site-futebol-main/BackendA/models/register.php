<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";
  if ($conn->query($sql) === TRUE) {
    header("Location: login.php");
    exit();
  } else {
    $erro = "Erro: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro — FutPedia</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ff9800, #ffc107);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .register-container {
      background: #fff;
      padding: 2.5rem;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      width: 360px;
      text-align: center;
    }

    .register-container h2 {
      color: #ff9800;
      margin-bottom: 1.5rem;
    }

    input {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      width: 100%;
    }

    button {
      padding: 12px;
      background: #ff9800;
      color: #fff;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
      width: 100%;
    }

    button:hover {
      background: #e68900;
    }

    .error {
      color: red;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Criar Conta</h2>
    <?php if (isset($erro)) echo "<div class='error'>$erro</div>"; ?>
    <form method="POST" action="">
      <input type="text" name="nome" placeholder="Nome completo" required><br>
      <input type="email" name="email" placeholder="E-mail" required><br>
      <input type="password" name="senha" placeholder="Senha" required><br>
      <button type="submit">Cadastrar</button>
    </form>
    <p>Já tem uma conta? <a href="login.php">Fazer login</a></p>
  </div>
</body>
</html>
