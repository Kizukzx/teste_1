<?php 

    include "conexao.php";

    $nome=$_POST['User'];
    $email=$_POST['email'];
    $senha=$_POST['senha'];

    $sql_procurar="SELECT email FROM cadastro";

    $ja_tem = $conn->query($sql_procurar);

    $senha_cripto = password_hash($senha, PASSWORD_DEFAULT);

    $sql="INSERT INTO cadastro VALUES('','$nome','$email','$senha_cripto')";

    $result=$conn->query($sql);

    if($result){
        header("location:index.html");
    }
?>