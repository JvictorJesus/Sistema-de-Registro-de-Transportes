<?php
    include_once('conexao.php');

    session_start();
    if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != 'Empresa') {
        header('Location: index.php');
        exit;
    }

    //Alterando o Status da Solicitação
    $id = $_GET['id'] ?? null;

    try {
        $sql = "UPDATE solicitacao SET Status = 0 WHERE idSolicitacao = :id AND idEmpresa = :idEmpresa";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id, ':idEmpresa' => $_SESSION['idEmpresa']]);

        echo "Pedido cancelado com sucesso!";
    } catch(PDOException $e) {
        echo "Falha ao cancelar pedido.";
    }

    header('Location: ../areaEmpresa.php');
?>