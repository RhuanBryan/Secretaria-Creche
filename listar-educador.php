<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Educadores</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #87CEEB;
        }
        .list-container {
            background-color: #4682B4;
            padding: 20px;
            border-radius: 10px;
        }
        .card-header {
            background-color: #191970;
            color: white;
        }
        .card-body {
            background-color: #f8f9fa;
        }
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5 list-container">
        <h1 class="mb-4">Listar Educadores</h1>
        <?php 
            $sql = "SELECT * FROM educadores";
            $res = $conn->query($sql);
            $qtd = $res->num_rows;

            if ($qtd > 0) {
                while ($row = $res->fetch_object()) {
                    echo "<div class='card'>";
                    echo "<div class='card-header'>Educador ID: " . $row->id . "</div>";
                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>Nome: " . $row->nome . "</h5>";
                    echo "<p class='card-text'>Crianças Responsável: " . $row->criancas_responsavel . "</p>";
                    echo "<p class='card-text'>Turma: " . $row->turma . "</p>";
                    echo "<a href='?page=editar-educador&id=" . $row->id . "' class='btn btn-success mr-2'>Editar</a>";
                    echo "<button onclick='confirmDelete(" . $row->id . ")' class='btn btn-danger'>Excluir</button>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Não foram encontrados resultados!</div>";
            }
        ?>
    </div>

    <script>
        function confirmDelete(id) {
            if (confirm("Tem certeza que deseja excluir este usuário?")) {
                window.location.href = '?page=salvar-educador&acao=excluir&id=' + id;
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
