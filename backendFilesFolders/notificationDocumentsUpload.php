<?php 
    ob_start();
    session_start();
    if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>"; 
    }
    else 
    { 
        include 'databaseConnection.php';

        if(in_array(15, $user_roles) || in_array(16, $user_roles))
        {

            $notificationId = $_POST['notificationDocuments']; 
            $documentNames = $_POST['document_name'] ?? [];
            $files = $_FILES['document'] ?? null;
            $uploadDir =  "../notificationDocument/";

            for ($i = 0; $i < count($documentNames); $i++) 
            {
                $docName   = trim($documentNames[$i]);
                $origName  = $files['name'][$i]   ?? '';
                $tmpName   = $files['tmp_name'][$i] ?? '';
                $errCode   = $files['error'][$i]  ?? UPLOAD_ERR_NO_FILE;

                $kaboom = explode(".",$origName); 
                $ext = end($kaboom);
                $ext = strtolower($ext);

                if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf" || $ext=="docx" || $ext=="csv" || $ext=="xlsx" || $ext=="xls")
                {
                    $timestamp    = date('ymdhis');
                    $newFileName  = "{$notificationId}{$timestamp}".($i+1).".{$ext}";
                    $destination  = $uploadDir . $newFileName;

                    $upload = move_uploaded_file($tmpName,$destination);

                    if ($upload) 
                    {
                        $insertNotificationFile = mysqli_query($conn,"insert into notification_file set notification_id='".$notificationId."',file_details='".$docName."',file_name='".$newFileName."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date='".date("Y-m-d")."'");
                    }
                }
            }
            if($insertNotificationFile)
            {
                echo "<script>alert('Successfully Submitted !!!');location.href='../listNotification'</script>";
            }
            else
            {
                echo "<script>alert('Error In Files !!!');location.href='../listNotification'</script>";
            }
        }
        else
        {
            echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../listNotification'</script>";
        }
    }
?>