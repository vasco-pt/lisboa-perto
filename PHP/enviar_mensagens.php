<?php
include 'abreconexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verifica se os parâmetros necessários foram enviados
    if (isset($_POST['content']) && isset($_SESSION['email'])) {
        $content = $_POST['content'];
        $cidadao = $_SESSION['email'];
        //$funcionario = $_POST['funcionario'];
        $timestamp = date('Y-m-d H:i:s'); // Gera o timestamp atual
        
        // Prepara a consulta SQL para inserir uma nova mensagem
        $stmt = $conn->prepare("INSERT INTO Chat (content, cidadao, funcionario, timestamp) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siis", $content, $cidadao, 123 , $timestamp);

        // Executa a consulta e verifica se a inserção foi bem-sucedida
        if ($stmt->execute()) {
            $response = array("status" => "success", "message" => "Mensagem enviada com sucesso.");
        } else {
            $response = array("status" => "error", "message" => "Erro ao enviar mensagem: " . $stmt->error);
        }

        // Fecha o statement
        $stmt->close();
    } else {
        $response = array("status" => "error", "message" => "Parâmetros incompletos.");
    }

    // Retorna a resposta em formato JSON
    echo json_encode($response);
}

// Fecha a conexão com o banco de dados
$conn->close();
?>
