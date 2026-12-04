<?php
require_once("conexao.php");
require_once("layout.php");

topo("Resultado da consulta");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = trim($_POST['nome'] ?? '');
    $termo = "%" . $nome . "%";

    $stmt = $conn->prepare("SELECT id_professores, nome, email, telefone, disciplina, titulacao, cidade FROM professores WHERE nome LIKE ? ORDER BY nome");
    $stmt->bind_param("s", $termo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) tabela_professores($result);
    else aviso("info", "Nenhum professor encontrado com este nome.");
    $stmt->close();
} else {
    aviso("info", "Use o formulário para consultar professores.");
}
$conn->close();
rodape("consultar_professor_nome.html", "Nova consulta");
