<h1>Практичсекая работа - Функции массивов</h1>
<h2>Задание 1</h2>
<?php
$numbers = [10,11,22,33,0,55];
echo 'Массив выглядил так:' . '<br>';
foreach ($numbers as $number){
    echo $number, ' ';
}
echo '<br>';
$zero = array_search(0, $numbers); //Поиск элемента
$output = array_slice($numbers, 0, $zero); // Выбирает срез массива
echo 'Массив стал выглядить так:' . '<br>';
foreach ($output as $number){
    echo $number, ' ';
}
?>
<h2>Задание 2</h2>
<?php
$numbers = [2,2,3,2];
echo 'Массив выглядит так:' . '<br>';
foreach ($numbers as $number){
    echo $number, ' ';
}
echo '<br>';
echo 'Перемножение элементов массива - ' . array_product($numbers); //Возвращает произведение в виде целого числа или числа с плавающей точкой
?>
<h2>Задание 3</h2>
<?php
$numbers = [-3,-1,-10,1,3];
echo 'Массив выглядил так:' . '<br>';
foreach ($numbers as $number){
    echo $number, ' ';
}
$sorted = $numbers;
asort($sorted); //Сортирует массив в порядке возрастания, сохраняя ассоциацию индексов
$minKey = array_key_first($sorted); //Получает первый ключ массива
$maxKey = array_key_last($sorted); //Получает последний ключ массива
[$numbers[$minKey], $numbers[$maxKey]] = [$numbers[$maxKey], $numbers[$minKey]];
echo '<br>' . 'Массив стал выглядить так:' . '<br>';
foreach ($numbers as $number){
    echo $number, ' ';
}
?>
<h2>Задание 4</h2>
<?php
$numbers = [0,11,202,0,33,0,55,0];
$zeroIndices = [];
echo 'Массив выглядил так:' . '<br>';
foreach ($numbers as $number){
    echo $number, ' ';
}
echo '<br>';
echo '0 находится под индексами:' . '<br>';
$zeroIndices = array_keys($numbers, 0, true); //Возвращает все или некоторое подмножество ключей массива
print_r($zeroIndices); 
?>
<h2>Задание 5</h2>
<?php
$numbers = [10, 0, 25, 0, -5, 42, 0];
echo 'Массив выглядил так:' . '<br>';
print_r($numbers);
$numbers = array_filter($numbers, function ($n) { //Фильтрация массива
    return $n !== 0;
});
echo '<br> А теперь:';
print_r($numbers);
?>
<h2>Задание 6</h2>
<?php
$numbers = [0 => 10, 2 => 25, 4 => -5, 5 => 42];   //массив, получившийся в 5 задании
echo 'Массив выглядил так:' . '<br>';
print_r($numbers);
echo '<br>';
$res = array_values($numbers); //возвращает значения массива array и индексирует массив с результатами целочисленными ключами.
echo 'Массив стал выглядить так:' . '<br>';
print_r($res);
?>
<h2>Задание 7</h2>
<?php
$numbers = [10, 3, 25, 8, -5, 42, 7, 12];
function nechet($a) {
    return $a % 2 != 0;
}
$oddNumbers = array_filter($numbers, 'nechet'); //Фильтрация массива
$percent = (count($oddNumbers) / count($numbers)) * 100;
echo "Нечетные числа составляют: $percent%";
?>
<h2>Задание 8</h2>
<?php
$numbers = [10.6, 2.1, 3.5, 4.2, 5.3, 6.4, 7.2, 8.9];
echo 'Массив выглядил так:' . '<br>';
foreach ($numbers as $number){
    echo $number, ' ';
}
echo '<br>';
function isPrime($i) {
    if ($i < 2) {
        return false;
    }
    for ($d = 2; $d * $d <= $i; $d++) {
        if ($i % $d == 0) {
            return false;
        }
    }
    return true;
}
$keys = array_keys($numbers); //Возвращает все или некоторое подмножество ключей массива
$primeKeys = array_filter($keys, 'isPrime'); //Фильтрация массива
$primeElements = array_intersect_key($numbers, array_flip($primeKeys)); //array_intersect_key() возвращает из массива array элементы с общими для каждого массива ключами.array_flip() возвращает массив (array) наоборот, то есть ключи массива array становятся значениями, а значения массива array становятся ключами.
$sum = array_sum($primeElements); //Вычисляет сумму значений массива
echo "Сумма элементов с простыми индексами: $sum";
?>