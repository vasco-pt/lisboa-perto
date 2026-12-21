<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Estabelece uma ligação com a base de dados usando o programa abreconexao.php
    // A variável $conn é inicializada com a ligação estabelecida
    include "abreconexao.php";

    // Validação dos dados do lado do servidor
    $nome = filter_var($_POST["nome"], FILTER_SANITIZE_STRING);
    $apelido = filter_var($_POST["apelido"], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $pass = password_hash($_POST["pass"], PASSWORD_DEFAULT);
    $nif = filter_var($_POST["nif"], FILTER_SANITIZE_NUMBER_INT);
    $telemovel = filter_var($_POST["telemovel"], FILTER_SANITIZE_NUMBER_INT);
    $morada = filter_var($_POST["morada"], FILTER_SANITIZE_STRING);

    // Verifica se o email já existe na base de dados
    $stmt = $conn->prepare("SELECT email FROM Utilizador WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $registrationFeedback = "Erro: O email já está registado.";
    } else {
        // Prepara a inserção do novo utilizador na base de dados
        $stmt = $conn->prepare("INSERT INTO Utilizador(nif, email, nome, apelido, telemovel, pass, morada) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssiss", $nif, $email, $nome, $apelido, $telemovel, $pass, $morada);

        // Executa a declaração preparada
        if ($stmt->execute()) {
            $registrationFeedback = "Novo utilizador registado com sucesso.";
        } else {
            $registrationFeedback = "Erro: " . $stmt->error;
        }

        // Fecha a declaração e a ligação com a base de dados

    }
    echo $registrationFeedback;

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<body>
<a href="home.php" class="btn btn-secondary mt-3">Voltar para a Página Inicial</a>
</body>    
</html>
