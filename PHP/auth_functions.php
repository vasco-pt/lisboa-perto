<?php

/**
 * Verifica se um usuário tem um determinado papel.
 *
 * @param mysqli $conn Conexão com o banco de dados.
 * @param int $userId ID do usuário.
 * @param string $roleName Nome do papel a ser verificado.
 * @return bool Verdadeiro se o usuário tem o papel, falso caso contrário.
 */
function userHasRole($conn, $userId, $roleName) {
    // Prepara a consulta SQL para verificar se o usuário tem o papel especificado
    $sql = "SELECT r.name FROM UserRole ur 
            JOIN Role r ON ur.roleId = r.id 
            WHERE ur.userId = ? AND r.name = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        // Trata erro na preparação da consulta
        echo "Erro ao preparar a consulta: " . $conn->error;
        return false;
    }

    // Associa os parâmetros e executa a consulta
    $stmt->bind_param("is", $userId, $roleName);
    $stmt->execute();

    // Obtém o resultado da consulta
    $result = $stmt->get_result();

    // Verifica se algum resultado foi retornado
    if ($result->num_rows > 0) {
        return true; // O usuário tem o papel
    } else {
        return false; // O usuário não tem o papel
    }
}

?>
