<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
    <body>

        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h3>
                        <br>
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-bluesky" viewBox="0 0 16 16">
                            <path d="M3.468 1.948C5.303 3.325 7.276 6.118 8 7.616c.725-1.498 2.698-4.29 4.532-5.668C13.855.955 16 .186 16 2.632c0 .489-.28 4.105-.444 4.692-.572 2.04-2.653 2.561-4.504 2.246 3.236.551 4.06 2.375 2.281 4.2-3.376 3.464-4.852-.87-5.23-1.98-.07-.204-.103-.3-.103-.218 0-.081-.033.014-.102.218-.379 1.11-1.855 5.444-5.231 1.98-1.778-1.825-.955-3.65 2.28-4.2-1.85.315-3.932-.205-4.503-2.246C.28 6.737 0 3.12 0 2.632 0 .186 2.145.955 3.468 1.948"/>
                        </svg>&nbsp;

                        Novo pet

                    </h3>
                </div>
            </div>

            <hr>
        <form name="cadastro_pet.php" method="post" action="scripts/grava_pet.php">

            <div class="row mt-4">
                <div class="col-sm-3">
                    <small>Tipo de Animal<font color="red">*</font></small>
                    <select name="tipo" class="form-control" required>
                        <option>Selecione um tipo de animal...</option>
                            <option value="canino">Canino</option>
                            <option value="felino">Felino</option>
                            <option value="ave">Ave</option>
                            <option value="coelho">Coelho</option>
                    </select>
                </div>

                <div class="col-sm-3">
                    <small>Nome do animal<font color="red">*</font></small>
                    <input type="text" name="nome" class="form-control" placeholder="Insira o nome..." required>
                </div>

                <div class="col-sm-3">
                    <small>Raça</small>
                    <select name="raca" class="form-control">
                        <option>Selecione uma raça...</option>
                            <option value="srd">Vira-lata (SRD)</option>
                            <option value="afghan hound">Afghan Hound</option>
                            <option value="akita">Akita</option>
                            <option value="american staffordshire terrier">American Staffordshire Terrier</option>
                            <option value="basset hound">Basset Hound</option>
                            <option value="beagle">Beagle</option>
                            <option value="bichon frisé">Bichon Frisé</option>
                            <option value="border collie">Border Collie</option>
                            <option value="boxer">Boxer</option>
                            <option value="buldogue francês">Buldogue Francês</option>
                            <option value="buldogue inglês">Buldogue Inglês</option>
                            <option value="bull terrier">Bull Terrier</option>
                            <option value="cane corso">Cane Corso</option>
                            <option value="carlin">Carlin</option>
                            <option value="chihuahua">Chihuahua</option>
                            <option value="chow chow">Chow Chow</option>
                            <option value="cocker spaniel">Cocker Spaniel</option>
                            <option value="dachshund (teckel)">Dachshund (Teckel)</option>
                            <option value="dálmata">Dálmata</option>
                            <option value="doberman">Doberman</option>
                            <option value="dogue alemão">Dogue Alemão</option>
                            <option value="fila brasileiro">Fila Brasileiro</option>
                            <option value="fox paulistinha">Fox Paulistinha</option>
                            <option value="golden retriever">Golden Retriever</option>
                            <option value="husky siberiano">Husky Siberiano</option>
                            <option value="labrador retriever">Labrador Retriever</option>
                            <option value="lhasa apso">Lhasa Apso</option>
                            <option value="maltês">Maltês</option>
                            <option value="mastiff inglês">Mastiff Inglês</option>
                            <option value="pastor alemão">Pastor Alemão</option>
                            <option value="pastor australiano">Pastor Australiano</option>
                            <option value="pequinês">Pequinês</option>
                            <option value="pinscher">Pinscher</option>
                            <option value="pit bull">Pit Bull</option>
                            <option value="poodle">Poodle</option>
                            <option value="rottweiler">Rottweiler</option>
                            <option value="samoieda">Samoieda</option>
                            <option value="schnauzer">Schnauzer</option>
                            <option value="shar pei">Shar Pei</option>
                            <option value="shiba inu">Shiba Inu</option>
                            <option value="shih tzu">Shih Tzu</option>
                            <option value="spitz alemão (lulu da pomerânia)">Spitz Alemão (Lulu da Pomerânia)</option>
                            <option value="staffordshire bull terrier">Staffordshire Bull Terrier</option>
                            <option value="weimaraner">Weimaraner</option>
                            <option value="west highland white terrier">West Highland White Terrier</option>
                            <option value="yorkshire terrier">Yorkshire Terrier</option>
                    </select>
                </div>

                <div class="col-sm-3">
                    <small>Pelo</small>
                    <select name="pelo" class="form-control">
                        <option>Selecione um pelo</option>
                            <option value="curto">Curto</option>
                            <option value="medio">Médio</option>
                            <option value="longo">Longo</option>
                            <option value="sem pelo">Sem pelo</option>
                    </select>
                    
                </div>
                


                <div class="col-sm-3">
                    <small>Cor</small>
                    <select name="cor" class="form-control">
                        <option>Selecione uma cor...</option>
                            <option value="branco">Branco</option>
                            <option value="preto">Preto</option>
                            <option value="marrom">Marrom</option>
                            <option value="caramelo">Caramelo</option>
                            <option value="cinza">Cinza</option>
                            <option value="bicolor">Bicolor (2 cores)</option>
                            <option value="tricolor">Tricolor (3 cores)</option>
                    </select>
                </div>

            </div>

            <div class="row mt-4">
                <div class="col-sm-3">
                    <small>Porte</small>
                    <select name="porte" class="form-control">
                        <option>Selecione um porte...</option>
                            <option value="pequeno">Pequeno</option>
                            <option value="medio">Médio</option>
                            <option value="grande">Grande</option>
                            <option value="extra grande">Extra grande</option>
                    </select>
                </div>

                <div class="col-sm-3">
                    <small>Peso<font color="red">*</font></small>
                    <input type="text" name="peso" class="form-control" placeholder="Peso (kg)" required>
                </div>

                <div class="col-sm-3">
                    <small>Sexo<font color="red">*</font></small> 
                    <select name="sexo" class="form-control" required>
                        <option>Selecione um sexo...</option>
                            <option value="macho">Macho</option>
                            <option value="femea">Fêmea</option>
                    </select>
                </div>

                <div class="col-sm-3">
                    <small>Data de Nascimento<font color="red">*</font></small>
                    <input type="date" name="data_nascimento" class="form-control" placeholder="Data de nascimento" required>
                </div>
            </div>

            <div class="row mt-4">
                <small>Temperamento<font color="red">*</font></small>
                <div class="col-sm-6">
                    <select name="temperamento" class="form-control">
                        <opt    ion>Selecione um temperamento...</option>
                            <option value="docil">Dócil</option>
                            <option value="agressivo">Agressivo</option>
                            <option value="arisco">Arisco</option>

                    </select>
                </div>

                <br>

                <div class="col-sm-6">
                    <small class="mt-4">Sociável com<font color="red">*</font></small>
                    <select name="sociavel" class="form-control" required>
                        <option>Selecione uma opção...</option>
                            <option value="animais">Sociável com animais</option>
                            <option value="criancas">Sociável com crianças</option>
                            <option value="idosos">Sociável com idosos</option>
                            <option value="todos">Sociável com todos</option>
                            <option value="nao-sociavel">Não Sociável</option>
                    </select>
                </div>
            </div>

            <hr>

            <div class="row mt-4">
                <div class="col-sm-12 text-center">
                    <input type="reset" class="btn btn-danger" value="Cancelar">
                    <input type="submit" class="btn btn-success" value="Cadastrar pet">
                </div>
            </div>
        </form>
        </div>

    </body>
</html>