<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Calculadora</title>

    <link rel="stylesheet" href="/calculadora/calculadora.css"/>
</head>

<body>

<div class="calculator">

    <h1>Calculadora</h1>

    <form id="calculadora" method="get" action="resultado.php">

        <label for="numero1">
            Número 1
        </label>

        <input
            type="number"
            id="numero1"
            name="numero1"
            step="any"
            required
        >

        <label for="numero2">
            Número 2
        </label>

        <input
            type="number"
            id="numero2"
            name="numero2"
            step="any"
            required
        >

        <label for="operacao">
            Operação
        </label>

        <select id="operacao" name="operacao">
            <option value="somar">+</option>
            <option value="subtrair">-</option>
            <option value="multiplicar">*</option>
            <option value="dividir">/</option>
            <option value="elevar">**</option>
        </select>

        <button type="submit">
            Calcular
        </button>

    </form>
</div>
</body>
</html>
