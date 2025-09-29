<?php

   
$consumo = floatval($_POST['consumo']);
$preco_kwh = floatval($_POST['preco_kwh']);

$calculo_total = $consumo * $preco_kwh;
echo " <h2> Consumo: ".$consumo."kWh</h2><br>" ;
echo " <h2> Preco por kWh: R$ ".$preco_kwh."</h2><br>";
echo " <h2> Total: R$ ".number_format($calculo_total, 2, ',', '.')."</h2><br>"; 
echo "<img width='30%' height='30%' src='https://www.npga.org/wp-content/uploads/2020/11/MattChester-Top10RiskyPropositionRushingToElectric-1024x683.jpg'>";

?>


