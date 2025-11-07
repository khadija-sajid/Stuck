<?php
function detail(){                                                       //Basic Function
    echo "Name: Khadija <br> Age: 21 <br> Nationality: Pakistan <hr>";
}
detail();                                                        
detail(); 

////////////////////////////////////////////////////////

function add(){
    echo "<h1>Student's Detail</h1>";
}
function detaill(){    
        add();                      
    echo "Name: Khadija <br> Age: 21 <br> Nationality: Pakistan <hr>";
}
detaill();                                                         

///////////////////////////////////////////////////////

 function sum($a , $b){
    echo $a + $b ,"<br>";
 }                                  //functions with parameters
sum(10,20);
sum(100,220);

function neww($name , $color){
   echo "<h1 style='color:$color'> $name </h1> ";
}
neww("khadija","pink");
neww("hinata","blue");
neww("Fatima","Orange");

////////////////////////////////////////////////////////////

                                        //Return Function (hamen Output deta ha)
function user(){                        //echo (result display karta ha)
    return "KHADIJA SAJID";
}
echo "<h1>Hello! My name is " .user(). "</h1>";

///////////////////////////////////////////////////////////

                   //Default Parameters (parameters or arguments..... both are same)
function fruits($nme,$clor="red"){        //color red is default 
    echo "This is $nme and its color is $clor <hr>"; 
}
fruits("apple");
 //agar hum yaha color dy b dty hn to yhi color print ho ga... warna default RED clr print ho ga

 /////////////////////////////////////////////////////////////////

      function one()  {       //Nested Function
     echo "ONE <br>";  //sb se pehly one()print ho ga phir two()...two phly nai hosakta print
    function two(){     //parent function phly hota ha print otherwise ERROR milta ha
        echo "TWO";
}
      }  

one();
two();                                 

////////////////////////////////////////////////////////////////
   function abc(){              //Variable function
          echo "<br> ABCDEFG ";     
   }                                
$a="abc";         //variable k ander function ko store karty hn... then call a variable not function
$a();

function bcd($a){          //call back function
 $a();                     

}
bcd($a);





?>