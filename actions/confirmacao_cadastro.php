<?php
// Página para confirmação de cadastro do usuário
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../pages/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Confirmação de Cadastro</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <!-- Página de confirmação de cadastro do usuário -->
    <div class="container">

        <h1>CONFIRMAÇÃO DE CADASTRO</h1>

        <p style="text-align:center; margin-top:20px;">
            Seu cadastro foi realizado com sucesso! <br>
            Bem-vindo(a) <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
        </p>

        <br>

        <a href="../auth/logout.php">
            <button class="Login">Sair</button>
        </a>

    </div>

</body>

</html>