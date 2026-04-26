<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Projeto Integrador • Novo Funcionário</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

    <div class="container">
        <div class="d-flex mt-5">

            <!-- CONTEÚDO -->
            <main class="flex-fill content">

                <!-- TÍTULO + VOLTAR -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Novo Funcionário</h2>

                    <a href="<?= URL_BASE ?>/funcionarios" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </a>
                </div>

                <!-- CARD COM FORMULÁRIO -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <form action="<?= URL_BASE ?>/funcionarios/salvar" method="post">
                            <div class="row g-3">
                                <!-- cpf -->
                                <div class="col-md-6">
                                    <label for="cpf" class="form-label">CPF:</label>
                                    <input type="text" class="form-control" id="cpf" name="cpf" value="<?= $funcionario['cpf'] ?? '' ?>">
                                    <?php if (isset($erros['cpf'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['cpf'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Nome completo -->
                                <div class="col-md-6">
                                    <label for="nomeCompleto" class="form-label">Nome completo:</label>
                                    <input type="text" class="form-control" id="nomeCompleto" name="nomeCompleto" value="<?= $funcionario['nomeCompleto'] ?? '' ?>">
                                    <?php if (isset($erros['nomeCompleto'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['nomeCompleto'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- data de nascimento -->
                                <div class="col-md-6">
                                    <label for="dataNascimento" class="form-label">Data de Nascimento</label>
                                    <input type="date" class="form-control" id="dataNascimento" name="dataNascimento" value="<?= $funcionario['dataNascimento'] ?? '' ?>">
                                    <?php if (isset($erros['dataNascimento'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['dataNascimento'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email:</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= $funcionario['email'] ?? '' ?>">
                                    <?php if (isset($erros['email'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['email'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- senha -->
                                <div class="col-md-6">
                                    <label for="senha" class="form-label">Senha:</label>
                                    <input type="password" class="form-control" id="senha" name="senha" value="<?= $funcionario['senha'] ?? '' ?>">
                                    <?php if (isset($erros['senha'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['senha'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- numeroTelefone -->
                                <div class="col-md-6">
                                    <label for="numeroTelefone" class="form-label">Número de Telefone:</label>
                                    <input type="text" class="form-control" id="numeroTelefone" name="numeroTelefone" value="<?= $funcionario['numeroTelefone'] ?? '' ?>">
                                    <?php if (isset($erros['numeroTelefone'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['numeroTelefone'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Botão Salvar -->
                            <div class="mt-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle"></i> Salvar
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </main>
        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>