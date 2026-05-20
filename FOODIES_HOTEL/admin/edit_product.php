<?php

include ("connection.php");
include ("header.php");

	if(!isset($_SESSION['sid']))
	{
		?> <script>
		alert("Please Login first.");
		window.location.replace('index.php');
		
		</script><?php	
	}
	else
	{
	if (isset($_GET['edit']))
	{
	$no=$_GET['edit'];
	$sql="select * from food where Food_id='".$no."'";
	$result=mysqli_query($conn,$sql);
	
	
	if(isset($_POST["update"]))
	{
	
	$filename = $_FILES["image1"]["name"];
		
	if(empty($filename))
	{
		if(empty($_POST["foodname"]) && empty($_POST["foodprice"]))
		{
			header("location: edit_product.php");
		}
		else{
		
    // Now let's move the uploaded image into the folder: image
	$sql="update food set Food_name='".$_POST["foodname"]."',Price='".$_POST["foodprice"]."' where Food_id='".$_GET['edit']."'";
	
	if(mysqli_query($conn,$sql))
		echo "<script>window.location='products.php';</script>";
	else
		echo "Not Updated";
	
		echo "<script>window.location='products.php';</script>";
	}
	}	
		
	else{
	$filename = $_FILES["image1"]["name"];
    $tempname = $_FILES["image1"]["tmp_name"];
    $folder = "../images/" . $filename;
	
	if(empty($_POST["foodname"]) && empty($_POST["foodprice"]) && empty($filename))
		{
			header("location: edit_product.php");
		}
		else{
		
    // Now let's move the uploaded image into the folder: image
	$sql="update food set Food_name='".$_POST["foodname"]."',Price='".$_POST["foodprice"]."',Food_image='".$filename."' where Food_id='".$_GET['edit']."'";
	$query=mysqli_query($conn,$sql);
	$mv_img=move_uploaded_file($tempname, $folder);
	if($query)
		echo "<script>window.location='products.php';</script>";
	else
		echo "Not Updated";
	
		echo "<script>window.location='products.php';</script>";
	}
	
	}
	}
	}
		
		
	while($row=mysqli_fetch_array($result,MYSQLI_BOTH))
	{
?>
<!DOCTYPE html>
<html>



<body class="sub_page" background="images\bg4.png">
  
 
  <style>
 
  a{
	 color: white; 
 }
 
 .abc{
	 text-align: center;
	 font-size: 25px; 
	 background: -webkit-gradient(linear, left top, right top, from(#51b5ef), to(#436bf1));
  background: linear-gradient(to right, #51b5ef, #436bf1);
   color: #fefeff;
 }
  .table2{
	 text-align: left;
	 font-size: 18px; 
	 
 }
 
  .child1{
	
	 display: inline-block;
	 vertical-align: middle;
	 width: 18.55%;
	 height: 80%;
	 position: absolute;
	background: -webkit-gradient(linear, left top, right top, from(#51b5ef), to(#436bf1));
  background: linear-gradient(to right, #51b5ef, #436bf1);
   color: #fefeff;
   font-family: "Roboto", sans-serif;
 }
 .child2{
	 display: inline-block;
	 vertical-align: middle;
	 width: 74%;
	 margin-left: 20%;
 }
 .delete{
	 color: blue;
 }
 .footer{
	background: black;
	color: white;
	text-size: 10px;
	padding: 20px;
	position: relative;
	width: 100%;
	top: 17px;
	bottom: 0;
	margin: 0px;
	
}

 </style>
<div class='parent' width=100%>	
 <div class='child1'> 
 <table width=100%  height=150% bgcolor=#0077FFF class=abc>
 <tr>
  <td>
  <a href="home.php">Home</a>
  </td>
  </tr>
  
   <tr>
  <td>
  <a href="userdetails.php">Userdetails</a>
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="restaurents.php">Restaurants</a>
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="category.php">Category<a>
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="menu.php">Menu</a>
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="products.php">Products Deatails</a>
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="order.php">Order Details</a>
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="feedback.php">Feedback Detils</a>
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="deliverypartner.php">Delivery Partner
  </td>
  </tr>
  
    <tr>
  <td>
  <a href="logout.php">Logout</a>
  </td>
  </tr>
  </table>
  </div>
  
  <div class='child2'>
 
  <form method="post" enctype="multipart/form-data">
  <table align=center width=80% style="margin-bottom: 350px" class=table2>
	<tr>
	<td colspan=2>
	<h2><b>Edit Product Details</b></h2><br>
	</td>
  </tr>
	<tr>
		<td style="font-size: 23px">
		<label>Product name </label>
		</td>
		<td style="font-size: 23px">
		<input type=text name="foodname" value='<?php echo $row[1]; ?>'>
		</td>
	</tr>
	
	<tr>
		<td style="font-size: 23px">
		<label>Product price  </label>
		</td>
		<td style="font-size: 23px">
		<input type=text name="foodprice" value='<?php echo $row[2]; ?>'>
		</td>
	</tr>
		
	<tr>
		<td style="font-size: 23px">
		<label>Product Image </label>
		</td>
		<td style="font-size: 23px">
		<input type="image" src="../images/<?php echo $row[3]; ?>" height=20% width=20%><br>
		<input type="file" name="image1">
		</td>
	</tr>

	<tr>
		<td colspan=2 >
		<br><input type="submit" class=abc name="update" value="Update">
		</td>
	</tr>
	
  </table>
  </form><br>
  

  </div>
  
</div>
 
  
<?php
	}
	}
	//include("myfooter.php");
?>
<div class=footer style="border: 2px solid">
<center>

 <h4>&copy; 2023 FOODIES.All rights reserved <br>
 Contact: foodies@gmail.com</h4>
 
 </center>
</div>
 </body>
</html>