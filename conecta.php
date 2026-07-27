<?php
  //Valores para conexão com o banco de dados
    $servidor         =     "localhost";
    $usuario          =     "ds2025";
    $senha            =     "eternoalceu";
    $banco            =     "ds2025";

    //Prepara para fazer a conexão com o banco de dados
    $conecta    =    mysqli_connect($servidor, $usuario, $senha, $banco);

    //Verifica se a conexão foi estabelecida
    if(!$conecta) {
      die("A conexão falhou:" .mysqli_connect_error($conecta));
    }

    //Se a conexão for establecida, mostrar a mensagem abaixo
    echo "Conexão estabelecida com sucesso!<br>";

?>
