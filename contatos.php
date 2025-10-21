<?php

session_start(); // Inicia a sessão para manipular variáveis globais do usuário
require_once 'banco.php'; // Importa as funções de acesso ao banco de dados

/* Certifique-se de que o <form> tem enctype correto:
<form method="post" action="contatos.php" enctype="multipart/form-data">
    <!-- ...outros campos... -->
    <input type="file" name="foto" accept="image/*">
    <button type="submit" name="salvar">Cadastrar</button>
</form>
*/

// Verifica se o formulário foi enviado com o campo 'nome' preenchido
if (array_key_exists('nome', $_POST) && $_POST['nome'] != ''){
    try {
        $contato = [
            'nome' => $_POST['nome'],
            'telefone' => $_POST['telefone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'categoria' => $_POST['categoria'] ?? '',
            'nascimento' => $_POST['nascimento'] ?? ''
        ];

        gravar_contato($conexao, $contato); // Insere o contato no banco de dados
        $_SESSION['sucesso'] = 'Contato cadastrado com sucesso!'; // Mensagem de sucesso
    } catch (Throwable $e) {
        $_SESSION['erro'] = $e->getMessage(); // Mensagem de erro em caso de exceção
    }

    header('Location: template.php');
    exit;
}

// Inclui o template da página (interface do usuário)
include "template.php";

