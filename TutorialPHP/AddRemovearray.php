<?php


$a=["kkk",7.88,"jjj","bbb",55];  

array_push($a, "khadija", "fatima");             //PUSH METHOD  //Add element end of array
print_r ($a);
echo "<br>";

array_pop ($a);                                //pop method //remove end element
print_r ($a);
echo "<br>";


$ab=["kkk",7.88,"jjj","bbb",55]; 
array_splice($ab, -2);                           //splice //remove elements //-2 means last 2 
print_r ($ab);                                      //remove last multiple elements
echo "<br>";













?>