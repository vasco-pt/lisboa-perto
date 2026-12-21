<?php
session_start();
require 'abreconexao.php'; 

// Recebe o termo de pesquisa
$morada = $_GET['morada'] ?? ''; 
$morada = filter_var($morada, FILTER_SANITIZE_STRING);

// Prepara a consulta SQL
$sql = "SELECT * FROM Ocorrencia WHERE morada LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%$morada%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Pesquisa - Lisboa+Perto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<!-- Navbar para login -->
<nav class="navbar navbar-default">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="./home.php">Lisboa+Perto</a>
    </div>
    <div class="collapse navbar-collapse">
      <ul class="nav navbar-nav navbar-right">
        <?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
          <li><a href="../nova_ocorrencia.html">Registar Ocorrência</a></li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
              <?php echo htmlspecialchars($_SESSION['nome']) . ' ' . htmlspecialchars($_SESSION['apelido']); ?>
              <span class="caret"></span>
            </a>
            <ul class="dropdown-menu" role="menu">
              <li><a href="user_settings.php">Definições</a></li>
              <li><a href="logout.php">Sair</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li><a href="../register.html"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="glyphicon glyphicon-log-in"></span> Login <b class="caret"></b></a>
            <ul class="dropdown-menu" style="padding: 15px; min-width: 250px;">
              <li>
                <form action="login.php" method="post">
                  <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter email" required>
                  </div>
                  <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                  </div>
                  <button type="submit" class="btn btn-default">Submit</button>
                </form>
              </li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div><!--/.nav-collapse -->
  </div>
</nav>

<div class="container mt-5">
    <h2>Ocorrências encontradas em: <?php echo htmlspecialchars($morada); ?></h2>
    <?php 
    if ($result->num_rows > 0): ?>
      
        <div class="list-group">
            <?php while ($row = $result->fetch_assoc()): ?>
                <a href="#" class="list-group-item list-group-item-action flex-column align-items-start">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1"><strong>Ocorrência</strong> #<?php echo htmlspecialchars($row['num']); ?></h5>
                        <small>Data: <?php echo htmlspecialchars($row['datacriado']); ?></small>
                    </div>
                    <p class="mb-1">
                        <strong>Categoria:</strong> <?php echo htmlspecialchars_decode($row['cat']); ?><br>
                        <strong>Subcategoria:</strong> <?php echo htmlspecialchars_decode($row['subcat']); ?><br>
                        <strong>Descrição:</strong> <?php echo htmlspecialchars_decode($row['descricao']);?><br>
                        <strong>Morada:</strong> <?php echo htmlspecialchars_decode($row['morada']); ?><br>
                        <strong>Localidade:</strong> <?php echo htmlspecialchars_decode($row['localidade']); ?>
                    </p>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="alert alert-warning">Não há ocorrências nesta rua.</p>
    <?php endif; ?>
    <a href="home.php" class="btn btn-secondary mt-3">Voltar para a Página Inicial</a>
</div>



<footer class="text-center bg-light py-3">
  <div class="container">
    <p class="mb-0">© Lisboa+Perto 2024</p>
    <ul class="list-inline">
      <li class="list-inline-item"><a href="../About.html">Sobre Nós</a></li>
      <li class="list-inline-item"><a href="../register.html">Registar</a></li>
    </ul>
  </div>
</footer>

</body>
