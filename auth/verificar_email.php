<?php
// Verificar se o email existe no banco de dados
include("../database/conexao.php");

$email = $_POST['email'] ?? '';

$email = mysqli_real_escape_string($con, $email);

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$result = mysqli_query($con,$sql);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Atualizar Senha</title>
</head>

<body>
    <!--Página para atualizar a senha do usuário-->
    <div class="container">

        <!--Verifica se o email existe no banco de dados, se existir exibe o formulário para atualizar a senha, caso contrário exibe uma mensagem de erro-->
        <?php if(mysqli_num_rows($result) > 0){ ?>

        <!--Formulário para o usuário digitar a nova senha-->
        <form action="atualizar_senha.php" method="POST">

            <h1>Nova Senha</h1>

            <input type="hidden" name="email" value="<?php echo $email; ?>">

            <div class="input-box">
                <input type="password" name="nova_senha" placeholder="Digite sua nova senha" required>
            </div>

            <button class="Login" type="submit">Atualizar Senha</button>

        </form>

        <?php } else { ?>

        <h1>Email não encontrado</h1>

        <div class="registre-link">
            <a href="../pages/esqueci_senha.php">Tentar novamente</a>
        </div>

        <?php } ?>

    </div>

</body>

</html>