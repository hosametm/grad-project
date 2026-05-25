<?php
include 'SLR.php';
include 'costal_erosion_index.php';
$selection='';

$risk_type = $_POST['risk_type'] ?? ''; 
$user_features = [
    (float)($_POST['year'] ?? 0),
    (float)($_POST['day'] ?? 0),
    (float)($_POST['RH2M'] ?? 0),
    (float)($_POST['PRECTOTCORR'] ?? 0),
    (float)($_POST['ALLSKY_SFC_SW_DWN'] ?? 0)
];


if ($_SERVER['REQUEST_METHOD']== 'POST') {
    $data = ["features" => $user_features];
    include 'API.php';
    $predicted_temp = $result['prediction']*100 ?? 0;

    switch ($risk_type) {
        case 'SLR':
            $analysis = slr($predicted_temp);
            break;
            
        case 'COSTAL_EROSION':
            $analysis = erosion($predicted_temp);
            break;
            
            
        default:
            $analysis = "invalid data";
    }
} else {
    $result = "API Error: " . ($result['message']?? 'Unknown error');
}

$final_output = [
    "status" => "success",
    "input_data" => $user_features,
    "ai_prediction" => [
         "temperature" => round($predicted_temp,2),
        "unit" => "Celsius"
    ],
    "impact_engine" => [
        "type" => $risk_type,
        "analysis" => $result 
    ]
];
$js_output=json_encode($final_output, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

?>
