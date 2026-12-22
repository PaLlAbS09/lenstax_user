<?php
    ob_start();
    session_start();
    if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    }
    else
    { 
        include 'base/databaseConnection.php';

        // Set the upload directory
        $uploadDir = 'invoice/'; // Adjust this path

        if (isset($_FILES['invoice'])) 
        {
            $file = $_FILES['invoice'];

            // Validate the file upload
            if ($file['error'] !== UPLOAD_ERR_OK) 
            {
                echo json_encode([
                    'success' => false,
                    'message' => 'File upload error.',
                    'error_code' => $file['error'],
                ]);
                exit;
            }

            // Sanitize the file name to remove any unwanted characters
            $fileName = basename($file['name']); // Replace unsafe characters
            $filePath = $uploadDir . $fileName;

            // Check if the file already exists
            if (file_exists($filePath)) 
            {
                echo json_encode([
                    'success' => false,
                    'message' => 'Invoice already uploaded.',
                    'file' => $fileName,
                ]);
                exit;
            }

            // Move the file to the upload directory
            if (move_uploaded_file($file['tmp_name'], $filePath)) 
            {
                echo json_encode(['success' => true, 'message' => 'File uploaded successfully.', 'file' => $fileName]);
            } 
            else 
            {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to move the uploaded file.',
                    'debug' => [
                        'tmp_name' => $file['tmp_name'],
                        'destination' => $filePath,
                        'error_code' => $file['error'],
                    ],
                ]);
            }
        } 
        else 
        {
            echo json_encode(['success' => false, 'message' => 'No file was uploaded.']);
        }
    }
?>