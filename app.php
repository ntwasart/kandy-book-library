<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kandy App</title>
    <style>
        * {padding: 0; margin: 0; box-sizing: border-box;}
        /* Basic Book Card */
.card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    width: 250px;
    margin: 15px;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.container{
    padding: 50px; display: flex; justify-content: center; align-items: center; height: 80vh;
}
    </style>
</head>
<body>
    
</body>
</html>
<?php
include 'include/navbar.php';
include_once 'include/config.php';
?>

<div class="container"">
    <div class="card">
       <h1>Kandy App</h1> 
    </div>
</div>

<?php
include 'include/footer.php';