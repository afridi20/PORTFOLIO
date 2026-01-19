    <?php 

    
    $config = parse_ini_file(__DIR__. '/../../.env');

    $conn = mysqli_connect($config["DB_HOST"],$config['DB_USER'],$config['DB_PASSWORD'],$config['DB_DATABASE'],$config['DB_PORT']);
      if (!$conn) {
        die("Failed to connect: " . mysqli_connect_error());
    }

    $sql= "SELECT cat_id,name From categories ORDER BY cat_id DESC ";
    $catresult=mysqli_query($conn,$sql);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 
    $name = $_POST["namn"];
    $info = $_POST["info"];
    $link = $_POST["link"];
    


    $stmt=$conn->prepare('INSERT INTO projects(name,info,external_link) VALUES(?,?,?)');
    $stmt->bind_param('sss',$name,$info,$link);
    $stmt-> execute();
    echo "Projekten tillagd";
    
  


    $projectId= $conn-> insert_id;
    
    if (!empty($_POST['categories'])) {
    foreach ($_POST['categories'] as $catId) {
        $stmt2 = $conn->prepare('INSERT INTO cat_relations(project_id, cat_id) VALUES(?, ?)');
        $stmt2->bind_param('ii', $projectId, $catId);
        $stmt2->execute();

        }
        
    }

    $target_dir = "uploads/";
    $uploadedimages = [];
      
     
    foreach ($_FILES['file']['name'] as $key => $name) {
        $tmpName = $_FILES['file']['tmp_name'][$key];
        $filePath = $target_dir . basename($name);

        if (move_uploaded_file($tmpName, $filePath)) {
            $uploadedimages[] = basename($name);    
            
            $stmt = $conn->prepare("INSERT INTO images(project_id, url) VALUES (?, ?)");
            $stmt->bind_param("is", $projectId, $filePath);
            $stmt->execute();

          
        }
       

           }
          echo "Files uploaded successfully!";
        
        $img = imagecreatefromjpeg("uploads/" . $uploadedimages[0]);
        $rect = [ 'x' => 0, 'y' => 0, 'width' => 200, 'height' => 300 ];
        $cropped = imagecrop($img, $rect);
         if ($cropped !== false) { 
            imagejpeg($cropped, "uploads/cropped.$projectId.jpg"); 
            $croppedPath = "uploads/cropped.$projectId.jpg";

            $stmt=$conn->prepare("UPDATE projects SET thumbnail=? WHERE project_id=$projectId" );
            $stmt->bind_param('s',$croppedPath);
            $stmt-> execute();

        
        }}
          
    
      









       
        ?>


 

        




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
   <p><a href="/dash/index.php">Go till home page</a></p>
<form action="" method="post" enctype="multipart/form-data">
    <input type="text" name="namn" placeholder="Project name">
    <textarea name="info" placeholder="Projektbeskrivning"></textarea>
    <input type="text" name="link" placeholder="extern länk">
    <input type="file" name="file[]" id="file" multiple>

    <?php if ($catresult && mysqli_num_rows($catresult) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($catresult)): ?> 

            <input type="checkbox" 
                   id="cat_<?php echo $row["cat_id"]; ?>" 
                   name="categories[]" 
                   value="<?php echo $row["cat_id"]; ?>">

            <label for="cat_<?php echo $row["cat_id"]; ?>">
                <?php echo $row["name"]; ?>
            </label>
            <br>

        <?php endwhile; ?>
    <?php endif; ?>

    <input type="submit" name="posttype" value="add">
</form>






</body>

</html>