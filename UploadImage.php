<?php
include 'Connect.php';
include 'functions.php';

$message = '';
$message_type = '';
$uploaded_image = '';
$dominant_hex = '';
$dominant_name = '';

if (isset($_POST['upload'])) {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Please choose an image to upload.';
        $message_type = 'error';
    } else {
        $file = $_FILES['image'];
        $max_size = 5 * 1024 * 1024; // 5MB
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        $original_name = $file['name'];
        $tmp_name = $file['tmp_name'];
        $file_size = $file['size'];
        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $tmp_name);
        finfo_close($finfo);

        if (!in_array($extension, $allowed_extensions)) {
            $message = 'Only JPG, JPEG, PNG, GIF and WEBP images are allowed.';
            $message_type = 'error';
        } elseif (!in_array($mime_type, $allowed_mimes)) {
            $message = 'The selected file is not a valid image.';
            $message_type = 'error';
        } elseif ($file_size > $max_size) {
            $message = 'The image size must not be more than 5MB.';
            $message_type = 'error';
        } else {
            $upload_dir = __DIR__ . '/uploads/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $new_file_name = 'img_' . date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $target_path = $upload_dir . $new_file_name;
            $database_path = 'uploads/' . $new_file_name;

            if (move_uploaded_file($tmp_name, $target_path)) {
                $color_info = getDominantColor($target_path);

                // functions.php returns average RGB values, so convert them into a hex code.
                // This matches SearchColor.php, which searches dominant_color using hex patterns.
                $dominant_hex = sprintf('#%02x%02x%02x', $color_info['r'], $color_info['g'], $color_info['b']);
                $dominant_name = $color_info['color'];

                $stmt = mysqli_prepare($conn, "INSERT INTO images (file_path, dominant_color) VALUES (?, ?)");

                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'ss', $database_path, $dominant_hex);

                    if (mysqli_stmt_execute($stmt)) {
                        $message = 'Image uploaded successfully. Dominant colour has been saved into the database.';
                        $message_type = 'success';
                        $uploaded_image = $database_path;
                    } else {
                        $message = 'Image uploaded, but database insert failed: ' . mysqli_error($conn);
                        $message_type = 'error';

                        if (file_exists($target_path)) {
                            unlink($target_path);
                        }
                    }

                    mysqli_stmt_close($stmt);
                } else {
                    $message = 'Database statement failed: ' . mysqli_error($conn);
                    $message_type = 'error';

                    if (file_exists($target_path)) {
                        unlink($target_path);
                    }
                }
            } else {
                $message = 'Failed to move the uploaded image into the uploads folder.';
                $message_type = 'error';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Image - Colour Retriever</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; color: #333; line-height: 1.6; }

        header {
            background: #333; color: white; display: flex;
            justify-content: space-between; align-items: center; padding: 15px 50px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        header .logo h1 { font-size: 24px; }
        nav ul { list-style: none; display: flex; }
        nav ul li a { color: white; text-decoration: none; padding: 15px 20px; display: block; }
        nav ul li a:hover { background: #555; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }

        .upload-panel {
            background: white; padding: 40px 30px; border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; margin-bottom: 35px;
        }
        .upload-panel h2 { margin-bottom: 10px; color: #222; }
        .upload-panel p { color: #666; margin-bottom: 25px; }

        .upload-form {
            max-width: 520px; margin: 0 auto; border: 2px dashed #007bff;
            padding: 30px; border-radius: 6px; background: #f8fbff;
        }
        .upload-form input[type="file"] {
            width: 100%; margin-bottom: 20px; padding: 10px; background: white;
            border: 1px solid #ddd; border-radius: 4px;
        }

        .btn {
            background: #007bff; color: white; border: none; padding: 12px 25px;
            font-size: 16px; border-radius: 4px; cursor: pointer; font-weight: bold;
            width: 100%; transition: background 0.2s;
        }
        .btn:hover { background: #0056b3; }

        .message {
            max-width: 700px; margin: 0 auto 30px auto; padding: 15px 20px;
            border-radius: 6px; text-align: center; font-weight: bold;
        }
        .success { background: #e7f8ec; color: #1d7a35; border: 1px solid #bce5c7; }
        .error { background: #fdeaea; color: #a12b2b; border: 1px solid #f5bcbc; }

        .result-card {
            background: white; max-width: 700px; margin: 0 auto; border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden;
        }
        .preview-box {
            width: 100%; height: 330px; background: #eee; display: flex;
            align-items: center; justify-content: center; overflow: hidden;
        }
        .preview-box img { width: 100%; height: 100%; object-fit: contain; }

        .result-details { padding: 25px; text-align: center; }
        .result-details h3 { margin-bottom: 15px; color: #222; }

        .colour-info {
            display: inline-flex; align-items: center; gap: 10px;
            background: #f4f4f4; padding: 10px 18px; border-radius: 25px;
            border: 1px solid #ddd; font-weight: bold; font-family: monospace;
            margin-bottom: 10px;
        }
        .colour-dot {
            width: 22px; height: 22px; border-radius: 50%; display: inline-block;
            border: 1px solid #ccc;
        }
        .small-note { color: #666; font-size: 14px; }

        @media (max-width: 768px) {
            header { flex-direction: column; gap: 10px; padding: 15px 20px; }
            nav ul { flex-wrap: wrap; justify-content: center; }
            .preview-box { height: 240px; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <h1>Colour Retriever System</h1>
    </div>
    <nav>
        <ul>
            <li><a href="Homepage.php">Home</a></li>
            <li><a href="SearchColor.php">Search By Colour</a></li>
            <li><a href="SaveNewColour.php">New Colour</a></li>
            <li><a href="About.php">About</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <div class="upload-panel">
        <h2>📤 Upload Image</h2>
        <p>Upload an image into the system. The system will detect its dominant colour and save the image record into the database.</p>

        <form method="POST" enctype="multipart/form-data" class="upload-form">
            <input type="file" name="image" accept="image/*" required>
            <button type="submit" name="upload" class="btn">Upload and Detect Colour</button>
        </form>
    </div>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($uploaded_image)): ?>
        <div class="result-card">
            <div class="preview-box">
                <img src="<?php echo htmlspecialchars($uploaded_image); ?>" alt="Uploaded Image Preview">
            </div>
            <div class="result-details">
                <h3>Uploaded Image Details</h3>
                <div class="colour-info">
                    <span class="colour-dot" style="background-color: <?php echo htmlspecialchars($dominant_hex); ?>;"></span>
                    <span><?php echo htmlspecialchars($dominant_hex); ?></span>
                </div>
                <p class="small-note">General colour category: <?php echo htmlspecialchars($dominant_name); ?></p>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
