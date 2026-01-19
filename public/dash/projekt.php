
<?php 
if (!isset($_GET['id'])) {
        die("Ingen projekt-ID angiven.");
    }

    $project_id =$_GET['id'];


$config = parse_ini_file(__DIR__. '/../../.env');
if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $conn = mysqli_connect($config["DB_HOST"],$config['DB_USER'],$config['DB_PASSWORD'],$config['DB_DATABASE'],$config['DB_PORT']);
      if (!$conn) {
        die("Failed to connect: " . mysqli_connect_error());
    }
     
   
    
    
    $stmt=$conn->prepare('UPDATE projects SET name=?, info=?, external_link=? WHERE project_id=?');
    $stmt->bind_param('sssi',$_POST["namn"],$_POST["info"],$_POST["externallink"],$project_id);
    $stmt-> execute();
    echo "Projekten upddaterad";



}
    
    
?>


<?php

    if (!isset($_GET['id'])) {
        die("Ingen projekt-ID angiven.");
    }

    $project_id =$_GET['id'];

    $config = parse_ini_file(__DIR__. '/../../.env');
    $conn = mysqli_connect($config["DB_HOST"],$config['DB_USER'],$config['DB_PASSWORD'],$config['DB_DATABASE'],$config['DB_PORT']);
        if (!$conn) {
            die("Failed to connect: " . mysqli_connect_error());
        }


        $sql = "SELECT * FROM  projects WHERE  project_id=$project_id";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result)=== 0){
            die("no project with that id odun");

        }

        $project= mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/style.css">
    <title>Document</title>
</head>
<body>
<h1>projecto </h1>
<p><a href="/dash/index.php">Go till home page</a></p>
 <img src="<?php echo $project['thumbnail']; ?>" alt="" style="max-width:300px;">

 <form action="" method='post'>
    
<input type="text" name="namn" placeholder="<?php echo $project['name'] ?>">
<textarea   name="info" placeholder="<?php echo $project['Info'] ?>"></textarea>
<input type="text" name="externallink" placeholder="<?php echo $project['external_link']?>">


<input type="submit" name="posttype" value="Update" >


</form>
</body>
</html>