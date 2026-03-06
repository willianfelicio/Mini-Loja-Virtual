<?php
// Página para autenticar o usuário
session_start();

// Conexão com o banco de dados
require_once __DIR__ . '/../database/conexao.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// Verifica se os campos estão preenchidos
if(empty($email) || empty($senha)){
    echo "Preencha todos os campos";
    exit();
}

$email = mysqli_real_escape_string($con, $email);

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$result = mysqli_query($con, $sql);

// Verifica se a consulta foi realizada com sucesso
if(!$result){
    echo "Erro na consulta";
    exit();
}

// Verifica se o usuário existe no banco de dados
if(mysqli_num_rows($result) > 0){

    $usuario = mysqli_fetch_assoc($result);

    // Verifica se a senha digitada corresponde à senha armazenada no banco de dados
    if(password_verify($senha, $usuario['senha'])){

        $_SESSION['usuario'] = $usuario['nome'];

        header("Location: ../pages/dashboard.php");
        exit();

    // Redireciona para a página de dashboard do usuário
    }else{

        header("Location: ../pages/senha_incorreta.php");
        exit();

    }
    
// Se o usuário não existir, exibe uma mensagem de erro
}else{

    echo "Usuário não encontrado";

}
?>