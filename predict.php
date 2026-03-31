<?php

if(isset($_FILES['waste_image'])){

    $image = $_FILES['waste_image']['tmp_name'];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "http://127.0.0.1:5000/predict");
    curl_setopt($ch, CURLOPT_POST, 1);

    $cfile = new CURLFile($image);

    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'file' => $cfile
    ]);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);

    curl_close($ch);

    $result = json_decode($response, true);

    echo "<h2>Prediction Result:</h2>";
    echo "<h3>" . $result['prediction'] . "</h3>";
}

?>
