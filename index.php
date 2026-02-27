<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица 12x12</title>
    <style>
        table {
            border-collapse: collapse;
        }
        td {
            width: 40px;
            height: 40px;
        }
        .black {
            background-color: black;
        }
        .white {
            background-color: white;
        }
        .green {
            background-color: green;
        }
    </style>
</head>
<body>

<table border="1">
<?php
for ($row = 0; $row < 12; $row++) {
    echo "<tr>";
    for ($col = 0; $col < 12; $col++) {

        // Если первая строка или первый столбец — зелёный
        if ($row == 0 || $col == 0) {
            echo "<td class='green'></td>";
        } 
        // Иначе шахматный порядок
        else {
            if (($row + $col) % 2 == 0) {
                echo "<td class='white'></td>";
            } else {
                echo "<td class='black'></td>";
            }
        }

    }
    echo "</tr>";
}
?>
</table>

</body>
</html>