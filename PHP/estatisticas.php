<?php
session_start();
require 'abreconexao.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'funcionario') {
    header("Location: login_funcionario.php");
    exit;
}

// Consulta para buscar a quantidade de ocorrências por categoria
$dadosCategoria = $conn->query("SELECT c.nome AS categoria_nome, COUNT(o.num) AS total FROM Categoria c JOIN Ocorrencia o ON c.id = o.cat GROUP BY c.id");

// Consulta atualizada para buscar a quantidade de ocorrências por subcategoria, incluindo o nome da categoria
$dadosSubcategoria = $conn->query("SELECT c.nome AS categoria_nome, s.nome AS subcategoria_nome, COUNT(o.num) AS total 
                                    FROM Subcategoria s 
                                    JOIN Categoria c ON s.cat = c.id 
                                    JOIN Ocorrencia o ON s.subid = o.subcat AND s.cat = o.cat 
                                    GROUP BY s.subid, s.cat 
                                    ORDER BY c.nome, s.nome");

$conn->close();
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Estatísticas - CML</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Admin CML</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item active">
                <a class="nav-link" href="admin_dashboard.php">Dashboard <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="estatisticas.php">Estatísticas</a>
            </li>

        </ul>
    </div>
</nav>
<div class="container mt-5">
    <h2>Estatísticas de Ocorrências</h2>
    <canvas id="categoriaChart"></canvas>
    <canvas id="subcategoriaChart"></canvas>
</div>

<script>
const ctx1 = document.getElementById('categoriaChart').getContext('2d');
const categoriaChart = new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: [<?php while($cat = $dadosCategoria->fetch_assoc()) { echo '"' . $cat['categoria_nome'] . '",'; } ?>],
        datasets: [{
            label: 'Número de Ocorrências por Categoria',
            data: [<?php $dadosCategoria->data_seek(0); while($cat = $dadosCategoria->fetch_assoc()) { echo $cat['total'] . ','; } ?>],
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

const ctx2 = document.getElementById('subcategoriaChart').getContext('2d');
const subcategoriaChart = new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: [<?php while($sub = $dadosSubcategoria->fetch_assoc()) { echo '"' . $sub['categoria_nome'] . ': ' . $sub['subcategoria_nome'] . '",'; } ?>],
        datasets: [{
            label: 'Número de Ocorrências por Subcategoria',
            data: [<?php $dadosSubcategoria->data_seek(0); while($sub = $dadosSubcategoria->fetch_assoc()) { echo $sub['total'] . ','; } ?>],
            backgroundColor: [
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                // Adicione mais cores conforme necessário
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                // Adicione mais cores conforme necessário
            ],
            borderWidth: 1
        }]
    },
    options: {
        aspectRatio: 1.5,
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
            }
        }
    }
});


</script>

<footer class="text-center bg-light py-3">
    <div class="container">
        <p class="mb-0">© Lisboa+Perto 2024</p>
    </div>
</footer>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
