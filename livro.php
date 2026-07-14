<?php
session_start();
require_once 'config/conexao.php';
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['titulo'], $_POST['Autor'], $_POST['ISBN'], $_POST['edicao'], $_POST['editora'], $_POST['ano_publicacao'], $_POST['num_paginas'], $_POST['assunto'], $_POST['categoria'], $_POST['disponibilidade'], $_POST['descricao'], $_POST['acao'])) {
        $titulo = $_POST['titulo'];
        $Autor = $_POST['Autor'];
        $ISBN =  $_POST['ISBN'];
        $edicao =  $_POST['edicao'];
        $editora = $_POST['editora'];
        $ano_publicacao = date('Y-m-d', strtotime($_POST['ano_publicacao']));

        $num_paginas =  $_POST['num_paginas'];
        $assunto =  $_POST['assunto'];
        $categoria =  $_POST['categoria'];
        $disponibilidade = (int) $_POST['disponibilidade'];
        $descricao =  $_POST['descricao'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
    $conexao = conectar();
    $ano_publicacao = date('Y-m-d', strtotime($_POST['ano_publicacao']));
    $sql = "INSERT INTO tb_acervo(titulo, Autor, ISBN, edicao, editora, ano_publicacao, num_paginas, assunto, categoria, disponibilidade, descricao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssisiss", $titulo, $Autor, $ISBN, $edicao, $editora, $ano_publicacao, $num_paginas, $assunto, $categoria, $disponibilidade, $descricao);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_errno($stmt)) {
        die("Erro MySQL: " . mysqli_stmt_error($stmt));
    }

    mysqli_close($conexao);
    header("Location: livro.php");
    exit;
}

    }
}



// trecho de PESQUISA no BD
$conexao = conectar();
$livros = [];

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$campo = isset($_GET['campo']) ? $_GET['campo'] : 'titulo';

if ($busca !== '') {
    // se pesquisou por algo
    $sql = "SELECT * FROM tb_acervo WHERE $campo LIKE ? ORDER BY titulo";
    $stmt = mysqli_prepare($conexao, $sql);
    $termo_busca = "%" . $busca . "%";
    mysqli_stmt_bind_param($stmt, "s", $termo_busca);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    // se nao pesquisou
    $sql = "SELECT * FROM tb_acervo ORDER BY titulo";
    $resultado = mysqli_query($conexao, $sql);
}

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $livros = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
}
mysqli_close($conexao);






?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manutenção do Acervo</title>
    <link rel="Icon" href="livrosicon.png" />
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="div-titulo">
        <h1>Manutenção do Acervo</h1>
    </div>
    <form action="livro.php" method="POST">


        <div class="div-corpo">
            <fieldset>
                <label>Título:</label>
                <input type="text" id="titulo" name="titulo" placeholder="Digite o título">

                <label>Autor:</label>
                <input type="text" id="Autor" name="Autor" placeholder="Nome do autor">

                <label>ISBN:</label>
                <input type="text" id="ISBN" name="ISBN" placeholder="Digite o código ISBN">

                <label>Edição:</label>
                <input type="text" id="edicao" name="edicao" placeholder="Número da edição">

                <label>Editora:</label>
                <input type="text" id="editora" name="editora" placeholder="Nome da editora">

                <label>Ano de publicação:</label>
                <input type="date" id="ano_publicacao" name="ano_publicacao">


                <label>Número de páginas:</label>
                <input type="number" id="num_paginas" name="num_paginas" placeholder="Quantidade de páginas">

                <label>Assunto:</label>
                <input type="text" id="assunto" name="assunto" placeholder="Tema principal do livro">

                <label>Categoria:</label>
                <input type="text" id="categoria" name="categoria" placeholder="Gênero ou categoria do livro">

                <label>Descricao:</label>
                <input type="text" id="descricao" name="descricao" placeholder="Breve descricao">

                <label>Status:</label>
                <select name="disponibilidade">
                    <option value="1">Disponível</option>
                    <option value="0">Emprestado</option>
                    <option value="2">Reservado</option>
                </select>


                <button type="submit" name="acao" value="salvar">Salvar</button><br>
                <a href="home.php">Voltar</a>
            </fieldset>
        </div>
    </form>
    <!-- trecho de EXIBIÇÃO dos livros -->
    <?php if (count($livros) > 0): ?>
        <div class="product-grid">
            <?php foreach ($livros as $livro): ?>
                <div class="product-card">
                    <h3><?= $livro['titulo'] ?></h3>
                    <p><strong>Titulo:</strong> <?= $livro['titulo'] ?></p>
                    <p><strong>ISB:</strong> <?= $livro['ISBN'] ?></p>
                    <p><strong>Autor:</strong> <?= $livro['Autor'] ?></p>
                    <p><strong>Editora:</strong> <?= $livro['editora'] ?></p>
                    <p><strong>Ano publicado:</strong> <?= $livro['ano_publicacao'] ?></p>
                    <p><strong>Numero de paginas:</strong> <?= $livro['num_paginas'] ?></p>
                    <p><strong>Assunto:</strong> <?= $livro['assunto'] ?></p>
                    <p><strong>Categoria:</strong> <?= $livro['categoria'] ?></p>
                    <p><strong>Disponibilidade:</strong> <?= $livro['disponibilidade'] ?></p>
                    <p><strong>Descricao:</strong> <?= $livro['descricao'] ?></p>


                    <div class="product-actions">
                        <a href="livro_editar.php?id=<?= $livro['id_livros'] ?>" class="btn-edit">Editar</a>
                        <a href="livro_excluir.php?id=<?= $livro['id_livros'] ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este leitor?')">Excluir</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p><? $mensagem = "Nenhum livro cadastrado no banco de dados." ?></p>
    <?php endif; ?>
</body>

</fieldset>
<?php require_once "templates/footer.php"; ?>

</html>