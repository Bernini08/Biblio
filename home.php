<?php 
$titulopagina = "Devolução de Livros"; 
require_once "templates/header.php"; 
?>


  <header>
    <div class="logo-titulo">
    <img src="img/livrosicon.png" alt="Logo do site">
      <h1>BibliOS</h1>
    </div>
    <nav>
      <a href="livro.php">Manutenção do Acervo</a>
      <a href="leitor.php">Manutenção de Leitores</a>
      <a href="baixa.php">Baixa de Livros</a>
      <a href="emplista.php">Lista de empréstimo</a>
    </nav>
  </header>

  <main>
    <h2>Bem-vindo</h2>
    <p>
      O <strong>BibliOS</strong> nasceu da necessidade do Sr. Afonso, diretor da escola <em>Aprender Mais</em>,
      de organizar e modernizar a gestão da biblioteca. Até então, a bibliotecária Dona Eliana
      precisava lidar com pilhas de fichas em papel e confusões sobre empréstimos e devoluções.
    </p>

    <p>O objetivo deste sistema é trazer praticidade e confiança para a escola, oferecendo:</p>

    <ul>
      <li><strong>Cadastro de leitores</strong> – alunos e professores, com dados de contato e foto para identificação.</li>
      <li><strong>Catálogo digital</strong> – registro de livros, incluindo título, autor, gênero e capa.</li>
      <li><strong>Controle de empréstimos</strong> – registrar saídas e devoluções com prazos definidos.</li>
      <li><strong>Tela de avisos</strong> – destaque para devoluções atrasadas, com alertas visuais.</li>
      <li><strong>Relatórios rápidos</strong> – visão geral dos empréstimos e disponibilidade de cada livro.</li>
      <li><strong>Segurança</strong> – bloqueio de exclusões com pendências de empréstimos.</li>
    </ul>

    <p>
      Com o <strong>BibliOS</strong>, a biblioteca deixa de ser uma rotina caótica para se tornar
      um espaço moderno e acessível para todos. É a tecnologia trazendo mais eficiência e
      tranquilidade para o coração da escola.
    </p>

    <h2>Galeria da Biblioteca</h2>
    <div class="galeria">
      <img src="img/livro1.png" alt="Livro 01">
      <img src="img/livro2.png" alt="Livro 02">
      <img src="img/livro3.png" alt="Livro 03">
      <img src="img/liv1.jpg" alt="Livro 04">
      <img src="img/liv2.jpg" alt="Livro 05">
      <img src="img/liv3.jpg" alt="Livro 06">
      <img src="img/liv4.jpg" alt="Livro 07">
      <img src="img/liv5.jpg" alt="Livro 08">
      <img src="img/liv6.jpg" alt="Livro 09">
      <img src="img/liv7.jpg" alt="Livro 10">
    </div>
  </main>

  

  <?php require_once "templates/footer.php"; ?>
</body>
</html>
