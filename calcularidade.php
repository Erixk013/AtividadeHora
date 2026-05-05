<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Calcular Idade</title>
</head>
<body>

<form method="post">
    Data de nascimento:
    <input type="date" name="nascimento" required>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_POST) {
    $nascimento = new DateTime($_POST['nascimento']);
    $hoje = new DateTime();

    $diferenca = $hoje->diff($nascimento);

    echo "<p>Idade: {$diferenca->y} anos, {$diferenca->m} meses e {$diferenca->d} dias.</p>";
}
?>

</body>
</html>