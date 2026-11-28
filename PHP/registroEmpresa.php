
<?php
    require_once 'conexao.php';
    session_start();

    // Verifica se o usuário é administrador
    if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] !== true || $_SESSION['Nivel'] != 'Administrador') {
        http_response_code(403);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso não autorizado.']);
        exit;
    }

    // Recebe os dados
    $razaoSocial = $_POST['razaoSocial'] ?? '';
    $CNPJ = $_POST['CNPJ'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';

    $senha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmarSenha'] ?? '';

    // Verifica campos vazios
    if ($razaoSocial == '' || $CNPJ == '' || $telefone == '' || $email == '' || $senha == '' || $confirmarSenha == '') {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
        exit;
    }

    // Gera o hash da senha
    $hashSenha = password_hash($senha, PASSWORD_DEFAULT);

    //Inicia a inserção no banco de dados
    $sql = "INSERT INTO empresa (RazaoSocial, CNPJ, Email, Telefone, Senha, Ativo) VALUES (:razaoSocial, :CNPJ, :email, :telefone, :senha, 1)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':razaoSocial' => $razaoSocial,':CNPJ' => $CNPJ,':email' => $email,':telefone' => $telefone,':senha' => $hashSenha]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Empresa registrada com sucesso!']);
        } else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao registrar empresa.']);
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            echo json_encode(['sucesso' => false, 'mensagem' => 'CNPJ ou E-mail já cadastrados.']);
        }
        else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao cadastrar empresa.']);
        }
    }
?>
