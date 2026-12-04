<?php
require_once("conexao.php");
require_once("layout.php");

topo("Cadastrar professor");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome       = trim($_POST['nome'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $telefone   = trim($_POST['telefone'] ?? '');
    $disciplina = trim($_POST['disciplina'] ?? '');
    $titulacao  = trim($_POST['titulacao'] ?? '');
    $cidade     = trim($_POST['cidade'] ?? '');

    if ($nome !== '' && $email !== '' && $telefone !== '' && $disciplina !== '' && $titulacao !== '' && $cidade !== '') {
        $stmt = $conn->prepare("INSERT INTO professores (nome, email, telefone, disciplina, titulacao, cidade) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $nome, $email, $telefone, $disciplina, $titulacao, $cidade);

        $ok = false; $cod = 0;
        try {
            $ok = $stmt->execute();
            if (!$ok) $cod = $stmt->errno;
        } catch (mysqli_sql_exception $e) {
            $cod = $e->getCode();
        }

        if ($ok)             aviso("ok", "Professor cadastrado com sucesso!");
        elseif ($cod == 1062) aviso("erro", "Este e-mail já está cadastrado para outro professor.");
        else                  aviso("erro", "Erro ao cadastrar o professor.");
        $stmt->close();
    } else {
        aviso("erro", "Por favor, preencha todos os campos.");
    }
} else {
    aviso("info", "Use o formulário para cadastrar um professor.");
}
$conn->close();
rodape("cadastro_professor.html", "Cadastrar outro professor");
