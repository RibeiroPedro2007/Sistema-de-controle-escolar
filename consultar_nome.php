<?php
require_once("conexao.php");
require_once("layout.php");

topo("Resultado da consulta");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = trim($_POST['nome'] ?? '');
    $termo = "%" . $nome . "%";

    $stmt = $conn->prepare("SELECT id_alunos, nome, idade, email, cidade FROM alunos WHERE nome LIKE ? ORDER BY nome");
    $stmt->bind_param("s", $termo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) tabela_alunos($result);
    else aviso("info", "Nenhum aluno encontrado com este nome.");
    $stmt->close();
} else {
    aviso("info", "Use o formulário para consultar alunos.");
}
$conn->close();
rodape("consultar_nome.html", "Nova consulta");
