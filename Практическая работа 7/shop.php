<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>26 вариант Интернет магазин Видеоигры</title>
</head>
<body>
    <h1>Интернет магазин Видеоигры</h1>
    <h3>Задание 1</h3>
    <?php
    $array = [
        ['name' => 'Ready or Not', 'category' => 'shooters', 'price' => 1600, 'brand' => 'VOID Interactive', 'imageUrl' => 'img/read.webp', 'stock' => true, 'offer' => 'нет'],
        ['name' => 'Cities: Skylines', 'category' => 'simulator', 'price' => 599, 'brand' => 'Colossal Order', 'imageUrl' => 'img/city.webp', 'stock' => true, 'offer' => '10%'],
        ['name' => 'The Talos Principle', 'category' => 'puzzle', 'price' => 1100, 'brand' => 'Croteam', 'imageUrl' => 'img/orig.webp', 'stock' => true, 'offer' => 'нет'],
        ['name' => 'Stray', 'category' => 'adventures', 'price' => 1269, 'brand' => 'BlueTwelve', 'imageUrl' => 'img/stray.webp', 'stock' => true, 'offer' => 'нет'],
        ['name' => 'The Secret of Monkey Island', 'category' => 'adventures', 'price' => 525, 'brand' => 'LucasArts', 'imageUrl' => 'img/monkey.webp', 'stock' => true, 'offer' => 'нет'],
        ['name' => 'Stardew Valley', 'category' => 'simulator', 'price' => 299, 'brand' => 'ConcernedApe', 'imageUrl' => 'img/star.webp', 'stock' => false, 'offer' => 'нет'],
        ['name' => 'The Witness', 'category' => 'puzzle', 'price' => 699, 'brand' => 'Thekla', 'imageUrl' => 'img/witness.webp', 'stock' => true, 'offer' => '50%'],
        ['name' => 'DayZ', 'category' => 'shooters', 'price' => 2790, 'brand' => 'Bohemia Interactive', 'imageUrl' => 'img/dayZ.webp', 'stock' => true, 'offer' => '15%'],
        ['name' => 'The Last of Us', 'category' => 'adventures', 'price' => 2100, 'brand' => 'Naughty Dog', 'imageUrl' => 'img/theLast.webp', 'stock' => true, 'offer' => 'нет'],
        ['name' => 'Cyberpunk 2077', 'category' => 'shooters', 'price' => 1490, 'brand' => 'CD Projekt Red', 'imageUrl' => 'img/cyber.webp', 'stock' => true, 'offer' => '70%']
    ];
    var_dump($array);
    ?>
    <h3>Задание 2</h3>
    <?php
    foreach ($array as $item) {
        echo $item['name'] . ' - ' . $item['category'] . ' - ' . $item['brand'] . ' - ' . $item['price'] . 'р<br>';
    }
    ?>
    <h3>Задание 3</h3>
    <?php
    echo '<table border="1" cellpadding="5" cellspacing="0">'; 
    echo '<tr>';
    echo '<th>Наименование</th>';
    echo '<th>Категория</th>';
    echo '<th>Бренд</th>';
    echo '<th>Цена</th>';
    echo '</tr>';
    foreach ($array as $item) {
        echo '<tr>';
        echo '<td>' . $item['name'] . '</td>';
        echo '<td>' . $item['category'] . '</td>';
        echo '<td>' . $item['brand'] . '</td>';
        echo '<td>' . $item['price'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    ?>
    <h3>Задание 4</h3>
    <form action="">
        <p>Введите категорию -</p>
        <input name="category">
        <input type="submit" value="Отправить">
    </form>
    <?php
    $categories = ['puzzle', 'adventures', 'simulator', 'shooters', 'rpg'];
    if(isset($_GET['category'])){
        $category = $_GET['category'];
        if (!in_array($category, $categories)) {
            echo 'Ничего не найдено';
        } else {
            $found = false;
            foreach ($array as $item) {
                if ($item['category'] == $category) {
                    echo $item['name'] . ' - ' . $item['category'] . ' - ' . $item['brand'] . ' ' . $item['price'] . 'р<br>';
                    $found = true;
                }
            }
            if (!$found) {
                echo 'В категории пока нет товаров';
            }
        }
    }
    ?>
    <h3>Задание 5</h3>
    <form action="">
        <p>Введите наименование товара - </p>
        <input name="name">
        <input type="submit" value="Отправить">
    </form>
    <?php
    if (isset($_GET['name'])) {
        $name = $_GET['name'];
        $found = false;
        foreach ($array as $item) {
            if ($item['name'] == $name) {
                echo '<div>';
                echo '<h4>' . $item['name'] . '</h4>';
                echo '<img src="' . $item['imageUrl'] . '" width="100">';
                if ($item['offer'] != 'нет') {
                    echo '<p>Акция: ' . $item['offer'] . '</p>';
                }
                if ($item['stock'] == false) {
                    echo '<p>Нет на складе</p>';
                }
                echo '<p>Цена: ' . $item['price'] . 'р</p>';
                echo '</div>';
                $found = true;
                break;
            }
        }
        if (!$found) {
            echo 'Ничего не найдено';
        }
    }
    ?>
    <h3>Задание 6</h3>
    <?php
    $sorterd = $array;
    usort($sorterd, function ($a, $b) {
    return $a['price'] <=> $b['price'];  //<=>сравнивает по алфавиту+сравнивает в три стороны больше меньше или равно
    });
        echo '<table border="1" cellpadding="5" cellspacing="0">'; 
    echo '<tr>';
    echo '<th>Наименование</th>';
    echo '<th>Категория</th>';
    echo '<th>Бренд</th>';
    echo '<th>Цена</th>';
    echo '</tr>';
    foreach ($sorterd as $item) {
        echo '<tr>';
        echo '<td>' . $item['name'] . '</td>';
        echo '<td>' . $item['category'] . '</td>';
        echo '<td>' . $item['brand'] . '</td>';
        echo '<td>' . $item['price'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    ?>
    <h3>Задание 7</h3>
    <?php
    $sorterd7 = $sorterd;
    $categories = ['puzzle', 'adventures', 'simulator', 'shooters'];
    foreach ($categories as $category) {
        echo '<h4>' . $category. ':' . '</h4>';
        foreach ($sorterd7 as $item) {
            if ($item['category'] == $category) {
                echo '<p>' . $item['name'] . ' - ' . $item['brand'] . ' ' . $item['price'] . ' р.</p>';
            }
        }
    }
    ?>
    <h3>Задание 8</h3>
    <?php
    $sorterd8 = $sorterd7;
    usort($sorterd8, function ($a, $b) {
        return $a['category'] <=> $b['category']; //<=> (spaceship) — оператор трёхстороннего сравнения (возвращает -1, 0 или 1); здесь сравнивает строки категорий по алфавиту
    });
    echo '<table border="1" cellpadding="5" cellspacing="0">'; 
    echo '<tr>';
    echo '<th>Наименование</th>';
    echo '<th>Категория</th>';
    echo '<th>Бренд</th>';
    echo '<th>Цена</th>';
    echo '</tr>';
    foreach ($sorterd8 as $item) {
        echo '<tr>';
        echo '<td>' . $item['name'] . '</td>';
        echo '<td>' . $item['category'] . '</td>';
        echo '<td>' . $item['brand'] . '</td>';
        echo '<td>' . $item['price'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    ?>
</body>
</html>
