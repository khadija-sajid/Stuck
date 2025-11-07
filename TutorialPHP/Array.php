<?php      
     
     //array 2no trah se likh sakty hn                     //3 types array

$a=array("kkk",7.88,"jjj","bbb",55);    //index array //associative array //multidimension array
$b=["kkk",7.88,"jjj","bbb",55];

echo $a[0];   echo "<br>";              //array kabhi b variable k name se print full ni hota
echo $b[1];    echo "<br>";                           //variables k saath INDEX lgana parta ha


///////////////////////////////

echo count($a);  echo "<hr>";            //count all indexes in array.... 0 to 4 indexes

//////////////////////////////

$cc=["kkk",7.88,"jjj","bbb",55];
for ($i=0; $i < count($cc) ; $i++) { 
    echo "<h4 style='color:blue'>"  .$cc[$i].     "</h4>";
}
   echo "<br>"; 

/////////////////////////////////////

$dc=["kkk",7.88,"fff","hinata",55 , "khadija" ,"fatima"];
foreach ($dc as $jk) {                                      //forEach Loop used in array
    echo $jk;
    echo "<br>";
    if ($jk=="hinata") {
    //    break;        //break stop code....
   //continue;          //skip words.... but print in 28 line write... after the continue
    }
}

echo "<hr>";
////////////////////////////////////////////////

                          //   2)  ASSOCICATIVE ARRAY

$associative=[
    "name" => "khadija",       //key with element... name is key ...khadija is element
    "roll no" => 22,
    "city" => "khanpur"
];
echo $associative["name"];    echo "<br>";
echo $associative["city"];

echo "<hr>";

foreach ($associative as $key => $value) {
    echo $key. " is " . $value;
    echo "<br>";
    echo "<br>";
}

echo "<hr>";
 
////////////////////////////////////////////////////////////

                        // 3)  MULTI-DIMENSIONAL ARRAY

$users=[
       [1, "Hinata","USA"],
       [2, "Fatima", "Uk"],
       [3, "Khadija", "Pak"]
];
 echo "<pre>";
print_r($users);                   //print_r  karty hn isse..... echo ni hota yh
echo "</pre>";


for ($i=0; $i < count($users); $i++) { 
    // print_r ($users[$i]);
    // echo "<br>";
 for ($j=0; $j < count($users[$i]); $j++) { 
    echo $users[$i][$j];
     echo "<br>";
 }
}
  echo "<br>";
/////////////////////////////////////////////////////////////

                    //Multi-Dimensional associative Array

$jj=[
 ["name"=> "khadija" , "rollNo"=> 213, "age"=> 21],
 ["name"=> "Fatima" , "rollNo"=> 252, "age"=> 22],
 ["name"=> "Hinata" , "rollNo"=> 763, "age"=> 23]

];

foreach ($jj as $names) {
    foreach ($names as $key => $value) {
        echo  "$key is $value";
        echo "<br>";
    }  echo "<br>";   echo "<br>";
}






















?>