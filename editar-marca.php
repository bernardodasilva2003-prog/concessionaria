<h1>Editar marca</h1>
<?php
    $id = $_REQUEST['id_marca'] ?? null;

    if (!$id) {
        die("<p>ID do funcionário não informado.</p>");
    }

    $sql = "SELECT * FROM marca WHERE id_marca = $id";
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>


<form action="?page=salvar-marca" method="POST">
    <input type="hidden" name = "acao" value = "editar_marca">
    <input type="hidden" name = "id_marca" value = "
    <?php print $row->id_marca; ?>">
    <div class="mb-3">
        <label>Nome
                <input type="text" name="nome_marca" class="form-control" value="<?php
                print $row->nome_marca;
                ?>">
        </label>
    </div>
    <div>
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>