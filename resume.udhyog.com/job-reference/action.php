<?php
session_start();
$ip_add = getenv("REMOTE_ADDR");
include "db.php";


if(isset($_POST["page"])){
	$sql = "SELECT * FROM products";
	$run_query = mysqli_query($con,$sql);
	$count = mysqli_num_rows($run_query);
	$pageno = ceil($count/9);
	for($i=1;$i<=$pageno;$i++){
		echo "
			<li><a href='#' page='$i' id='page'>$i</a></li>
		";
	}
}
if(isset($_POST["getProduct"])){
	$limit = 9;
	if(isset($_POST["setPage"])){
		$pageno = $_POST["pageNumber"];
		$start = ($pageno * $limit) - $limit;
	}else{
		$start = 0;
	}
	$product_query = "SELECT * FROM products where product_cat='2' ";
	$run_query = mysqli_query($con,$product_query);
	if(mysqli_num_rows($run_query) > 0){
		while($row = mysqli_fetch_array($run_query)){
			$pro_id    = $row['product_id'];
			$pro_cat   = $row['product_cat'];
			$pro_brand = $row['product_brand'];
			$pro_title = $row['product_title'];
			$pro_exp = $row['product_keywords'];
			$pro_price = number_format($row['product_price'],2);
			$pro_image = $row['product_image'];			
			$pro_desc= $row['product_desc'];
			echo "
				<div class='col-md-4'>
							<div class='panel panel-info' style='box-shadow: 0px 0px 10px 10px rgba(107,121,124,0.2);'>
								<div class='panel-heading' style='background:#00c0ef;font-size:14px;font-weight:800;color:#fff;padding:13px;text-align:center;'>$pro_title<br><span style='font-size:13px;font-weight:700;'>$pro_exp</span></div>
								<div class='panel-body'>
									
									<p>&nbsp; <i class='fa fa-check'></i>&nbsp; $pro_image</p>
									<p>&nbsp; <i class='fa fa-check'></i>&nbsp; $pro_desc</p>
									<p>&nbsp; <i class='fa fa-check'></i>&nbsp; $pro_brand</p><br>
									<center><b>Price :&#8377; $pro_price</b><br></center>
									
								</div>
								<div class='panel-heading' style='background:#fff;font-size:14px;font-weight:800;color:#fff;padding:13px;text-align:center;'>
									<button pid='$pro_id' style='text-align:center;' id='product' class='btn btn-danger btn-md'>Add To Cart</button>
								</div>
							</div>
						</div>	
			";
		}
	}
}
if(isset($_POST["get_seleted_Category"]) || isset($_POST["selectBrand"]) || isset($_POST["search"])){
	if(isset($_POST["get_seleted_Category"])){
		$id = $_POST["cat_id"];
		$sql = "SELECT * FROM products WHERE product_cat = '$id'";
	}else if(isset($_POST["selectBrand"])){
		$id = $_POST["brand_id"];
		$sql = "SELECT * FROM products WHERE product_brand = '$id'";
	}else {
		$keyword = $_POST["keyword"];
		$sql = "SELECT * FROM products WHERE product_keywords LIKE '%$keyword%'";
	}
	
	$run_query = mysqli_query($con,$sql);
	while($row=mysqli_fetch_array($run_query)){
			$pro_id    = $row['product_id'];
			$pro_cat   = $row['product_cat'];
			$pro_brand = $row['product_brand'];
			$pro_title = $row['product_title'];
			$pro_price = $row['product_price'];
			$pro_image = $row['product_image'];			
			echo "
				<div class='col-md-4'>
							<div class='panel panel-primary'>
								<div class='panel-heading'>$pro_title</div>
								<div class='panel-body'>
									
								</div>
								<div class='panel-heading'>.$pro_price.00
									<button pid='$pro_id' style='float:right;' id='product' class='btn btn-danger btn-xs'>Add To Cart</button>
								</div>
							</div>
						</div>	
			";
		}
	}
	


	if(isset($_POST["addToCart"])){
		

		$p_id = $_POST["proId"];
		

		if(isset($_SESSION["uid"])){

		$id_user = $_SESSION["uid"];

		$sql = "SELECT * FROM cart WHERE p_id = '$p_id' AND id_user = '$id_user'";
		$run_query = mysqli_query($con,$sql);
		$count = mysqli_num_rows($run_query);
		if($count > 0){
					
				echo '<script language="javascript">';
				echo 'alert("Product is already added into the cart menu Continue Shopping..!")';
				echo '</script>';
				exit();
		} else {
			$sql = "INSERT INTO `cart`
			(`p_id`, `ip_add`, `id_user`, `qty`) 
			VALUES ('$p_id','$ip_add','$id_user','1')";
			if(mysqli_query($con,$sql)){
				
				echo '<script language="javascript">';
				echo 'alert(" Please check out your purchase on the cart menu ..! ")';
				echo '</script>';	
			}
		}
		}else{
			$sql = "SELECT id FROM cart WHERE ip_add = '$ip_add' AND p_id = '$p_id' AND id_user = -1";
			$query = mysqli_query($con,$sql);
			if (mysqli_num_rows($query) > 0) {
				
				echo '<script language="javascript">';
				echo 'alert("Product is already added into the cart menu Continue Shopping..!")';
				echo '</script>';
				exit();
				
			}
			$sql = "INSERT INTO `cart`
			(`p_id`, `ip_add`, `id_user`, `qty`) 
			VALUES ('$p_id','$ip_add','-1','1')";
			if (mysqli_query($con,$sql)) {
				echo '<script language="javascript">';
				echo 'alert("Please check out your purchase on the cart menu")';
				echo '</script>';
				exit();
			}
			
		}
		
		
		
		
	}

//Count User cart item
if (isset($_POST["count_item"])) {
	//When user is logged in then we will count number of item in cart by using user session id
	if (isset($_SESSION["uid"])) {
		$sql = "SELECT COUNT(*) AS count_item FROM cart WHERE id_user = $_SESSION[uid]";
	}else{
		//When user is not logged in then we will count number of item in cart by using users unique ip address
		$sql = "SELECT COUNT(*) AS count_item FROM cart WHERE ip_add = '$ip_add' AND id_user < 0";
	}
	
	$query = mysqli_query($con,$sql);
	$row = mysqli_fetch_array($query);
	echo $row["count_item"];
	exit();
}
//Count User cart item

//Get Cart Item From Database to Dropdown menu
if (isset($_POST["Common"])) {

	if (isset($_SESSION["uid"])) {
		//When user is logged in this query will execute
		$sql = "SELECT a.product_id,a.product_title,a.product_price,a.product_image,b.id,b.qty FROM products a,cart b WHERE a.product_id=b.p_id AND b.id_user='$_SESSION[uid]'";
	}else{
		//When user is not logged in this query will execute
		$sql = "SELECT a.product_id,a.product_title,a.product_price,a.product_image,b.id,b.qty FROM products a,cart b WHERE a.product_id=b.p_id AND b.ip_add='$ip_add' AND b.id_user < 0";
	}
	$query = mysqli_query($con,$sql);
	if (isset($_POST["getCartItem"])) {
		//display cart item in dropdown menu
		if (mysqli_num_rows($query) > 0) {
			$n=0;
			while ($row=mysqli_fetch_array($query)) {
				$n++;
				$product_id = $row["product_id"];
				$product_title = $row["product_title"];
				$product_price = $row["product_price"];
				$product_image = $row["product_image"];
				
				$cart_item_id = $row["id"];
				$qty = $row["qty"];
				echo '
					<div class="row">
						<center><div class="col-md-2">'.$n.'</div>						
						<div class="col-md-5">'.$product_title.'</div>
						<div class="col-md-5">&#8377;'.$product_price.'</div></center>
					</div><br>';
				
			}
			?><br>
				<center><a style="" href="cart.php" class="btn btn-primary">Checkout</a></center>
			<?php
			exit();
		}
	}
	if (isset($_POST["checkOutDetails"])) {
		if (mysqli_num_rows($query) > 0) {
			//display user cart item with "Ready to checkout" button if user is not login
			echo "<form method='post' action='login_form.php'>";
				$n=0;
				while ($row=mysqli_fetch_array($query)) {
					$n++;
					$product_id = $row["product_id"];
					$product_title = $row["product_title"];
					$product_price = $row["product_price"];
					$product_image = $row["product_image"];
					
					$cart_item_id = $row["id"];
					$qty = $row["qty"];

					echo 
						'<div class="row"><br>
								<center><div class="col-md-3">
									<div class="btn-group">
										<a href="#" remove_id="'.$product_id.'" class="btn btn-danger remove"><span class="glyphicon glyphicon-trash"></span></a>										
									</div>
								</div></center>
								<input type="hidden" name="product_id[]" value="'.$product_id.'"/>
								<input type="hidden" name="" value="'.$cart_item_id.'"/>								
								<center><div class="col-md-3" style="padding-top:5px;">'.$product_title.'</div></center>
								<center><div class="col-md-3" style="padding-top:5px;">'.$qty.'</div></center>								
								<center><div class="col-md-3"><input type="text" class="form-control total" value="'.$product_price.'" readonly="readonly"></div></center>
							</div>';
							
				}
				
				echo '<div class="row"><br>
							<div class="col-md-8"></div>
							<div class="col-md-3">
							
								<b class="net_total" style="font-size:20px;"> </b>
					</div><br>';
				if (!isset($_SESSION["uid"])) {
					echo '<br><input type="submit" style="float:right;background:#00c0ef;margin-right:25px;" name="login_user_with_product" class="btn btn-info btn-lg" value="Pay Now"  ></form>';
					
				}
				
				else if(isset($_SESSION["uid"])){
					//Paypal checkout form
					echo '
						</form>
						<form action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post">
							<input type="hidden" name="cmd" value="_cart">
							<input type="hidden" name="business" value="resumeservice@udhyog.com">
							<input type="hidden" name="upload" value="1">';
							  
							$x=0;
							$sql = "SELECT a.product_id,a.product_title,a.product_price,a.product_image,b.id,b.qty FROM products a,cart b WHERE a.product_id=b.p_id AND b.id_user='$_SESSION[uid]'";
							$query = mysqli_query($con,$sql);
							while($row=mysqli_fetch_array($query)){
								$x++;
								echo  	
									'<input type="hidden" name="item_name_'.$x.'" value="'.$row["product_title"].'">
								  	 <input type="hidden" name="item_number_'.$x.'" value="'.$x.'">
								     <input type="hidden" name="amount_'.$x.'" value="'.$row["product_price"].'">
								     <input type="hidden" name="quantity_'.$x.'" value="'.$row["qty"].'">';
									 
								}
							  
							echo   
								'<input type="hidden" name="return" value="http://localhost/Resume/payment_success.php"/>
					                <input type="hidden" name="notify_url" value="http://localhost/Resume/payment_success.php">
									<input type="hidden" name="cancel_return" value="http://localhost/Resume/cancel.php"/>
									<input type="hidden" name="currency_code" value="USD"/>
									<input type="hidden" name="custom" value="'.$_SESSION["uid"].'"/>
									<center><input style="margin-right:80px;" type="image" name="submit"
										src="https://www.paypalobjects.com/webstatic/en_US/i/btn/png/blue-rect-paypalcheckout-60px.png" alt="PayPal Checkout"
										alt="PayPal - The safer, easier way to pay online"></center>
								</form>';
				}
			}
	}
	
	
}

//Remove Item From cart
if (isset($_POST["removeItemFromCart"])) {
	$remove_id = $_POST["rid"];
	if (isset($_SESSION["uid"])) {
		$sql = "DELETE FROM cart WHERE p_id = '$remove_id' AND id_user = '$_SESSION[uid]'";
	}else{
		$sql = "DELETE FROM cart WHERE p_id = '$remove_id' AND ip_add = '$ip_add'";
	}
	if(mysqli_query($con,$sql)){
		echo '<script language="javascript">';
				echo 'alert("Product is removed from Cart")';
				echo '</script>';
				exit();
		exit();
	}
}


//Update Item From cart
if (isset($_POST["updateCartItem"])) {
	$update_id = $_POST["update_id"];
	$qty = $_POST["qty"];
	if (isset($_SESSION["uid"])) {
		$sql = "UPDATE cart SET qty='$qty' WHERE p_id = '$update_id' AND id_user = '$_SESSION[uid]'";
	}else{
		$sql = "UPDATE cart SET qty='$qty' WHERE p_id = '$update_id' AND ip_add = '$ip_add'";
	}
	if(mysqli_query($con,$sql)){
		echo "<div class='alert alert-info'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is updated</b>
				</div>";
		exit();
	}
}




?>






