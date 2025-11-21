<h1>Listar funcionário</h1>
<?php
    $sql = 'SELECT * FROM funcionario';
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
        print "<table class='table table-bordered table-striped table-hover'>";
        print "<tr>";
        print "<th>ID</th>";
        print "<th>Nome</th>";
        print "<th>E-mail</th>";
        print "<th>Telefone</th>";
        print "<th style='text-align: center;'>Ações</th>";
        print "</tr>";

        while($row = $res->fetch_assoc()){
            print "<tr>";
            print "<td>".$row['id_funcionario']."</td>";
            print "<td>".$row['nome_funcionario']."</td>";
            print "<td>".$row['email_funcionario']."</td>";
            print "<td>".$row['telefone_funcionario']."</td>";
            print "<td style='width: 180px; text-align:center;'>
                <button class='btn btn-success' onclick=\"location.href='?page=editar-funcionario&id_funcionario=".$row['id_funcionario']."'\">Editar</button>
                <button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-funcionario&acao=excluir&id_funcionario=".$row['id_funcionario']."';}else{false;}\">Excluir</button>
            </td>";
            print "</tr>";
        }

        print "</table>";
    } else {
        print "<p>Não encontrou resultado</p>";
    }
?>