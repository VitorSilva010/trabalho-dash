<?php
// Dados de acesso "Chumbados"
$userMaster = "admin@blog.com";
$passMaster = "123456";

$email = $_POST ['email'];
$senha = $_POST ['senha'];

if ($email == $userMaster && $senha == $passMaster) {
    //Sucesso: Vai para o DASH
    header("Location: index.php");
} else {
    //ERRO: Volta para o login sinalizando
    header("Location: login.php?erro=1");

}
exit();
?>