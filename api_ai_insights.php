<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function fetch_json(string $url): ?array
{
    // ====== أول محاولة باستخدام cURL ======
    if (function_exists('curl_init')) {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: Mozilla/5.0'
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response !== false && $httpCode < 400) {
            $decoded = json_decode($response, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
    }

    // ====== fallback باستخدام file_get_contents ======
    $context = stream_context_create([
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: Mozilla/5.0\r\n"
        ]
    ]);

    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        return null;
    }

    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : null;
}

function find_trace(array $chart, string $namePart): ?array
{
    if (!isset($chart['data']) || !is_array($chart['data'])) {
        return null;
    }

    foreach ($chart['data'] as $trace) {
        if (!is_array($trace) || !isset($trace['name'])) continue;

        if (stripos((string)$trace['name'], $namePart) !== false) {
            return $trace;
        }
    }

    return null;
}

function last_numeric_value(?array $trace): ?float
{
    if (!$trace || !isset($trace['y']) || !is_array($trace['y'])) {
        return null;
    }

    foreach (array_reverse($trace['y']) as $value) {
        if (is_numeric($value)) {
            return (float)$value;
        }
    }

    return null;
}

function last_x_date(?array $trace): ?string
{
    if (!$trace || !isset($trace['x']) || !is_array($trace['x']) || count($trace['x']) === 0) {
        return null;
    }

    return (string)$trace['x'][count($trace['x']) - 1];
}

function to_short_date(?string $date): string
{
    if (!$date) return 'latest period';

    try {
        $dt = new DateTime($date);
        return $dt->format('D, M j');
    } catch (Exception $e) {
        return 'latest period';
    }
}

function extract_summary_metrics(?array $summaryTable): array
{
    $metrics = [
        'Maximum Temperature' => null,
        'Minimum Temperature' => null,
        'Highest Daily Rainfall' => null,
        'Average Humidity' => null,
    ];

    if (
        !$summaryTable ||
        !isset($summaryTable['data'][0]['cells']['values']) ||
        !is_array($summaryTable['data'][0]['cells']['values']) ||
        count($summaryTable['data'][0]['cells']['values']) < 2
    ) {
        return $metrics;
    }

    $names = $summaryTable['data'][0]['cells']['values'][0];
    $values = $summaryTable['data'][0]['cells']['values'][1];

    $limit = min(count($names), count($values));

    for ($i = 0; $i < $limit; $i++) {
        $key = trim((string)$names[$i]);
        if (array_key_exists($key, $metrics)) {
            $metrics[$key] = (string)$values[$i];
        }
    }

    return $metrics;
}

function parse_number(?string $text): ?float
{
    if (!$text) return null;

    if (preg_match('/-?\d+(?:\.\d+)?/', $text, $m)) {
        return (float)$m[0];
    }

    return null;
}

// ====== API Calls ======
$tempSeries   = fetch_json('https://hagermaher-climate-charts.hf.space/api/temp-series');
$dailyCombo   = fetch_json('https://hagermaher-climate-charts.hf.space/api/rain-temp-daily');
$monthlyCombo = fetch_json('https://hagermaher-climate-charts.hf.space/api/rain-temp-monthly');
$summaryTable = fetch_json('https://hagermaher-climate-charts.hf.space/api/summary-table');

// ====== Extract Data ======
$tempMaxTrace     = find_trace($tempSeries ?? [], 'T2M_MAX');
$rainDailyTrace   = find_trace($dailyCombo ?? [], 'Precipitation');
$tempDailyTrace   = find_trace($dailyCombo ?? [], 'Temperature');
$rainMonthlyTrace = find_trace($monthlyCombo ?? [], 'Rain');
$tempMonthlyTrace = find_trace($monthlyCombo ?? [], 'Temp');

$latestTemp       = last_numeric_value($tempDailyTrace) ?? last_numeric_value($tempMaxTrace);
$latestRain       = last_numeric_value($rainDailyTrace);
$latestDate       = last_x_date($tempDailyTrace) ?? last_x_date($tempMaxTrace);
$latestMonthRain  = last_numeric_value($rainMonthlyTrace);
$latestMonthTemp  = last_numeric_value($tempMonthlyTrace);

$summaryMetrics = extract_summary_metrics($summaryTable);
$avgHumidity    = parse_number($summaryMetrics['Average Humidity']);

// ====== Logic ======
if ($latestTemp === null) {
    $todaySummary = 'Weather data updated. Conditions are currently stable.';
    $wearAdvice = 'Light layers recommended.';
} elseif ($latestTemp >= 35) {
    $todaySummary = 'Very hot day ahead with strong sunshine.';
    $wearAdvice = 'Wear breathable clothes and stay hydrated.';
} elseif ($latestTemp >= 28) {
    $todaySummary = 'Warm day ahead with generally clear conditions.';
    $wearAdvice = 'Light layers recommended.';
} elseif ($latestTemp >= 20) {
    $todaySummary = 'Pleasant day ahead with mild temperatures.';
    $wearAdvice = 'A light top is enough for most of the day.';
} else {
    $todaySummary = 'Cool weather expected today.';
    $wearAdvice = 'Bring a light jacket, especially in the evening.';
}

if ($latestRain === null) {
    $rainAlert = 'Rain status unavailable.';
} elseif ($latestRain >= 20) {
    $rainAlert = 'Heavy rain risk today.';
} elseif ($latestRain >= 5) {
    $rainAlert = 'Rain expected today.';
} elseif ($latestRain > 0) {
    $rainAlert = 'Light rain possible.';
} else {
    $rainAlert = 'No rain expected.';
}

if ($avgHumidity !== null && $avgHumidity >= 70) {
    $aiTip = 'High humidity. Stay hydrated.';
} else {
    $aiTip = 'Use sunscreen outdoors.';
}

// ====== Output ======
echo json_encode([
    'status' => 'success',
    'design_payload' => [
        'header' => 'AI Insights',
        'insights' => [
            'summary' => $todaySummary,
            'what_to_wear' => $wearAdvice,
            'rain_alert' =>  $rainAlert,
            'ai_tip' => $aiTip,
        ]
    ],
    'meta' => [
        'source_date' => to_short_date($latestDate),
        'latest_temp_c' => $latestTemp,
        'latest_rain_mm' => $latestRain,
        'avg_humidity' => $avgHumidity,
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>