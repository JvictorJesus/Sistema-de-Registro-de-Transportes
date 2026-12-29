<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Motorista</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        session_start();

        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != 'Administrador') {
            header('Location: index.php');
            exit;
        }

        require_once('PHP/conexao.php');

        $id = $_GET['id'] ?? null;

        // Pegando as informações do motorista
        $sql = "SELECT * FROM Motorista WHERE idMotorista = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $motorista = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$motorista) {
            header('Location: administrarUsuarios.php');
            exit;
        }

        // Pegando as informações do veículo
        $idVeiculo = $motorista['idVeiculo'];
        $sql = "SELECT * FROM Veiculo WHERE idVeiculo = :idVeiculo";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':idVeiculo', $idVeiculo);
        $stmt->execute();
        $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$veiculo) {
            header('Location: administrarUsuarios.php');
            exit;
        }
    ?>

    <header class="Cabecalho">
        <a href="administrarUsuarios.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
        <a href="perfil.php"><img src="Imagens/sair.png" alt="Sair"></a>
    </header>

    <nav class="Pagina">
        <form class="Registro" id="formMotorista" method="POST" action="PHP/atualizarMotorista.php">
            <h3>Editar Motorista</h3>

            <h4>Informações</h4>
            <div class="Informacoes">
                <label>ID do Motorista</label>
                <input type="number" name="idMotorista" value="<?= htmlspecialchars($motorista['idMotorista']) ?>" readonly>

                <p>Usuário ativo</p>
                <label class="Switch">
                    <input type="checkbox" name="ativo" value="1" <?= $motorista['Ativo'] == 1 ? 'checked' : '' ?>>
                    <span class="Slider"></span>
                </label>
            </div>

            <h4>Dados cadastrais</h4>
            <div class="Informacoes">
                <label>Nome completo</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($motorista['NomeCompleto']) ?>">

                <label>CNH</label>
                <input type="text" name="CNH" value="<?= htmlspecialchars($motorista['CNH']) ?>">

                <label>Telefone</label>
                <input type="tel" name="telefone" value="<?= htmlspecialchars($motorista['Telefone']) ?>">
            </div>

            <h4>Dados do veículo</h4>
            <div class="Informacoes">
                <label>ID do Veículo</label>
                <input type="number" name="idVeiculo" value="<?= htmlspecialchars($veiculo['idVeiculo']) ?>" readonly>

                <label>Placa</label>
                <input type="text" name="placa" value="<?= htmlspecialchars($veiculo['Placa']) ?>">

                <label>Modelo</label>
                <input type="text" name="modelo" value="<?= htmlspecialchars($veiculo['Modelo']) ?>">
            </div>
			
            <span id="mensagem" name="mensagem"></span>
            <div class="Row">
                <button type="submit" name="salvar">Salvar alterações</button>
                <a href="administrarUsuarios.php"><button type="button" id="cancelar">Cancelar</button></a>
            </div>
        </form>
        
        <script src="JS/atualizarMotorista.js"></script>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>