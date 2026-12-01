<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Administrador</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é administrador
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] !== 'Administrador') {
            header('Location: index.php');
            exit;
        }

        //Pegando as solicitações do banco de dados
        require_once 'PHP/conexao.php';

        $sql = "SELECT * FROM Solicitacao";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
        <img src="https://img.icons8.com/?size=100&id=9110&format=png&color=FFFFFF" alt="Opções">
    </header>

    <nav class="Pagina">
        <div class="DadosUsuario">
            <?php
                echo "IdAdmin: " . htmlspecialchars($_SESSION['idAdministrador']) . "<br>";
                echo "Nome: " . htmlspecialchars($_SESSION['NomeCompleto']) . "<br>";
                echo "Nivel: " . htmlspecialchars($_SESSION['Nivel']) . "<br>";
            ?>
        </div>

        <div class="Opcoes">
            <a href="registroMotorista.php"><button class="Botao">Registrar Motorista</button></a>
            <a href="registroEmpresa.php"><button class="Botao">Registrar Empresa</button></a>
            <a href="PHP/logout.php"><button class="Botao">Sair da conta</button></a>
        </div>

        <div class="Solicitacoes">
            <?php
                if($solicitacoes) {
                    for($i = 0; $i < count($solicitacoes); $i++){
                        $solicitacao = $solicitacoes[$i];

                        echo "<a href='visualizarSolicitacaoAdministrador.php?id=" . $solicitacao['idSolicitacao'] . "'>";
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
    </nav>
</body>
</html>