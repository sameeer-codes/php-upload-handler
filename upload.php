<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadDir = 'uploads';
    $accecptedFiles = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/jfif'];
    $file = $_FILES['file'];
    if (!$file) {
        echo 'No File Provided';
        exit;
    }

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $date = new DateTime();
    $date = $date->format("d-m-Y-H-i-s-v");

    $filepath = $uploadDir . '/' . basename($file['name']);
    $pathinfo = pathinfo($filepath);

    $filename = $pathinfo['dirname'] . '/' . $pathinfo['filename'] . "-$date" . '.' . $pathinfo['extension'];
    $filesize = $file['size'];
    $temp = $file['tmp_name'];

    $check = getimagesize($temp);

    if (!$check) {
        echo "Please upload a Valid Image";
        exit;
    }
    moveFile($temp, $filename);
}

function moveFile($from, $to)
{
    $uploaded = move_uploaded_file($from, $to);
    if ($uploaded) {
        echo "File Uploaded Successfully , Redirecting........";
        echo "<scrpt> 
        setTimeout(function(){
            window.location.href = '/'
        } , 1000)
        </script>";
        exit;
    }
    echo "There was an error uploading the file, please try again";
    exit;
}

exit;

?>