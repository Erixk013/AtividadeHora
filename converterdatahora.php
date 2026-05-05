<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Conversor de Data/Hora</title>
</head>
<body>

<form method="post">
    Data e Hora:
    <input type="datetime-local" name="datahora" required><br><br>

    Escolha o país:
    <select name="timezone">
        <option value="America/Sao_Paulo">Brasil</option>
        <option value="America/New_York">EUA</option>
        <option value="Europe/London">Inglaterra</option>
        <option value="Asia/Tokyo">Japão</option>
    </select><br><br>

    <button type="submit">Converter</button>
</form>

<?php
if ($_POST) {
    $datahora = $_POST['datahora'];
    $timezone = $_POST['timezone'];

    $data = new DateTime($datahora, new DateTimeZone("America/Sao_Paulo"));
    $data->setTimezone(new DateTimeZone($timezone));

    echo "<p>Data convertida: " . $data->format("d/m/Y H:i:s") . "</p>";
}
?>

</body>
</html>