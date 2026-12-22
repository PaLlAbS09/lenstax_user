<?php
header('Access-Control-Allow-Origin:*');
include "functions.php";
//upload.php

if(isset($_FILES['upload']['name']))
{
    $tmp_name = $_FILES['upload']['tmp_name'];
    $file_name = $_FILES['upload']['name'];
    $file_size = $_FILES['upload']['size'];
    $file_type = $_FILES['upload']['type'];
    $file_error = $_FILES['upload']['error'];

    $fileinfo = getimagesize($tmp_name);
    $filewidth = $fileinfo[0];
    $fileheight = $fileinfo[1];

    $file_name_array = explode(".", $file_name);
    $extension = strtolower(end($file_name_array));
    $new_image_name = mt_rand() . '.' . $extension;
    chmod('upload', 0777);
    $allowed_extension = array("jpg", "gif", "png");
    $location = '../upload/' . $new_image_name;

    if( in_array($extension, $allowed_extension) ) {
        move_uploaded_file($tmp_name, $location);

        // file compress function
        // $file_name = compress_image($tmp_name, $location, 80);
        // file thumbnail function
        if($file_type == "image/jpeg" || $file_type == "image/jpg")
        {
            $imagecreate = "imagecreatefromjpeg";
            $imageformat = "imagejpeg";

            $new_width = "200";
            $new_height = ( $fileheight / $filewidth ) * $new_width;

            $image_p = imagecreatetruecolor($new_width, $new_height);
            $image = $imagecreate($location);
            imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $filewidth, $fileheight);
            $imageformat($image_p, $location);
        }
        if($file_type == "image/png")
        {						 
            $imagecreate = "imagecreatefrompng";
            $imageformat = "imagepng";

            $new_width = "200";
            $new_height = ( $fileheight / $filewidth ) * $new_width;

            $image_p = imagecreatetruecolor($new_width, $new_height);
            $image = $imagecreate($location);
            imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $filewidth, $fileheight);
            $imageformat($image_p, $location);
        }
        // $new_width = "200";
        // $new_height = ( $fileheight / $filewidth ) * $new_width;

        // $image_p = imagecreatetruecolor($new_width, $new_height);
        // $image = $imagecreate($location);
        // imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $filewidth, $fileheight);
        // $imageformat($image_p, $location);

        $function_number = '1';//$_GET['CKEditorFuncNum'];
        // if($_SERVER['HTTP_HOST'] == "localhost")
        //     $url = 'http://'.$_SERVER['HTTP_HOST'].'/seller/upload/' . $new_image_name;
        // else

        $url = 'https://'.$_SERVER['HTTP_HOST'].'/blog/upload/' . $new_image_name;

        $message = '';

        echo '{"url" : "'.$url.'", "functionNumber" : "'.$function_number.'"}';

        // $paramList = array();
        // $paramList['url'] = $new_image_name;
        // $paramList['functionNumber'] = $function_number;

        // $data = json_encode($paramList);
        // echo $data;
    }
}
?>