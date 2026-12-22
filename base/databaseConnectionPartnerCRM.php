<?php
    $dbhost = 'localhost';
    $dbuser = 'lenstaxuser_partner_crm_user';
    $dbpass = '0[W4E0zJwZ{l';    
    $dbname = 'lenstaxuser_partner_crm';

    // make a connection to mysql here
    $conn2 = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname); 
    mysqli_set_charset($conn2,"utf8");

    //Some Default Values For Project
    date_default_timezone_set('Asia/Kolkata');
    $whenadded=$datetime=date('Y-m-d H:i:s');
    $ip_address=$ip=$_SERVER['REMOTE_ADDR'];
?>     