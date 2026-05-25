<?php
include_once 'API.php';
function erosion($t_avg){
    $t_ref=23;
    $deltaT=$t_avg-$t_ref;
    $k=1;
    $risk=($deltaT**2)/$k;
    return $risk;
}
$t_avg = $result['prediction']*100 ?? 0;
$erosion_result = erosion($t_avg);
echo "<h3>Impact Engine Results</h3>";
echo "<br>";
echo "Predicted Temperature: " . $t_avg . " °C<br>";
echo "costal erosion: " . $erosion_result. " meters";
?>