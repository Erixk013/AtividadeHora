<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tempo de Empresa</title>
</head>
<body>

<form method="post">
    Data de admissão:
    <input type="date" name="admissao" required><br><br>

    Data de demissão:
    <input type="date" name="demissao" required><br><br>

    <button type="submit">Calcular</button>
</form>

<?php
if ($_POST) {
    $admissao = new DateTime($_POST['admissao']);
    $demissao = new DateTime($_POST['demissao']);

    $tempo = $admissao->diff($demissao);

    echo "<p>Tempo trabalhado: {$tempo->y} anos, {$tempo->m} meses e {$tempo->d} dias.</p>";
}
?>

</body>
</html>