<?php
// Verifica se o usuário está logado
session_start();

if(!isset($_SESSION['usuario'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <!-- Área do usuário-->
    <div class="container">

        <h1>Área do Usuário</h1>

        <p style="text-align:center; margin-top:20px;">
            Bem-vindo <?php echo $_SESSION['usuario']; ?>
        </p>

        <br>

        <a href="../auth/logout.php">
            <button class="Login">Sair</button>
        </a>

    </div>

</body>

</html>