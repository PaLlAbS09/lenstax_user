<?php  
    $dbhost = 'localhost';
    $dbuser = 'root';  
    $dbpass = '';    
    $dbname = 'lenstaxuser_testcrm'; 

    // make a connection to mysql here
   try {
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

    if (!$conn) {
        error_log('Database Connection Error: ' . mysqli_connect_error());
        return;
    }

    mysqli_set_charset($conn, "utf8");

} catch (Throwable $e) {
    error_log('Database Connection Exception: ' . $e->getMessage());
    $conn = null;
    return;
}
    //Some Default Values For Project
    date_default_timezone_set('Asia/Kolkata');
    $whenadded=$datetime=date('Y-m-d H:i:s');
    $ip_address=$ip=$_SERVER['REMOTE_ADDR'];

    //Object Creation Of Function
    include "functionAnkush.php";
    $function = new commonFunctionAnkush; 

    /* USER ROLE ARRAY */ 
    $res = mysqli_query($conn,"SELECT * FROM user_roles WHERE `role_id`='".$_SESSION['userDataLenstaxCrm']['user_role']."'");  
    $user_roles=array();
    if($res)
    {
        while ($us_roles = mysqli_fetch_object($res))
        {   
            array_push($user_roles, $us_roles->module_id);
        }
    } 
    $selectWalletHeader = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
    $rowWalletHeader = mysqli_fetch_array($selectWalletHeader);
    /* USER ROLE ARRAY */ 
?>   