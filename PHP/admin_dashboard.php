<?php
session_start();
require 'abreconexao.php'; // Assegure-se que o caminho está correto
$conn->set_charset("utf8");

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'funcionario') {
    header("Location: login_funcionario.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mudar_estado'])) {
    $num = $_POST['num'];
    $novo_estado = $_POST['estado'];
    $stmt = $conn->prepare("UPDATE Ocorrencia SET estado = ? WHERE num = ?");
    $stmt->bind_param("si", $novo_estado, $num);
    $stmt->execute();
    $stmt->close();
}

$ocorrencias = [];
if (isset($_GET['filtrar'])) {
    $cat = $_GET['categoria'] ?? '%';
    $subcat = $_GET['subcategoria'] ?? '%';
    $estado = $_GET['estado'] ?? '%';
    $localidade = $_GET['localidade'] ?? '%';

    $stmt = $conn->prepare("SELECT o.*, c.nome as categoria_nome, s.nome as subcategoria_nome, o.morada 
                            FROM Ocorrencia o
                            JOIN Categoria c ON o.cat = c.id
                            JOIN Subcategoria s ON o.subcat = s.subid
                            WHERE c.id LIKE ? AND s.subid LIKE ? AND o.estado LIKE ? AND o.localidade LIKE ?");
    $stmt->bind_param("ssss", $cat, $subcat, $estado, $localidade);
    $stmt->execute();
    $resultado = $stmt->get_result();
    while ($row = $resultado->fetch_assoc()) {
        $ocorrencias[] = $row;
    }
    $stmt->close();
}

$categorias = $conn->query("SELECT * FROM Categoria");
$subcategorias = $conn->query("SELECT s.*, c.nome as categoria_nome FROM Subcategoria s JOIN Categoria c ON s.cat = c.id ORDER BY c.nome, s.nome");
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - CML</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
    <h2>Dashboard de Administração - Gestão de Ocorrências</h2>
    <form class="form-inline" action="admin_dashboard.php" method="get">
        <div class="form-group">
            <label for="categoria" class="mx-2">Categoria:</label>
            <select id="categoria" name="categoria" class="form-control">
                <option value="%">Todas</option>
                <?php while ($cat = $categorias->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nome']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="subcategoria" class="mx-2">Subcategoria:</label>
            <select id="subcategoria" name="subcategoria" class="form-control">
                <option value="%">Todas</option>
                <?php while ($sub = $subcategorias->fetch_assoc()): ?>
                    <option value="<?php echo $sub['cat'] . '-' . $sub['subid']; ?>">
                        <?php echo htmlspecialchars($sub['categoria_nome'] . ': ' . $sub['nome']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="estado" class="mx-2">Estado:</label>
            <select id="estado" name="estado" class="form-control">
                <option value="%">Todos</option>
                <option value="RG">Registrado</option>
                <option value="AB">Aberto</option>
                <option value="RS">Resolvido</option>
            </select>
        </div>
        <div class="form-group">
            <label for="localidade" class="mx-2">Localidade:</label>
            <input type="text" id="localidade" name="localidade" class="form-control" placeholder="Todas">
        </div>
        <button type="submit" name="filtrar" class="btn btn-primary">Filtrar</button>
    </form>

    <!-- Área de listagem de ocorrências -->
    <div class="list-group mt-3">
        <?php if (!empty($ocorrencias)): ?>
            <?php foreach ($ocorrencias as $ocorrencia): ?>
                <a href="#" class="list-group-item list-group-item-action flex-column align-items-start">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1"><?php echo htmlspecialchars($ocorrencia['categoria_nome'] . ' - ' . $ocorrencia['subcategoria_nome']); ?></h5>
                        <small><?php echo htmlspecialchars($ocorrencia['estado']); ?></small>
                    </div>
                    <p class="mb-1"><?php echo htmlspecialchars($ocorrencia['descricao']); ?></p>
                    <small>Morada: <?php echo htmlspecialchars($ocorrencia['morada']); ?></small>
                    <small><?php echo htmlspecialchars($ocorrencia['localidade']); ?></small>
                    <!-- Botão para mudar estado da ocorrência -->
                    <form method="post" class="mt-2">
                        <input type="hidden" name="num" value="<?php echo $ocorrencia['num']; ?>">
                        <select name="estado" class="form-control" required>
                            <option value="RG">Registrado</option>
                            <option value="AB">Aberto</option>
                            <option value="RS">Resolvido</option>
                        </select>
                        <button type="submit" name="mudar_estado" class="btn btn-info mt-1">Mudar Estado</button>
                    </form>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma ocorrência encontrada.</p>
        <?php endif; ?>
    </div>
</div>

<footer class="text-center bg-light py-3" style=" bottom: 0; width: 100%;">
        <div class="container">
            <p class="mb-0">© Lisboa+Perto 2024</p>
            <ul class="list-inline">
                <li class="list-inline-item"><a href="../PHP/home.php">Pagina Utilizadores</a></li>
            </ul>
        </div>
</footer>



</script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
