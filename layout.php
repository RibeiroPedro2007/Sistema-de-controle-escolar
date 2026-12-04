<?php
// Funções compartilhadas pelas páginas PHP (alunos e professores)
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$TITULACOES = ['Graduação', 'Especialização', 'Mestrado', 'Doutorado'];

function topo($titulo, $sub = '') {
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
       . '<title>' . h($titulo) . ' - Controle Escolar</title>'
       . '<link rel="preconnect" href="https://fonts.googleapis.com">'
       . '<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">'
       . '<link rel="stylesheet" href="assets/style.css"></head><body>'
       . '<header class="bar"><a class="brand" href="index.html">Controle Escolar</a></header>'
       . '<main class="wrap"><h1>' . h($titulo) . '</h1>';
    echo $sub ? '<p class="sub">' . h($sub) . '</p>' : '';
}

function aviso($tipo, $texto) {
    echo '<div class="aviso ' . h($tipo) . '" role="status">' . h($texto) . '</div>';
}

function rodape($link = null, $texto = null) {
    echo '<div class="acoes">';
    if ($link) echo '<a class="btn" href="' . h($link) . '">' . h($texto) . '</a>';
    echo '<a class="btn claro" href="index.html">Voltar ao menu</a></div></main></body></html>';
}

// Executa um statement e devolve true/false, qualquer que seja o modo de erro do mysqli
function executar($stmt, &$cod) {
    $cod = 0;
    try {
        if ($stmt->execute()) return true;
        $cod = $stmt->errno;
    } catch (mysqli_sql_exception $e) {
        $cod = $e->getCode();
    }
    return false;
}

function tabela_alunos($result) {
    echo '<div class="tabela"><table><thead><tr><th>ID</th><th>Nome</th><th>Idade</th><th>E-mail</th><th>Cidade</th><th>Ações</th></tr></thead><tbody>';
    while ($r = $result->fetch_assoc()) {
        echo '<tr><td>' . h($r['id_alunos']) . '</td><td>' . h($r['nome']) . '</td><td>' . h($r['idade'])
           . '</td><td>' . h($r['email']) . '</td><td>' . h($r['cidade'])
           . '</td><td class="lnk"><a href="alterar.php?id=' . urlencode($r['id_alunos']) . '">Editar</a></td></tr>';
    }
    echo '</tbody></table></div>';
}

function tabela_professores($result) {
    echo '<div class="tabela"><table><thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th>'
       . '<th>Disciplina</th><th>Titulação</th><th>Cidade</th><th>Ações</th></tr></thead><tbody>';
    while ($r = $result->fetch_assoc()) {
        echo '<tr><td>' . h($r['id_professores']) . '</td><td>' . h($r['nome']) . '</td><td>' . h($r['email'])
           . '</td><td>' . h($r['telefone']) . '</td><td>' . h($r['disciplina']) . '</td><td>' . h($r['titulacao'])
           . '</td><td>' . h($r['cidade'])
           . '</td><td class="lnk"><a href="alterar_professor.php?id=' . urlencode($r['id_professores']) . '">Editar</a></td></tr>';
    }
    echo '</tbody></table></div>';
}
