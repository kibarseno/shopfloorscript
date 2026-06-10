<?php
echo "Processing synchronization please wait . . .\n";
$serverName = "SIDJK1S0024\SIDJK1S0024_NEW";
$uid = "sa";
$pwd = "sch0ttpp1@@@";
$databaseName = "shopfloor";

$connectionInfo = array(
    "UID" => $uid,
    "PWD" => $pwd,
    "Database" => $databaseName,
    "TrustServerCertificate" => true
);

/* Connect using SQL Server Authentication. */
$conn = sqlsrv_connect($serverName, $connectionInfo);

$fileName = "imageBeforeRequest.csv";
$file = fopen($fileName, "w");
$sql = "select top 10 [id] from inspection where [image_before] is null";
$result = sqlsrv_query($conn, $sql);
while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    fwrite($file, $row["id"] . PHP_EOL);
}

sqlsrv_close($conn);
fclose($file);
