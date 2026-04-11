<?php
// Validar se a pagina foi carregada via POST
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    //  $nome =  $_POST["nome"];
    $nome = htmlspecialchars($_POST["nome"]);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);
    
    echo "<p>NOMES RECEBIDOS: nome $nome - email $email idade $idade</p>";
    if (empty($nome)) {
        echo (" O campo nome dece ser preenchido");
    }if (empty($email)) {
        echo "O campo email deve ser preenchido";
    } if (empty($idade)) {
        echo "O campo idade deve ser preenchido";
    } 
    foreach($_POST as $key => $value){
        echo"<p> $key: $value</p>";
    }
}

?>



<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro acadêmico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Sistema Acadêmico</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Cadastro</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Consultas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Relatórios</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4 mb-0">Formulário de cadastro</h1>
            </div>

            <div class="card-body">
                <p class="text-muted">
                    Preencha os dados abaixo. O formulário será utilizado para demonstrar validação em PHP.
                </p>

                <form method="post" action="">

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome completo</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="">
                        <div class="text-danger small"></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="text" class="form-control" id="email" name="email" value="">
                        <div class="text-danger small"></div>
                    </div>

                    <div class="mb-3">
                        <label for="idade" class="form-label">Idade</label>
                        <input type="number" class="form-control" id="idade" name="idade" value="" min=0>
                        <div class="text-danger small"></div>
                    </div>

                    <div>

                        <label for="Curso" class="form-label">Cursos</label>

                        <select class="form-select" id="curso" name="curso">

                            <option value="sel">Selecione</option>
                            <option value="dir">Direito</option>
                            <option value="psc">Psicologia</option>
                            <option value="ads">ADS</option>
                            <option value="eng">ENG Software</option>

                        </select>

                    </div>

                    <div class="py-3">
                        <button type="submit" class="btn btn-success">Enviar cadastro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>