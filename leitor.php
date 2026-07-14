<?php 
session_start();
require_once 'config/conexao.php';
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['Nome'], $_POST['Email'], $_POST['Celular'], $_POST['CPF'], $_POST['Historico'],  $_POST['acao'])) {
        $Nome = $_POST['Nome'];
        $Email = $_POST['Email'];
        $Celular =  $_POST['Celular'];
        $CPF =  $_POST['CPF'];
        $Historico =  $_POST['Historico'];
        
        $acao = $_POST['acao'];

        if ($acao == 'acessar') {
            $conexao = conectar();
            $sql = "INSERT INTO tb_leitores (Nome, Email, Celular, CPF, Historico) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $Nome, $Email, $Celular, $CPF, $Historico); //passa as informaçoes na ordem q foi colacada, alem de colocar ssdi(string,string,decimal e int)
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);
            header("Location: leitor.php");
            exit;
        }
    }
}



// trecho de PESQUISA no BD
$conexao = conectar();
$leitores = [];

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$campo = isset($_GET['campo']) ? $_GET['campo'] : 'Nome';

if ($busca !== '') {
    // se pesquisou por algo
    $sql = "SELECT * FROM tb_leitores WHERE $campo LIKE ? ORDER BY Nome";
    $stmt = mysqli_prepare($conexao, $sql);
    $termo_busca = "%" . $busca . "%";
    mysqli_stmt_bind_param($stmt, "s", $termo_busca);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    // se nao pesquisou
    $sql = "SELECT * FROM tb_leitores ORDER BY Nome";
    $resultado = mysqli_query($conexao, $sql);
}

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $leitores = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
}
mysqli_close($conexao);






?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tela de manutenção de leitores</title>
  <link rel="Icon" href="livrosicon.png" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
  <div class="div-titulo">
    <h1>Tela para adicionar Leitores</h1>
  </div>

  <div class="container">
    <p>Preencha as informações dos leitores abaixo:</p>

    <form action="leitor.php" method="POST">
      <label>Nome completo:</label>
      <input type="text" name="Nome" id="Nome">

      <label>E-mail:</label>
      <input type="text" name="Email" id="Email">

      <label>Celular:</label>
      <input type="text" name="Celular" id="Celular">

      <label>CPF:</label>
      <input type="text" name="CPF" id="CPF">

      <label>Histórico:</label>
      <input type="text" name="Historico" id="Historico">

      <label>Foto 3x4:</label>
      <input type="file" name="foto" id="foto" accept="image/jpeg,image/png" >

      <button type="submit" name="acao" value="acessar">Salvar</button>
      <br>
      <a href="home.php">Voltar</a>
    </form>

    <!-- trecho de EXIBIÇÃO dos leitors -->
        <?php if (count($leitores) > 0): ?>
            <div class="product-grid">
                <?php foreach ($leitores as $leitor): ?>
                    <div class="product-card">
                        <h3><?= $leitor['Nome'] ?></h3>
                        <p><strong>Email:</strong> <?= $leitor['Email'] ?></p>
                        <p><strong>Telefone:</strong> <?= $leitor['Celular'] ?></p>
                        <p><strong>Cpf:</strong> <?= $leitor['CPF'] ?></p>
                        <p><strong>Histórico:</strong> <?= $leitor['Historico'] ?></p>
                  
                       
                        <div class="product-actions">
                            <a href="leitor_editar.php?id=<?= $leitor['id_leitor'] ?>" class="btn-edit" >Editar</a>
                            <a href="leitor_excluir.php?id=<?= $leitor['id_leitor'] ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este leitor?')">Excluir</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum leitor cadastrado no banco de dados.</p>
        <?php endif; ?>
  </div>
  
</body>
</html>
