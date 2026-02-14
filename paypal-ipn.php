<?php
namespace Listener;

require "core.php";

require('PaypalIPN.php');

use PaypalIPN;

$ipn = new PaypalIPN();

// Use the sandbox endpoint during testing.
//$ipn->useSandbox();
$verified = $ipn->verifyIPN();
if ($verified) {
    // The IPN is verified, process it
	
    $item_name = $_POST['item_name'];
    $item      = strstr($item_name, '-', true);
    $pieces    = explode(' - ', $item_name);
    $username  = array_pop($pieces);
    $txn_id    = $_POST['txn_id'];
    $date      = date("d F Y");
    $time      = date("H:i");
    
    // ✅ FIXED: Using prepared statements to prevent SQL injection
    $stmt = $mysqli->prepare("SELECT * FROM `paid_services` WHERE `service`=? LIMIT 1");
    $stmt->bind_param("s", $item);
    $stmt->execute();
    $result_sv = $stmt->get_result();
    $countsv = $result_sv->num_rows;
    $stmt->close();
    
    $stmt = $mysqli->prepare("SELECT * FROM `players` WHERE `username`=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result_svu = $stmt->get_result();
    $countsvu = $result_svu->num_rows;
    $stmt->close();
    
    if ($countsv > 0 && $countsvu > 0) {
        $rowsv  = $result_sv->fetch_assoc();
        $rowsvu = $result_svu->fetch_assoc();
        
        $service_id     = $rowsv['id'];
        $service_type   = $rowsv['type'];
        $service_amount = $rowsv['amount'];
        $plr_id         = $rowsvu['id'];
        
        if ($service_type == 'getmoney') {
            // ✅ FIXED: Using prepared statement for UPDATE
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money+? WHERE `username`=?");
            $stmt->bind_param("is", $service_amount, $username);
            $stmt->execute();
            $stmt->close();
            
            // ✅ FIXED: Using prepared statement for INSERT
            $stmt = $mysqli->prepare("INSERT INTO `payments` (player_id, service_id, txn_id, date, time) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisss", $plr_id, $service_id, $txn_id, $date, $time);
            $stmt->execute();
            $stmt->close();
            
        } elseif ($service_type == 'getgold') {
            $stmt = $mysqli->prepare("UPDATE `players` SET gold=gold+? WHERE `username`=?");
            $stmt->bind_param("is", $service_amount, $username);
            $stmt->execute();
            $stmt->close();
            
            $stmt = $mysqli->prepare("INSERT INTO `payments` (player_id, service_id, txn_id, date, time) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisss", $plr_id, $service_id, $txn_id, $date, $time);
            $stmt->execute();
            $stmt->close();
            
        } elseif ($service_type == 'energyrefill') {
            $stmt = $mysqli->prepare("UPDATE `players` SET energy='100' WHERE `username`=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->close();
            
            $stmt = $mysqli->prepare("INSERT INTO `payments` (player_id, service_id, txn_id, date, time) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisss", $plr_id, $service_id, $txn_id, $date, $time);
            $stmt->execute();
            $stmt->close();
            
        } elseif ($service_type == 'vip') {
            $stmt = $mysqli->prepare("UPDATE `players` SET `role`='VIP' WHERE `username`=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->close();
            
            $stmt = $mysqli->prepare("INSERT INTO `payments` (player_id, service_id, txn_id, date, time) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisss", $plr_id, $service_id, $txn_id, $date, $time);
            $stmt->execute();
            $stmt->close();
        }
        
    }
}

//Reply with an empty 200 response to indicate to paypal the IPN was received correctly.
header("HTTP/1.1 200 OK");

@$ref = $_SERVER['HTTP_REFERER'];
if (strpos($ref, 'paypal.com') !== false) {
    echo 'Purchase verified!';
    echo '<br />The resource is received.';
	echo '<meta http-equiv="refresh" content="1; url=home.php" />';
}

echo '<meta http-equiv="refresh" content="1; url=home.php" />';
?>
