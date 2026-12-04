<?php
// Conexão com o MySQL/MariaDB do XAMPP (localhost)
// Padrão do XAMPP: usuário "root" e senha vazia.
$server  = "localhost";
$usuario = "root";
$senha   = "";
$banco   = "Alunos";   // criado pelo arquivo banco_controle_escolar.sql

// Faz o mysqli retornar false/erro em vez de lançar exceções (PHP 8.1+),
// mantendo compatível com o código de alunos que usa $conn->errno.
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($server, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error
      . "<br>Verifique se o MySQL está ligado no XAMPP e se o banco '$banco' foi criado.");
}

$conn->set_charset("utf8mb4");
