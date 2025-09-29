<html>
<?php 
$my_var = $_POST['my_i'];
echo "Number of iterators: ".$my_var ."<br />"; 

for ($i=0; $i<$my_var; $i++){
   echo "Iteration nº $i <br />";
   echo "<br>";
   echo "<img src='http://localhost:8080/download.jpeg'  >";

}

echo "<p> End of script </p>";
?>


</html>