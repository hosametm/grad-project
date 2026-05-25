<?php
if ($_SERVER['REQUEST_METHOD']=='POST'){
    $user_features = [
    (float)($_POST['year'] ?? 0),
    (float)($_POST['day'] ?? 0),
    (float)($_POST['RH2M'] ?? 0),
    (float)($_POST['PRECTOTCORR'] ?? 0),
    (float)($_POST['ALLSKY_SFC_SW_DWN'] ?? 0)
];
$data = ["features" => $user_features];
include 'API.php';
$predicted_temp = $result['prediction']*100 ?? 0;
$final_output = [
    "status" => "success",
    "input_data" => $user_features,
    "ai_prediction" => [
        "temperature" => round($predicted_temp,2),
        "unit" => "Celsius"
    ]
];
$js_output=json_encode($final_output, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>