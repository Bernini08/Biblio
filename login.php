<?php 
$titulopagina = "Devolução de Livros"; 
require_once "templates/header.php"; 
?>

    <div class="logo-titulo">
      <img src="img/livrosicon.png" alt="Logo do site">
      <h1>BiblioOs</h1>
    </div>
    
    <div>
      <form action="home.php" method="post">
        <fieldset>
          <legend>Login</legend>

          <label>Escolha sua função: </label><br />
          <select name="funcao">
            <option value="aluno">Aluno</option>
            <option value="professor">Professor</option>
            <option value="bibliotecario">Bibliotecário</option>
          </select>
          <br /><br />

          <input
            type="text"
            name="usuario"
            placeholder="Entre com o usuário"
          /><br /><br />
          <input
            type="password"
            name="senha"
            placeholder="Entre com a senha"
          /><br /><br />

          <button type="submit" name="acao" value="acessar">Acessar</button>
          <a href="login.php">Clique aqui para voltar ao início</a>
        </fieldset>
      </form>
    </div>

    <?php require_once "templates/footer.php"; ?>
  </body>
</html>
