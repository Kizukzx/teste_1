<h1>ERRO</h1>
<?php 

    include "conexao.php";

    $nome=$_POST['User'];
    $email=$_POST['email'];
    $senha=$_POST['senha'];

    $sql_procurar="SELECT email FROM cadastro WHERE email = '$email'";

    $ja_tem = $conn->query("$sql_procurar");

    if($ja_tem->num_rows>0){
        echo"email ja cadastrado";
        
    }else{
            $senha_cripto = password_hash($senha, PASSWORD_DEFAULT);

    $sql="INSERT INTO cadastro VALUES('','$nome','$email','$senha_cripto')";

    $result=$conn->query($sql);

    if($result){
        header("location:index.html");
    }
    }
?>
<br> <br>
<button>
    <a href="cadastrar.html">voltar</a>
</button>

