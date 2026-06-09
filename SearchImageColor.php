<?php
include 'Connect.php';
include 'functions.php';

$search_performed = false;
$result = null;
$query_hex = '';
$preview_blob = '';

if(isset($_POST['search']))
{
    $search_performed = true;
    $tmp = $_FILES['query']['tmp_name'];

    // Call your lecturer's function to extract the color array
    $queryColor = getDominantColor($tmp);
    $color = $queryColor['color']; // Assumes this returns a hex string like '#FF5733'
    $query_hex = $color;

    // Convert temporary file to a base64 string so we can preview the user's uploaded image instantly
    $img_data = file_get_contents($tmp);
    $img_type = $_FILES['query']['type'];
    $preview_blob = 'data:' . $img_type . ';base64,' . base64_encode($img_data);

    // Query database for matching colors
    $result = mysqli_query($conn, "SELECT * FROM images WHERE dominant_color='$color'");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search by Image - Colour Retriever</title>
    <style>
        /* Global Template Layout */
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

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }

        /* Search Module Panel */
        .upload-panel {
            background: white; padding: 40px 30px; border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; margin-bottom: 40px;
        }
        .upload-panel h2 { margin-bottom: 10px; color: #222; }
        .upload-panel p { color: #666; margin-bottom: 25px; }

        .search-form {
            max-width: 500px; margin: 0 auto; border: 2px dashed #007bff;
            padding: 30px; border-radius: 6px; background: #f8fbff;
        }
        .search-form input[type="file"] { margin-bottom: 20px; display: block; width: 100%; }
        
        .btn {
            background: #007bff; color: white; border: none; padding: 12px 25px;
            font-size: 16px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%;
            transition: background 0.2s;
        }
        .btn:hover { background: #0056b3; }

        /* Split Workspace Layout */
        .workspace {
            display: flex; gap: 40px; align-items: flex-start;
        }

        /* Sidebar: Query Subject Snapshot */
        .query-sidebar {
            flex: 1; background: white; padding: 25px; border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: sticky; top: 20px;
            text-align: center;
        }
        .query-sidebar h3 { font-size: 18px; margin-bottom: 15px; border-bottom: 2px solid #f4f4f4; padding-bottom: 10px; }
        
        .snapshot-box {
            width: 100%; height: 200px; border-radius: 6px; overflow: hidden;
            background: #eaeaea; margin-bottom: 15px; border: 1px solid #ddd;
        }
        .snapshot-box img { width: 100%; height: 100%; object-fit: contain; }

        .badge-pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: #f4f4f4; padding: 8px 16px; border-radius: 20px;
            font-weight: bold; font-family: monospace; font-size: 15px; border: 1px solid #e0e0e0;
        }
        .color-dot { width: 16px; height: 16px; border-radius: 50%; display: inline-block; border: 1px solid #ccc; }

        /* Main Gallery Results Grid */
        .results-main { flex: 2.5; }
        .gallery-title { font-size: 22px; color: #222; margin-bottom: 20px; font-weight: bold; }
        
        .image-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;
        }
        .image-card {
            background: white; border-radius: 6px; overflow: hidden;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05); transition: transform 0.2s;
        }
        .image-card:hover { transform: translateY(-3px); }
        
        .img-wrapper { width: 100%; height: 160px; background: #eee; overflow: hidden; }
        .img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        
        .card-meta { padding: 12px; text-align: center; background: #fff; font-size: 14px; font-weight: 500; color: #555; }

        .no-results {
            text-align: center; padding: 60px 20px; background: white;
            border-radius: 8px; color: #888; font-size: 16px; width: 100%;
        }

        /* Responsive Breakpoint */
        @media (max-width: 768px) {
            .workspace { flex-direction: column; }
            .query-sidebar { width: 100%; position: static; }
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
            <li><a href="UploadImage.php">Upload Image</a></li>
            <li><a href="About.php">About</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    
    <div class="upload-panel">
        <h2>🔍 Reverse Image Search Engine</h2>
        <p>Drop an image query to let our scanner extract its signature signature color profiles and reveal similar records.</p>
        
        <form method="POST" enctype="multipart/form-data" class="search-form">
            <input type="file" name="query" accept="image/*" required>
            <button type="submit" name="search" class="btn">Find Similar Matches</button>
        </form>
    </div>

    <?php if ($search_performed): ?>
        <div class="workspace">
            
            <div class="query-sidebar">
                <h3>Query Input Snapshot</h3>
                <div class="snapshot-box">
                    <img src="<?php echo $preview_blob; ?>" alt="Query Preview">
                </div>
                <div class="badge-pill">
                    <span class="color-dot" style="background-color: <?php echo $query_hex; ?>;"></span>
                    <span><?php echo htmlspecialchars($query_hex); ?></span>
                </div>
            </div>

            <div class="results-main">
                <h2 class="gallery-title">Matching Database Results</h2>
                
                <div class="image-grid">
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <div class="image-card">
                                <div class="img-wrapper">
                                    <img src="<?php echo htmlspecialchars($row['file_path']); ?>" alt="Database Match">
                                </div>
                                <div class="card-meta">
                                    <?php echo htmlspecialchars($row['dominant_color']); ?>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="no-results">No elements inside the system catalog share this specific color hue pattern yet.</div>';
                    }
                    ?>
                </div>
            </div>

        </div>
    <?php endif; ?>

</div>

</body>
</html>