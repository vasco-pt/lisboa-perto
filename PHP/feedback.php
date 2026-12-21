<?php
session_start();
require 'abreconexao.php'; // Assegure-se que o caminho está correto

//if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'Utilizador') {
//    header("Location: home.php");
//    exit;
//}

// Carregar ocorrências resolvidas do usuário
$stmt = $conn->prepare("SELECT num, descricao, morada, localidade, DATE_FORMAT(datacriado, '%d/%m/%Y') AS data_criacao FROM Ocorrencia WHERE criador = ? AND estado = 'RS' ORDER BY datacriado DESC");
$stmt->bind_param("s", $_SESSION['email']);
$stmt->execute();
$ocorrencias = $stmt->get_result();
$stmt->close();


// Tratamento de submissão do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['feedback'])) {
    $num_ocorrencia = $_POST['ocorrencia'];
    $feedback = filter_var($_POST['feedback'], FILTER_SANITIZE_STRING);
    
    // Atualizar o campo de feedback na tabela Ocorrencia
    $stmt = $conn->prepare("UPDATE Ocorrencia SET feedback = ? WHERE num = ?");
    $stmt->bind_param("si", $feedback, $num_ocorrencia);
    if ($stmt->execute()) {
        echo "<p>Feedback enviado com sucesso!</p>";
    } else {
        echo "<p>Erro ao enviar feedback: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Fornecer Feedback - CML</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<nav class="navbar navbar-default" style="margin-bottom: 0;">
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
                    <label for="ocorrencia">Escolha uma Ocorrência Resolvida:</label>
                    <select id="ocorrencia" name="ocorrencia" class="form-control" required>
                        <option value="">Selecione uma ocorrência</option>
                        <?php while ($row = $ocorrencias->fetch_assoc()): ?>
                            <option value="<?= $row['num'] ?>">
                                <?= htmlspecialchars($row['descricao']) ?> - <?= htmlspecialchars($row['morada']) ?>, <?= htmlspecialchars($row['localidade']) ?> (<?= $row['data_criacao'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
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
    <h2>Fornecer Feedback sobre Ocorrências</h2>
    <form action="home.php" method="post">
        <div class="form-group">
            <label for="ocorrencia">Escolha uma Ocorrência Resolvida:</label>
            <select id="ocorrencia" name="ocorrencia" class="form-control" required>
                <option value="">Selecione uma ocorrência</option>
                <?php while ($row = $ocorrencias->fetch_assoc()): ?>
                    <option value="<?= $row['num'] ?>"><?= htmlspecialchars($row['descricao']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="feedback">Feedback:</label>
            <textarea id="feedback" name="feedback" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enviar Feedback</button>
    </form>

    <a href="home.php" class="btn btn-secondary mt-3">Voltar para a Página Inicial</a>
</div>

<footer class="text-center bg-light py-3"  style="position: absolute; bottom: 0; width: 100%;">
    <div class="container">
        <p class="mb-0">© Lisboa+Perto 2024</p>
        <ul class="list-inline">
            <li class="list-inline-item"><a href="home.php">Home</a></li>
            <li class="list-inline-item"><a href="../About.html">Sobre Nós</a></li>
            <li class="list-inline-item"><a href="../register.html">Registar</a></li>
        </ul>
    </div>
</footer>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $("#loginBtn").click(function(){
        $("#loginPanel").slideToggle("fast");
    });
});
</body>
</html>
