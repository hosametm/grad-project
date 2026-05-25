<?php
include 'weather_db.php';
include 'connect.php';
$apikey = "101c91f75de14d9f85054558262202";
$default_city = "alex";

if($_SERVER['REQUEST_METHOD']=='POST'){
    $city=htmlspecialchars($_POST['city']?? $default_city);
    $url = "http://api.weatherapi.com/v1/current.json?key=$apikey&q=$city&aqi=yes";
$response = file_get_contents($url);
if ($response === FALSE) {
    die("CAN'T CONNECT TO WHETHER SERVER");
}

$data = json_decode($response, true);

if (isset($data['current'])) {
    $current = $data['current'];
    $location = $data['location'];
    $airquality=$current['air_quality'];
    $country=$location['country'] ;
    $city_name=$location['name'] ;
    $time=$location['localtime'];
    $temp_C=$current['temp_c'];
    $temp_f= $current['temp_f'];
    $humidity=$current['humidity'];
    $wind=$current['wind_kph'];
    $condition=$current['condition']['text'] ;
    $co=$airquality['co'];
    $no2=$airquality['no2'];
    $icon = $current['condition']['icon'];
   
    saveWeatherData($con, $country, $city_name,
     $time, $temp_C, $temp_f, $humidity, $wind, $condition, $co, $no2, $icon);


    $result = [
        "city"      => $city_name,
        "country"   => $country,
        "condition" => $condition,
        "time"      => $time,
        "temp_c"    => $temp_C,
        "temp_f"    => $temp_f,
        "humidity"  => $humidity,
        "wind"      => $wind,
        "CO"        => $co,
        "NO2"       => $no2,
        "icon"      => $icon 
    ];

    echo json_encode($result);
} 
else {
    echo "Error from API: " . ($data['error']['message'] ?? 'Unknown error');
}
}
?>
