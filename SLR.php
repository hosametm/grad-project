<?php
include 'API.php';
function slr($t_avg){ 
    $h0=100;
    $beta=0.00025;
    $t_ref=23;
    $deltaT=$t_avg-$t_ref;
    $deltaH=$h0*$beta*$deltaT;
    return $deltaH;
}
$t_avg = $result['prediction']*100 ?? 0;
$slr_result = slr($t_avg);
echo "<h3>Impact Engine Results</h3>";
echo "<br>";
echo "Predicted Temperature: " . $t_avg . " °C<br>";
echo "Estimated Sea Level Rise: " . $slr_result . " meters";
?>