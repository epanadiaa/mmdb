<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Colour Retriever System</title>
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

        /* Main Project Showcase Panel */
        .about-hero {
            background: white; padding: 40px; border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; margin-bottom: 40px;
        }
        .about-hero h2 { font-size: 32px; color: #222; margin-bottom: 15px; }
        .about-hero p { max-width: 800px; margin: 0 auto 30px auto; color: #666; font-size: 16px; }

        .poster-container {
            width: 100%; max-width: 850px; margin: 0 auto; border-radius: 8px; 
            overflow: hidden; box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .poster-container img { width: 100%; height: auto; display: block; }

        /* Team Structure Section */
        .section-title {
            text-align: center; font-size: 26px; color: #222; margin-bottom: 30px; position: relative;
        }
        .section-title::after {
            content: ''; display: block; width: 50px; height: 3px; background: #007bff; margin: 8px auto 0 auto; border-radius: 2px;
        }

        .team-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 50px;
        }

        .team-card {
            background: white; border-radius: 8px; padding: 25px 20px; text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s;
            border-top: 4px solid #007bff;
        }
        .team-card:hover { transform: translateY(-5px); }
        .team-card.lecturer { border-top-color: #ffc107; } /* Special color for the supervisor */

        .member-avatar {
            font-size: 40px; margin-bottom: 15px; background: #f8f9fa; 
            display: inline-block; width: 80px; height: 80px; line-height: 80px; border-radius: 50%;
        }
        .member-name { font-size: 16px; font-weight: bold; color: #222; margin-bottom: 5px; text-transform: uppercase; }
        .member-role { font-size: 14px; color: #007bff; font-weight: 600; }
        .team-card.lecturer .member-role { color: #ff9800; }

        footer { background: #333; color: #ccc; text-align: center; padding: 20px; font-size: 14px; margin-top: 60px; }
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
            <li><a href="SearchImageColor.php">Search by Image</a></li>
            <li><a href="UploadImage.php">Upload Image</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    
    <div class="about-hero">
        <h2>About The Project</h2>
        <p>
            <strong>The Multimedia Detectives (Episode 1: The Brain vs. The Database)</strong> represents the core framework of our Content-Based Image Retrieval (CBIR) engine. Where biology meets technology, this system works to bridge the gap between human visual perception and dynamic database retrieval matrices.
        </p>
        <div class="poster-container">
            <img src="poster.jpg" alt="The Multimedia Detectives Poster">
        </div>
    </div>

    <h3 class="section-title">Meet Our Team</h3>
    <div class="team-grid">
        
        <div class="team-card">
            <div class="member-avatar">🙋‍♀️</div>
            <div class="member-name">Irfah Nadiah Binti Hamdan</div>
            <div class="member-role">The Code Developer</div>
        </div>

        <div class="team-card">
            <div class="member-avatar">🙋‍♂️</div>
            <div class="member-name">Irfan Haziq Bin Rosidi</div>
            <div class="member-role">The Leader </div>
        </div>

        <div class="team-card">
            <div class="member-avatar">👨‍🎨</div>
            <div class="member-name">Muhammad Hamdi Bin Hasnim</div>
            <div class="member-role">The Database Designer</div>
        </div>

        <div class="team-card">
            <div class="member-avatar">👩‍💻</div>
            <div class="member-name">Jannatul Ferdousi Nahin</div>
            <div class="member-role">The Student Researcher</div>
        </div>

    </div>

    <h3 class="section-title">Project Supervisor</h3>
    <div class="team-grid" style="display: flex; justify-content: center;">
        <div class="team-card lecturer" style="width: 280px;">
            <div class="member-avatar">👩‍🏫</div>
            <div class="member-name">Mdm. Hidayah</div>
            <div class="member-role">The Mastermind</div>
        </div>
    </div>

</div>

<footer>
    <p>UTeM Group Project © 2026</p>
</footer>

</body>
</html>