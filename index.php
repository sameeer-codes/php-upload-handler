<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple File Uploader</title>
</head>

<body>

    <form action="upload.php" method="post" enctype="multipart/form-data">
        <input name="file" id="file" type="file" accept="image/png , image/jpeg , image/jpg , image/webp"
            placeholder="Please select your Profile Image">
        <button type="submit">Submit</button>
    </form>
</body>

</html>