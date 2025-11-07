<?php

$a="khadija Sajid";           //string length count....  with spaces.... and start with 1 to ....
echo strlen($a);        echo "<br>";

$b=22;                        // check variable data type 
var_dump($b);           echo "<br>";


            //check all Date functions on google
echo date("d");         echo "<br>";             //DATE
echo date("l");         echo "<br>";             //DAY
echo date("m");         echo "<br>";              //MONTH
echo date("y");         echo "<br>";              //YEAR

// echo phpinfo();          echo "<br>";       //downloaded PHP related information ..version etc
    


$bb='gtffcfgfgc';              //check it's string or not..if its string then output is 1.....
echo is_string($bb);     echo "<hr>";        //...otherwise NO output
              
$cd=3636;                
echo is_int($cd);         echo "<hr>";
echo is_float($cd);        echo "<hr>";
echo is_bool($cd);         echo "<hr>";


echo rand();        echo "<br>";           //generate random numbers ...its RANDOM Function

echo "lmnop";        echo "<br>";
// die();        //die(); or die; ... both are same....eexecute imnop code and skip other
// exit;            //exit(); or exit; ... both are same....eexecute imnop code and skip other
echo "hijkl";            echo "<br>";


$st="step by step Code";           //break string with index to next words all
echo substr($st, -6);            //substring....start with 0 index s...and last e index is -1









?>