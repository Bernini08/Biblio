<?php
$titulopagina = "Biblios - Edição de Livro";
require_once "templates/header.php";



// trecho de atualização (UPDATE) da tabela tb_acervo
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id_livros'], $_POST['titulo'], $_POST['Autor'], $_POST['ISBN'], $_POST['edicao'], $_POST['editora'], $_POST['ano_publicacao'], $_POST['num_paginas'], $_POST['assunto'], $_POST['categoria'], $_POST['descricao'], $_POST['disponibilidade'], $_POST['acao'])) {

        $id_livros = (int) $_POST['id_livros'];
        $titulo = $_POST['titulo'];
        $Autor = $_POST['Autor'];
        $ISBN = $_POST['ISBN'];
        $edicao = $_POST['edicao'];
        $editora = $_POST['editora'];
        $ano_publicacao = date('Y-m-d', strtotime($_POST['ano_publicacao']));
        $num_paginas = (int) $_POST['num_paginas'];
        $assunto = $_POST['assunto'];
        $categoria = $_POST['categoria'];
        $descricao = $_POST['descricao'];
        $disponibilidade = (int) $_POST['disponibilidade'];
        $acao = $_POST['acao'];

        if ($acao === 'salvar') {
            $conexao = conectar();
            $sql = "UPDATE tb_acervo SET titulo = ?, Autor = ?, ISBN = ?, edicao = ?, editora = ?, ano_publicacao = ?, num_paginas = ?, assunto = ?, categoria = ?, disponibilidade = ?, descricao = ? WHERE id_livros = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssssssissisi", $titulo, $Autor, $ISBN, $edicao, $editora, $ano_publicacao, $num_paginas, $assunto, $categoria, $disponibilidade, $descricao, $id_livros);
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


// trecho de exibição dos dados do livro
$livro = null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $conexao = conectar();
    $sql = "SELECT * FROM tb_acervo WHERE id_livros = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $livro = mysqli_fetch_assoc($resultado);
    mysqli_close($conexao);
}

// Se o livro não for encontrado, redireciona
if (!$livro) {
    header('Location: livro.php');
    exit;
}
?>

<div class="page-layout-livro">
    <div class="form-container">
        <h1>Editar Livro</h1>
        <form action="livro_editar.php" method="POST">
    <input type="hidden" name="id_livros" value="<?= $livro['id_livros'] ?>">

    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($livro['titulo']) ?>" placeholder="Digite o título">

    <label for="Autor">Autor:</label>
    <input type="text" id="Autor" name="Autor" value="<?= htmlspecialchars($livro['Autor']) ?>" placeholder="Nome do autor">

    <label for="ISBN">ISBN:</label>
    <input type="text" id="ISBN" name="ISBN" value="<?= htmlspecialchars($livro['ISBN']) ?>" placeholder="Digite o código ISBN">

    <label for="edicao">Edição:</label>
    <input type="text" id="edicao" name="edicao" value="<?= htmlspecialchars($livro['edicao']) ?>" placeholder="Número da edição">

    <label for="editora">Editora:</label>
    <input type="text" id="editora" name="editora" value="<?= htmlspecialchars($livro['editora']) ?>" placeholder="Nome da editora">

    <label for="ano_publicacao">Ano de Publicação:</label>
    <input type="number" id="ano_publicacao" name="ano_publicacao" value="<?= htmlspecialchars($livro['ano_publicacao']) ?>" placeholder="Digite o ano de publicação">

    <label for="num_paginas">Número de Páginas:</label>
    <input type="number" id="num_paginas" name="num_paginas" value="<?= htmlspecialchars($livro['num_paginas']) ?>" placeholder="Quantidade de páginas">

    <label for="assunto">Assunto:</label>
    <input type="text" id="assunto" name="assunto" value="<?= htmlspecialchars($livro['assunto']) ?>" placeholder="Tema principal do livro">

    <label for="categoria">Categoria:</label>
    <input type="text" id="categoria" name="categoria" value="<?= htmlspecialchars($livro['categoria']) ?>" placeholder="Gênero ou categoria do livro">

    <label for="descricao">Descrição:</label>
    <input type="text" id="descricao" name="descricao" value="<?= htmlspecialchars($livro['descricao']) ?>" placeholder="Breve descrição">

    <label for="disponibilidade">Status:</label>
<select name="disponibilidade" id="disponibilidade">
    <option value="1" <?= ($livro['disponibilidade'] == 1) ? 'selected' : '' ?>>Disponível</option>
    <option value="0" <?= ($livro['disponibilidade'] == 0) ? 'selected' : '' ?>>Emprestado</option>
    <option value="2" <?= ($livro['disponibilidade'] == 2) ? 'selected' : '' ?>>Reservado</option>
</select>


    <br><br>
    <button type="submit" name="acao" value="salvar">Salvar</button>
    <a href="livro.php">Voltar</a>
</form>

    </div>
</div>

<?php require_once "templates/footer.php"; ?>
