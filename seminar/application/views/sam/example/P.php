<?php
$cars = array("Volvo", "BMW", "Toyota");
rsort($cars);

$clength = count($cars);
for($x = 0; $x < $clength; $x++) {
	$num = count($cars[$x]);
    echo $cars[$x];
    echo "<br>";
    echo "จำนวน $num";
    echo "<br>";
}
?>
----------------------------------------------------
<?php 
echo "<br>";
	$num1 = 2;
	$num2 = 4;
echo "เลขยกกำลัง : ";
	echo (pow($num1, $num2));
echo "<br>";

?>