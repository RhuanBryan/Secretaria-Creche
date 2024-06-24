<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <title>Secretaria</title>
  </head>
  <body>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <h1 class="navbar-brand">Cadastro</h1>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Página Inicial</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=novo-aluno">Novo Aluno</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=novo-educador">Novo Educador</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=novo-secretario">Novo Secretário</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=listar">Listar Aluno</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=listar-educador">Listar Educador</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=listar-secretario">Listar Secretário</a>
                </li>
                </ul>
            </div>
        </nav>

        <div class="container">
    <div class="row">
        <div class="col mt-5">
            <?php
            include("config.php");
            $page = $_REQUEST['page'] ?? null;

            switch($page){
                        // ALUNO
                case "novo-aluno":
                    include("novo-aluno.php");
                    break;
                case "listar":
                    include("listar-aluno.php");
                    break;
                case "salvar":
                    include("salvar-aluno.php");
                    break;
                case "editar":
                        include("editar-aluno.php");
                    break;
                        // EDUCADOR
                case "novo-educador":
                    include("novo-educador.php");
                    break;
                case "listar-educador":
                    include("listar-educador.php");
                    break;
                case "salvar-educador":
                    include("salvar-educador.php");
                    break;
                case "editar-educador":
                        include("editar-educador.php");
                    break;    
                    // SECRETARIO
                case "novo-secretario":
                    include("novo-secretario.php");
                    break;
                case "listar-secretario":
                    include("listar-secretario.php");
                    break;
                case "salvar-secretario":
                    include("salvar-secretario.php");
                    break;
                case "editar-secretario":
                        include("editar-secretario.php");
                    break;    
                default:
                    print "Bem-vindo";
            }
            ?>
                </div>
            </div>
        </div>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  </body>
</html>