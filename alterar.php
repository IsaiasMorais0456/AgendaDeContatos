<?php
session_start();
require_once 'banco.php';

// obtém id e valida
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo 'ID de contato inválido.';
    exit;
}

// busca contato
$res = mysqli_prepare($conexao, "SELECT * FROM contatos WHERE id = ?"); 
mysqli_stmt_bind_param($res, 'i', $id);
mysqli_stmt_execute($res);
$result = mysqli_stmt_get_result($res);
$contato = mysqli_fetch_assoc($result);
if (!$contato) {
    echo 'Contato não encontrado.';
    exit;
}

$erro = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // coleta e sanitiza dados do formulário
    $dados = [
        'id' => $id,
        'nome' => trim($_POST['nome'] ?? ''),
        'telefone' => trim($_POST['telefone'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'categoria' => trim($_POST['categoria'] ?? ''),
        'nascimento' => trim($_POST['nascimento'] ?? '')
    ];

    try {
        alterar_contato($conexao, $dados);
        $_SESSION['sucesso'] = 'Contato atualizado com sucesso.';
        header('Location: listagem.php');
        exit;
    } catch (Throwable $e) {
        $erro = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar Contato</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        :root{ --max-w:720px; --accent:#1e88e5; --muted:#666; }
        body{ font-family: Arial, Helvetica, sans-serif; background:#f5f7fa; margin:0; padding:36px; color:#222; }
        .card{ max-width:var(--max-w); margin:0 auto; background:#fff; border-radius:8px; padding:28px; box-shadow:0 8px 30px rgba(20,30,50,0.06); }
        h1{ text-align:center; margin:0 0 18px; font-size:20px; color:#222; }
        form{ display:block; width:100%; }
        fieldset{ border:0; padding:0; margin:0; }
        .grupo{ display:flex; flex-direction:column; gap:8px; margin-bottom:14px; }
        label{ font-size:13px; color:var(--muted); }
        input[type="text"], input[type="email"], input[type="date"], select{
            width:100%; padding:10px 12px; border:1px solid #e0e0e0; border-radius:6px; font-size:14px; background:#fff;
        }
        .actions{ display:flex; gap:12px; justify-content:center; margin-top:12px; }
        button.primary{ background:linear-gradient(180deg,var(--accent),#1976d2); color:#fff; border:0; padding:10px 18px; border-radius:6px; cursor:pointer; }
        button.ghost{ background:#f1f1f1; color:#333; border:0; padding:10px 18px; border-radius:6px; cursor:pointer; }
        .msg{ text-align:center; margin-bottom:12px; padding:8px 10px; border-radius:6px; }
        .msg.erro{ background:#fdecea; color:#8a1f1f; }
        .msg.sucesso{ background:#e8f6ef; color:#116644; }
        @media (max-width:520px){
            .card{ padding:18px; }
            .actions{ flex-direction:column; }
        }
    </style>
</head>
<body>
    <div class="card" role="main" aria-labelledby="title">
        <h1 id="title">Editar Contato</h1>

        <?php if (!empty($erro)): ?>
            <div class="msg erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['sucesso'])): ?>
            <div class="msg sucesso"><?php echo htmlspecialchars($_SESSION['sucesso']); unset($_SESSION['sucesso']); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <fieldset>
                <div class="grupo">
                    <label for="nome">Nome</label>
                    <input id="nome" name="nome" type="text" required value="<?php echo htmlspecialchars($contato['nome']); ?>">
                </div>

                <div class="grupo">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($contato['email']); ?>">
                </div>

                <div class="grupo">
                    <label for="telefone">Telefone</label>
                    <input id="telefone" name="telefone" type="text" value="<?php echo htmlspecialchars($contato['telefone']); ?>">
                </div>

                <div class="grupo">
                    <label for="nascimento">Data de Nascimento</label>
                    <input id="nascimento" name="nascimento" type="date" value="<?php echo htmlspecialchars($contato['nascimento']); ?>">
                </div>

                <div class="grupo">
                    <label for="categoria">Categoria</label>
                    <select id="categoria" name="categoria" required>
                        <option value="">Selecione</option>
                        <option value="1" <?php if($contato['categoria']=='1') echo 'selected'; ?>>Amigos</option>
                        <option value="2" <?php if($contato['categoria']=='2') echo 'selected'; ?>>Família</option>
                        <option value="3" <?php if($contato['categoria']=='3') echo 'selected'; ?>>Trabalho</option>
                        <option value="4" <?php if($contato['categoria']=='4') echo 'selected'; ?>>Fornecedores</option>
                    </select>
                </div>

                <div class="actions">
                    <button type="submit" class="primary">Salvar</button>
                    <button type="button" class="ghost" onclick="window.location.href='listagem.php'">Voltar</button>
                </div>
            </fieldset>
        </form>
    </div>
</body>
</html>
