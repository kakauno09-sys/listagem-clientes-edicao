<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM tb_clientes WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Editar Usuário</h2>

<form action="salvar-edicao-usuario.php" method="POST">

    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

    usuario:<br>
    <input type="text" name="nm_usuario"
           value="<?= $usuario['nm_usuario'] ?>" required>
    <br><br>

    email:<br>
    <input type="email" name="ds_email"
           value="<?= $usuario['ds_email'] ?>" required>
    <br><br>

    

    Nova senha (opcional):<br>
    <input type="password" name="se_senha">
    <br>
    <small>Preencha apenas se quiser alterar a senha</small>
    <br><br>

    <button type="submit">Salvar Alterações</button>

</form>