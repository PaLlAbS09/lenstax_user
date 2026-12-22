 <?php
    $dbhost = 'localhost';
    $dbuser = 'lenstaxuser_agent_crm_user'; 
    $dbpass = 'FX#e#xNWsN^A%$#%$hgvj';    
    $dbname = 'lenstaxuser_agent_crm';

    // make a connection to mysql here
    $conn1 = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);  
    mysqli_set_charset($conn1,"utf8");

    //Some Default Values For Project
    date_default_timezone_set('Asia/Kolkata');
    $whenadded=$datetime=date('Y-m-d H:i:s');
    $ip_address=$ip=$_SERVER['REMOTE_ADDR'];
?>     