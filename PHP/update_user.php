<?php
session_start();
require 'abreconexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação dos dados recebidos
    $nome = filter_var($_POST['nome'], FILTER_SANITIZE_STRING);
    $apelido = filter_var($_POST['apelido'], FILTER_SANITIZE_STRING);
    $telemovel = filter_var($_POST['telemovel'], FILTER_SANITIZE_NUMBER_INT);

    // Atualiza as informações do usuário na base de dados
    $stmt = $conn->prepare("UPDATE Utilizador SET nome = ?, apelido = ?, telemovel = ? WHERE email = ?");
    $stmt->bind_param("ssis", $nome, $apelido, $telemovel, $_SESSION['email']);
    
    if ($stmt->execute()) {
        echo "Informações atualizadas com sucesso.";
    } else {
        echo "Erro ao atualizar informações.";
    }
}
?>
