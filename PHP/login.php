<?php
session_start(); // Inicie a sessão no início do arquivo

    require 'abreconexao.php'; 

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepara a consulta SQL para evitar SQL Injection
    if ($stmt = $conn->prepare("SELECT pass FROM Utilizador WHERE email = ?")) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            
            // Verifica a senha
            if (password_verify($password, $hashed_password)) {
                // Senha correta, inicia a sessão do usuário
                // Buscar nome e apelido do usuário
                $stmt = $conn->prepare("SELECT nome, apelido FROM Utilizador WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->bind_result($nome, $apelido);
                $stmt->fetch();
                

                // Armazenar na sessão
                $_SESSION['loggedin'] = true;
                $_SESSION['email'] = $email;
                $_SESSION['nome'] = $nome; // Adicionado
                $_SESSION['apelido'] = $apelido; // Adicionado
                // Redireciona para a página inicial ou painel do usuário
                header("location: home.php"); 
                exit;
            } else {
                // Senha incorreta
                echo "<script>alert('Senha incorreta!');</script>";
            }
        } else {
            // Email não encontrado
            echo "<script>alert('Nenhuma conta encontrada com esse email.');</script>";
        }
        
        $stmt->close();
    }
    $conn->close();

?>
