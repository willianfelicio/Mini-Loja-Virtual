<?php

// Conexão com o banco de dados
$host = "localhost";
$user = "root";
$pass = "";
$db = "loja_teste";

$con = mysqli_connect($host,$user,$pass,$db);

if(!$con){
    die("Erro na conexão");
}

?>