<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/estilo.css">

    <title>Cadastro</title>
</head>

<body>
    <!--Página para cadastro de usuário-->
    <main class="container">

        <!--Formulário para o usuário digitar os dados e se cadastrar-->
        <form action="../actions/salvar_usuario.php" method="POST">

            <h1>Cadastro de Usuário</h1>

            <div class="input-box">
                <input type="text" name="nome" placeholder="Nome" required>
            </div>

            <div class="input-box">
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="input-box">
                <input type="password" name="senha" placeholder="Senha" required>
            </div>

            <button class="Login" type="submit">Cadastrar</button>

            <div class="registre-link">
                <p>Já possui conta? <a href="login.php">Entrar</a></p>
            </div>

        </form>

    </main>

</body>

</html>