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
        $sql = "UPDATE solicitacao SET idMotorista = null, Status = 2 WHERE idSolicitacao = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        echo "Pedido cancelado com sucesso!";
    } catch(PDOException $e) {
        echo "Falha ao cancelar pedido.";
    }

    //header('Location: ../areaMotorista.php');
?>