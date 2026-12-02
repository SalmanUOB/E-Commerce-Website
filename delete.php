<!--delete logic -->
<!--php code-->
<?php
require_once 'auth.php';
require_role(["admin","staff"]);

include 'connect.php';
if(isset($_GET['delete'])){
    $delete_id=$_GET['delete'];
   $delete_query=mysqli_query($conn,"Delete from`products`where id =$delete_id") or die("Query failed");
   if($delete_query){
    echo "product deleted";
   header('location:view_products.php');
   }else{
    echo"product not deleted";
    header('loaction:view_products.php');
   }
}
?>
