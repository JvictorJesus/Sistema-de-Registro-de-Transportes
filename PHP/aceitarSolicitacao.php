<?php
    include_once('conexao.php');

    session_start();
    if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != 'Motorista') {
        header('Location: index.php');
        exit;
    }

    //Alterando o Status da Solicitação
    $id = $_GET['id'] ?? null;

    try {
        $sql = "UPDATE solicitacao SET idMotorista = :idMotorista, Status = 3 WHERE idSolicitacao = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id, ':idMotorista' => $_SESSION['idMotorista']]);

        echo "Pedido aceito com sucesso!";
    } catch(PDOException $e) {
        echo "Falha ao aceitar pedido.";
    }

    //header('Location: ../areaMotorista.php');
?>