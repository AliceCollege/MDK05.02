<h1>Анонимные функции</h1>
<h2>Применение callback</h2>
<?php 
$nums = [22,31,543,88,90];
$res = array_map(function($num){
    return $num ** 2;
}, $nums);
var_dump($res);
?>
<h2>Пример</h2>
<?php
$nums = [22,31,543,88,90];
$res = array_filter($nums, function($a){
    return $a < 30;
});
var_dump($res);
?>
<h2>Анонимные функции в переменных</h2>
<?php
$func = function($a){
    return $a ** 3;
};
echo $func(3);
?>
<h2>Захват внешних переменных переменных</h2>
<?php
$nums = [22,35,543,88,90];
$k = 2;
$res = array_filter($nums, function($num) use ($k){
    return $num % $k == 0;
});
var_dump($res);
?>