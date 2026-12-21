<?php
include 'abreconexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Prepare the SQL query
    $stmt = $conn->prepare("SELECT c.content, c.timestamp, u.nome AS cidadao_nome, f.nome AS funcionario_nome 
                            FROM Chat c 
                            JOIN Utilizador u ON c.cidadao = u.nif 
                            JOIN Funcionario f ON c.funcionario = f.nif 
                            ORDER BY c.timestamp");
    
    // Execute the query
    $stmt->execute();
    
    // Get the result set
    $result = $stmt->get_result();

    // Fetch the results into an array
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    
    // Close the statement
    $stmt->close();

    // Output the results as JSON
    echo json_encode($messages);
}

// Close the database connection
$conn->close();
?>
