<form id="calculadora" method="get">

    <label for="numero1">
        Número 1
    </label>

    <input
        type="number"
        id="numero1"
        name="numero1"
        step="any"
        value="<?= $_GET["numero1"] ?? "" ?>"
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
        value="<?= $_GET["numero2"] ?? "" ?>"
        required
    >

    <label for="operacao">
        Operação
    </label>

    <select id="operacao" name="operacao">
        <option value="somar" <?= $_GET["operacao"]=='somar' ? "selected" : "" ?>>+</option>
        <option value="subtrair" <?= $_GET["operacao"]=='subtrair' ? "selected" : "" ?>>-</option>
        <option value="multiplicar" <?= $_GET["operacao"]=='multiplicar' ? "selected" : "" ?>>*</option>
        <option value="dividir" <?= $_GET["operacao"]=='dividir' ? "selected" : "" ?>>/</option>
        <option value="elevar" <?= $_GET["operacao"]=='elevar' ? "selected" : "" ?>>**</option>
    </select>

    <button type="submit">
        Calcular
    </button>

</form>
