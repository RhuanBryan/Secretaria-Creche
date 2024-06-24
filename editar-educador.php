<h1> Editar Educador </h1>
<?php
    $sql = "SELECT * FROM educadores WHERE id=" .$_REQUEST["id"];
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>
<form action ="?page=salvar-educador" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id" value="<?php print $row->id; ?>">
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" value="<?php print $row->nome; ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Crianças Responsavel</label>
        <input type="text" name="criancas_responsavel" value="<?php print $row->crianca_responsavel; ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Turma/label>
        <input type="text" id="turma" name="turma" value="<?php print $row->turma; ?>" class="form-control">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>