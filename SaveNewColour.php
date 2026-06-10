<?php
include 'Connect.php';

$result = null;
$search_performed = false;

if(isset($_POST['search']))
{
    $search_performed = true;

    $colour_name = mysqli_real_escape_string($conn, $_POST['colour_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $colour_code = mysqli_real_escape_string($conn, $_POST['colour_code']);

    $sql = "
        SELECT *
        FROM colours
        WHERE colour_name LIKE '%$colour_name%'
        OR description LIKE '%$description%'
        OR colour_code LIKE '%$colour_code%'
    ";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Colour Information</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f4f4f4;
}

header{
    background:#333;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
}

nav ul{
    list-style:none;
    display:flex;
}

nav ul li a{
    color:white;
    text-decoration:none;
    padding:15px 20px;
    display:block;
}

nav ul li a:hover{
    background:#555;
}

.container{
    max-width:1000px;
    margin:40px auto;
    padding:20px;
}

.search-box{
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 3px 6px rgba(0,0,0,0.1);
}

.search-box h2{
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input,
textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

/* Made the color picker look slightly cleaner */
input[type="color"] {
    height: 45px;
    padding: 5px;
    cursor: pointer;
}

textarea{
    resize:vertical;
    height:100px;
}

.btn{
    background:#007bff;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}

.btn:hover{
    background:#0056b3;
}

.results{
    margin-top:30px;
}

.card{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-radius:8px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.color-preview{
    width:50px;
    height:50px;
    border-radius:50%;
    border:1px solid #ccc;
    margin-bottom:10px;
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

<div class="search-box">

<h2>Search Colour Information</h2>

<form method="POST">

<div class="form-group">
<label>Colour Name</label>
<input type="text"
name="colour_name"
placeholder="Example: Ocean Blue">
</div>

<div class="form-group">
<label>Description</label>
<textarea
name="description"
placeholder="Example: Deep blue colour commonly found in oceans"></textarea>
</div>

<div class="form-group">
<label>Choose a Colour Example</label>
<input type="color"
name="colour_code"
value="<?php echo isset($_POST['colour_code']) ? htmlspecialchars($_POST['colour_code']) : '#0077be'; ?>">
</div>

<button type="submit"
name="search"
class="btn">
Search Colour
</button>

</form>

</div>

<?php if($search_performed): ?>

<div class="results">

<h2>Search Results</h2>

<?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<div class="card">

<div class="color-preview"
style="background:<?php echo $row['colour_code']; ?>">
</div>

<h3>
<?php echo htmlspecialchars($row['colour_name']); ?>
</h3>

<p>
<?php echo htmlspecialchars($row['description']); ?>
</p>

<p>
<strong>HEX:</strong>
<?php echo htmlspecialchars($row['colour_code']); ?>
</p>

</div>

<?php
    }
}
else
{
    echo "<div class='card'>No matching colours found.</div>";
}
?>

</div>

<?php endif; ?>

</div>

</body>
</html>