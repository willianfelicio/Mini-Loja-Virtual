<?php
// Página para atualizar a senha do usuário
require_once __DIR__ . '/../database/conexao.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['nova_senha'] ?? '';

$novaSenha = password_hash($senha, PASSWORD_DEFAULT);

$sql = "UPDATE usuarios SET senha='$novaSenha' WHERE email='$email'";

$resultado = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Atualizar Senha</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <!--Página para atualizar a senha do usuário-->
    <div class="container">

        <!--Verifica se a senha foi atualizada com sucesso-->
        <?php if($resultado){ ?>

        <h1>Senha Atualizada</h1>

        <p style="text-align:center; margin-top:20px;">
            Senha atualizada com sucesso!
        </p>

        <br>

        <a href="../pages/login.php">
            <button class="Login">Voltar para Login</button>
        </a>

        <?php } 
        // Se a senha não foi atualizada, exibe uma mensagem de erro
        else { ?>

        <!--Mensagem de erro para senha não atualizada-->
        <h1>Erro</h1>

        <p style="text-align:center; margin-top:20px;">
            Erro ao atualizar senha
        </p>

        <br>

        <a href="../pages/esqueci_senha.php">
            <button class="login">Tentar novamente</button>
        </a>

        <?php } ?>

    </div>

</body>

</html>