<?php
session_start();

// Página para salvar os dados do usuário no banco de dados
require_once __DIR__ . '/../database/conexao.php';

$nome  = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";

// Verifica se os dados foram inseridos com sucesso no banco de dados
if(mysqli_query($con, $sql)){

    $_SESSION['usuario'] = $nome;

    header("Location: confirmacao_cadastro.php");
    exit();
    
// Se os dados não foram inseridos, redireciona para a página de cadastro
}else{

    header("Location: ../pages/cadastro.php");
    exit();
}
?>