<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Motorista</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é administrador
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != 'Administrador') {
            header('Location: index.php');
            exit;
        }

        //Pegando as informações do motorista pelo id
        require_once('PHP/conexao.php');

        $id = $_GET['id'] ?? null;
        $sql = "SELECT * FROM Motorista WHERE idMotorista = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $motorista = $stmt->fetch(PDO::FETCH_ASSOC);

		$idVeiculo = $motorista['idVeiculo'];
		$sql = "SELECT * FROM Veiculo WHERE idVeiculo = :idVeiculo";
		$stmt = $pdo->prepare($sql);
        $stmt->bindValue(':idVeiculo', $idVeiculo);
        $stmt->execute();
        $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
    </header>

    <nav class="Pagina">
        <form class="Registro">
            <h2>Motorista</h2>
            
            <?php
            	echo '<input type="text" name="nome" value="' . $motorista['NomeCompleto'] . '" readonly>';
                echo '<input type="text" name="CNH" value="' . $motorista['CNH'] . '" readonly>';
                echo '<input type="tel" name="telefone" value="' . $motorista['Telefone'] . '" readonly>';
            
            	echo '<h3>Veículo</h3>';
                echo '<input type="text" name="placa" value="' . $veiculo['Placa'] . '" readonly>';
                echo '<input type="text" name="modelo" value="' . $veiculo['Modelo'] . '" readonly>';
            ?>
        </form>
    </nav>
</body>
</html>