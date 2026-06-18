<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lobby do Torneio - Inscricoes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            margin: 0;
            padding: 20px;
        }
        .caixa {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #4a6fa5;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .navegacao {
            margin-top: 20px;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            margin: 0 5px;
            background: #4a6fa5;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background: #3a5a85;
        }
        .btn-desativado {
            background: #bbb;
            pointer-events: none;
        }
        .info-pagina {
            margin-top: 10px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="caixa">
        <h1>Lobby do Torneio Infinito</h1>
        <p>Lista de jogadores inscritos (mostrando <?= $jogadores_por_pagina ?> por pagina)</p>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Curso</th>
                    <th>Data da Inscricao</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($lista_jogadores) === 0): ?>
                    <tr>
                        <td colspan="4">Nenhum jogador inscrito ainda...</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lista_jogadores as $jogador): ?>
                        <tr>
                            <td><?= $jogador['id'] ?></td>
                            <td><?= htmlspecialchars($jogador['nome']) ?></td>
                            <td><?= htmlspecialchars($jogador['curso']) ?></td>
                            <td><?= date('d/m/Y', strtotime($jogador['data_inscricao'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="navegacao">
            <?php if ($tem_pagina_anterior): ?>
                <a class="btn" href="index.php?pagina=<?= $pagina_anterior ?>">Página Anterior</a>
            <?php else: ?>
                <span class="btn btn-desativado">Página Anterior</span>
            <?php endif; ?>

            <?php if ($tem_proxima_pagina): ?>
                <a class="btn" href="index.php?pagina=<?= $proxima_pagina ?>">Próxima Página</a>
            <?php else: ?>
                <span class="btn btn-desativado">Próxima Página</span>
            <?php endif; ?>
        </div>

        <p class="info-pagina">
            Voce esta na pagina <strong><?= $pagina_atual ?></strong> de <strong><?= max($total_paginas, 1) ?></strong>
            (<?= $total_jogadores ?> jogadores no total)
        </p>
    </div>
</body>
</html>
