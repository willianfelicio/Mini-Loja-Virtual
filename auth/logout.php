<?php

// Página para logout do usuário
session_start();

session_destroy();

header("Location:../pages/login.php");

?>