<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Empresa</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é Empresa
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] !== 'Empresa') {
            header('Location: index.php');
            exit;
        }

        //Pegando as solicitações do banco de dados
        require_once 'PHP/conexao.php';

        $id = $_SESSION['idEmpresa'];
        $sql = "SELECT * FROM solicitacao WHERE idEmpresa = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
    </header>

    <div class="Pagina">
        <div class="DadosUsuario">
            <?php
                echo "IdEmpresa: " . htmlspecialchars($_SESSION['idEmpresa']) . "<br>";
                echo "RazaoSocial: " . htmlspecialchars($_SESSION['RazaoSocial']) . "<br>";
                echo "Nivel: " . htmlspecialchars($_SESSION['Nivel']) . "<br>";
            ?>
        </div>

        <div>
            <a href="PHP/logout.php"><button class="Botao">Sair da conta</button></a>
            <a href="registroSolicitacao.php"><button class="Botao">Solicitar Transporte</button></a>
        </div>

        <div class="Solicitacoes">
            <?php
                if($solicitacoes) {
                    for($i = 0; $i < count($solicitacoes); $i++){
                        $solicitacao = $solicitacoes[$i];

                        echo "<a href='visualizarSolicitacaoEmpresa.php?id=" . $solicitacao['idSolicitacao'] . "'>";
                            echo "<div class='CardSolicitacao'>";
                                echo "ID: " . $solicitacao['idSolicitacao'] . "<br>";
                                echo "Data: " . $solicitacao['DataColeta'] . "<br>";
                                
                                if($solicitacao["Status"] == 0){
                                    echo "Status: Cancelado";
                                } else if($solicitacao["Status"] == 1){
                                    echo "Status: Em análise <br>";
                                } else if($solicitacao["Status"] == 2){
                                    echo "Status: Pendente <br>";
                                } else {
                                    echo "Status: Aceito";
                                }
                            echo "</div>";
                        echo "</a>";
                    }
                }
            ?>
        </div>
    </div>
</body>
</html>