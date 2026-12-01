<?php 
    $senha = "";
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    echo "Senha: " . $senha . "<br>";
    echo "Hash: " . $senhaHash . "<br>";
?>