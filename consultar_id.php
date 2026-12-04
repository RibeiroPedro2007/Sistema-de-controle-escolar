<?php
require_once("conexao.php");
require_once("layout.php");

topo("Resultado da consulta");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id'] ?? '');

    if ($id !== '') {
        $stmt = $conn->prepare("SELECT id_alunos, nome, idade, email, cidade FROM alunos WHERE id_alunos = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) tabela_alunos($result);
        else aviso("info", "Nenhum aluno encontrado com este ID.");
        $stmt->close();
    } else {
        aviso("erro", "Por favor, preencha o campo ID.");
    }
} else {
    aviso("info", "Use o formulário para consultar um aluno.");
}
$conn->close();
rodape("consultar_id.html", "Nova consulta");
