<?php
include 'connect.php';
function saveWeatherData($con, $country, $city_name, $time,$temp_C, $temp_f, $humidity,$wind, 
$condition, $co, $no2 ,$icon) {
    
    $sql = "INSERT INTO current_weather (country ,city, c_time,  temperature_c,
     temperature_f, humidity, wind, description, co, no2, icon) 
            VALUES ('$country', '$city_name', '$time', '$temp_C', '$temp_f', '$humidity', '$wind'
            ,'$condition', '$co', '$no2', '$icon')";
            
    return mysqli_query($con, $sql);
}
?>

   
 

    