<h1>Listar Cliente</h1>
<?php
    $sql = "SELECT * FROM cliente";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0) {
        print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
        print "<table class='table table-bordered table-striped table-hover'>";
        print "<tr>";
        print "<th>ID</th>";
        print "<th>Nome</th>";
        print "<th>E-mail</th>";
        print "<th>Telefone</th>";
        print "<th>CPF</th>";
        print "<th>Data Nascimento</th>";
        print "<th>Endereço</th>";
        print "<th style='text-align: center;'>Ações</th>";
        print "</tr>";

        while ($row = $res->fetch_object()) {
            print "<tr>";
            print "<td>".$row->id_cliente."</td>";
            print "<td>".$row->nome_cliente."</td>";
            print "<td>".$row->email_cliente."</td>";
            print "<td>".$row->telefone_cliente."</td>";
            print "<td>".$row->cpf_cliente."</td>";
            print "<td>".$row->dt_nasc_cliente."</td>";
            print "<td>".$row->endereco_cliente."</td>";
            print "<td style='width: 180px; text-align:center;'>
                <button class='btn btn-success' onclick=\"location.href='?page=editar-cliente&id_cliente=".$row->id_cliente."'\">Editar</button>
                <button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-cliente&acao=excluir&id_cliente=".$row->id_cliente."';}else{false;}\">Excluir</button>
            </td>";
            print "</tr>";
        }

        print "</table>";
    } else {
        print "<p>Não encontrou resultado</p>";
    }
?>