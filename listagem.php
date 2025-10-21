<?php
session_start();
include_once 'banco.php';

// Tratamento seguro do apagar (executa antes de qualquer saída)
if (isset($_GET['apagar']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    if ($id > 0) {
        try {
            apagar_contato($conexao, $id);
            $_SESSION['sucesso'] = 'Contato apagado com sucesso.';
        } catch (Throwable $e) {
            $_SESSION['erro'] = 'Erro ao apagar contato: ' . $e->getMessage();
        }
    } else {
        $_SESSION['erro'] = 'ID inválido.';
    }
    header('Location: listagem.php');
    exit;
}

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

// helper para imagem (thumb)
function contato_thumb_html($contato) {
    $foto = trim($contato['foto'] ?? '');
    $uploadsDir = __DIR__ . '/uploads/';
    $placeholder = '<div class="thumb placeholder">?</div>';

    if ($foto === '') {
        // tenta encontrar por id (ex: uploads/123.jpg)
        if (!empty($contato['id'])) {
            foreach (glob($uploadsDir . (int)$contato['id'] . '.*') as $p) {
                if (is_file($p)) {
                    $web = 'uploads/' . rawurlencode(basename($p));
                    return '<img src="'.htmlspecialchars($web).'" alt="'.htmlspecialchars($contato['nome']).'" class="thumb">';
                }
            }
        }
        return $placeholder;
    }

    // se for data-uri
    if (preg_match('#^\s*data:\s*image/#i', $foto)) {
        return '<img src="'.htmlspecialchars($foto).'" alt="'.htmlspecialchars($contato['nome']).'" class="thumb">';
    }

    $filename = basename($foto);
    $candidates = [
        $uploadsDir . $filename,
        __DIR__ . '/' . ltrim($foto, '/'),
        $uploadsDir . ltrim($foto, '/')
    ];

    foreach ($candidates as $p) {
        if (is_file($p)) {
            $web = 'uploads/' . rawurlencode(basename($p));
            return '<img src="'.htmlspecialchars($web).'" alt="'.htmlspecialchars($contato['nome']).'" class="thumb">';
        }
    }

    // fallback: tenta usar como URL (pode falhar)
    return '<img src="'.htmlspecialchars($foto).'" alt="'.htmlspecialchars($contato['nome']).'" class="thumb" onerror="this.style.display=\'none\'">' . $placeholder;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Contatos</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos rápidos para centralizar e organizar a listagem */
        :root{ --max-w:1100px; --accent:#1e88e5; --muted:#757575; }
        body{ font-family: Arial, Helvetica, sans-serif; background:#f5f7fa; margin:0; padding:24px; color:#222; }
        .wrap{ max-width:var(--max-w); margin:0 auto; background:#fff; border-radius:6px; box-shadow:0 6px 20px rgba(20,30,50,0.06); padding:20px 28px; }
        header h1{ margin:0 0 18px; text-align:center; font-size:22px; color:#222; }
        .sucesso, .erro{ max-width:800px; margin:10px auto; padding:10px 12px; border-radius:4px; text-align:center; }
        .sucesso{ background:#e8f6ef; color:#116644; }
        .erro{ background:#fdecea; color:#8a1f1f; }

        form.filters{ display:flex; gap:12px; align-items:center; justify-content:center; margin-bottom:18px; flex-wrap:wrap; }
        form.filters label{ font-size:14px; color:var(--muted); }
        form.filters select{ padding:8px 10px; border-radius:4px; border:1px solid #e0e0e0; background:#fff; }
        form.filters button{ background:linear-gradient(180deg,var(--accent),#1976d2); color:#fff; border:none; padding:8px 14px; border-radius:6px; cursor:pointer; }

        table{ width:100%; border-collapse:collapse; margin-top:6px; }
        thead th{ text-align:left; padding:10px 12px; background:#f1f7ff; color:#111; font-weight:600; font-size:13px; border-bottom:1px solid #e6eefc; }
        tbody td{ padding:12px; border-bottom:1px solid #f2f4f6; vertical-align:middle; font-size:14px; color:#333; }
        tbody tr:hover{ background:#fbfdff; }

        th.thumb-col, td.thumb-col{ width:72px; text-align:center; }
        .thumb{ width:48px; height:48px; object-fit:cover; border-radius:6px; display:inline-block; vertical-align:middle; }
        .thumb.placeholder{ width:48px; height:48px; background:#2b3b53; color:#fff; display:inline-flex; align-items:center; justify-content:center; border-radius:6px; font-weight:700; }

        td.actions a{ margin-right:8px; color:var(--accent); text-decoration:none; font-size:13px; }
        td.actions a:last-child{ margin-right:0; }
        @media (max-width:720px){
            .wrap{ padding:12px; }
            thead{ display:none; }
            table, tbody, tr, td{ display:block; width:100%; }
            tr{ margin-bottom:12px; }
            td{ padding:10px; border-radius:6px; background:#fff; box-shadow:0 1px 0 rgba(0,0,0,0.02); }
            td[data-label]:before{ content:attr(data-label) ": "; font-weight:600; color:var(--muted); display:inline-block; width:120px; }
            td.thumb-col{ text-align:left; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header><h1>Listagem de Contatos</h1></header>

        <?php if (isset($_SESSION['sucesso'])): ?>
            <p class="sucesso"><?php echo htmlspecialchars($_SESSION['sucesso']); ?></p>
            <?php unset($_SESSION['sucesso']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['erro'])): ?>
            <p class="erro"><?php echo htmlspecialchars($_SESSION['erro']); ?></p>
            <?php unset($_SESSION['erro']); ?>
        <?php endif; ?>

        <!-- Formulário para filtrar contatos por categoria / data / ordenar -->
        <form method="get" action="" class="filters" aria-label="Filtros">
            <label>Filtrar por categoria:</label>
            <select name="categoria_filtro">
                <option value="">Todas</option>
                <option value="1" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='1') echo 'selected'; ?>>Amigos</option>
                <option value="2" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='2') echo 'selected'; ?>>Família</option>
                <option value="3" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='3') echo 'selected'; ?>>Trabalho</option>
                <option value="4" <?php if(isset($_GET['categoria_filtro']) && $_GET['categoria_filtro']=='4') echo 'selected'; ?>>Fornecedores</option>
            </select>

            <label>Ordenar:</label>
            <select name="ordenar">
                <option value="nome_asc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='nome_asc') echo 'selected'; ?>>Nome (A-Z)</option>
                <option value="nome_desc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='nome_desc') echo 'selected'; ?>>Nome (Z-A)</option>
                <option value="data_asc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='data_asc') echo 'selected'; ?>>Mais antigo</option>
                <option value="data_desc" <?php if(isset($_GET['ordenar']) && $_GET['ordenar']=='data_desc') echo 'selected'; ?>>Mais recente</option>
            </select>

            <button type="submit">Filtrar</button>
            <button type="button" onclick="window.location.href='contatos.php'">Voltar</button>
        </form>

        <table role="table" aria-label="Tabela de contatos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Aniversário</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($contato = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td data-label="ID"><?php echo htmlspecialchars($contato['id']); ?></td>
                        <td data-label="Nome"><?php echo htmlspecialchars($contato['nome']); ?></td>
                        <td data-label="Email"><?php echo htmlspecialchars($contato['email']); ?></td>
                        <td data-label="Telefone"><?php echo htmlspecialchars($contato['telefone']); ?></td>
                        <td data-label="Aniversário"><?php echo htmlspecialchars(function_exists('formatar_data') ? formatar_data($contato['nascimento']) : $contato['nascimento']); ?></td>
                        <td data-label="Categoria"><?php echo htmlspecialchars(function_exists('traduzir_categoria') ? traduzir_categoria($contato['categoria']) : $contato['categoria']); ?></td>
                        <td data-label="Ações" class="actions">
                            <a href="listagem.php?apagar=true&id=<?php echo (int)$contato['id']; ?>" onclick="return confirm('Apagar este contato?')">Apagar</a>
                            <a href="alterar.php?id=<?php echo (int)$contato['id']; ?>">Alterar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>