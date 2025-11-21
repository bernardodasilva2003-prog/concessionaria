<?php
switch ($_REQUEST['acao']) {
    case 'cadastrar':
        $nome = $_POST['nome_marca'];

        $sql = "INSERT INTO marca (nome_marca)
            VALUES ('{$nome}')";

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Cadastrou com sucesso');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        }else{
            print "<script>alert('Não cadastrou');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        }
        break;

    case 'editar_marca':
        $nome = $_POST['nome_marca'];
        $id = $_POST['id_marca'];

        $sql = "UPDATE marca SET
            nome_marca = '{$nome}'
        WHERE id_marca = '{$id}'";

        $res = $conn->query($sql);

        if($res === true){
            print "<script>alert('Editou com sucesso');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        }else{
            print "<script>alert('Não editou');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        }
        break;

    case 'excluir':
        $id = $_REQUEST['id_marca'];

        $sql = "DELETE FROM marca WHERE id_marca = '{$id}'";

        $res = $conn->query($sql);

        if($res === true){
            print "<script>alert('Excluiu com sucesso');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        }else{
            print "<script>alert('Não excluiu');</script>";
            print "<script>location.href='?page=listar-marca';</script>";
        }
        break;
}
?>