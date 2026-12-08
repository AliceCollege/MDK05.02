<h1>Функции для масссивов</h1>
<h2>Сливяние массивов - array_merge()</h2>
<?php
$nums = [1,2,3,4];
$nums2 = [4,3,2,1,0];
$res = array_merge($nums,$nums2);
var_dump($res);
?>
<h2>Замена ключей и значений местами - array_flip()</h2>
<?php
var_dump(array_flip($nums));
?>
<h2>Поиск элемента - array_search()</h2>
<?php
echo array_search(0, $res);
?>
<h2>Функция изменяющая массив - sort()</h2>
<?php
sort($nums);
var_dump($nums);
?>
<h2>Перемешивание массива массив - shuffle()</h2>
<?php
shuffle($nums);
var_dump($nums);
?>
<h2>Применение callback-функцию к элементам массива - array_map</h2> 
<?php
//callback - передача функции вместо параметра - ещё одну функцию, чтобы она вызвала нашу функцию
function double($a){
    return $a * 2;
}
var_dump(array_map('double', $nums));
?>
<h2>Фильтрация массива - array_filter()</h2> 
<?php
function isPositive($a){
    return $a > 0;
}
$nums3 = [4,-3,2,-1,0];
var_dump(array_filter($nums3, 'isPositive'))
?>
<h2>Получение одного значения - array_reduce()</h2>
<?php
function sum($summ, $a){
    return $summ+$a;
}
$nums4 = [1,1,1,2];
echo array_reduce($nums4, 'sum');
?>
<h2>Пользовательская сортировка - usort</h2>
<?php
$words = ['one', 'two', 'three', 'four'];
function compare ($a, $b){
    $la = strlen($a);
    $lb = strlen($b);
    if($la > $lb) return 1;
    elseif ($la < $lb) return 0;
    else return -1;
}
usort($words, 'compare');
print_r($words);
?>
<h2>Обычная сортировка </h2>
<?php
sort($words);
print_r($words);
?>
<h2>Применение функции к элементу - array_walk</h2>
<?php
function square(&$a, $i){
    $a **= 2;
}
$nums = [1,2,3,4];
array_walk($nums,'square');
print_r($nums);
?>