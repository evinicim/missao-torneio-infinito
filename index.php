<?php
// missao: o torneio infinito - paginacao de dados
// aluno: projeto da materia de php

require_once 'conexao.php';

// quantos jogadores aparecem por pagina (regra do professor)
$jogadores_por_pagina = 5;

// pega a pagina atual pela url (?pagina=2)
// se nao vier nada na url, assume pagina 1
if (isset($_GET['pagina']) && is_numeric($_GET['pagina'])) {
    $pagina_atual = (int) $_GET['pagina'];
} else {
    $pagina_atual = 1;
}

// nao deixa ir pra pagina 0 ou negativa
if ($pagina_atual < 1) {
    $pagina_atual = 1;
}

// conta quantos jogadores tem no total (pra saber quantas paginas existem)
$sql_total = "SELECT COUNT(*) AS total FROM jogadores";
$stmt_total = $pdo->query($sql_total);
$total_jogadores = (int) $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];

// calculo da paginacao
$total_paginas = ceil($total_jogadores / $jogadores_por_pagina);

// se a pessoa digitar pagina maior que o total, volta pra ultima
if ($pagina_atual > $total_paginas && $total_paginas > 0) {
    $pagina_atual = $total_paginas;
}

// offset = quantos registros pular antes de comecar a mostrar
// pagina 1 pula 0, pagina 2 pula 5, pagina 3 pula 10...
$offset = ($pagina_atual - 1) * $jogadores_por_pagina;

// query com LIMIT e OFFSET (paginacao no banco)
$sql = "SELECT id, nome, curso, data_inscricao
        FROM jogadores
        ORDER BY id ASC
        LIMIT :limite OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limite', $jogadores_por_pagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$lista_jogadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

// variaveis pra view saber se mostra os botoes
$pagina_anterior = $pagina_atual - 1;
$proxima_pagina = $pagina_atual + 1;
$tem_pagina_anterior = $pagina_atual > 1;
$tem_proxima_pagina = $pagina_atual < $total_paginas;

require_once 'index_view.php';
