<h1>Editar funcionário</h1>
<?php
    $id = $_REQUEST['id_funcionario'] ?? null;

    if (!$id) {
        die("<p>ID do funcionário não informado.</p>");
    }

    $sql = "SELECT * FROM funcionario WHERE id_funcionario = $id";
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>


<form action="?page=salvar-funcionario" method="POST">
    <input type="hidden" name = "acao" value = "editar_funcionario">
    <input type="hidden" name = "id_funcionario" value = "
    <?php print $row->id_funcionario; ?>">
    <div class="mb-3">
        <label>Nome
                <input type="text" name="nome_funcionario" class="form-control" value="<?php
                print $row->nome_funcionario;
                ?>">
        </label>
    </div>
    <div class="mb-3">
        <label>E-mail
            <input type="email" name="email_funcionario" class="form-control" value="<?php
            print $row->email_funcionario;
            ?>">
        </label>
    </div>
    <div class="mb-3">
        <label>Telefone
            <input type="text" name="telefone_funcionario" class="form-control" value="<?php
            print $row->telefone_funcionario;
            ?>">
        </label>
    </div>
    <div>
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>