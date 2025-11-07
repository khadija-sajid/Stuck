<?php

for ($i=1; $i<=10 ; $i++) { 
    echo "$i Hello <br>";                            //FOR LOOP
}

////////////////////////////////////////////

$table=90;
for ($a=1; $a<=10 ; $a++) { 
    echo "$table * $a = " . $table * $a;              //Tables FOR loop
   echo"<br>";
}

///////////////////////////////////////////////

for ($b=1; $b<=5 ; $b++) {                      //nested for loop
    for ($c=1; $c<=$b ; $c++) {                     //star                
        echo "*";
    }
    echo "<br>";
}

////////////////////////////////////////////////////

for ($d=1; $d<=10 ; $d++) { 
    
    echo "$d";
    echo "<br>";                                   //Break 
if ($d==6) {
    break;
    }

} echo "<br>"; 

////////////////////////////////////////////////////

for ($e=1; $e<=5 ; $e++) { 

if ($e==3) {
    continue;
}
    echo "$e";
    echo "<br>";                                    //Continue 
} echo "<br>"; 

//////////////////////////////////////////////

$f=1;
while ($f <= 6) {                         //while loop
    echo "$f";
    echo "<br>";
    $f++;
}echo "<br>";
 
////////////////////////////////////////////////////

$g=7;
while ($g > 0) {
    echo "$g";                              //decrement
    echo "<br>";
    $g--;
}echo "<br>";

/////////////////////////////////////////////
$h=1;
do {
   echo "$h khadija";
   echo"<br>";                                 //do-while increment
   $h++;
} while ($h <= 5);
echo "<br>";

////////////////////////////////////////////

$ll=5;
do {                                                 //do-while Decrement
   echo "$ll KHADIJA";
   echo"<br>";
   $ll--;
} while ($ll > 0);

//////////////////////////

//for EAch loop used in array 
                                                      

?>