<?php

// Ativa exibição de erros para facilitar o desenvolvimento e debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configurações de acesso ao banco de dados MySQL
$bdServidor = "127.0.0.1"; // endereço do servidor
$bdUsuario = 'root';        // usuário padrão do MySQL
$bdSenha = '';              // senha padrão (em ambiente de desenvolvimento)
$bdBanco = 'agendadecontatos'; // nome do banco utilizado

// Realiza a conexão com o banco de dados
$conexao = mysqli_connect($bdServidor, $bdUsuario, $bdSenha, $bdBanco);

if(mysqli_connect_errno()) { // Verifica se ocorreu erro na conexão
    echo "Erro ao conectar ao banco de dados: ";
    echo mysqli_connect_error();
    die(); // Interrompe a execução em caso de falha
}

// Retorna todos os contatos cadastrados
function buscar_contatos($conexao) {
    $sql = "SELECT * FROM contatos";
    $result = mysqli_query($conexao, $sql);
    return $result;
}

// Insere um novo contato no banco, validando campos obrigatórios
function gravar_contato($conexao, $contato) {
    $nome = isset($contato['nome']) ? trim($contato['nome']) : '';
    $email = isset($contato['email']) ? trim($contato['email']) : '';
    $telefone = isset($contato['telefone']) ? trim($contato['telefone']) : '';
    $categoria = isset($contato['categoria']) ? trim($contato['categoria']) : '';
    $nascimento = isset($contato['nascimento']) ? trim($contato['nascimento']) : null;

    if ($nome === '' || $email === '' || $telefone === '' || $categoria === '') {
        throw new InvalidArgumentException('Campos obrigatórios ausentes: nome, email, telefone, categoria.');
    }

    $stmt = mysqli_prepare($conexao, "INSERT INTO contatos (nome, email, telefone, categoria, nascimento) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        throw new RuntimeException('Falha ao preparar statement: ' . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, 'sssss', $nome, $email, $telefone, $categoria, $nascimento);

    if (!mysqli_stmt_execute($stmt)) {
        $erro = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new RuntimeException('Falha ao executar INSERT: ' . $erro);
    }

    mysqli_stmt_close($stmt);
}

// Remove um contato do banco pelo id informado
function apagar_contato($conexao, $id){
    $sql = "DELETE FROM contatos WHERE id = $id";
    $result = mysqli_query($conexao, $sql);
    return $result;
}

// Atualiza os dados de um contato existente, validando os campos
function alterar_contato($conexao, $contato) {
    $id = isset($contato['id']) ? (int)$contato['id'] : 0;
    $nome = isset($contato['nome']) ? trim($contato['nome']) : '';
    $email = isset($contato['email']) ? trim($contato['email']) : '';
    $telefone = isset($contato['telefone']) ? trim($contato['telefone']) : '';
    $categoria = isset($contato['categoria']) ? trim($contato['categoria']) : '';
    $nascimento = isset($contato['nascimento']) ? trim($contato['nascimento']) : null;

    if ($id <= 0 || $nome === '' || $email === '' || $telefone === '' || $categoria === '') {
        throw new InvalidArgumentException('Campos obrigatórios ausentes ou inválidos: id, nome, email, telefone, categoria.');
    }

    $stmt = mysqli_prepare($conexao, "UPDATE contatos SET nome = ?, email = ?, telefone = ?, categoria = ?, nascimento = ? WHERE id = ?");
    if ($stmt === false) {
        throw new RuntimeException('Falha ao preparar statement: ' . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, 'sssssi', $nome, $email, $telefone, $categoria, $nascimento, $id);

    if (!mysqli_stmt_execute($stmt)) {
        $erro = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new RuntimeException('Falha ao executar UPDATE: ' . $erro);
    }

    mysqli_stmt_close($stmt);
}

// Traduz o id da categoria para o nome correspondente
function traduzir_categoria($categoria_id) {
    $categorias = [
        1 => 'Amigos',
        2 => 'Família',
        3 => 'Trabalho',
        4 => 'Fornecedores'
    ];
    return $categorias[$categoria_id] ?? 'Desconhecida';
}

// Formata a data para o padrão brasileiro (dia/mês)
function formatar_data($data) {
    $timestamp = strtotime($data);;
    return date('d/m', $timestamp);;
}

// Busca contatos por categoria
function buscar_contatos_por_categoria($conexao, $categoria) {
    $stmt = mysqli_prepare($conexao, "SELECT * FROM contatos WHERE categoria = ?");
    mysqli_stmt_bind_param($stmt, 's', $categoria);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

// Filtro de categoria
$categoria_filtro = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';

// Busca contatos com base no filtro
if ($categoria_filtro != '') {
    $result = buscar_contatos_por_categoria($conexao, $categoria_filtro);
} else {
    $result = buscar_contatos($conexao);
}
