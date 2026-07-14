<?php 
$titulopagina = "Devolução de Livros"; 
require_once "templates/header.php"; 
?>
    <div class="logo-titulo">
        <img src="livrosicon.png" alt="Logo do site">
      <h1>BiblioOs</h1>
    </div>
    <h1>Empréstimos</h1>
    <table border="1">
        <tr>
            <th>clientes</th>
            <th>Livro</th>
            <th>Data de saída</th>
            <th>Data de Devolução</th>
            <th>Situação</th>
        </tr>
        <tr>
            <td>Clara</td>
            <td><img src="img/liv1.jpg" width="160" alt="MorroDosVentosUivantes">Morro dos Ventos Uivantes</td>
            <td>20/08/2025</td>
            <td>20/09/2025</td>
            <td><label></label><br />
                <select name="funcao">
                  <option value="Entregue">Entregue</option>
                  <option value="Em andamento">Em andamento</option>
                  <option value="Atrasado">Atrasado</option>
                </select></td>
        </tr>
        <tr>
            <td>Amanda</td>
            <td><img src="img/liv2.jpg" width="160" alt="TudoQueDeixamosInacabado">Tudo Que Deixamos Inacabado</td>
            <td>20/08/2025</td>
            <td>20/09/2025</td>
            <td><label></label><br />
                <select name="funcao">
                  <option value="Entregue">Entregue</option>
                  <option value="Em andamento">Em andamento</option>
                  <option value="Atrasado">Atrasado</option>
                </select></td>
        </tr>
        <tr>
            <td>Josiane</td>
            <td><img src="img/liv3.jpg" width="160" alt="Umamorproblematicodeverao">Um Amor Problemático de verão</td>
            <td>20/08/2025</td>
            <td>20/09/2025</td>
            <td><label></label><br />
                <select name="funcao">
                  <option value="Entregue">Entregue</option>
                  <option value="Em andamento">Em andamento</option>
                  <option value="Atrasado">Atrasado</option>
                </select></td>
        </tr>
        <tr>
            <td>Lisa</td>
            <td><img src="img/liv4.jpg" width="160" alt="Bibliotecadameianoite">Biblioteca da Meia-Noite</td>
            <td>20/08/2025</td>
            <td>20/09/2025</td>
            <td><label></label><br />
                <select name="funcao">
                  <option value="Entregue">Entregue</option>
                  <option value="Em andamento">Em andamento</option>
                  <option value="Atrasado">Atrasado</option>
                </select></td>
        </tr>
        <tr>
            <td>Melissa</td>
            <td><img src="img/liv5.jpg" width="160" alt="Aguerradapapouca">A Guerra da Papoula</td>
            <td>20/08/2025</td>
            <td>20/09/2025</td>
            <td><label></label><br />
                <select name="funcao">
                  <option value="Entregue">Entregue</option>
                  <option value="Em andamento">Em andamento</option>
                  <option value="Atrasado">Atrasado</option>
                </select></td>
        </tr>
        <tr>
            <td>Fernando</td>
            <td><img src="img/liv6.jpg" width="160" alt="Memoriaspostumas">Memórias Póstumas de Brás Cubas</td>
            <td>20/08/2025</td>
            <td>20/09/2025</td>
            <td><label></label><br />
                <select name="funcao">
                  <option value="Entregue">Entregue</option>
                  <option value="Em andamento">Em andamento</option>
                  <option value="Atrasado">Atrasado</option>
                </select></td>
        </tr>
        <tr>
            <td>Rafael</td>
            <td><img src="img/liv7.jpg" width="160" alt="Coraline">Coraline</td>
            <td>20/08/2025</td>
            <td>20/09/2025</td>
            <td><label></label><br />
                <select name="funcao">
                  <option value="Entregue">Entregue</option>
                  <option value="Em andamento">Em andamento</option>
                  <option value="Atrasado">Atrasado</option>
                </select></td>
        </tr><br>
    </table>
    <a href="home.php">Clique aqui para voltar ao inicio</a>
</body>
</html>
<?php require_once "templates/footer.php"; ?>