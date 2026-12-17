<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/configs/conexao.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/models/usuario.php";

session_start();

class Auth {
    public static function logar($email, $senha){
        $sql = "SELECT * FROM usuario WHERE email = :email";
        $conexao = Conexao::conectar();
        $stmt = $conexao->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch();

        if($usuario && password_verify($senha, $usuario['senha'])){
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['nivel'] = $usuario['nivel_acesso'];

            header("Location: /CRUD_YT/index.php");
            exit();
        } else {
            setcookie('aviso', 'Email ou senha incorretos', time() + 3600, '/CRUD_YT/');
            header("Location: /CRUD_YT/views/login.php?error=1");
            exit();
        }
    }

    public static function estaAutenticado(){
        return isset($_SESSION['id_usuario']);
    }

    public static function logout(){
        session_unset();
        session_destroy();
        header("Location: /CRUD_YT/views/login.php");
        exit();
    }
}