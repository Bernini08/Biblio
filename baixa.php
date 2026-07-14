<?php 
$titulopagina = "Devolução de Livros"; 
require_once "templates/header.php"; 
?>
    <div class="div-titulo">
        <h1>Devolução de Livros </h1>
    </div>

    <div class="container">
        <label for="leitor">Selecione o Leitor:</label>
        <select id="leitor" name="leitor">
            <option value="">-- Selecione --</option>
            <option value="joao">João da Silva</option>
            <option value="maria">Maria Oliveira</option>
            <option value="pedro">Pedro Santos</option>
        </select>
        <div class="container">
            <label for="livro">Selecione o Livro:</label>
            <select id="livro" name="livro">
                <option value="">-- Selecione --</option>
                <option value="Heartstopper">Heartstopper</option>
                <option value="cortiço">O Cortiço</option>
                <option value="domcasmurro">Dom Casmurro</option>
            </select>

        <br><br>

        <div class="info-pessoa">
            <img src="foto_leitor.jpg" alt="Foto do Leitor">
            <div class="info-texto">
                <strong>Leitor:</strong> João da Silva<br>
                <strong>RA:</strong> 123456
            </div>
        </div>

        <div class="info-livro">
            <img src="capa_livro.jpg" alt="Capa do Livro">
            <div class="info-texto">
                <strong>Livro:</strong> Dom Casmurro<br>
                <strong>Autor:</strong> Machado de Assis
            </div>
        </div>

        <form>
            <label for="data_devolucao">Data da Devolução:</label>
            <input type="datetime-local" id="data_devolucao" name="data_devolucao">

            <label for="obs">Observação da Devolução:</label>
            <textarea id="obs" name="obs" placeholder="Ex: Livro com capa rasurada, tudo ok, etc."></textarea>

            <button type="submit">Dar Baixa</button>
        </form>

        <a href="home.php">← Voltar</a>
    </div>

</body>

<?php require_once "templates/footer.php"; ?>


