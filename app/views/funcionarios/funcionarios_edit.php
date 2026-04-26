<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Projeto Integrador • Editar Funcionário</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Editar Funcionário</h2>
            <a href="<?= URL_BASE ?>/funcionarios" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </div>

        <div class="card shadow-sm col-md-8 mx-auto">
            <div class="card-body p-4">
                <form action="<?= URL_BASE ?>/funcionarios/atualizar" method="post">
                    <input type="hidden" name="cpf" value="<?= $funcionario['cpf'] ?? '' ?>">

                    <div class="mb-3">
                        <label for="nomeCompleto" class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" id="nomeCompleto" name="nomeCompleto" value="<?= $funcionario['nomeCompleto'] ?? '' ?>">
                        <?php if (isset($erros['nomeCompleto'])): ?>
                            <div class="text-danger small"><?= $erros['nomeCompleto'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="dataNascimento" class="form-label">Data de Nascimento</label>
                        <input type="date" class="form-control" id="dataNascimento" name="dataNascimento" value="<?= $funcionario['dataNascimento'] ?? '' ?>">
                        <?php if (isset($erros['dataNascimento'])): ?>
                            <div class="text-danger small"><?= $erros['dataNascimento'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= $funcionario['email'] ?? '' ?>">
                        <?php if (isset($erros['email'])): ?>
                            <div class="text-danger small"><?= $erros['email'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="numeroTelefone" class="form-label">Número de Telefone</label>
                        <input type="text" class="form-control" id="numeroTelefone" name="numeroTelefone" value="<?= $funcionario['numeroTelefone'] ?? '' ?>">
                        <?php if (isset($erros['numeroTelefone'])): ?>
                            <div class="text-danger small"><?= $erros['numeroTelefone'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle"></i> Atualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
