<?php
// Copiar para abreconexao.php e preencher. Esse ficheiro não vai para o repositório.
$conn = new mysqli("localhost", "utilizador", "palavra-passe", "lisboa_mais_perto");
if ($conn->connect_error) {
    die("Não foi possível ligar à base de dados.");
}
$conn->set_charset("utf8mb4");
