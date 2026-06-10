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



//update image update 
$fileName = "C:\shopfloorsync\OneDrive\shopfloor\inspectionImage.csv";
$file = fopen($fileName, "r");

$dataArr = array();
$x = 0;
while (! feof($file)) {
    $dataArr[$x] = fgetcsv($file, 0, ';');
    $x++;
}
$processTruncate = "TRUNCATE TABLE image";
$stmtTruncate = sqlsrv_query($conn, $processTruncate);
foreach ($dataArr as $row) {
    if (isset($row[0])) {
        $inspectionId = "'$row[0]'";
        $imageId = "'$row[1]'";
        $imageType = "'$row[2]'";
        $processQuery = "INSERT INTO image ([inspectionId],[imageId],[imageType])VALUES($inspectionId,$imageId,$imageType)";
        $stmt = sqlsrv_query($conn, $processQuery);
    }
}

fclose($file);

rename("C:/shopfloorsync/OneDrive/shopfloor/inspectionImage.csv", "C:/shopfloorsync/synced/masterdata/inspectionImage.csv");




//update category update 
$fileName = "C:\shopfloorsync\OneDrive\shopfloor\inspectionCategory.csv";
$file = fopen($fileName, "r");

$dataArr = array();
$x = 0;
while (! feof($file)) {
    $dataArr[$x] = fgetcsv($file, 0, ';');
    $x++;
}
$processTruncate = "TRUNCATE TABLE category";
$stmtTruncate = sqlsrv_query($conn, $processTruncate);
foreach ($dataArr as $row) {
    if (isset($row[0])) {
        $id = "'$row[0]'";
        $name = "'$row[1]'";
        $processQuery = "INSERT INTO category ([id],[Name])VALUES($id,$name)";
        $stmt = sqlsrv_query($conn, $processQuery);
    }
}

fclose($file);

rename("C:/shopfloorsync/OneDrive/shopfloor/inspectionCategory.csv", "C:/shopfloorsync/synced/masterdata/inspectionCategory.csv");








//update status update 
$fileName = "C:\shopfloorsync\OneDrive\shopfloor\inspectionStatus.csv";
$file = fopen($fileName, "r");

$dataArr = array();
$x = 0;
while (! feof($file)) {
    $dataArr[$x] = fgetcsv($file, 0, ';');
    $x++;
}
$processTruncate = "TRUNCATE TABLE status";
$stmtTruncate = sqlsrv_query($conn, $processTruncate);
foreach ($dataArr as $row) {
    if (isset($row[0])) {
        $id = "'$row[0]'";
        $name = "'$row[1]'";
        $processQuery = "INSERT INTO status ([id],[Name])VALUES($id,$name)";
        $stmt = sqlsrv_query($conn, $processQuery);
    }
}

fclose($file);

rename("C:/shopfloorsync/OneDrive/shopfloor/inspectionStatus.csv", "C:/shopfloorsync/synced/masterdata/inspectionStatus.csv");



//update topic update 
$fileName = "C:\shopfloorsync\OneDrive\shopfloor\inspectionTopic.csv";
$file = fopen($fileName, "r");

$dataArr = array();
$x = 0;
while (! feof($file)) {
    $dataArr[$x] = fgetcsv($file, 0, ';');
    $x++;
}
$processTruncate = "TRUNCATE TABLE topic";
$stmtTruncate = sqlsrv_query($conn, $processTruncate);
foreach ($dataArr as $row) {
    if (isset($row[0])) {
        $id = "'$row[0]'";
        $name = "'$row[1]'";
        $processQuery = "INSERT INTO topic ([Id],[Name],[InspectorCanAction])VALUES($id,$name,0)";
        $stmt = sqlsrv_query($conn, $processQuery);
    }
}

fclose($file);

rename("C:/shopfloorsync/OneDrive/shopfloor/inspectionTopic.csv", "C:/shopfloorsync/synced/masterdata/inspectionTopic.csv");



//update user update 
$fileName = "C:\shopfloorsync\OneDrive\shopfloor\inspectionUser.csv";
$file = fopen($fileName, "r");

$dataArr = array();
$x = 0;
while (! feof($file)) {
    $dataArr[$x] = fgetcsv($file, 0, ';');
    $x++;
}
$processTruncate = "TRUNCATE TABLE user_data";
$stmtTruncate = sqlsrv_query($conn, $processTruncate);
foreach ($dataArr as $row) {
    if (isset($row[0])) {
        $id = "'$row[0]'";
        $username = "'$row[1]'";
        $fullname = "'$row[2]'";
        $department = "'$row[3]'";
        $processQuery = "INSERT INTO user_data ([id],[username],[full_name],[department])VALUES($id,$username,$fullname,$department)";
        $stmt = sqlsrv_query($conn, $processQuery);
    }
}

fclose($file);

rename("C:/shopfloorsync/OneDrive/shopfloor/inspectionUser.csv", "C:/shopfloorsync/synced/masterdata/inspectionUser.csv");





$fileName = "C:\shopfloorsync\OneDrive\shopfloor\inspection" . date("dmY") . ".csv";
$file = fopen($fileName, "r");

//$file = fopen("ins33pection05012025.csv", "r");

$dataArr = array();
$x = 0;
while (! feof($file)) {
    $dataArr[$x] = fgetcsv($file, 0, ';');
    $x++;
}

foreach ($dataArr as $row) {

    if (isset($row[0])) {
        $selectQuery = "SELECT TOP 1 [id] FROM inspection WHERE [id] = '$row[0]'";
        $stmtForCheck = sqlsrv_query($conn, $selectQuery);

        $statusID = 0;
        while ($rowCheckSql = sqlsrv_fetch_array($stmtForCheck, SQLSRV_FETCH_ASSOC)) {
            if ($rowCheckSql["id"] == $row[0]) {
                $statusID = 1;
            }
        }
    }



    if (isset($row[0])) {

        $idValue = "'$row[0]'";
        $titleValue = "'$row[1]'";
        $descValue = "'$row[2]'";

        //topicData
        $topicValue = "NULL";
        $selectTopic = "SELECT [Name] FROM [dbo].[topic] WHERE [Id] = '$row[3]'";
        $stmtForSelectTopic = sqlsrv_query($conn, $selectTopic);
        while ($rowSelectTopic = sqlsrv_fetch_array($stmtForSelectTopic, SQLSRV_FETCH_ASSOC)) {
            $topicName = $rowSelectTopic["Name"];
            if (isset($topicName)) {
                $topicValue = "'$topicName'";
            }
        }


        //categoryData
        $categoryValue = "NULL";
        $selectCategory = "SELECT [Name] FROM [dbo].[category] WHERE [Id] = '$row[4]'";
        $stmtForSelectCategory = sqlsrv_query($conn, $selectCategory);
        while ($rowSelectCategory = sqlsrv_fetch_array($stmtForSelectCategory, SQLSRV_FETCH_ASSOC)) {
            $CategoryName = $rowSelectCategory["Name"];
            if (isset($CategoryName)) {
                $categoryValue = "'$CategoryName'";
            }
        }

        $locationValue = "'$row[5]'";
        $recommendationValue = "'$row[6]'";
        $actionValue = "'$row[7]'";

        //statusData
        $statusValue = "NULL";
        $selectstatus = "SELECT [Name] FROM [dbo].[status] WHERE [Id] = '$row[8]'";
        $stmtForSelectstatus = sqlsrv_query($conn, $selectstatus);
        while ($rowSelectstatus = sqlsrv_fetch_array($stmtForSelectstatus, SQLSRV_FETCH_ASSOC)) {
            $statusName = $rowSelectstatus["Name"];
            if (isset($statusName)) {
                $statusValue = "'$statusName'";
            }
        }

        $requestdateValue = "NULL";
        if (isset($row[9])) {
            $requestdateValue = "'$row[9]'";
        }

        //inputuserData
        $userInputValue = "NULL";
        $userInputDeptValue = "NULL";
        $selectuserInput = "SELECT [full_name],[department] FROM [dbo].[user_data] WHERE [id] = '$row[10]'";
        $stmtForSelectuserInput = sqlsrv_query($conn, $selectuserInput);
        while ($rowSelectuserInput = sqlsrv_fetch_array($stmtForSelectuserInput, SQLSRV_FETCH_ASSOC)) {
            $userInputName = $rowSelectuserInput["full_name"];
            $userInputDept = $rowSelectuserInput["department"];
            if (isset($userInputName)) {
                $userInputValue = "'$userInputName'";
            }
            if (isset($userInputDept)) {
                $userInputDeptValue = "'$userInputDept'";
            }
        }

        $dateinputValue = "NULL";
        if (isset($row[11])) {
            $dateinputValue = "'$row[11]'";
        }


        //picData
        $userpicValue = "NULL";
        $userpicDeptValue = "NULL";
        $selectuserpic = "SELECT [full_name],[department] FROM [dbo].[user_data] WHERE [id] = '$row[12]'";
        $stmtForSelectuserpic = sqlsrv_query($conn, $selectuserpic);
        while ($rowSelectuserpic = sqlsrv_fetch_array($stmtForSelectuserpic, SQLSRV_FETCH_ASSOC)) {
            $userpicName = $rowSelectuserpic["full_name"];
            $userpicDept = $rowSelectuserpic["department"];
            if (isset($userpicName) || $userpicName != "" || $userpicName != " ") {
                $userpicValue = "'$userpicName'";
            }
            if (isset($userpicDept) || $userpicDept != "" || $userpicDept != " ") {
                $userpicDeptValue = "'$userpicDept'";
            }
        }

        $dateconfrimValue = "NULL";
        if ($row[13] != "") {

            $dateconfrimValue = "'$row[13]'";
        }

        $dateclosedValue = "NULL";
        if ($row[14] != "") {
            $dateclosedValue = "'$row[14]'";
        }

        $dateconfirmclosedValue = "NULL";
        if ($row[15] != "") {
            $dateconfirmclosedValue = "'$row[15]'";
        }

        $confirmclosedbysystemValue = "'$row[16]'";


        //imagebefore
        $imagebefore = "NULL";
        $selectimagebefore = "SELECT TOP 1 [imageId] FROM [dbo].[image] WHERE [inspectionId] = '$row[0]' AND [imageType] = 'BEFORE'";
        $stmtForSelectimagebefore = sqlsrv_query($conn, $selectimagebefore);
        while ($rowSelectimagebefore = sqlsrv_fetch_array($stmtForSelectimagebefore, SQLSRV_FETCH_ASSOC)) {
            $imagebeforeName = $rowSelectimagebefore["imageId"];
            if (isset($imagebeforeName)) {
                $imagebefore = "'$imagebeforeName'";
            }
        }

        //imageAFTER
        $imageafter = "NULL";
        $selectimageAFTER = "SELECT TOP 1 [imageId] FROM [dbo].[image] WHERE [inspectionId] = '$row[0]' AND [imageType] = 'AFTER'";
        $stmtForSelectimageAFTER = sqlsrv_query($conn, $selectimageAFTER);
        while ($rowSelectimageAFTER = sqlsrv_fetch_array($stmtForSelectimageAFTER, SQLSRV_FETCH_ASSOC)) {
            $imageAFTERName = $rowSelectimageAFTER["imageId"];
            if (isset($imageAFTERName)) {
                $imageafter = "'$imageAFTERName'";
            }
        }

        if ($statusID == 0) {
            $processQuery = "INSERT INTO dbo.inspection ([id],[title],[description],[topic],[category],[location],[recommendation],[action],[status],[request_date],[user_input],[date_input],[user_pic],[date_confrim],[date_closed],[date_confirm_closed],[confirm_closed_by_system],[image_before],[image_after])VALUES($idValue,$titleValue,$descValue,$topicValue,$categoryValue,$locationValue,$recommendationValue,$actionValue,$statusValue,$requestdateValue,$userInputValue,$dateinputValue,$userpicValue,$dateconfrimValue,$dateclosedValue,$dateconfirmclosedValue,$confirmclosedbysystemValue,$imagebefore,$imageafter)";
        } else {
            $processQuery = "UPDATE [dbo].[inspection] SET [title] = $titleValue,[description] = $descValue,[topic] = $topicValue,[category] = $categoryValue,[location] = $locationValue,[recommendation] = $recommendationValue,[action] = $actionValue,[status] = $statusValue,[request_date] = $requestdateValue,[user_input] = $userInputValue,[user_input_dept] = $userInputDeptValue,[date_input] = $dateinputValue,[user_pic] = $userpicValue,[user_pic_dept] = $userpicDeptValue,[date_confrim] = $dateconfrimValue,[date_closed] = $dateclosedValue,[date_confirm_closed] = $dateconfirmclosedValue,[confirm_closed_by_system] = $confirmclosedbysystemValue,[image_before] = $imagebefore,[image_after] = $imageafter WHERE [id] = $idValue";
            //$processQuery = "UPDATE [dbo].[inspection] SET [title] = $titleValue,[description] = $descValue,[topic] = $topicValue,[category] = $categoryValue,[location] = $locationValue,[recommendation] = $recommendationValue,[action] = $actionValue,[status] = $statusValue,[request_date] = $requestdateValue,[user_input] = $userInputValue,[user_input_dept] = $userInputDeptValue,[date_input] = $dateinputValue,[user_pic] = $userpicValue,[user_pic_dept] = $userpicDeptValue,[date_confrim] = $dateconfrimValue,[date_closed] = $dateclosedValue,[date_confirm_closed] = $dateconfirmclosedValue,[confirm_closed_by_system] = $confirmclosedbysystemValue WHERE [id] = $idValue";
            //$processQuery = "UPDATE [dbo].[inspection] SET [title] = $titleValue,[description] = $descValue,[topic] = $topicValue,[category] = $categoryValue,[location] = $locationValue,[recommendation] = $recommendationValue,[action] = $actionValue,[status] = $statusValue,[request_date] = $requestdateValue,[user_input] = $userInputValue,[user_input_dept] = $userInputDeptValue,[date_input] = $dateinputValue,[user_pic] = $userpicValue,[user_pic_dept] = $userpicDeptValue,[date_confrim] = $dateconfrimValue,[date_closed] = $dateclosedValue,[date_confirm_closed] = $dateconfirmclosedValue,[confirm_closed_by_system] = $confirmclosedbysystemValue,[image_before] = $imagebefore,[image_after] = $imageafter WHERE [id] = $idValue AND [status] != 'Confirmed Closed' ";
        }

        $stmt = sqlsrv_query($conn, $processQuery);
    }
}

fclose($file);
sqlsrv_close($conn);

rename("C:/shopfloorsync/OneDrive/shopfloor/inspection" . date("dmY") . ".csv", "C:/shopfloorsync/synced/inspection" . date("dmY") . ".csv");
echo "Done !!";
