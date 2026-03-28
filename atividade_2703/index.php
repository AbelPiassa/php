<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Atividade/ 20/03</title>
</head>

<body>

    <h1>Faça seu pedido de doces</h1>

    <form method="post">
        <label for="name">nome</label>
        <input type="name" name="nomes"><br> <br>

        <label for="name">Variedades</label>
        <select name="select">
            <option value="">Doce de leite</option>
            <option value="Pacoquinha">Pacoquinha</option>
            <option value="chocolDoce de leiteate">chocolate</option>
        </select> <br><br>

        <input class="form-check-input" type="radio" name="radioDefault" id="unidade">
        <label class="form-check-label" for="radioDefault1">
            Unidade
        </label> 
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault" id="atacado" checked>
            <label class="form-check-label" for="radioDefault2">
                Atacado
            </label><br><br>

            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                <label class="form-check-label" for="checkDefault">
                    embalagem de papel
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="checkChecked" checked>
                <label class="form-check-label" for="checkChecked">
                    embalagem de plastico
                </label> <br><br>
            </div>

            <label for="name">quantidade</label>
            <input type="number" name="quantidade" step="0.1"><br><br>

    </form>
</body>

</html>