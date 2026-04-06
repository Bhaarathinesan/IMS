<?php
include('include/connection.php');



$date = date("Y-m-d");
$datetime = date("Y-m-d H:i:s");

if(isset($_POST["submit"]))
{
    $count=0;
   
    $filename=$_FILES["file"]["tmp_name"];
    if($_FILES["file"]["size"] > 0)
    {
        $file = fopen($filename, "r");
        while (($data = fgetcsv($file, 10000, ",")) !== FALSE)
        {
            
            $material = safe($con,$data[0]);
            $uom = safe($con,$data[1]);
            $group = safe($con,$data[2]);
            
            $res = mysqli_query($con,"select MaterialIDPK  from tbl_material where MaterialName = '$material' ");
            
            if(mysqli_num_rows($res)>0){
                
                
            }else{
                
                $res = mysqli_query($con,"select MaterialCode from tbl_material order by MaterialIDPK desc");
                if(mysqli_num_rows($res)>0){
                    
                    $row = mysqli_fetch_assoc($res);
                    
                    $invNo = str_pad($row['MaterialCode']+1, 4, '0', STR_PAD_LEFT);
                    
                }else{
                    
                    $invNo = "0001";
                    
                }
                
                $res = mysqli_query($con,"select UOMIDPK  from tbl_uom where UOMName = '$uom' ");
                if(mysqli_num_rows($res)>0){
                    
                    $row = mysqli_fetch_assoc($res);
                    
                    $uom = $row['UOMIDPK'];
                    
                }else{
                    
                    $uom = 0;
                    
                }
                
                $res = mysqli_query($con,"select GroupIDPK from tbl_group where GroupName = '$group' ");
                if(mysqli_num_rows($res)>0){
                    
                    $row = mysqli_fetch_assoc($res);
                    
                    $group = $row['GroupIDPK'];
                    
                }else{
                    
                    $group = 0;
                    
                }
                
                
                
                mysqli_query($con,"insert into tbl_material (MaterialCode, MaterialName, GroupID, UOMID, Active, CreDate) VALUES ('$invNo','$material','$group','$uom','1','$datetime') ");
                
                
            }
            
            
           
            
            
        }
       
        fclose($file);
        
    ?>
        <script>
            alert("Uploaded successfully <?php echo $count ?>..");
            window.location.href="index.php";
        </script>
        <?php
        
    }
    else{
        
        ?>
        <script>
            alert("Invalid File:Please Upload CSV File..");
            window.location.href="index.php";
        </script>
        <?php
        
    }
    
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Upload Excel</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3">
  <h2>Upload Excel</h2>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3 mt-3">
      <label for="excel">File:</label>
      <input type="file" class="form-control" id="file" placeholder="Enter email" name="file">
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

</body>
</html>
