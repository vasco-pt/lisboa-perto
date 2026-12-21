<?php 
session_start(); 
header('Content-Type: text/html; charset=utf-8'); // Define o cabeçalho de resposta como UTF-8
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Lisboa+Perto</title>
  <meta charset="utf-8"> <!-- Confirmar a codificação UTF-8 -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  

  <style>
    .container-ocorrencias {
      font-family: inherit; /* Usa a mesma fonte do resto da página */
    }
  </style>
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
          <li><a href="nova_ocorrencia.php">Registar Ocorrência</a></li>
          <li><a href="feedback.php">Dar feedback</a></li>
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

<div class="container-fluid" style="padding-right: 0; padding-left: 0;">   
        <div class="col-md-12" style="padding-right: 0; padding-left: 0;">
            <div class="jumbotron text-center" style=" display: flex; align-items: center;">
                <div style="max-width: 400px; width: 100%; margin: auto;">
                    <h1>Lisboa+Perto</h1>
                    <p>O melhor site da Câmara de Lisboa</p>
                </div>
            </div>
        </div>
</div>

<div class="container" style="margin-top: 20px; width:80%">
  <div class="row">
    <div class="col-md-6">
      <div class="container-search">
        <div class="row">
          <div class="col-md-8 col-md-offset-2">
            <form action="pesquisar_ocorrencias.php" method="GET">
              <div class="form-group">
                <label for="morada">Rua:</label>
                <input type="text" class="form-control" id="morada" name="morada" placeholder="Digite a rua">
              </div>
              <button type="submit" class="btn btn-primary">Pesquisar</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6" > 
      <div class="container-ocorrencias">
        <div class="row">
          <div class="col-md-6 col-md-offset-3">
            <?php
            if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']) {
              if(isset($_SESSION['email'])) {
                $userEmail = $_SESSION['email'];
                include "abreconexao.php";
                if($conn) {
                  $conn->set_charset("utf8"); // Configura a conexão do banco de dados para usar UTF-8
                  $stmt = $conn->prepare("SELECT * FROM Ocorrencia WHERE criador = ?");
                  $stmt->bind_param("s", $userEmail);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  if($result) {
                    if($result->num_rows > 0) {
                      echo "<h3>As suas Ocorrências</h3>";
                      echo "<ul>";
                      while($row = $result->fetch_assoc()) {
                        $descricao = htmlspecialchars($row['descricao']);
                        echo "<li style='font-family: inherit;'>$descricao</li>"; // Apply same font as rest of the page
                      }
                      echo "</ul>";
                    } else {
                      echo "<p>Ainda não criou nenhuma ocorrência.</p>";
                    }
                  } else {
                    echo "Error executing query: " . $conn->error;
                  }
                  $stmt->close();
                  $conn->close();
                } else {
                  echo "<p>Database connection failed.</p>";
                }
              } else {
                echo "<p>User ID not found in session.</p>";
              }
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<footer class="text-center bg-light py-3" style="position: absolute; bottom: 0; width: 100%;">
    <div class="container">
        <p class="mb-0">© Lisboa+Perto 2024</p>
        <ul class="list-inline">
            <li class="list-inline-item"><a href="../About.html">Sobre Nós</a></li>
            <li class="list-inline-item"><a href="../register.html">Registar</a></li>
        </ul>
    </div>
</footer>

<script>
$(document).ready(function(){
    $("#loginBtn").click(function(){
        $("#loginPanel").slideToggle("fast");
    });
});
</script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
