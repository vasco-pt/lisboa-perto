<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: home.php");
    exit;
}

require 'abreconexao.php';

// Variáveis para preencher o formulário
$nome = $apelido = $email = $telemovel = $nif = "";

// Erro de validação
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação básica do lado do servidor
    if (empty(trim($_POST["nome"])) || empty(trim($_POST["apelido"])) || empty(trim($_POST["email"])) || empty(trim($_POST["telemovel"])) || empty(trim($_POST["nif"]))) {
        $error = "Por favor, preencha todos os campos.";
    } else {
        $email = trim($_POST["email"]);
        $nome = trim($_POST["nome"]);
        $apelido = trim($_POST["apelido"]);
        $telemovel = trim($_POST["telemovel"]);
        $nif = trim($_POST["nif"]);

        // Atualização dos dados no banco
        if ($stmt = $conn->prepare("UPDATE Utilizador SET nome=?, apelido=?, telemovel=?, nif=? WHERE email=?")) {
            $stmt->bind_param("sssis", $nome, $apelido, $telemovel, $nif, $email);
            if ($stmt->execute()) {
                $_SESSION['nome'] = $nome; // Atualiza a sessão se necessário
                // Redireciona ou informa o usuário do sucesso
                echo "<script>alert('Perfil atualizado com sucesso.'); window.location.href='user_settings.php';</script>";
            } else {
                $error = "Algo deu errado. Por favor, tente novamente.";
            }
            $stmt->close();
        }
    }
    $conn->close();
} else {
    // Carregar dados do usuário para preencher o formulário
    $email = $_SESSION['email'];

    // Busca informações do usuário
    if ($stmt = $conn->prepare("SELECT nome, apelido, telemovel, nif FROM Utilizador WHERE email = ?")) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($nome, $apelido, $telemovel, $nif);
        $stmt->fetch();
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Definições de Perfil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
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

    <div class="container">
        <h2>Definições de Perfil</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" class="form-control" value="<?php echo $nome; ?>">
            </div>    
            <div class="form-group">
                <label>Apelido</label>
                <input type="text" name="apelido" class="form-control" value="<?php echo $apelido; ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Telemóvel</label>
                <input type="text" name="telemovel" class="form-control" value="<?php echo $telemovel; ?>">
            </div>
            <div class="form-group">
                <label>NIF</label>
                <input type="text" name="nif" class="form-control" value="<?php echo $nif; ?>">
            </div>
            <br>
            <button type="submit" class="btn btn-primary">Atualizar</button>
                </form>
        <!-- Botão Voltar -->
        <br> 
        <a href="home.php" class="btn btn-secondary">Voltar</a>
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

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
   
