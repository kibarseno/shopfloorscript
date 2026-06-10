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





//$sql = "SELECT * FROM inspection WHERE DATE(date_input) = '$dateYesterdayQuery' OR DATE(date_closed) = '$dateYesterdayQuery' OR DATE(date_confirm_closed) = '$dateYesterdayQuery'";
/* $sql = "SELECT  
    a.id AS id, 
    a.title AS title, 
    a.description AS description, 
    b.name AS topic, 
    c.name AS category, 
    a.location AS location, 
    a.recommendation AS recommendation, 
    a.action AS action, 
    d.name AS status, 
    a.request_date AS request_date,
    e.full_name AS user_input, 
    e.department AS user_input_dept, 
    a.date_input AS date_input, 
    f.full_name AS user_pic,  
    f.department AS user_pic_dept, 
    a.date_confirm AS date_confirm, 
    a.date_closed AS date_closed, 
    a.date_confirm_closed AS date_confirm_closed, 
    a.confirm_closed_by_system AS confirm_closed_by_system, 
    g.image_id AS image_before, 
    h.image_id AS image_after
FROM inspection a
LEFT JOIN topic b ON a.topic_id=b.id
LEFT JOIN category c ON a.category_id=c.id
LEFT JOIN inspection_status d ON a.status_id=d.id
LEFT JOIN user e ON a.user_input_id=e.id
LEFT JOIN user f ON a.user_pic_id=f.id
LEFT JOIN LATERAL (
    SELECT image_id 
    FROM inspection_images 
    WHERE a.id=inspection_id AND image_type='BEFORE' 
    LIMIT 1
) g ON TRUE
LEFT JOIN LATERAL (
    SELECT image_id 
    FROM inspection_images 
    WHERE a.id=inspection_id AND image_type='AFTER' 
    LIMIT 1
) h ON TRUE"; */

$myfile = fopen("C:/export/inspection$dateNow.csv", "w") or die("Unable to open file!");
$sql = "SELECT * FROM inspection";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
	// output data of each row  
	while ($row = $result->fetch_assoc()) {
		$data1 = $row["id"];
		$data2 = $row["title"];
		$data3 = $row["description"];
		$data4 = $row["topic_id"];
		$data5 = $row["category_id"];
		$data6 = $row["location"];
		$data7 = $row["recommendation"];
		$data8 = $row["action"];
		$data9 = $row["status_id"];
		$data10 = $row["request_date"];
		$data11 = $row["user_input_id"];
		$data12 = $row["date_input"];
		$data13 = $row["user_pic_id"];
		$data14 = $row["date_confirm"];
		$data15 = $row["date_closed"];
		$data16 = $row["date_confirm_closed"];
		$data17 = $row["confirm_closed_by_system"];

		if (isset($data2)) {
			$data2 = trim(preg_replace('/\s+/', ' ', $data2));
		}
		if (isset($data3)) {
			$data3 = trim(preg_replace('/\s+/', ' ', $data3));
		}
		if (isset($data4)) {
			$data4 = trim(preg_replace('/\s+/', ' ', $data4));
		}
		if (isset($data7)) {
			$data7 = trim(preg_replace('/\s+/', ' ', $data7));
		}
		if (isset($data8)) {
			$data8 = trim(preg_replace('/\s+/', ' ', $data8));
		}

		if (isset($data2)) {
			$data2 = str_replace(";", "", $data2);
		}
		if (isset($data3)) {
			$data3 = str_replace(";", "", $data3);
		}
		if (isset($data6)) {
			$data6 = str_replace(";", "", $data6);
		}
		if (isset($data7)) {
			$data7 = str_replace(";", "", $data7);
		}
		if (isset($data8)) {
			$data8 = str_replace(";", "", $data8);
		}

		if (isset($data2)) {
			$data2 = str_replace("'", "", $data2);
		}
		if (isset($data3)) {
			$data3 = str_replace("'", "", $data3);
		}
		if (isset($data6)) {
			$data6 = str_replace("'", "", $data6);
		}
		if (isset($data7)) {
			$data7 = str_replace("'", "", $data7);
		}
		if (isset($data8)) {
			$data8 = str_replace("'", "", $data8);
		}

		$txt = "$data1;$data2;$data3;$data4;$data5;$data6;$data7;$data8;$data9;$data10;$data11;$data12;$data13;$data14;$data15;$data16;$data17\n";
		fwrite($myfile, $txt);
	}
}


fclose($myfile);

rename("C:/export/inspection$dateNow.csv", "C:/export/OneDrive/shopfloor/inspection$dateNow.csv");



$myfile = fopen("C:/export/inspectionImage.csv", "w") or die("Unable to open file!");
$sql = "SELECT * FROM inspection_images";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
	// output data of each row  
	while ($row = $result->fetch_assoc()) {
		$data1 = $row["inspection_id"];
		$data2 = $row["image_id"];
		$data3 = $row["image_type"];

		$txt = "$data1;$data2;$data3\n";
		fwrite($myfile, $txt);
	}
}


fclose($myfile);

rename("C:/export/inspectionImage.csv", "C:/export/OneDrive/shopfloor/inspectionImage.csv");


$myfile = fopen("C:/export/inspectionTopic.csv", "w") or die("Unable to open file!");
$sql = "SELECT * FROM topic";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
	// output data of each row  
	while ($row = $result->fetch_assoc()) {
		$data1 = $row["id"];
		$data2 = $row["name"];

		$txt = "$data1;$data2\n";
		fwrite($myfile, $txt);
	}
}


fclose($myfile);

rename("C:/export/inspectionTopic.csv", "C:/export/OneDrive/shopfloor/inspectionTopic.csv");

$myfile = fopen("C:/export/inspectionCategory.csv", "w") or die("Unable to open file!");
$sql = "SELECT * FROM category";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
	// output data of each row  
	while ($row = $result->fetch_assoc()) {
		$data1 = $row["id"];
		$data2 = $row["name"];

		$txt = "$data1;$data2\n";
		fwrite($myfile, $txt);
	}
}


fclose($myfile);

rename("C:/export/inspectionCategory.csv", "C:/export/OneDrive/shopfloor/inspectionCategory.csv");

$myfile = fopen("C:/export/inspectionStatus.csv", "w") or die("Unable to open file!");
$sql = "SELECT * FROM inspection_status";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
	// output data of each row  
	while ($row = $result->fetch_assoc()) {
		$data1 = $row["id"];
		$data2 = $row["name"];

		$txt = "$data1;$data2\n";
		fwrite($myfile, $txt);
	}
}


fclose($myfile);

rename("C:/export/inspectionStatus.csv", "C:/export/OneDrive/shopfloor/inspectionStatus.csv");


$myfile = fopen("C:/export/inspectionUser.csv", "w") or die("Unable to open file!");
$sql = "SELECT * FROM user";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
	// output data of each row  
	while ($row = $result->fetch_assoc()) {
		$data1 = $row["id"];
		$data2 = $row["username"];
		$data3 = $row["full_name"];
		$data4 = $row["department"];

		$txt = "$data1;$data2;$data3;$data4\n";
		fwrite($myfile, $txt);
	}
}

$conn->close();
fclose($myfile);

rename("C:/export/inspectionUser.csv", "C:/export/OneDrive/shopfloor/inspectionUser.csv");
