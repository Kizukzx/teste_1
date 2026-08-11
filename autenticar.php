<?php 

    include "conexao.php";

    $email=$_POST['email'];
    $senha=$_POST['senha'];

    $sqlemail= "SELECT email, senha FROM cadastro WHERE email = '$email'";
    
    $usuario = $conn->query($sqlemail) -> fetch_assoc();

    if($usuario == null){
        echo"credenciais inválidas!";
        exit;
    }

    $correto = password_verify($senha, $usuario['senha']);

    if($correto){
        header("location:Home.html");
    }

?>