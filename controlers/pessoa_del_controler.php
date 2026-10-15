<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/models/pessoa.php";

$id = $_POST['id'];

$pessoa = new Pessoa($id);

$pessoa->deletar();

setcookie('aviso', 'Pessoa deletada com sucesso', time() + 3600, '/CRUD_YT/');
header("Location: /CRUD_YT/index.php");
exit();