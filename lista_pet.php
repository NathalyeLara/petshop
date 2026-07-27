
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <title>Lista de pets</title>
    </head>
    <body>

        <?php
        //Conectando ao banco de dados
        include('scripts/conecta.php');

        //Recebendo o valor da pesquisa GET da URL (caso houver)
        $pesquisa       =       $_REQUEST['pesquisa'];

        //Gerando uma consulta SQL com o termo pesquisado
        if ($pesquisa != "")
        {
            //Apresenta somente os pets com o termo pesquisado
            $sql_pesquisa      =      "SELECT * FROM pet_nathalye WHERE nome LIKE '%$pesquisa%' AND status = 1;";
        }
        else
        {
            //Apresenta todos os pets cadastrados e ativos no sistema
            $sql_pesquisa      =      "SELECT * FROM pet_nathalye WHERE status = 1;";
        }

        //Realiza a contagem de resultados obtidos na pesquisa do banco de dados

        $busca        =      mysqli_query($conecta, $sql_pesquisa);    //Realiza a ligação da pesquisa com o banco de dados
        $contador     =      mysqli_num_rows($busca);

        echo "Total resultados: $contador";

    ?>  
        
        <div class="container">
            <div class="row mt-4">
                <div class="col-sm-5">
                    <h3>
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="orange" class="bi bi-bluesky" viewBox="0 0 16 16">
                            <path d="M3.468 1.948C5.303 3.325 7.276 6.118 8 7.616c.725-1.498 2.698-4.29 4.532-5.668C13.855.955 16 .186 16 2.632c0 .489-.28 4.105-.444 4.692-.572 2.04-2.653 2.561-4.504 2.246 3.236.551 4.06 2.375 2.281 4.2-3.376 3.464-4.852-.87-5.23-1.98-.07-.204-.103-.3-.103-.218 0-.081-.033.014-.102.218-.379 1.11-1.855 5.444-5.231 1.98-1.778-1.825-.955-3.65 2.28-4.2-1.85.315-3.932-.205-4.503-2.246C.28 6.737 0 3.12 0 2.632 0 .186 2.145.955 3.468 1.948"/>
                        </svg>&nbsp;
                        Lista dos pet
                    </h3>
                </div>
                <div class="col-sm-7">
                    <form name="pesquisa" method="get">
                        <div class="input-group mb-3">
                            <label class="input-group-text" for="inputGroupSelect01">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                                </svg>
                            </label>
                            <input type="search" class="form-control" name="pesquisa" value="" placeholder="Informe o nome ou dados do pet" autocomplete="off">
                            <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Pesquisar</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Cabeçalho da tabela (div) -->
            <div class="row mt-4" style="background-color: #9c99ca; color: white;">
                <div class="col-sm-2">
                    Foto
                </div>
                <div class="col-sm-2">
                    Tipo
                </div>
                <div class="col-sm-4">
                    Nome/Apelido
                </div>
                <div class="col-sm-3">
                    Raça
                </div>
                <div class="col-sm-1">
                    Ação
                </div>
            </div>

        <!-- Corpo da tabela para apresentar os dados vindo do banco de dados-->
        <?php
        
            while($resultado = mysqli_fetch_assoc($busca))
            {
                $pet     =     $resultado['id_pet'];
                echo'
                     <div class="row mt-4">
                        <div class="col-sm-2">
                            <img src="img/foto_pet/'.$resultado['foto'].'" class="img-thumbnail" width="50">
                        </div>

                        <div class="col-sm-2">
                            '.$resultado['tipo'].'
                        </div>

                        <div class="col-sm-4">
                            '.$resultado['nome'].'
                        </div>

                        <div class="col-sm-3">
                            '.$resultado['raca'].'  
                        </div>

                        <div class="col-sm-1">
                            <a href="edita_pet.php?pet='.$pet.'">
                                <button class="btn btn_info" type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                                    </svg>
                                </button>
                            </a>
                        </div>
                     </div>
                ';
            }
        ?>
        <!-- final do corpo da tabela -->
        </div>
    </body>
</html>