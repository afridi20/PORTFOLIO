<?php
$config = parse_ini_file(__DIR__. '/../../.env');
 $conn = mysqli_connect($config["DB_HOST"],$config['DB_USER'],$config['DB_PASSWORD'],$config['DB_DATABASE'],$config['DB_PORT']);
      if (!$conn) {
        die("Failed to connect: " . mysqli_connect_error());
    }

    $sql= "SELECT  project_id,name,thumbnail FROM projects ORDER BY project_id DESC ";
      $results= mysqli_query($conn,$sql);

     

   if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["kategori"])) {
    $stmt=$conn->prepare('INSERT INTO Categories(name) VALUES(?)');
    $stmt->bind_param('s',$_POST["kategori"]);
    $stmt-> execute();
    echo "kategori till lagd";

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;

   }

    $sql= "SELECT cat_id,name From categories ORDER BY cat_id DESC ";
    $catresult=mysqli_query($conn,$sql);

    if(isset($_GET["deltcat"])){
            $stmt = $conn->prepare("DELETE from categories Where cat_id=?");
                $stmt->bind_param("i", $_GET["id"]); 
                $stmt->execute();
                $stmt->close(); 
        echo "delete category id =" . $_GET["id"];

        $stmt = $conn->prepare("DELETE from cat_relations Where cat_id=?");
                $stmt->bind_param("i", $_GET["id"]); 
                $stmt->execute();
                $stmt->close(); 
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <p><a href="/dash/add.php">Lägg till nytt projekt</a></p>
  <div id="project">
      <h1>Project</h1>

    <ul>
          <?php
          while ($row = mysqli_fetch_assoc($results)) {
            
          ?>
          <li>
              <a 
                  href="projekt.php?id=<?php echo $row["project_id"]; ?>">
                  <?php echo ($row["name"]); ?>
                 <img src="<?php echo $row['thumbnail']; ?>" alt="" >
              </a>
          </li>
          <?php
          }
          ?>

        
       </ul>
  </div>
    
   
   <div id='kategori' >
      <h1>Kategori</h1>
 <ul>
          <?php
          while ($row = mysqli_fetch_assoc($catresult)) {
          ?>
          <li>
              <a 
                  href="?deltcat&id=<?php echo $row["cat_id"]; ?>">
                  <?php echo ($row["name"]); ?>
                  
              </a>
          </li>
          <?php
          }
          ?>

        
       </ul>
  
    
    
  <form action="" method='post'>
        <input type="text" name="kategori" placeholder="Kategori namn">
        <input type="submit" name="posttype" value="add" >
     </form>
    </div>

  


    
</body>
</html>