<?php

    include('conecta.php');

        $tipo               =       $_POST['tipo'];
        $nome               =       $_POST['nome'];
        $raca               =       $_POST['raca'];
        $pelo               =       $_POST['pelo'];
        $cor                =       $_POST['cor'];
        $porte              =       $_POST['porte'];
        $peso               =       $_POST['peso'];
        $sexo               =       $_POST['sexo'];
        $data_nasc          =       $_POST['data_nasc'];
        $temperamento       =       $_POST['temperamento']; 
        $sociavel           =       $_POST['sociavel']; 

        //Teste condicional para verificar se os dados estão vindo do formulário

        if($tipo != "" && $raca !== "" && $sexo !== "")
            {
            // Prepara o SQL para enviar ao banco de dados
            $sql_insert = "INSERT INTO pet_nathalye (tipo, nome, raca, pelo, cor, porte, peso, sexo, data_nasc, temperamento, sociavel) 
            VALUES 
            ('$tipo', '$nome', '$raca', '$pelo', '$cor', '$porte', '$peso', '$sexo', '$data_nasc', '$temperamento', '$sociavel')";

            //enviando para o banco de dados

            mysqli_query($conecta, $sql_insert) or die("Impossível gravar o novo pet!");

            //Se tudo der certo, redireciona para o "lista_pet.php"
            header("Location: ../lista_pet.php");
            }
            else {
                die("Tentativa de envio de dados não permitida, volte ao formulário e tente novamente!");
            }


?>