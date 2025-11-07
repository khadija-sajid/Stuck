<?php

$age=18;
if ($age >= 18) {     //if else Condition....
  echo "young";
}else {
    echo "child";
}

////////////////////////////////////////////////////

$name="<br> Sadia";
if ($name=="khadija") {
    echo "My name is $name";
}else {
    echo "$name is not present";
}
  
////////////////////////////////////////////////////
echo "<br>";

$percent=10;
if ($percent >= 80) {
    echo "Grade A";
}elseif ($percent >=60) {      //else if
   echo "Grade B";
}elseif ($percent>=30) {
     echo "Grade c";
}else {
     echo "Grade F (FAIL)";
}

////////////////////////////////////////////////////

echo"<br>";

$fvtcolor="Pink";
switch ($fvtcolor) {
    case 'Pink':
       echo "pink color";
        break;
    case 'Orange':
       echo "Orange color";
        break;
    case 'White':                      //SWITCH case (multiple conditions)
       echo "White color";
        break;
    case 'Blue':
       echo "Blue color";
        break;
    case 'Black':
       echo "Black color";
        break;
    default:
       echo "NOT a color";
        break;
}

/////////////////////////////////////////////////////////////////
echo "<br>";

$aa=10;
$bb=20;
if ($aa==10 && $bb==30) {         //AND
   echo "True";                //logical operators
}else {
    echo "False";
}

echo "<br>";

if ($aa==10 or $bb==30) {           ///OR
   echo "True";
}else {
    echo "False";
}

echo "<br>";

if ( !($aa==10)) {           ///Not    $aa!=10  aisy b likh sakty hn
   echo "True";
}else {
    echo "False";
}

echo "<br>";

 if ($aa==10 xor $bb==20) {           ///Xor
   echo "True";
}else {
    echo "False";
}












?>