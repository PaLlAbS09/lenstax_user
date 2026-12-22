<?php
    ob_start();
    session_start();
    if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") 
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
        exit;
    } 
    else 
    {
        include 'base/databaseConnection.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['upload']['name'])) {
                $file = $_FILES['upload']['tmp_name'];
                $file_name = $_FILES['upload']['name'];
                $file_size = $_FILES['upload']['size'];
                $file_error = $_FILES['upload']['error'];
                $file_name_array = explode(".", $file_name);
                $extension = strtolower(end($file_name_array));

                $new_image_name = date("Ymdhis") . mt_rand(100, 999) . '-editor.' . $extension;
                $allowed_extensions = array("jpg", "jpeg", "gif", "png");
                
                $upload_path = './upload/'; // Update to your server's absolute path
                $target_file = $upload_path . $new_image_name;

                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0755, true);
                }

                // Debugging information
                $debug_info = [
                    "tmp_file_exists" => file_exists($file) ? "Yes" : "No",
                    "is_upload_path_writable" => is_writable($upload_path) ? "Yes" : "No",
                    "tmp_file" => $file,
                    "file_name" => $file_name,
                    "file_size" => $file_size,
                    "file_error" => $file_error,
                    "target_file" => $target_file,
                    "extension" => $extension
                ];

                if (in_array($extension, $allowed_extensions)) {
                    if (move_uploaded_file($file, $target_file)) {
                        $url = 'https://lenstax.com/testcrm/upload/' . $new_image_name;
                        $response = [
                            "uploaded" => true,
                            "url" => $url
                        ];
                    } else {
                        $response = [
                            "uploaded" => false,
                            "error" => [
                                "message" => "File upload failed.",
                                "debug" => $debug_info,
                                "php_error" => error_get_last()
                            ]
                        ];
                    }
                } else {
                    $response = [
                        "uploaded" => false,
                        "error" => [
                            "message" => "Invalid file type. Only JPG, JPEG, GIF, and PNG are allowed.",
                            "debug" => $debug_info
                        ]
                    ];
                }
            } else {
                $response = [
                    "uploaded" => false,
                    "error" => [
                        "message" => "No file uploaded.",
                        "debug" => $_FILES
                    ]
                ];
            }

            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }
?>
