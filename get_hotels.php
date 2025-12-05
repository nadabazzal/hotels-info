<?php

$config = include 'config.php';

$apiKey = $config['API_KEY'];
$secret = $config['API_SECRET'];

$timestamp = time();
$signature = hash("sha256", $apiKey . $secret . $timestamp);

// API endpoint
$url = "https://api.test.hotelbeds.com/hotel-content-api/1.0/hotels?fields=all&language=ENG&from=1&to=30";

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Api-Key: $apiKey",
        "X-Signature: $signature",
        "Accept: application/json"
    ]
]);

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hotels List</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
    }
    .hotel-card {
        background: white;
        padding: 20px;
        width: 90%;
        margin: 20px auto;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .hotel-title {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #003580;
    }
    .hotel-images img {
        width: 220px;
        margin: 8px;
        border-radius: 6px;
        border: 1px solid #ddd;
    }
    .section-title {
        font-size: 18px;
        color: #333;
        margin-top: 15px;
        font-weight: bold;
    }
    .amenities span {
        background: #eee;
        padding: 5px 9px;
        margin: 3px;
        display: inline-block;
        border-radius: 5px;
    }
</style>
</head>
<body>

<?php

if (!empty($data['hotels'])) {

    foreach ($data['hotels'] as $hotel) {

        echo "<div class='hotel-card'>";

        // Name
        echo "<div class='hotel-title'>" . $hotel['name']['content'] . "</div>";

        // Category
        echo "<p><strong>Category: </strong>" . ($hotel['categoryName']['content'] ?? "N/A") . "</p>";

        // Address
        echo "<p><strong>Address: </strong>" . ($hotel['address']['content'] ?? "N/A") . "</p>";

        // Description
        if (!empty($hotel['description']['content'])) {
            echo "<div class='section-title'>Description:</div>";
            echo "<p>" . $hotel['description']['content'] . "</p>";
        }

        // Coordinates
        if (!empty($hotel['coordinates'])) {
            echo "<p><strong>Coordinates: </strong> Lat: " . $hotel['coordinates']['latitude'] .
                " | Lng: " . $hotel['coordinates']['longitude'] . "</p>";
        }

        // Amenities
        if (!empty($hotel['facilities'])) {
            echo "<div class='section-title'>Facilities:</div><div class='amenities'>";
           
            echo "</div>";
        }

        // Images
        if (!empty($hotel['images'])) {
            echo "<div class='section-title'>Images:</div>";
            echo "<div class='hotel-images'>";
            foreach ($hotel['images'] as $img) {
                $imgUrl = "https://photos.hotelbeds.com/giata/" . $img['path'];
                echo "<img src='$imgUrl' />";
            }
            echo "</div>";
        }

        echo "</div><br>";
    }

} else {
    echo "<h3>No hotels found.</h3>";
}

?>

</body>
</html>
