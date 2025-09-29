<html>

<style>
table, th, td {
    border: 5px solid black;
    border-collapse: collapse;
}
</style>


<table style="width:100%">
  <tr>
    <th>Ferramenta</th>
    <th>Preço</th>
   
  </tr>


<?php
    
  $dados = array(
  	"chave_de_fenda" => 6.00,
  	"parafuso" => 0.40,
  	"alicate" => 12.00,
  	"multimetro" => 31.50
  	);
    
    
    foreach ($dados as $key => $value){

    	echo " <tr> <td>  $key </td> <td> $value </td> </tr>";
    }

?>

</table>

</html>