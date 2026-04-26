<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Projeto Integrador • Lista de Funcionários</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="container py-5">

        <!-- TÍTULO + NOVO -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Lista de Funcionários</h2>
            <a href="<?= URL_BASE ?>/funcionarios/cadastrar" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Novo Funcionário
            </a>
        </div>

        <!-- CARD COM TABELA -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3">Nome Completo</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Telefone</th>
                                <th class="px-4 py-3">Desempenho</th>
                                <th class="px-4 py-3 text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista as $funcionario): ?>
                                <tr>
                                    <td class="px-4 py-3 align-middle"><?= $funcionario['nomeCompleto'] ?></td>
                                    <td class="px-4 py-3 align-middle"><?= $funcionario['email'] ?></td>
                                    <td class="px-4 py-3 align-middle"><?= $funcionario['numeroTelefone'] ?></td>
                                    <td class="px-4 py-3 align-middle"><?= $funcionario['desempenho'] ?></td>
                                    <td class="px-4 py-3 align-middle text-end">
                                        <a href="<?= URL_BASE ?>/funcionarios/funcionario?cpf=<?= $funcionario['cpf'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                        <a href="<?= URL_BASE ?>/funcionarios/editar?cpf=<?= $funcionario['cpf'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>
                                        <a href="<?= URL_BASE ?>/funcionarios/excluir?cpf=<?= $funcionario['cpf'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Deseja excluir este funcionário?')">
                                            <i class="bi bi-trash"></i> Excluir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>