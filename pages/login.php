<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equix="X-UA-compatible" content="IE=edge">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/estilo.css">
    <title>Tela de Login</title>
</head>

<body>
    <main class="container">

        <form action="../auth/autenticar.php" method="POST">
            <!--Título-->
            <h1><i>REALIZE O ACESSO</i></h1>

            <!--Campo de Email e Senha-->
            <div class="input-box">
                <input placeholder="Usúario" type="email" name="email" required>
                <i class="bx bxs-user"></i>
            </div>

            <div class="input-box">
                <input placeholder="Senha" type="password" name="senha" required>
                <i class="bx bxs-lock-alt"></i>
            </div>

            <!--Lembrar a senha e Esqueci senha-->
            <div class="remember-forgots">
                <label>
                    <input type="checkbox">
                    Lembrar Senha
                </label>
                <a href="esqueci_senha.php">Esqueci Senha</a>
            </div>

            <!--Botão para realizar Login-->
            <button class="Login" type="submit">ENTRAR</button>

            <br><br>

            <!--Botão voltar para index-->
            <a href="../index.php">
                <button class="Login" type="button">VOLTAR AO INICIO</button>
            </a>

            <!--Cadastre-se-->
            <div class="registre-link">
                <p>Não Possui Conta ? <a href="cadastro.php">Cadastre-se</a></p>
            </div>

        </form>

    </main>

</body>

</html>