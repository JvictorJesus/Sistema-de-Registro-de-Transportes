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
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != "Empresa") {
            header('Location: index.php');
            exit;
        }

        //Pegando as informações da solicitação pelo id
        require_once('PHP/conexao.php');

        $id = $_GET['id'] ?? null;
        $sql = "SELECT * FROM solicitacao WHERE idSolicitacao = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $solicitacao = $stmt->fetch(PDO::FETCH_ASSOC);

        // Endereço de Coleta
        $sql = "SELECT * FROM endereco WHERE idEndereco = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $solicitacao['EnderecoColeta']);
        $stmt->execute();
        $enderecoColeta = $stmt->fetch(PDO::FETCH_ASSOC);

        // Endereço de Entrega (corrigido)
        $sql = "SELECT * FROM endereco WHERE idEndereco = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $solicitacao['EnderecoEntrega']);
        $stmt->execute();
        $enderecoEntrega = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
    </header>

    <nav class="Pagina">
        <?php
            echo '<p>Coleta</p>';
            echo $solicitacao['DataColeta'] . "<br>";
            echo $solicitacao['Material'] . "<br>";
            echo $solicitacao['Peso'] . "<br>";

            echo '<p>Endereço de Coleta</p>';
            echo $enderecoColeta['CEP'] . "<br>";
            echo $enderecoColeta['Logradouro'] . "<br>";
            echo $enderecoColeta['Bairro'] . "<br>";
            echo $enderecoColeta['Cidade'] . "<br>";
            echo $enderecoColeta['Estado'] . "<br>";
            echo $enderecoColeta['Numero'] . "<br>";
            echo $enderecoColeta['Complemento'] . "<br>";

            echo '<p>Endereço de Entrega</p>';
            echo $enderecoEntrega['CEP'] . "<br>";
            echo $enderecoEntrega['Logradouro'] . "<br>";
            echo $enderecoEntrega['Bairro'] . "<br>";
            echo $enderecoEntrega['Cidade'] . "<br>";
            echo $enderecoEntrega['Estado'] . "<br>";
            echo $enderecoEntrega['Numero'] . "<br>";
            echo $enderecoEntrega['Complemento'] . "<br>";

            echo '<p>Informações Adicionais</p>';
            echo 'Contato:' . $solicitacao['Telefone'] . '<br>';
            echo 'Valor Inicial:' . $solicitacao['ValorInicial'] . '<br>';
            if($solicitacao["Status"] == 0){
                echo "Status: Cancelado";
            } else if($solicitacao["Status"] == 1){
                echo "Status: Em análise <br>";
            } else if($solicitacao["Status"] == 2){
                echo "Status: Pendente <br>";
            } else {
                echo "Status: Aceita";
            }
        ?>
    </nav>

    <?php
        //Se for empresa
        if($_SESSION['Nivel'] == 'Empresa'){
            if($solicitacao['Status'] != 0) {//Ainda não foi cancelado
                //Se tiver um motorista aceito
                if($solicitacao['idMotorista'] != null){
                    echo 'idMotorista: ' . $solicitacao['idMotorista'] . '<br>';
                }

                echo "<a href='PHP/cancelarSolicitacao.php?id=" . $id . "'><button> Cancelar Transporte </button></a>";
            }
        }
    ?>
    
    <a href="areaEmpresa.php"><button>Voltar</button></a>
</body>
</html>