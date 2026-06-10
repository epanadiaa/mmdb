<?php

include 'Connect.php';

$message = '';

if(isset($_POST['save']))
{
    $colour_name = mysqli_real_escape_string(
        $conn,
        $_POST['colour_name']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $example_object = mysqli_real_escape_string(
        $conn,
        $_POST['example_object']
    );

    $filename = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $path = "uploads/" . time() . "_" . $filename;

    move_uploaded_file($tmp, $path);

    $sql = "
    INSERT INTO colours
    (
        colour_name,
        description,
        example_object,
        image_path
    )
    VALUES
    (
        '$colour_name',
        '$description',
        '$example_object',
        '$path'
    )
    ";

    if(mysqli_query($conn,$sql))
    {
        $message = "Colour information added successfully!";
    }
}

$gallery = mysqli_query(
    $conn,
    "SELECT * FROM colours ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Colour Gallery</title>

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
    padding:20px 50px;
}

header h1{
    text-align:center;
}

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
    padding:30px 0;
}

.form-box{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    margin-bottom:40px;
}

.form-box h2{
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

input[type=text],
textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

textarea{
    height:120px;
    resize:none;
}

input[type=file]{
    width:100%;
}

button{
    background:#007bff;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

.success{
    background:#d4edda;
    color:#155724;
    padding:15px;
    margin-bottom:20px;
    border-radius:5px;
}

.gallery-title{
    margin-bottom:20px;
}

.gallery{
    display:grid;
    grid-template-columns:
    repeat(auto-fill,minmax(300px,1fr));

    gap:25px;
}

.card{
    background:white;
    border-radius:10px;
    overflow:hidden;

    box-shadow:
    0 3px 8px rgba(0,0,0,0.1);

    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-content{
    padding:20px;
}

.card-content h3{
    color:#333;
    margin-bottom:10px;
}

.card-content .example{
    color:#007bff;
    font-weight:bold;
    margin-bottom:10px;
}

.card-content p{
    color:#666;
    line-height:1.5;
}

.empty{
    text-align:center;
    background:white;
    padding:50px;
    border-radius:10px;
}

</style>

</head>

<body>

<header>
    <h1>Colour Retriever System</h1>
</header>

<div class="container">

<div class="form-box">

<h2>Add New Colour Information</h2>

<?php
if($message != '')
{
    echo "<div class='success'>$message</div>";
}
?>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Colour Name</label>
<input
type="text"
name="colour_name"
placeholder="Example: Sky Blue"
required>
</div>

<div class="form-group">
<label>Description</label>
<textarea
name="description"
placeholder="Example: Light blue colour commonly found in clear skies."
required></textarea>
</div>

<div class="form-group">
<label>Example Object</label>
<input
type="text"
name="example_object"
placeholder="Example: Sky"
required>
</div>

<div class="form-group">
<label>Upload Example Image</label>
<input
type="file"
name="image"
accept="image/*"
required>
</div>

<button
type="submit"
name="save">
Save Colour
</button>

</form>

</div>

<h2 class="gallery-title">
Colour Gallery
</h2>

<div class="gallery">

<?php

if(mysqli_num_rows($gallery) > 0)
{
    while($row = mysqli_fetch_assoc($gallery))
    {
?>

<div class="card">

<img
src="<?php echo $row['image_path']; ?>"
alt="Colour Image">

<div class="card-content">

<h3>
<?php echo htmlspecialchars($row['colour_name']); ?>
</h3>

<div class="example">
Example:
<?php echo htmlspecialchars($row['example_object']); ?>
</div>

<p>
<?php echo htmlspecialchars($row['description']); ?>
</p>

</div>

</div>

<?php
    }
}
else
{
?>

<div class="empty">
No colour information added yet.
</div>

<?php
}
?>

</div>

</div>

</body>

</html>