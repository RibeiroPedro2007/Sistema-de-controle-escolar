<?php
require_once("conexao.php");
require_once("layout.php");

topo("Excluir aluno");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id'] ?? '');

    if ($id !== '') {
        $stmt = $conn->prepare("DELETE FROM alunos WHERE id_alunos = ?");
        $stmt->bind_param("i", $id);

        if (executar($stmt, $cod)) {
            if ($stmt->affected_rows > 0) aviso("ok", "Aluno excluído com sucesso!");
            else aviso("info", "Nenhum aluno encontrado com este ID.");
        } else {
            aviso("erro", "Erro ao excluir o aluno.");
        }
        $stmt->close();
    } else {
        aviso("erro", "Por favor, informe o ID do aluno a ser excluído.");
    }
} else {
    aviso("info", "Use o formulário para excluir um aluno.");
}
$conn->close();
rodape("excluir.html", "Excluir outro aluno");
