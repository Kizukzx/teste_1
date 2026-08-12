<?php 

    include "conexao.php";

    $email=$_POST['email'];
    $senha=$_POST['senha'];

    $sqlemail= "SELECT * FROM cadastro WHERE email = '$email'";
    
    $usuario = $conn->query($sqlemail)->fetch_assoc();

    if($usuario == null){
        echo"credenciais inválidas!";
        exit;
    }

    $correto = password_verify($senha, $usuario['senha']);


    if($correto){
        session_start();
        $_SESSION['email'] = $usuario['email'];
        $_SESSION['nome'] = $usuario['nome'];

        header("Location:home.php");
    }else{
        echo"credenciais inválidas!";
    }

?>