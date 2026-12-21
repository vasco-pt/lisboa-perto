<?php
session_start();
require "abreconexao.php";


// Tratamento do POST para registrar uma nova ocorrência
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitização e validação dos inputs
    $categoria = isset($_POST['categoria']) ? filter_var($_POST['categoria'], FILTER_SANITIZE_NUMBER_INT) : null;
    $subcategoria = isset($_POST['subcategoria']) ? filter_var($_POST['subcategoria'], FILTER_SANITIZE_NUMBER_INT) : null;
    $descricao = filter_var($_POST['descricao'], FILTER_SANITIZE_STRING);
    $morada = filter_var($_POST['morada'], FILTER_SANITIZE_STRING);
    $localidade = filter_var($_POST['localidade'], FILTER_SANITIZE_STRING);
    $criador = $_SESSION['email']; // Assume que o email está armazenado na sessão

    // Upload de foto
    $foto = NULL;
    $uploadOk = 1;
    if (!empty($_FILES["foto"]["name"])) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $foto = $target_file;
        } else {
            $uploadOk = 0;
            echo "Falha ao fazer upload do arquivo.";
        }
    }

    // Verificação adicional para garantir que a categoria e subcategoria existem
    if ($uploadOk && $categoria && $subcategoria) {
        $stmt = $conn->prepare("SELECT 1 FROM Subcategoria WHERE cat = ? AND subid = ?");
        $stmt->bind_param("ii", $categoria, $subcategoria);
        $stmt->execute();
        if ($stmt->get_result()->num_rows == 1) {
            $stmt = $conn->prepare("INSERT INTO Ocorrencia (descricao, estado, foto, morada, localidade, cat, subcat, criador, datacriado) VALUES (?, 'RG', ?, ?, ?, ?, ?, ?, CURDATE())");
            $stmt->bind_param("ssssiis", $descricao, $foto, $morada, $localidade, $categoria, $subcategoria, $criador);
            if ($stmt->execute()) {
                echo "Nova ocorrência registrada com sucesso.";
            } else {
                echo "Erro: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Categoria e subcategoria fornecidas são inválidas.";
        }
    } else {
        echo "Erro na preparação do upload ou dados inválidos.";
    }
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registar Ocorrência - Lisboa+Perto</title>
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
    <h2>Registo de Ocorrência</h2>
    <form id="registrationForm" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nome">Categoria</label>
            <select class="form-control" id="categoria" name="categoria" required title="Selecione uma categoria">
                <option disabled selected value style="display:none"> -- selecione uma categoria -- </option>
                <option value="1">Estradas</option>
                <option value="2">Passeio</option>
                <option value="3">Iluminação e sinalização</option>
            </select>
        </div>

        <!-- Subcategory sections -->
        <div class="form-group subcat" id="div_1" style="display: none;">
            <label for="subcategoria_estradas">Subcategoria</label>
            <select class="form-control" id="subcategoria_estradas" name="subcategoria">
                <option disabled selected value style="display:none"> -- selecione uma subcategoria -- </option>
                <option value="1">Danos</option>
                <option value="2">Sujidade</option>
            </select>
        </div>

        <div class="form-group subcat" id="div_2" style="display: none;">
            <label for="subcategoria_passeio">Subcategoria</label>
            <select class="form-control" id="subcategoria_passeio" name="subcategoria">
                <option disabled selected value style="display:none"> -- selecione uma subcategoria -- </option>
                <option value="1">Danos</option>
                <option value="2">Sujidade</option>
            </select>
        </div>

        <div class="form-group subcat" id="div_3" style="display: none;">
            <label for="subcategoria_iluminacao">Subcategoria</label>
            <select class="form-control" id="subcategoria_iluminacao" name="subcategoria">
                <option disabled selected value style="display:none"> -- selecione uma subcategoria -- </option>
                <option value="1">Lâmpadas</option>
                <option value="2">Sinais</option>
            </select>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <input type="text" class="form-control" id="descricao" name="descricao" maxlength="300">
        </div>

        <div class="form-group">
            <label for="foto">Fotografia</label>
            <input type="file" class="form-control" id="foto" name="foto" accept=".png, .jpg, .jpeg">
        </div>

        <div class="form-group">
            <label for="morada">Morada</label>
            <input type="text" class="form-control" id="morada" name="morada" required>
        </div>

        <div class="form-group">
            <label for="localidade">Localidade</label>
            <input type="text" class="form-control" id="localidade" name="localidade" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Registrar</button>
    </form>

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

<script>
    function toggleSubcategories() {
        var selectedCategory = document.getElementById('categoria').value;
        var subcategories = document.querySelectorAll('.subcat select');
        subcategories.forEach(function(select) {
            select.removeAttribute('name'); // Remove the name attribute to prevent submission
            select.parentElement.style.display = 'none'; // Hide the parent div
        });

        var selectedDivId = 'div_' + selectedCategory.toLowerCase();
        var selectedDiv = document.getElementById(selectedDivId);
        if (selectedDiv) {
            selectedDiv.style.display = 'block';
            selectedDiv.querySelector('select').setAttribute('name', 'subcategoria'); // Assign name for submission
        }
    }

    document.getElementById('categoria').addEventListener('change', toggleSubcategories);

    // Initialize subcategories on load based on the selected category
    window.onload = function() {
        toggleSubcategories();
    };
</script>


</body>
</html>
