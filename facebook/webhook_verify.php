<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
$request_body = file_get_contents('php://input');

  $token = "test_webhook_lenstax";
  $challenge = $_REQUEST['hub_challenge'];
  $verify_token = $_REQUEST['hub_verify_token'];
  
  if ($token = $verify_token) {
      http_response_code(200);
    echo $challenge;
     
  }
  include '../config/database.php';
  $sql = "INSERT INTO `facebook_lead`(`request`, `timestamp`) VALUES ('$request_body','$whenadded')";
  mysqli_query($conn,$sql) or die (mysqli_error($conn));
  
  $data = json_decode($request_body);
  $lead_id = $data[0]->lead_id;
  $name= $data[0]->name;
  $email = $data[0]->email;
  $mobile_number = $data[0]->mobile_number;
  
  $ins_lead = "INSERT INTO `lead`(`lead_id`, `lead_name`, `lead_number`, `lead_email`, `lead_location`, `lead_status`, `whenadded`) VALUES ('$lead_id','$name','$mobile_number','$email','Facebook','Open','$whenadded')";
  mysqli_query($conn, $ins_lead) or die (mysqli_error($conn));

?>