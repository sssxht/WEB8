
<?php

$url = "http://lab.vntu.org/api-server/lab8.php";

$params = [
    "user" => "student",
    "pass" => "p@ssw0rd"
];

$fullUrl = $url . "?" . http_build_query($params);

// Отримання JSON
$response = @file_get_contents($fullUrl);

// Перетворення JSON у PHP-об'єкти
$data = false;

if ($response !== false) {
    $data = json_decode($response);
}

// Резервні дані, якщо API недоступне
if ($data === null || $data === false) {

    $message = "Використовуються резервні дані";
    $status = "offline";

    $data = [
        (object)[
            "id" => 1,
            "name" => "Іван Петренко",
            "age" => 20,
            "city" => "Вінниця"
        ],
        (object)[
            "id" => 2,
            "name" => "Марія Коваленко",
            "age" => 19,
            "city" => "Київ"
        ],
        (object)[
            "id" => 3,
            "name" => "Олександр Шевченко",
            "age" => 21,
            "city" => "Львів"
        ]
    ];

} else {
    $message = "Дані успішно отримано з REST API";
    $status = "online";
}

// Перетворення об'єкта в масив
if (is_object($data)) {
    $data = (array)$data;
}

// Об'єднання записів в один масив
$people = [];

foreach ($data as $item) {
    if (is_object($item)) {
        $people[] = $item;
    } elseif (is_array($item)) {
        $people[] = (object)$item;
    }
}

?>

<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pink People | Лабораторна №8</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fff0f5, #fce4ec, #f8bbd0);
            min-height: 100vh;
            padding: 50px 20px;
            color: #59404b;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header .icon {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 34px;
            color: #c45c83;
            margin-bottom: 10px;
        }

        .header p {
            color: #997383;
            font-size: 16px;
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(190, 100, 140, 0.13);
        }

        .card-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .card-title h2 {
            color: #b94f78;
            font-size: 23px;
        }

        .status {
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .online {
            background: #e4f7ed;
            color: #39845d;
        }

        .offline {
            background: #fff0f4;
            color: #c45c83;
        }

        .info {
            background: #fff2f7;
            border-left: 4px solid #e78eae;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #94677b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f7c5d8;
            color: #87445e;
            padding: 16px;
            font-size: 14px;
            font-weight: 600;
        }

        th:first-child {
            border-radius: 12px 0 0 0;
        }

        th:last-child {
            border-radius: 0 12px 0 0;
        }

        td {
            padding: 17px 16px;
            border-bottom: 1px solid #f7e3eb;
            font-size: 14px;
        }

        tr:hover td {
            background: #fff5f8;
        }

        .number {
            color: #d4779a;
            font-weight: bold;
        }

        .person-name {
            font-weight: 600;
            color: #9e4f70;
        }

        .city {
            background: #fff0f5;
            color: #bd6387;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #b48699;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .card {
                padding: 20px 14px;
            }

            .header h1 {
                font-size: 27px;
            }

            th, td {
                padding: 12px 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <div class="icon">🌸</div>
        <p>Лабораторна робота №8 · REST API та JSON</p>
    </header>

    <main class="card">

        <div class="card-title">
            <h2>Список людей</h2>

            <span class="status <?= $status ?>">
                <?= $status === "online" ? "● API підключено" : "● Резервний режим" ?>
            </span>
        </div>

        <div class="info">
            🌷 <?= htmlspecialchars($message) ?>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>№</th>
                        <th>ID</th>
                        <th>Ім'я</th>
                        <th>Вік</th>
                        <th>Місто</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($people as $index => $person): ?>

                        <tr>
                            <td class="number">
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string)($person->id ?? "")) ?>
                            </td>

                            <td class="person-name">
                                <?= htmlspecialchars((string)($person->name ?? "")) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string)($person->age ?? "")) ?>
                            </td>

                            <td>
                                <span class="city">
                                    <?= htmlspecialchars((string)($person->city ?? "")) ?>
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </main>

    <footer class="footer">
        Made with ♡ · PHP & JSON
    </footer>

</div>

</body>
</html>
