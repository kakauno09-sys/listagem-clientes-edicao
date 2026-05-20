<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM tb_clientes WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: listar_clientes.php");