<?php
$titulopagina = "BibliOS - Edição de Leitor";
require_once "templates/header.php";

// Atualizar os dados do leitor
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id_leitor'], $_POST['Nome'], $_POST['Celular'], $_POST['CPF'], $_POST['Email'], $_POST['Historico'])) {
        $id_leitor = (int) $_POST['id_leitor'];
        $nome = $_POST['Nome'];
        $celular = $_POST['Celular'];
        $cpf = $_POST['CPF'];
        $email = $_POST['Email'];
        $historico = $_POST['Historico'];

        $conexao = conectar();

        $sql = "UPDATE tb_leitores 
                SET Nome = ?, Celular = ?, CPF = ?, Email = ?, Historico = ?
                WHERE id_leitor = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "sssssi", $nome, $celular, $cpf, $email, $historico, $id_leitor);
        mysqli_stmt_execute($stmt);

        mysqli_close($conexao);

        header("Location: leitor.php");
        exit;
    }
}

// Buscar leitor
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$conexao = conectar();
$sql = "SELECT * FROM tb_leitores WHERE id_leitor = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$leitor = mysqli_fetch_assoc($resultado);
mysqli_close($conexao);

if (!$leitor) {
    header('Location: leitor.php');
    exit;
}
?>

<div class="container-principal">
    <aside class="sidebar">
        <h2>Controle de Leitores</h2>
        <p>Atualize as informações do leitor abaixo:</p>
    </aside>

    <main class="conteudo">
        <div class="card-editar">
            <h1>Editar Leitor</h1>

            <form action="leitor_editar.php" method="POST">
                <input type="hidden" name="id_leitor" value="<?= $leitor['id_leitor'] ?>">

                <label for="Nome">Nome:</label>
                <input type="text" name="Nome" id="Nome" value="<?= htmlspecialchars($leitor['Nome']) ?>" required>

                <label for="Celular">Celular:</label>
                <input type="text" name="Celular" id="Celular" value="<?= htmlspecialchars($leitor['Celular']) ?>">

                <label for="CPF">CPF:</label>
                <input type="text" name="CPF" id="CPF" value="<?= htmlspecialchars($leitor['CPF']) ?>">

                <label for="Email">E-mail:</label>
                <input type="email" name="Email" id="Email" value="<?= htmlspecialchars($leitor['Email']) ?>">

                <label for="Historico">Histórico:</label>
                <textarea name="Historico" id="Historico" rows="4"><?= htmlspecialchars($leitor['Historico']) ?></textarea>

                <div class="botoes">
                    <button type="submit" class="btn-salvar">Salvar</button>
                    <a href="leitor.php" class="btn-voltar">Voltar</a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php require_once "templates/footer.php"; ?>
