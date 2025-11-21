<h1>Listar Marca</h1>
<?php
    $sql = "SELECT * FROM marca";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0) {
        print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
        print "<table class='table table-bordered table-striped table-hover'>";
        print "<tr>";
        print "<th>ID</th>";
        print "<th>Nome</th>";
        print "<th style='text-align: center;'>Ações</th>";
        print "</tr>";

        while ($row = $res->fetch_object()) {
            print "<tr>";
            print "<td>".$row->id_marca."</td>";
            print "<td>".$row->nome_marca."</td>";
            print "<td style='width: 180px; text-align:center;'>
                <button class='btn btn-success' onclick=\"location.href='?page=editar-marca&id_marca=".$row->id_marca."'\">Editar</button>
                <button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-marca&acao=excluir&id_marca=".$row->id_marca."';}else{false;}\">Excluir</button>
            </td>";
            print "</tr>";
        }

        print "</table>";
    } else {
        print "<p>Não encontrou resultado</p>";
    }
?>