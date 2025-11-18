<?php
include 'check_login.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Área do Usuário — FutPedia</title>
</head>
<body>
  <h2>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?>!</h2>
  <a href="logout.php">Sair</a>
</body>
</html>
