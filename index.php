

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="calculadora.php" method="POST">
     <pre>
        <Label for="num1">Numero 1:</Label>
        <input type="number" name="num1"> 
        <label for="num2">Numero 2:</label>
        <input type="number" name="num2">
            <select name="operacao" >
                <option value="adicao">+</option>
                <option value="subtracao">-</option>
                <option value="mutiplicacao">*</option>
                <option value="divisao">/</option>
            </select>
        <input type="submit" value="Enviar">
        <input type="reset" value="Limpar">
        <label for="resultado">
        </label>
    </form>

</body>
</html>