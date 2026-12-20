<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

//PHP library and PHP global settings files to include
require __DIR__.'/../../Settings/Settings.php';
require __DIR__.'/../AM/Server/AJAXManagerServer.php';

//Database Authentication and database selection variables
$DB_HOST = $mysqlDataBaseDetails['DB_HOST'];
$DB_USER = $mysqlDataBaseDetails['DB_USER'];
$DB_PASSWORD = $mysqlDataBaseDetails['DB_PASS'];
$DB_NAME = $mysqlDataBaseDetails['DB_NAME'];
 
$authObj = new AJAXManagerServer($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME, "PHPScriptAuth", "");
$authenticated = $authObj->Authenticate("Fetch Dealer Name");
$dealers = "";

if($authenticated) {
	$q = $authObj->Query("");
	
	$db_Conn = mysqli_connect($mysqlDataBaseDetails['DB_HOST'],
							  $mysqlDataBaseDetails['DB_USER'],
							  $mysqlDataBaseDetails['DB_PASS'],
							  $mysqlDataBaseDetails['DB_NAME']);
	if(mysqli_error($db_Conn)) {
	}
	else {
		$params = ($q."%");
		$binds = "s";
		$sql = "SELECT DISTINCT DealerName FROM UKDealers where DealerName LIKE ? AND Active=1";
		$stmt = $db_Conn->prepare($sql);
		$stmt->bind_param($binds, $params);
		$stmt->execute();
		$result = $stmt->get_result();
		$rows = $result->fetch_all(MYSQLI_ASSOC);

		if(count($rows) > 0) {
			$dealers = implode("+", array_column($rows, "DealerName"));
		}

		/*foreach ($rows as $row) {
			if (!empty($row['DealerName'])) {
        		$dealers .= $row['DealerName'] . "+";
    		}
		}
		if($dealers != "") { $dealers = rtrim($dealers, "+"); }*/
	} 
}

echo $authObj->Response($dealers);

?>