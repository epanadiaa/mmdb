<?php
include 'Connect.php';

$search_performed = false;
$result = null;
$selected_color = '';

if (isset($_POST['search'])) {
    $search_performed = true;
    $color = $_POST['color'];
    $selected_color = $color;

    // Mapping dropdown values to hex patterns using SQL LIKE
    // This allows searching for shades close to the chosen color
    if ($color == 'Red') {
        // Looks for hex codes starting with a dominant red channel (e.g., #FF...)
        $query = "SELECT * FROM images WHERE dominant_color LIKE '#ff%' OR dominant_color LIKE '#e%' OR dominant_color LIKE '#d%'";
    } elseif ($color == 'Green') {
        // Looks for hex codes where the middle green channel is high (e.g., #__ff__)
        $query = "SELECT * FROM images WHERE dominant_color LIKE '#__ff%' OR dominant_color LIKE '#__e%' OR dominant_color LIKE '#__d%'";
    } elseif ($color == 'Blue') {
        // Looks for hex codes ending with a strong blue channel (e.g., #____ff)
        $query = "SELECT * FROM images WHERE dominant_color LIKE '%ff' OR dominant_color LIKE '%e_' OR dominant_color LIKE '%d_'";
    } else {
        $query = "SELECT * FROM images";
    }

    $result = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search by Colour - Colour Retriever</title>
    <style>
        /* Shared Framework Styles */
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

        .container {
            max-width: 1000px; margin: 40px auto; padding: 0 20px;
        }
        
        /* Search Box Design */
        .search-panel {
            background: white; padding: 30px; border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;
            margin-bottom: 40px;
        }
        .search-panel h2 { margin-bottom: 15px; color: #222; }
        .search-panel p { color: #666; margin-bottom: 20px; }

        .search-form {
            display: flex; justify-content: center; gap: 10px; max-width: 500px; margin: 0 auto;
        }
        
        select {
            flex: 1; padding: 12px; font-size: 16px; border: 2px solid #ddd;
            border-radius: 4px; outline: none; background: white; cursor: pointer;
        }
        select:focus { border-color: #007bff; }

        .btn {
            background: #007bff; color: white; border: none; padding: 12px 25px;
            font-size: 16px; border-radius: 4px; cursor: pointer; font-weight: bold;
            transition: background 0.2s;
        }
        .btn:hover { background: #0056b3; }

        /* Gallery/Grid System */
        .gallery-title { margin-bottom: 20px; font-size: 22px; color: #444; border-left: 4px solid #007bff; padding-left: 10px; }
        
        .image-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }
        
        .image-card {
            background: white; border-radius: 8px; overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.2s;
        }
        .image-card:hover { transform: translateY(-5px); }

        .img-wrapper {
            width: 100%; height: 200px; background: #eee; display: flex; align-items: center; justify-content: center; overflow: hidden;
        }
        .img-wrapper img {
            width: 100%; height: 100%; object-fit: cover;
        }

        .card-details { padding: 15px; text-align: center; }
        
        .color-preview {
            display: inline-block; width: 20px; height: 20px; border-radius: 50%;
            vertical-align: middle; margin-right: 8px; border: 1px solid #ddd;
        }
        .color-code { font-weight: bold; font-family: monospace; color: #555; vertical-align: middle; }

        .no-results {
            grid-column: 1 / -1; text-align: center; padding: 50px;
            background: white; border-radius: 8px; color: #777; font-size: 18px;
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
            <li><a href="SearchImageColor.php">Search Image</a></li>
            <li><a href="UploadImage.php">Upload Image</a></li>
            <li><a href="About.php#about">About</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <div class="search-panel">
        <h2>🎨 Search Images By Colour</h2>
        <p>Pick a primary color profile to filter matches found inside the repository.</p>
        
        <form method="POST" class="search-form">
            <select name="color">
                <option value="Red" <?php if($selected_color == 'Red') echo 'selected'; ?>>🔴 Red</option>
                <option value="Green" <?php if($selected_color == 'Green') echo 'selected'; ?>>🟢 Green</option>
                <option value="Blue" <?php if($selected_color == 'Blue') echo 'selected'; ?>>🔵 Blue</option>
            </select>
            <button type="submit" name="search" class="btn">Search Inventory</button>
        </form>
    </div>

    <?php if ($search_performed): ?>
        <h3 class="gallery-title">Search Results for "<?php echo htmlspecialchars($selected_color); ?>"</h3>
        <div class="image-grid">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="image-card">
                        <div class="img-wrapper">
                            <img src="<?php echo htmlspecialchars($row['file_path']); ?>" alt="Retrieved Asset">
                        </div>
                        <div class="card-details">
                            <span class="color-preview" style="background-color: <?php echo $row['dominant_color']; ?>;"></span>
                            <span class="color-code"><?php echo htmlspecialchars($row['dominant_color']); ?></span>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="no-results">❌ No matching images found with that color index yet.</div>';
            }
            ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>