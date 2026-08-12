<?php 
    session_start();

    if(!isset($_SESSION['email'])){
        header("Location:index.html");
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alorra</title>
</head>
<body>
    <h1>BEM VINDO <?= $_SESSION['nome'];?> </h1>

   <button><a href="logout.php">Sair</a></button> 
</body>
</html>