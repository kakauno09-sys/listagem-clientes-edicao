<?php
require_once "conexao.php";

$id     = $_POST['id'];
$usuario   = $_POST['nm_usuario'];
$email  = $_POST['ds_email'];
$senha  = $_POST['se_senha'];


// 🔹 Se NÃO digitou nova senha
if(empty($senha)) {

    $sql = "UPDATE tb_clientes
            SET nm_usuario = :usuario,
                ds_email   = :email,
          

            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':usuario',  $usuario,  PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':id',    $id,    PDO::PARAM_INT);

    $stmt->execute();

} else {

    // 🔹 Se digitou nova senha
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "UPDATE tb_clientes
            SET nm_usuario = :usuario,
                ds_email   = :email,
                se_senha  = :senha
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':usuario',  $usuario,  PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':senha', $hash,  PDO::PARAM_STR);
    $stmt->bindParam(':id',    $id,    PDO::PARAM_INT);

    $stmt->execute();
}

header("Location: listar_clientes.php");