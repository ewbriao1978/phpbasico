<?php

function celsiusParaFahrenheit($param){
    return ($param* 9/5) + 32;
}
// exemplo 
$celsiusInicial = -50;
$celsiusFinal = 50;

echo "<table>";
echo "<tr> <th> Celsius (C) </th> <th> Fahrenheit(F) </th> </tr>";
//echo "<tr> <td>  10  </td> <td> 20 </td> </tr> ";

for ($celsius=$celsiusInicial; $celsius<=$celsiusFinal ; $celsius++){
    $far = celsiusParaFahrenheit($celsius);
    echo "<tr> <td>".$celsius."</td> <td>".$far."</td></tr>";
}

echo "</table>";

?>