<?php
require_once("conexao.php");
require_once("layout.php");

topo("Resultado da consulta");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id'] ?? '');

    if ($id !== '') {
        $stmt = $conn->prepare("SELECT id_professores, nome, email, telefone, disciplina, titulacao, cidade FROM professores WHERE id_professores = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) tabela_professores($result);
        else aviso("info", "Nenhum professor encontrado com este ID.");
        $stmt->close();
    } else {
        aviso("erro", "Por favor, preencha o campo ID.");
    }
} else {
    aviso("info", "Use o formulário para consultar um professor.");
}
$conn->close();
rodape("consultar_professor_id.html", "Nova consulta");
