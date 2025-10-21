<?php

session_start(); // Inicia a sessão para manipular variáveis globais do usuário
include "banco.php"; // Importa as funções de acesso ao banco de dados

// Verifica se o formulário foi enviado com o campo 'nome' preenchido
if (array_key_exists('nome', $_POST) && $_POST['nome'] != ''){
    $contato = [];
    $contato['nome'] = $_POST['nome'] ?? '';

    // Captura o email, se informado
    if (array_key_exists('email', $_POST)){
        $contato['email'] = $_POST['email'] ?? '';
    }

    // Captura o telefone, se informado, senão atribui vazio
    if (array_key_exists('telefone', $_POST)){
        $contato['telefone'] = $_POST['telefone'];
    } else {
        $contato['telefone'] = '';
    }

    // Captura a data de nascimento, se informada, senão atribui vazio
    if (array_key_exists('nascimento', $_POST)){
        $contato['nascimento'] = $_POST['nascimento'];
    } else {
        $contato['nascimento'] = '';
    }

    // Captura a categoria, se informada, senão atribui vazio
    if (array_key_exists('categoria', $_POST)){
        $contato['categoria'] = $_POST['categoria'];
    } else {
        $contato['categoria'] = '';
    }

    // Tenta gravar o contato no banco e adiciona na sessão
    try {
        gravar_contato($conexao, $contato); // Insere o contato no banco de dados
        $_SESSION['lista_contatos'][] = $contato; // Adiciona o contato à lista da sessão
        $_SESSION['sucesso'] = 'Contato cadastrado com sucesso!'; // Mensagem de sucesso
    } catch (Throwable $e) {
        $_SESSION['erro'] = $e->getMessage(); // Mensagem de erro em caso de exceção
    }
}

// Inclui o template da página (interface do usuário)
include "template.php";

