<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <header class="titulo text-center">
        <h1>Pizzaria</h1>
    </header>

    <div class="container mt-5 ">


        <div class="formulario">


            <div class="row">
                <div class="col-3"></div>
                <div class="col-6 ">

                    <div class="card ">
                        <div class="card-header text-center">formulario</div>

                        <form action="php.php" method="POST">

                            <div class="nomeCliente mb-3">


                                <label class="form-check-label">NOME</label>
                                <input type="text" name="nome" class="form-control" required>
                            </div>

                            <div class="sabores mb-3">
                                <p class="h4">Sabores</p>

                                <select name="sabor" class="form-select">

                                    <option value="mussarela">Mussarela</option>
                                    <option value="bacon">Bacon</option>
                                    <option value="quatroQueijo">Quatro queijo</option>
                                    <option value="modaCasa">Moda da casa</option>
                                </select>
                            </div>


                            <div class="tamanhoPizza mb-3">
                                <p class="h4">Tamanho</p>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tamanho" value="grande">
                                    <label class="form-check-label" for="grande">Grande</label> <br>

                                    <input class="form-check-input" type="radio" name="tamanho" value="media">
                                    <label class="form-check-label" for="grande">Média</label> <br>

                                    <input class="form-check-input" type="radio" name="tamanho" value="pequena">
                                    <label class="form-check-label" for="grande">Pequena</label> <br>
                                </div>
                            </div>


                            <div class="adicionais mb-3">

                                <p class="h4">Adicionais</p>

                                <div class="form-check ">
                                    <input class="form-check-input" type="checkbox" name="adicionais[]" value="bacon">
                                    <label class="form-check-label" for="checkChecked">Bacon</label><br>

                                    <input class="form-check-input" type="checkbox" name="adicionais[]" value="milho">
                                    <label class="form-check-label" for="checkChecked">Milho</label><br>

                                    <input class="form-check-input" type="checkbox" name="adicionais[]" value="queijo">
                                    <label class="form-check-label" for="checkChecked">Queijo</label><br>
                                </div>
                            </div>


                            <div class="quantidade mb-3">
                                <label class="form-label">Quantidade</label>
                                <input type="number" name="quantidade" class="form-control" min="1" max="10" value="1">
                            </div>



                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary">Enviar Pedido</button>
                            </div>






                        </form>


                    </div>

                </div>

            </div>


            <div class="col-3"></div>















        </div>




    </div>







</body>

</html>