<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/models/pessoa.php";

$nome = $_POST['nome'];

if(!empty($_FILES['foto']['tmp_name'])) {
    $foto = file_get_contents($_FILES['foto']['tmp_name']);
}

$pessoa = new Pessoa();

$pessoa->setNome($nome);

if(isset($foto)) {
    $pessoa->setFoto($foto);
} else {
    $pessoa->setFoto(file_get_contents($_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/imgs/sem_img.png"));
}

$pessoa->criar();

setcookie('aviso', 'Pessoa adicionada com sucesso', time() + 3600, '/CRUD_YT/');
header("Location: /CRUD_YT/index.php");
exit();
