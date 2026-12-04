<?php
require_once("conexao.php");
require_once("layout.php");

$professor = null;
$id = trim($_POST['id'] ?? $_GET['id'] ?? '');

topo("Alterar professor", "Busque o professor pelo ID e edite os dados.");

// ETAPA 2: gravar as alterações
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['atualizar'])) {
    $nome       = trim($_POST['nome'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $telefone   = trim($_POST['telefone'] ?? '');
    $disciplina = trim($_POST['disciplina'] ?? '');
    $titulacao  = trim($_POST['titulacao'] ?? '');
    $cidade     = trim($_POST['cidade'] ?? '');
    $enviado = ['id_professores' => $id, 'nome' => $nome, 'email' => $email, 'telefone' => $telefone,
                'disciplina' => $disciplina, 'titulacao' => $titulacao, 'cidade' => $cidade];

    if ($id !== '' && $nome !== '' && $email !== '' && $telefone !== '' && $disciplina !== '' && $titulacao !== '' && $cidade !== '') {
        $stmt = $conn->prepare("UPDATE professores SET nome=?, email=?, telefone=?, disciplina=?, titulacao=?, cidade=? WHERE id_professores=?");
        $stmt->bind_param("ssssssi", $nome, $email, $telefone, $disciplina, $titulacao, $cidade, $id);

        if (executar($stmt, $cod)) {
            aviso("ok", "Dados do professor alterados com sucesso!");
            $id = '';
        } else {
            aviso("erro", $cod == 1062 ? "Este e-mail já pertence a outro professor." : "Erro ao alterar os dados do professor.");
            $professor = $enviado;
        }
        $stmt->close();
    } else {
        aviso("erro", "Por favor, preencha todos os campos.");
        $professor = $enviado;
    }
}

// ETAPA 1: carregar o professor pelo ID (formulário, link "Editar" ou ?id=)
if ($professor === null && $id !== '') {
    $stmt = $conn->prepare("SELECT id_professores, nome, email, telefone, disciplina, titulacao, cidade FROM professores WHERE id_professores = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $professor = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$professor) { aviso("info", "Nenhum professor encontrado com o ID informado."); $id = ''; }
}
$conn->close();

if ($professor !== null) {
    $opcoes = '';
    foreach ($TITULACOES as $t) {
        $opcoes .= '<option' . ($t === $professor['titulacao'] ? ' selected' : '') . '>' . h($t) . '</option>';
    }
    echo '<form class="card" action="alterar_professor.php" method="post">'
       . '<input type="hidden" name="id" value="' . h($professor['id_professores']) . '">'
       . '<p class="sub">Editando o professor de ID <strong>' . h($professor['id_professores']) . '</strong></p>'
       . '<div class="grid">'
       . '<label class="full">Nome completo<input type="text" name="nome" value="' . h($professor['nome']) . '" required></label>'
       . '<label>E-mail<input type="email" name="email" value="' . h($professor['email']) . '" required></label>'
       . '<label>Telefone<input type="tel" name="telefone" value="' . h($professor['telefone']) . '" required></label>'
       . '<label>Disciplina<input type="text" name="disciplina" value="' . h($professor['disciplina']) . '" required></label>'
       . '<label>Titulação<select name="titulacao" required>' . $opcoes . '</select></label>'
       . '<label class="full">Cidade<input type="text" name="cidade" value="' . h($professor['cidade']) . '" required></label>'
       . '</div><div class="acoes">'
       . '<button class="btn" type="submit" name="atualizar" value="1">Salvar alterações</button>'
       . '<a class="btn claro" href="alterar_professor.php">Cancelar</a></div></form>';
} else {
    echo '<form class="card" action="alterar_professor.php" method="post">'
       . '<label>ID do professor que deseja alterar<input type="number" name="id" min="1" required></label>'
       . '<div class="acoes"><button class="btn" type="submit" name="buscar_id" value="1">Buscar professor</button></div></form>';
}
rodape();
