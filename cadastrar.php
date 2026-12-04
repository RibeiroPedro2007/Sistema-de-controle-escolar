<?php
require_once("conexao.php");
require_once("layout.php");

topo("Cadastrar aluno");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome   = trim($_POST['nome'] ?? '');
    $idade  = trim($_POST['idade'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');

    if ($nome !== '' && $idade !== '' && $email !== '' && $cidade !== '') {
        $stmt = $conn->prepare("INSERT INTO alunos (nome, idade, email, cidade) VALUES (?,?,?,?)");
        $stmt->bind_param("siss", $nome, $idade, $email, $cidade);

        if (executar($stmt, $cod))  aviso("ok", "Aluno cadastrado com sucesso!");
        elseif ($cod == 1062)        aviso("erro", "Aluno já cadastrado: este e-mail já existe.");
        else                         aviso("erro", "Erro ao cadastrar o aluno.");
        $stmt->close();
    } else {
        aviso("erro", "Por favor, preencha todos os campos.");
    }
} else {
    aviso("info", "Use o formulário para cadastrar um aluno.");
}
$conn->close();
rodape("cadastro.html", "Cadastrar outro aluno");
