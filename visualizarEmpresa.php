<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empresa</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        session_start();

        if (!isset($_SESSION['Logado']) ||
            $_SESSION['Logado'] != true ||
            $_SESSION['Nivel'] != 'Administrador') {
            header('Location: index.php');
            exit;
        }

        require_once('PHP/conexao.php');

        $id = $_GET['id'] ?? null;

        $sql = "SELECT * FROM Empresa WHERE idEmpresa = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $empresa = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$empresa) {
            header('Location: administrarUsuarios.php');
            exit;
        }
    ?>

    <header class="Cabecalho">
        <a href="administrarUsuarios.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
		<a href="perfil.php"><img src="Imagens/sair.png" alt="Sair"></a>
    </header>

    <nav class="Pagina">
        <form class="Registro" id="formEmpresa" method="POST" action="PHP/atualizarEmpresa.php">
            <h3>Editar Empresa</h3>

            <h4>Informações</h4>
            <div class="Informacoes">
                <label>ID da Empresa</label>
                <input type="number" name="idEmpresa" value="<?= htmlspecialchars($empresa['idEmpresa']) ?>" readonly>
                
                <p>Usuário ativo</p>
                <label class="Switch">
                    <input type="checkbox" name="ativo" value="1" <?= $empresa['Ativo'] == 1 ? 'checked' : '' ?>>
                    <span class="Slider"></span>
                </label>
            </div>

            <h4>Dados cadastrais</h4>
            <div class="Informacoes">
                <label>Razão Social</label>
                <input type="text" name="razaoSocial" value="<?= htmlspecialchars($empresa['RazaoSocial']) ?>">

                <label>CNPJ</label>
                <input type="text" name="CNPJ" value="<?= htmlspecialchars($empresa['CNPJ']) ?>">

                <label>Telefone</label>
                <input type="tel" name="telefone" value="<?= htmlspecialchars($empresa['Telefone']) ?>">

                <label>E-mail</label>
                <input type="email" name="email" value="<?= htmlspecialchars($empresa['Email']) ?>">
            </div>
            
            <span id="mensagem" name="mensagem"></span>
            <div class="Row">
                <button type="submit" name="salvar">Salvar alterações</button>
                <a href="administrarUsuarios.php"><button type="button" id="cancelar">Cancelar</button></a>
            </div>
        </form>
        
        <script src="JS/atualizarEmpresa.js"></script>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>