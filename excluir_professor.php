<?php
require_once("conexao.php");
require_once("layout.php");

topo("Excluir professor");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id'] ?? '');

    if ($id !== '') {
        $stmt = $conn->prepare("DELETE FROM professores WHERE id_professores = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) aviso("ok", "Professor excluído com sucesso!");
            else aviso("info", "Nenhum professor encontrado com este ID.");
        } else {
            aviso("erro", "Erro ao excluir o professor.");
        }
        $stmt->close();
    } else {
        aviso("erro", "Por favor, informe o ID do professor a ser excluído.");
    }
} else {
    aviso("info", "Use o formulário para excluir um professor.");
}
$conn->close();
rodape("excluir_professor.html", "Excluir outro professor");
