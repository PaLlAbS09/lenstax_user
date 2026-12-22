<?php
    $dbhost = 'localhost';
    $dbuser = 'lenstaxuser_lead_crm_user';
    $dbpass = 'Q%QU[$gRiyGV@#$%^(*&^%)';    
    $dbname = 'lenstaxuser_leadcrm_db';

    // make a connection to mysql here
    $conn3 = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);    
    mysqli_set_charset($conn3,"utf8");

    //Some Default Values For Project
    date_default_timezone_set('Asia/Kolkata');
    $whenadded=$datetime=date('Y-m-d H:i:s');
    $ip_address=$ip=$_SERVER['REMOTE_ADDR'];
?>     