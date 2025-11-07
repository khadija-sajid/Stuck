

<?php

echo "<table border=1 style='border-collapse:collapse'>";
$tab=[
[1,"khadija", 27827],
[2, "Fatima", 76322],
[3, "Hinata", 37768]
];

for ($i=0; $i < count($tab); $i++) { 

  echo "<tr>";

  for ($j=0; $j < count ($tab[$i]); $j++) { 

    echo "<td>";
    echo $tab[$i][$j];
    echo "</td>";

    
  }
  echo "<tr>";
}

echo "</table>";




















?>