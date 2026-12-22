<?php 
ob_start();
session_start();
if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
{
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
}
else
{
    include '../base/databaseConnection.php';

    if (isset($_POST["image"]))
    {
        $data = $_POST["image"];
        $image_array_1 = explode(";", $data);  // Get the data type part
        $image_array_2 = explode(",", $image_array_1[1]);  // Split by comma to get base64 string
        $data = base64_decode($image_array_2[1]);  // Decode the base64 string

        $type_info = explode(":", $image_array_1[0]); // Extract MIME type
        $mime_type = $type_info[1]; // Get image mime type (e.g., image/png)
        $extension = explode("/", $mime_type)[1]; // Extract extension (e.g., png)

        $reference = mt_rand() . '_' . time();  // Generate a unique reference
        $imageName = $reference . '.' . $extension;  // Image file name
        file_put_contents('../notificationFile/' . $imageName, $data);  // Save the image

        $image_file = addslashes(file_get_contents('../notificationFile/' . $imageName));  // If you need to save the image to the database
        $imgPath = '../notificationFile/' . $imageName;
        $imgPath3 = 'https://lenstax.com/testcrm/notificationFile/' . $imageName;  // Path for live

        function compress($source, $destination, $quality)
        {
            $info = getimagesize($source);  // Get image info to determine MIME type

            if ($info['mime'] == 'image/jpeg') {
                $image = imagecreatefromjpeg($source);
                imagejpeg($image, $destination, $quality);  // Compress the image
            } elseif ($info['mime'] == 'image/gif') {
                $image = imagecreatefromgif($source);
                imagegif($image, $destination);  // For GIF, no quality parameter
            } elseif ($info['mime'] == 'image/png') {
                $image = imagecreatefrompng($source);
                imagepng($image, $destination);  // For PNG, no quality parameter
            }

            return $destination;
        }

        $insert = mysqli_query($conn, "INSERT INTO push_notification_details SET notification_date_time='" . date("Y-m-d H:i:s") . "', submitted_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', notification_image_name='" . $imageName . "', img_ref='" . $reference . "', status='1'");

        if ($insert)
        {
            http_response_code(200);
            echo json_encode(array('resp_code' => 200, 'message' => 'Image saved successfully', 'path' => $imgPath3, 'ref' => $reference));
        }
        else
        {
            http_response_code(500);
            echo json_encode(array('resp_code' => 500, 'message' => 'Failed to save image.'));
        }
    }
    else
    {
        echo json_encode(['resp_code' => 400, 'message' => 'No image data received']);
    }
}
?>
