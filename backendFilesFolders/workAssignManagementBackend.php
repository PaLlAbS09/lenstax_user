<?php
    ob_start();
    session_start();

    // Adjust the path to the database connection file as per your project structure
    include '../base/databaseConnection.php';

    if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") 
    {
        // Not logged in
        echo "Authentication error.";
        exit();
    }

    if (!in_array(131, $user_roles)) 
    {
        // Not authorized
        echo "Authorization error.";
        exit();
    }

    $role = isset($_POST['role']) ? $_POST['role'] : '';

    if ($role == 'addWorkDescription') 
    {
        $platforms = $_POST['platform'];
        $descriptions = $_POST['work_description'];
        $atLeastOneInserted = false;
        $alreadyExists = false;

        if (count($platforms) > 0) 
        {
            for ($i = 0; $i < count($platforms); $i++) 
            {
                $platform = mysqli_real_escape_string($conn, $platforms[$i]);
                $description = mysqli_real_escape_string($conn, ucwords(strtolower($_POST['work_description'][$i])));

                // Only insert if both platform and description are provided
                if (!empty($platform) && !empty($description)) 
                {
                    // Check if the same description for the same platform already exists
                    $checkQuery = mysqli_query($conn, "SELECT id FROM work_description_master WHERE platform = '".$platform."' AND work_description = '".$description."'");

                    if (mysqli_num_rows($checkQuery) > 0) 
                    {
                        // Data exists, so we skip insertion for this row.
                        $alreadyExists = true;
                        continue; // Move to the next item in the loop
                    } 

                    // Data does not exist, so insert it.
                    $insertQuery = mysqli_query($conn, "INSERT INTO work_description_master set platform='".$platform."', work_description='".$description."'");

                    if ($insertQuery)
                    {
                        $atLeastOneInserted = true;
                    }
                }
            }

            if ($atLeastOneInserted) 
            {
                echo "1"; // Success
            } 
            elseif ($alreadyExists) 
            {
                echo "2"; // Indicates that some or all items already existed
            }
        } 
        else 
        {
            echo "No data submitted.";
        }

    } 
    elseif ($role == 'updateWorkDescription') 
    {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $platform = mysqli_real_escape_string($conn, $_POST['platform']);
        $workDescription = mysqli_real_escape_string($conn, ucwords(strtolower($_POST['workDescription'])));

        if (empty($id) || empty($platform) || empty($workDescription)) 
        {
            echo "All fields are required for update.";
            exit();
        }

        $updateQuery = mysqli_query($conn,"UPDATE work_description_master SET platform = '".$platform."', work_description = '".$workDescription."' WHERE id = '".$id."'");

        if ($updateQuery)
        {
            echo "1"; // Success
        } 
        else 
        {
            echo "Error: " . mysqli_error($conn);
        }

    } 
    else 
    {
        echo "Invalid role specified.";
    }

    ob_end_flush();
?>