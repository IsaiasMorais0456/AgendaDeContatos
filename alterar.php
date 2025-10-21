<DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Contato</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Alterar Contato</h1>
    </header>
    <main>


<form action="alterar.php?id=<?php echo isset($_GET['id']) ? (int)$_GET['id'] : ''; ?>" method="post">
    <fieldset>
        <legend>Alterar Contato ID = <?php echo isset($_GET['id']) ? (int)$_GET['id'] : ''; ?></legend>
        <input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? (int)$_GET['id'] : ''; ?>">
        <div class="grupo">
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" required>
        </div>
        <div class="grupo">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="grupo">
            <label for="telefone">Telefone</label>
            <input type="text" name="telefone" id="telefone" required>
        </div>

        <div class="grupo">
            <label for="aniversario">Data de Nascimento</label>
            <input type="date" name="aniversario" id="aniversario" required>
        </div>
        <div class="grupo">  <!-- opções de categoria: amigos = 1, familia = 2, trabalho = 3, fornecedores = 4-->
            <label for="categoria">Categoria</label>
            <select name="categoria" id="categoria" required>
                <option value="1">Amigos</option>
                <option value="2">Família</option>
                <option value="3">Trabalho</option>
                <option value="4">Fornecedores</option>
            </select>
        </div>
        <div class="grupo">
            <button type="submit">Alterar</button>
        </div>
        <div class="grupo">
            <button type="button" onclick="window.location.href='listagem.php'">Listagem</button>
        </div>
    </fieldset>
</form>
<?php
// Importa as funções de acesso ao banco de dados
include "banco.php";

// Recupera o id do contato via GET ou POST
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Monta o array do contato com os dados do formulário
    $contato = [
        'id' => $id,
        'nome' => $_POST['nome'],
        'email' => $_POST['email'],
        'telefone' => $_POST['telefone']
        // Os campos 'aniversario' e 'categoria' poderiam ser adicionados aqui se a função alterar_contato aceitar
    ];
    try{
        // Tenta atualizar o contato no banco de dados
        alterar_contato($conexao, $contato);
        echo "<p>Contato alterado com sucesso</p>";
    } catch (Exception $e) {
        // Exibe mensagem de erro caso ocorra alguma exceção
        echo "<p>Erro ao alterar contato: {$e->getMessage()}</p>";
    }
}
?>
