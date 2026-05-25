<?php
$data = array("features" => [2026, 4, 19, 0.5, 60]); 
$payload = json_encode($data);
$ch=curl_init('https://hagermaher-climate-change-ai.hf.space/predict');
//$ch = curl_init('http://127.0.0.1:5000/predict');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if($result['status'] == 'success') {
    echo "Temperature Prediction: " . $result['prediction'];
} else {
    echo "Error: " . $result['message'];
}
?>