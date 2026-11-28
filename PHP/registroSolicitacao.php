
<?php
    require_once 'conexao.php';
    session_start();

    // Verifica se o usuário é Empresa
    if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] !== true || $_SESSION['Nivel'] != 'Empresa') {
        http_response_code(403);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso não autorizado.']);
        exit;
    }

    // Recebe os dados
    $data = $_POST['data'] ?? '';
    $material = $_POST['material'] ?? '';
    $peso = $_POST['peso'] ?? '';

    //Endereço de Coleta
    $cepColeta = $_POST['cepColeta'] ?? '';
    $logradouroColeta = $_POST['logradouroColeta'] ?? '';
    $BairroColeta = $_POST['bairroColeta'] ?? '';
    $cidadeColeta = $_POST['cidadeColeta'] ?? '';
    $estadoColeta = $_POST['estadoColeta'] ?? '';
    $numeroColeta = $_POST['numeroColeta'] ?? '';
    $complementoColeta = $_POST['complementoColeta'] ?? '';

    //Endereço de Entrega
    $cepEntrega = $_POST['cepEntrega'] ?? '';
    $logradouroEntrega = $_POST['logradouroEntrega'] ?? '';
    $BairroEntrega = $_POST['bairroEntrega'] ?? '';
    $cidadeEntrega = $_POST['cidadeEntrega'] ?? '';
    $estadoEntrega = $_POST['estadoEntrega'] ?? '';
    $numeroEntrega = $_POST['numeroEntrega'] ?? '';
    $complementoEntrega = $_POST['complementoEntrega'] ?? '';

    //Informações Adicionais
    $telefone = $_POST['telefone'] ?? '';
    $valor = $_POST['valor'] ?? '';

    // Verifica campos vazios
    if ($data === '' || $material === '' || $peso === ''
        || $cepColeta === '' || $logradouroColeta === '' || $BairroColeta === '' || $cidadeColeta === '' || $estadoColeta === '' || $numeroColeta === ''
        || $cepEntrega === '' || $logradouroEntrega === '' || $BairroEntrega === '' || $cidadeEntrega === '' || $estadoEntrega === '' || $numeroEntrega === ''
        || $telefone === '' || $valor === '') {
        
        echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
        exit;
    }

    try {
        //Inicia a inserção no banco de dados
        $pdo->beginTransaction();

        //Endereço da Coleta
        $sqlEnderecoColeta = "INSERT INTO endereco (CEP, Logradouro, Bairro, Cidade, Estado, Numero, Complemento) VALUES (:cepColeta, :logradouroColeta, :BairroColeta, :cidadeColeta, :estadoColeta, :numeroColeta, :complementoColeta)";
        $stmtEnderecoColeta = $pdo->prepare($sqlEnderecoColeta);
        $stmtEnderecoColeta->execute([':cepColeta' => $cepColeta,':logradouroColeta' => $logradouroColeta,':BairroColeta' => $BairroColeta,':cidadeColeta' => $cidadeColeta,':estadoColeta' => $estadoColeta,':numeroColeta' => $numeroColeta,':complementoColeta' => $complementoColeta]);
        $idEnderecoColeta = $pdo->lastInsertId();

        //Endereço da Entrega
        $sqlEnderecoEntrega = "INSERT INTO endereco (CEP, Logradouro, Bairro, Cidade, Estado, Numero, Complemento) VALUES (:cepEntrega, :logradouroEntrega, :BairroEntrega, :cidadeEntrega, :estadoEntrega, :numeroEntrega, :complementoEntrega)";
        $stmtEnderecoEntrega = $pdo->prepare($sqlEnderecoEntrega);
        $stmtEnderecoEntrega->execute([':cepEntrega' => $cepEntrega,':logradouroEntrega' => $logradouroEntrega,':BairroEntrega' => $BairroEntrega,':cidadeEntrega' => $cidadeEntrega,':estadoEntrega' => $estadoEntrega,':numeroEntrega' => $numeroEntrega,':complementoEntrega' => $complementoEntrega]);
        $idEnderecoEntrega = $pdo->lastInsertId();

        //Solicitação
        $sqlSolicitacao = "INSERT INTO solicitacao (DataColeta, Material, Peso, EnderecoColeta, EnderecoEntrega, Telefone, ValorInicial, idEmpresa, Status) VALUES (:data, :material, :peso, :cepColeta, :cepEntrega, :telefone, :valor, :idEmpresa, 1)";
        $stmtSolicitacao = $pdo ->prepare($sqlSolicitacao);
        $stmtSolicitacao->execute([':data' => $data, ':material' => $material, ':peso' => $peso, ':cepColeta' => $idEnderecoColeta, ':cepEntrega' => $idEnderecoEntrega, ':telefone' => $telefone, ':valor' => $valor, ':idEmpresa' => $_SESSION['idEmpresa']]);

        // Confirma as inserções
        $pdo->commit();

        echo json_encode(['sucesso' => true, 'mensagem' => 'Solicitação registrada com sucesso.']);
    }
    catch (PDOException $e) {
        // Desfaz as inserções caso alguma falhe
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(500);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao registrar solicitação.']);
        exit;
    }
?>
