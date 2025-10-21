<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contatos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php
        // Exibe mensagens de sucesso ou erro, se existirem na sessão
        if (isset($_SESSION['sucesso'])) {
            echo "<p class='sucesso'>{$_SESSION['sucesso']}</p>";
            unset($_SESSION['sucesso']); // Remove a mensagem após exibir
        }
        if (isset($_SESSION['erro'])) {
            echo "<p class='erro'>{$_SESSION['erro']}</p>";
            unset($_SESSION['erro']); // Remove a mensagem após exibir
        }
        ?></p>

<form action="contatos.php" method="post">
    <fieldset>
        <legend>Cadastro de Contatos</legend>
        <div class="grupo">
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" placeholder="Nélson Soares" required>
        </div>
        <div class="grupo">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="nelsonsoares@exemplo.com" required>
        </div>
        <div class="grupo">
            <label for="telefone">Telefone</label>
            <input type="text" name="telefone" id="telefone" placeholder="51980311167" required>
        </div>
        <div class="grupo">
            <label for="nascimento">Data de Nascimento</label>
            <input type="date" name="nascimento" id="nascimento">
        </div>
        <div class="grupo">
            <label for="categoria">Categoria</label>
            <select name="categoria" id="categoria" required>
                <option value="">Selecione</option>
                <option value="1">Amigos</option>
                <option value="2">Família</option>
                <option value="3">Trabalho</option>
                <option value="4">Fornecedores</option>
            </select>
        </div>

        <div class="grupo">
            <button type="submit">Cadastrar</button>
        </div>
        <div class="grupo">
            <button type="button" onclick="window.location.href='listagem.php'">Listagem</button>
        </div>

    </fieldset>
</form>

    </main>
</body>
</html>

