
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Solicitacao</title>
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

        //Pegando as informações da solicitação pelo id
        require_once('PHP/conexao.php');

        $id = $_GET['id'] ?? null;
        $sql = "SELECT * FROM Solicitacao WHERE idSolicitacao = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $solicitacao = $stmt->fetch(PDO::FETCH_ASSOC);

        // Endereço de Coleta
        $sql = "SELECT * FROM Endereco WHERE idEndereco = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $solicitacao['EnderecoColeta']);
        $stmt->execute();
        $enderecoColeta = $stmt->fetch(PDO::FETCH_ASSOC);

        // Endereço de Entrega
        $sql = "SELECT * FROM Endereco WHERE idEndereco = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $solicitacao['EnderecoEntrega']);
        $stmt->execute();
        $enderecoEntrega = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <a href="index.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
        <a href="perfil.php"><img src="Imagens/sair.png" alt="Sair"></a>
    </header>

    <nav class="Pagina">
        <form class="Registro">
            <h3>Solicitação</h3>
            
            <?php
                echo '<p>Coleta</p>';

                echo "<input type='date' value='" . $solicitacao['DataColeta'] . "' readonly>";

                echo "<div class='Row'>";
                    echo "<input type='text' value='" . htmlspecialchars($solicitacao['Material']) . "' readonly>";
                    echo "<input type='text' value='" . htmlspecialchars($solicitacao['Peso']) . "' readonly>";
                echo "</div>";

                echo '<p>Endereço de Coleta</p>';
                echo "<input type='text' value='" .
                    htmlspecialchars(
                        $enderecoColeta['Logradouro'] . ', ' .
                        $enderecoColeta['Numero'] . ' - ' .
                        $enderecoColeta['Bairro'] . ', ' .
                        $enderecoColeta['Cidade'] . '/' .
                        $enderecoColeta['Estado'] . ' - CEP: ' .
                        $enderecoColeta['CEP'] .
                        (!empty($enderecoColeta['Complemento']) ?
                            ' - ' . $enderecoColeta['Complemento'] : '')
                    ) .
                    "' readonly>";

                echo '<p>Endereço de Entrega</p>';
                echo "<input type='text' value='" .
                    htmlspecialchars(
                        $enderecoEntrega['Logradouro'] . ', ' .
                        $enderecoEntrega['Numero'] . ' - ' .
                        $enderecoEntrega['Bairro'] . ', ' .
                        $enderecoEntrega['Cidade'] . '/' .
                        $enderecoEntrega['Estado'] . ' - CEP: ' .
                        $enderecoEntrega['CEP'] .
                        (!empty($enderecoEntrega['Complemento']) ?
                            ' - ' . $enderecoEntrega['Complemento'] : '')
                    ) .
                    "' readonly>";

                echo '<p>Informações Adicionais</p>';

                echo "<div class='Row'>";
                    echo "<input type='text' value='" . htmlspecialchars($solicitacao['Telefone']) . "' readonly>";
                    echo "<input type='text' value='" . htmlspecialchars($solicitacao['ValorInicial']) . "' readonly>";
                echo "</div>";

                if($solicitacao["Status"] == 0){
                    echo "<input style='color:red' value='Status: Cancelado' readonly>";
                } else if($solicitacao["Status"] == 1){
                    echo "<input style='color:orange' value='Status: Em análise' readonly>";
                } else if($solicitacao["Status"] == 2){
                    echo "<input value='Status: Pendente' readonly>";
                } else if($solicitacao["Status"] == 3){
                    echo "<input style='color:red' value='Status: Aceito' readonly>";
                }
                else {
                    echo "<input style='color:green' value='Status: Concluido' readonly>";
                }
            ?>
        </form>

        <?php
        	//Se for ADM
            if($_SESSION['Nivel'] == 'Administrador'){
                //Se tiver um motorista aceito
                if($solicitacao['idMotorista'] != null){
                    $idMotorista = $solicitacao['idMotorista'];
                    $sql = "SELECT * FROM Motorista WHERE idMotorista = :idMotorista";
                    $stmt = $pdo->prepare($sql);
                    $stmt->bindValue(':idMotorista', $idMotorista);
                    $stmt->execute();
                    $motorista = $stmt->fetch(PDO::FETCH_ASSOC);

                    echo '<form class="Registro">';
                        echo '<p>Motorista</p>';
                        echo '<input type="text" value="' . $motorista['NomeCompleto'] . '" readonly>';
                        echo "<div class='Row'>";
                            echo '<input type="tel" value="' . $motorista['Telefone'] . '" readonly>';
                            echo '<input type="text" value="' . $motorista['CNH'] . '" readonly>';
                        echo "</div>";
                    echo '</form>';
                }
        		
        		//APROVAÇÃO DO VALOR
        		if($solicitacao['Status'] == 1){
                    // Formulário para aprovação do valor do motorista
                    echo '<form class="Registro" id="formRegistro" action="PHP/aprovarSolicitacao.php?id=' . $id . '" method="POST">';
                        echo '<input type="number" name="valor" placeholder="Valor para o motorista" required>';
                        echo '<button type="submit" class="Botao">Aprovar</button>';
                    echo '</form>';
                }
            }
        ?>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>