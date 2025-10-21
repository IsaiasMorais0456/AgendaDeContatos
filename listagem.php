<DOCTYPE html>
<html lang="pt-br"> 
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Contatos</title>
    <link rel="stylesheet" href="style.css">
</head>

<?php
include_once 'banco.php';

$where = [];
$params = [];
$types = '';

if (!empty($_GET['categoria_filtro'])) {
    $where[] = 'categoria = ?';
    $params[] = $_GET['categoria_filtro'];
    $types .= 's';
}
if (!empty($_GET['data_inicio'])) {
    $where[] = 'DATE(data_cadastro) >= ?';
    $params[] = $_GET['data_inicio'];
    $types .= 's';
}
if (!empty($_GET['data_fim'])) {
    $where[] = 'DATE(data_cadastro) <= ?';
    $params[] = $_GET['data_fim'];
    $types .= 's';
}

$order = 'ORDER BY nome ASC';
if (!empty($_GET['ordenar'])) {
    switch ($_GET['ordenar']) {
        case 'nome_asc':
            $order = 'ORDER BY nome ASC';
            break;
        case 'nome_desc':
            $order = 'ORDER BY nome DESC';
            break;
        case 'data_asc':
            $order = 'ORDER BY data_cadastro ASC';
            break;
        case 'data_desc':
            $order = 'ORDER BY data_cadastro DESC';
            break;
    }
}

$sql = 'SELECT * FROM contatos';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ' . $order;

$stmt = mysqli_prepare($conexao, $sql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Aniversário</th>
            <th>Categoria</th>
            <th>Ações</th>
            <th>Campo de Alteração</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($result as $contato): ?>
            <tr>
                <td><?php echo "{$contato['id']}"; ?></td>
                <td><?php echo "{$contato['nome']}"; ?></td>
                <td><?php echo "{$contato['email']}"; ?></td>
                <td><?php echo "{$contato['telefone']}"; ?></td>
                <!-- Formata a data de nascimento para o padrão brasileiro -->
                <td><?php echo formatar_data($contato['nascimento']); ?></td>
                <!-- Traduz o id da categoria para o nome correspondente -->
                <td><?php echo traduzir_categoria($contato['categoria']); ?></td>
                <td>
                    <!-- Botão para apagar o contato, envia id via GET -->
                    <button type="button" onclick="window.location.href='listagem.php?apagar=true&id=<?php echo $contato['id']; ?>'">Apagar</button>
                </td>
                <td>
                    <!-- Botão para alterar o contato, envia id via GET -->
                    <button type="button" onclick="window.location.href='alterar.php?id=<?php echo $contato['id']; ?>'">Alterar</button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <!-- Botão para voltar à tela de cadastro de contatos -->
    <button type="button" onclick="window.location.href='contatos.php'">Voltar</button>
</table>
<?php if (isset($_GET['apagar'])): ?>
    <?php apagar_contato($conexao, $_GET['id']); ?> 
    <!-- Mensagem de sucesso ao apagar contato -->
    <p>Contato apagado com sucesso</p>
    <?php header("Location: listagem.php"); ?>
<?php endif; ?>
<!-- Formulário para filtrar contatos por categoria -->
<form method="get" action="">
    <label>Filtrar por categoria:</label>
    <select name="categoria_filtro">
        <option value="">Todas</option>
        <option value="1" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='1') echo 'selected'; ?>>Amigos</option>
        <option value="2" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='2') echo 'selected'; ?>>Família</option>
        <option value="3" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='3') echo 'selected'; ?>>Trabalho</option>
        <option value="4" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='4') echo 'selected'; ?>>Fornecedores</option>
    </select>
    <select name="ordenar">
        <option value="nome_asc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='nome_asc') echo 'selected'; ?>>Nome (A-Z)</option>
        <option value="nome_desc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='nome_desc') echo 'selected'; ?>>Nome (Z-A)</option>
        <option value="data_asc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='data_asc') echo 'selected'; ?>>Mais antigo</option>
        <option value="data_desc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='data_desc') echo 'selected'; ?>>Mais recente</option>
    </select>
    <button type="submit">Filtrar</button>
</form>
</body>
</html>