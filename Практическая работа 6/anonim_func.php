<h1>Анонимные функции</h1>
<h2>Задача 1</h2>
<?php
$nums = [22,31,548,81,91];
$res = array_filter($nums, function($num){  //фильтрация
    return $num % 2 === 0;
});
if (!$res) {
    echo 'В массиве нет четных чисел.';
} else {
    print_r($res);
}
?>
<h2>Задача 2</h2>
<?php
$nums = [2,3,5,8,9];
$res = array_map(function($num){   //Применение callback-функцию к элементам массива
    return $num ** 3;
}, $nums);
var_dump($res);
?>
<h2>Задача 3</h2>
<?php
$nums = [2,3,5,8,9];
$sum = array_reduce($nums, function($res, $num){ //Получение суммы элементов
    return $res + $num;
}, 0);
$pro = array_reduce($nums, function($res, $num){ //Получение произведения элементов
    return $res * $num;
}, 1);
$arith = $sum / count($nums); 
$geom = $pro ** (1 / count($nums));
echo 'Среднее арифметическое: ' . $arith . '<br>';
echo 'Среднее геометрическое: ' . $geom;
?>
<h2>Задача 4</h2>
<?php
$students = [['name' => 'Вася', 'birth' => 2005, 'height' => 175],['name' => 'Рома', 'birth' => 2006, 'height' => 179], ['name' => 'Петя', 'birth' => 2007, 'height' => 169],['name' => 'Иван', 'birth' => 2008, 'height' => 170]];
$res = array_filter($students, function($a){ //Фильтрация массива
    return $a['height'] > 170;
});
var_dump($res);
?>
<h2>Задача 5</h2>
<?php
$nums = [2,-3,5,-8,9, 0, 0];
$negative = 0;
$zero = 0;
$pozitiv = 0;
$count = array_reduce($nums, function($res, $n) use (&$negative, &$zero, &$pozitiv){  //Получение одного значения
    if ($n < 0){
        $negative += 1;
    }
    if ($n > 0){
        $pozitiv += 1;
    }
    if ($n == 0){
        $zero += 1;
    }
    return 'Отрицательных -'. $negative . ' Положительных - '. $pozitiv . ' Нулей -  '. $zero;
});
echo $count;
?>
<h2>Задача 6</h2>
<?php
$nums = [2,3,543,88,10];
$k = 10;
$countM = 0;
$countB = 0;
$countR = 0;
$count = array_reduce($nums, function($res, $num) use (&$k, &$countM, &$countB, &$countR){  //Получение одного значения
    if ($num<$k){
        $countM +=1;
    }
    if ($num>$k){
        $countB +=1;
    }
    if ($num==$k){
        $countR +=1;
    }
    return "Чисел больших $k - $countB, Чисел меньших $k - $countM, Чисел равных $k - $countR";
});
echo $count;
?>
<h2>Задача 7</h2>
<?php
$nums = [0,-2,4,5,2,30,543,80,10,12,16,2,4];
$m = 2;
$l = 5;
$n = 50;
$count = array_reduce(
    array_filter($nums, function($num) use (&$m, &$l, &$n){  //фильтрация
        return $num%$m===0 && $num>=$l && $num<=$n;
    }),
    function ($res){
        return $res+1;
    }
);
echo $count;
?>
<h2>Задача 8</h2>
<?php
$nums = [0,-2,4,5,2,30,543,80,10,12,16,2,4];
$ind = array_filter(array_keys($nums), function($i){
})
?>
<h2>Задача 9</h2>
<?php

?>