<?php
require_once("conexao.php");
require_once("layout.php");

$aluno = null;
$id = trim($_POST['id'] ?? $_GET['id'] ?? '');

topo("Alterar aluno", "Busque o aluno pelo ID e edite os dados.");

// ETAPA 2: gravar as alterações
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['atualizar'])) {
    $nome   = trim($_POST['nome'] ?? '');
    $idade  = trim($_POST['idade'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $enviado = ['id_alunos' => $id, 'nome' => $nome, 'idade' => $idade, 'email' => $email, 'cidade' => $cidade];

    if ($id !== '' && $nome !== '' && $idade !== '' && $email !== '' && $cidade !== '') {
        $stmt = $conn->prepare("UPDATE alunos SET nome = ?, idade = ?, email = ?, cidade = ? WHERE id_alunos = ?");
        $stmt->bind_param("sissi", $nome, $idade, $email, $cidade, $id);

        if (executar($stmt, $cod)) {
            aviso("ok", "Dados do aluno alterados com sucesso!");
            $id = '';
        } else {
            aviso("erro", $cod == 1062 ? "Este e-mail já pertence a outro aluno." : "Erro ao alterar os dados do aluno.");
            $aluno = $enviado;
        }
        $stmt->close();
    } else {
        aviso("erro", "Por favor, preencha todos os campos.");
        $aluno = $enviado;
    }
}

// ETAPA 1: carregar o aluno pelo ID (formulário, link "Editar" ou ?id=)
if ($aluno === null && $id !== '') {
    $stmt = $conn->prepare("SELECT id_alunos, nome, idade, email, cidade FROM alunos WHERE id_alunos = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $aluno = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$aluno) { aviso("info", "Nenhum aluno encontrado com o ID informado."); $id = ''; }
}
$conn->close();

if ($aluno !== null) {
    echo '<form class="card" action="alterar.php" method="post">'
       . '<input type="hidden" name="id" value="' . h($aluno['id_alunos']) . '">'
       . '<p class="sub">Editando o aluno de ID <strong>' . h($aluno['id_alunos']) . '</strong></p>'
       . '<div class="grid">'
       . '<label class="full">Nome completo<input type="text" name="nome" value="' . h($aluno['nome']) . '" required></label>'
       . '<label>Idade<input type="number" name="idade" min="1" max="120" value="' . h($aluno['idade']) . '" required></label>'
       . '<label>Cidade<input type="text" name="cidade" value="' . h($aluno['cidade']) . '" required></label>'
       . '<label class="full">E-mail<input type="email" name="email" value="' . h($aluno['email']) . '" required></label>'
       . '</div><div class="acoes">'
       . '<button class="btn" type="submit" name="atualizar" value="1">Salvar alterações</button>'
       . '<a class="btn claro" href="alterar.php">Cancelar</a></div></form>';
} else {
    echo '<form class="card" action="alterar.php" method="post">'
       . '<label>ID do aluno que deseja alterar<input type="number" name="id" min="1" required></label>'
       . '<div class="acoes"><button class="btn" type="submit" name="buscar_id" value="1">Buscar aluno</button></div></form>';
}
rodape();
