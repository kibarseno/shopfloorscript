<?php
$servername = "localhost";
$username = "shopfloor_audit";
$password = "DbSchottInosaka@2022";
$dbname = "sfa_mobile";
date_default_timezone_set("Asia/Bangkok");
$dateNow = date('dmY');
$dateYesterday = date('dmY', strtotime("-1 days"));
$dateYesterdayQuery = date('Y-m-d', strtotime("-1 days"));

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully - Please Wait Data Collecting";

$fileNameWrite = "imageBefore.csv";
$fileWrite = fopen($fileNameWrite, "w");

$fileNameRead = "imageBeforeRequest.csv";
$fileRead = fopen($fileNameRead, "r");

$dataArr = array();

while (! feof($fileRead)) {
    $dataArr[$x] = fgetcsv($fileRead, 0, ';');
    $sql = "select image_id from inspection_images where image_type = 'BEFORE' AND inspection_id = '" . $dataArr[$x][0] . "'";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $imageID = $row["imageid"];
    }
    copy("C:/apps/shopfloor_images/Inspection/$imageID.jpg", "C:/export/OneDrive/shopfloor/image/$imageID.jpg");
    fwrite($fileWrite, $imageID . PHP_EOL);
}
fclose();
$conn->close();
