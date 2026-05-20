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
	 text-align: left
	 font-size: 18px; 
	 
 }
 
  .child1{
	
	 display: inline-block;
	 vertical-align: middle;
	 width: 18.53%;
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
 .add{
	 font-size: 23px;
	  background: -webkit-gradient(linear, left top, right top, from(#51b5ef), to(#436bf1));
  background: linear-gradient(to right, #51b5ef, #436bf1);
   color: #fefeff;
	 
	 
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
   <table width=100% height=80% bgcolor=#0077FFF class=abc>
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
  <a href="restaurents.php">Resturants</a>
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
  <a href="order.php">Oreder Details</a>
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
  
  
  
  <form method="post" >
  <table align=center width=80% style="margin-bottom: 220px"> 
 
  <tr>
	<td colspan=2>
	<h2><b>Add new Delivery Partner </b></h2><br>
	</td>
  </tr>
	<tr>
		<td style="font-size: 23px">
		<label> Name </label>
		</td>
		<td style="font-size: 23px">
		<input type=text name="deliverypartnername" required />
		</td>
	</tr>
	
	<tr>
		<td style="font-size: 23px">
		<label>Contact</label>
		</td>
		<td style="font-size: 23px">
		<input type=text name="deliverypartnercontact" required />
		</td>
	</tr>
		
	<tr>
		<td style="font-size: 23px">
		<label>E-mail </label>
		</td>
		<td style="font-size: 23px">
		<input type=text name="deliverypartneremail" required />
		</td>
	</tr>

	<tr>
	<td colspan=2><br>
	<input type="submit"  name="Save" value="Save" class=add>
	</td>
	</tr>
	
	<?php
	if(isset($_POST['Save']))
	{
		$nm=$_POST['deliverypartnername'];
		$cn=$_POST['deliverypartnercontact'];
		$mail=$_POST['deliverypartneremail'];
		
		
		if(empty($nm) && empty($cn) && empty($mail))
		{
			echo"";
		}
		else{

			$sql = mysqli_query($conn,"insert into deliverypartner(Deliverypartner_name,Contact,Email) values ('".$nm."','".$cn."','".$mail."')");	
	?>
	<script>
		window.location.replace('deliverypartner.php');
		</script>
	<?php
		}
	}
	?>
	
  </table>
  </form><br>
  

  </div>
  
</div>
 
<?php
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