<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colour Retriever System</title>
    <style>
        /* CSS Reset & Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f4f4;
            color: #333;
            line-height: 1.6;
        }

        /* Header & Navigation */
        header {
            background: #333;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .logo h1 {
            font-size: 24px;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            position: relative;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: background 0.3s ease;
        }

        nav ul li a:hover {
            background: #555;
        }

        /* Dropdown Menu Fixes */
        .dropdown-content {
            display: none;
            position: absolute;
            background: white;
            min-width: 200px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            border-radius: 0 0 4px 4px;
            overflow: hidden;
        }

        .dropdown-content a {
            color: #333;
            padding: 12px 20px;
            display: block;
        }

        .dropdown-content a:hover {
            background: #f4f4f4;
            color: #007bff;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 100px 20px;
            background: white;
            border-bottom: 1px solid #eee;
        }

        .hero h2 {
            font-size: 40px;
            margin-bottom: 20px;
            color: #222;
        }

        .hero p {
            margin-bottom: 30px;
            font-size: 18px;
            color: #666;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 12px 24px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        .btn:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }

        /* Features Section */
        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            padding: 60px 20px;
        }

        .card {
            background: white;
            padding: 40px 30px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-bottom: 15px;
            font-size: 22px;
            color: #222;
        }

        .card p {
            color: #666;
        }

        /* About Section */
        .about {
            background: white;
            text-align: center;
            padding: 60px 20px;
            border-top: 1px solid #eee;
        }

        .about h2 {
            margin-bottom: 20px;
            font-size: 28px;
        }

        .about p {
            max-width: 700px;
            margin: 0 auto;
            color: #555;
            font-size: 17px;
        }

        /* Footer */
        footer {
            background: #333;
            color: #ccc;
            text-align: center;
            padding: 25px 20px;
            font-size: 14px;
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
            <li class="dropdown">
                <a href="#">Services ▼</a>
                <div class="dropdown-content">
                    <a href="UploadImage.php">Upload Image</a>
                    <a href="SaveNewColour.php">Save New Colour</a>
                    <a href="SearchImageColor.php">Search By Image</a>
                </div>
            </li>
            <li><a href="#about">About</a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <h2>Find Images by Their Colours</h2>
    <p>
        Upload images, detect dominant colours, and retrieve similar images instantly.
    </p>

    <div class="buttons">
        <a href="SearchColor.php" class="btn">Search Colour</a>
        <a href="SearchImageColor.php" class="btn">Search colour by Image</a>
        <a href="UploadImage.php" class="btn">Upload Image</a>
    </div>
</section>

<section class="features">
    <div class="card">
        <h3>📤 Upload Images</h3>
        <p>Store images securely in the system and automatically extract their dominant color profiles.</p>
    </div>

    <div class="card">
        <h3>🎨 Search by Colour</h3>
        <p>Browse through your collection by picking exact hex codes or generalized color categories.</p>
    </div>

    <div class="card">
        <h3>🔍 Search by Image</h3>
        <p>Drop an existing image query to match its color layout against the database instantly.</p>
    </div>
</section>

<section id="about" class="about">
    <h2>About This Project</h2>
    <p>
        The Colour Retriever System is a Content-Based Image Retrieval (CBIR) application designed to catalog visual media effectively. By calculating and indexing color histograms, it bridges the gap between raw pixel data and intuitive search criteria.
    </p>
</section>

<footer>
    <p>UTeM Group Project © 2026</p>
</footer>

</body>
</html>