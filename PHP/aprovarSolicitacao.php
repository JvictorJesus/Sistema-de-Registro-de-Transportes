<?php
    include_once('conexao.php');

    session_start();
    if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != 'Administrador') {
        header('Location: index.php');
        exit;
    }

    //Alterando o Status da Solicitação
    $valor = $_POST['valor'] ?? 0;
    $id = $_GET['id'] ?? null;

    if($valor <= 0){
        echo "Valor inválido.";
        exit;
    }

    try {
        $sql = "UPDATE solicitacao SET ValorFinal = :valor, Status = 2 WHERE idSolicitacao = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id, ':valor' => $valor]);

        echo "Pedido aprovado!";
    } catch(PDOException $e) {
        echo "Falha ao aprovar pedido.";
    }

    //header('Location: ../areaMotorista.php');
?>