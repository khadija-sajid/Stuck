<?php


//Type Casting
$a=5;                            //int
var_dump($a);  echo "<br>";

$a =(string)53344;                   //str
echo $a;
var_dump($a); echo "<br>";

$a =(bool)0;                   //bool
echo $a;
var_dump($a); echo "<br>";


$a =(string)true;                   //str
echo $a;
var_dump($a);  echo "<br>";

$b=4.4;
var_dump($b);
$b=(int)$b;
var_dump($b); echo "<br>";


$b=876;
var_dump($b);
$b=(array)$b;
var_dump($b); echo "<br>";

$x=["khadija"];
var_dump($x);                       //array to string conversion NI HO SAKTI
$b=(string)$x;
var_dump($x); echo "<br>";


$xx="khadija";
var_dump($xx);                  //string to array coversion  HOSAKTI HA        
$b=(array)$xx;
var_dump($xx); echo "<br>";



?>