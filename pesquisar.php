<?php
include('config.php');
switch (@$_REQUEST['page']) {
    // funcionário
    case 'cadastrar-funcionario':
        include('cadastrar-funcionario.php');
        break;
    case 'listar-funcionario':
        include('listar-funcionario.php');
        break;
    case 'editar-funcionario':
        include('editar-funcionario.php');
        break;
    case 'salvar-funcionario':
        include('salvar-funcionario.php');
        break;

    // cliente
    case 'cadastrar-cliente':
        include('cadastrar-cliente.php');
        break;
    case 'listar-cliente':
        include('listar-cliente.php');
        break;
    case 'editar-cliente':
        include('editar-cliente.php');
        break;
    case 'salvar-cliente':
        include('salvar-cliente.php');
        break;

    // marca
    case 'cadastrar-marca':
        include('cadastrar-marca.php');
        break;
    case 'listar-marca':
        include('listar-marca.php');
        break;
    case 'editar-marca':
        include('editar-marca.php');
        break;
    case 'salvar-marca':
        include('salvar-marca.php');
        break;

    // modelo
    case 'cadastrar-modelo':
        include('cadastrar-modelo.php');
        break;
    case 'listar-modelo':
        include('listar-modelo.php');
        break;
    case 'editar-modelo':
        include('editar-modelo.php');
        break;
    case 'salvar-modelo':
        include('salvar-modelo.php');
        break;

    // venda
    case 'cadastrar-venda':
        include('cadastrar-venda.php');
        break;
    case 'listar-venda':
        include('listar-venda.php');
        break;
    case 'editar-venda':
        include('editar-venda.php');
        break;
    case 'salvar-venda':
        include('salvar-venda.php');
        break;

    // pesquisa
    case 'pesquisar':
        include('pesquisar.php');
        break;

    default:
        print "<h1>Seja Bem Vindo ao sistema da Concessionária</h1>";
}
?>