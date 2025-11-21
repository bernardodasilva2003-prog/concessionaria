<h1>Listar vendas</h1>
<?php
$sql = "SELECT
    v.id_venda,
    c.nome_cliente AS cliente,
    f.nome_funcionario AS funcionario,
    m.nome_modelo AS modelo,
    ma.nome_marca AS marca,
    v.data_venda,
    v.valor_venda
FROM venda v
INNER JOIN cliente c
    ON v.cliente_id_cliente = c.id_cliente
INNER JOIN funcionario f
    ON v.funcionario_id_funcionario = f.id_funcionario
INNER JOIN modelo m
    ON v.modelo_id_modelo = m.id_modelo
INNER JOIN marca ma
    ON m.marca_id_marca = ma.id_marca
ORDER BY v.id_venda";

$res = $conn->query($sql);
$qtd = $res->num_rows;

if ($qtd > 0) {
    print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
    print "<table class='table table-bordered table-striped table-hover'>";
    print "<tr>";
    print "<th>ID</th>";
    print "<th>Cliente</th>";
    print "<th>Vendedor</th>";
    print "<th>Modelo</th>";
    print "<th>Marca</th>";
    print "<th>Data da venda</th>";
    print "<th>Valor da venda</th>";
    print "<th style='text-align: center;' >Ações</th>";
    print "</tr>";

    while ($row = $res->fetch_assoc()) {
        print "<tr>";
        print "<td>" . $row['id_venda'] . "</td>";
        print "<td>" . $row['cliente'] . "</td>";
        print "<td>" . $row['funcionario'] . "</td>";
        print "<td>" . $row['modelo'] . "</td>";
        print "<td>" . $row['marca'] . "</td>";
        print "<td>" . $row['data_venda'] . "</td>";
        print "<td>" . $row['valor_venda'] . "</td>";
        print "<td style='width: 180px; text-align:center;'> <button class = 'btn btn-success' onclick=\"location.href='?page=editar-venda&id_venda=" . $row['id_venda'] . "'\">Editar</button>
            <button class= 'btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-venda&acao=excluir_venda&id_venda=" . $row['id_venda'] . "';}else{false;}\">Excluir</button>
            </td>";
        print "</tr>";
    }

    print "</table>";
} else {
    print "<p>Não encontrou resultado</p>";
}
?>