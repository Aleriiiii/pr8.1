<?php
session_start();

$_SESSION["user"] = "Oleksandr";
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Суперглобальні змінні PHP</title>

    <style>
        body {
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            margin-bottom: 30px;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
        }

        th {
            background: #dddddd;
        }
    </style>
</head>

<body>

<h1>Суперглобальні змінні PHP</h1>

<?php

$superglobals = [
    '_SERVER' => $_SERVER,
    '_GET' => $_GET,
    '_POST' => $_POST,
    '_COOKIE' => $_COOKIE,
    '_SESSION' => $_SESSION,
    '_REQUEST' => $_REQUEST,
    '_ENV' => $_ENV
];

foreach ($superglobals as $name => $array) {

    echo "<h2>$$name</h2>";

    echo "<table>";
    echo "<tr>";
    echo "<th>Ключ</th>";
    echo "<th>Значення</th>";
    echo "</tr>";

    if (!empty($array)) {

        foreach ($array as $key => $value) {

            if (is_array($value)) {
                $value = implode(", ", $value);
            }

            echo "<tr>";
            echo "<td>$key</td>";
            echo "<td>$value</td>";
            echo "</tr>";
        }

    } else {

        echo "<tr>";
        echo "<td colspan='2'>Немає даних</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

</body>
</html>