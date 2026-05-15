<?php include('Crypto.php')?>
<?php include('config.php')?>
<?php include('db.php')?>
<?php
 $user_id = $_GET['tid'];
	error_reporting(0);
	
	$workingKey='5326BA477347A0D4D20DA9630AA3F0EF';		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	echo "<center>";
 
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
		if($i==3)	$order_status=$information[1];
	}
 
	if($order_status==="Success")
	{
		echo "<br>Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
		
	}
	else if($order_status==="Aborted")
	{
		echo "<br>Thank you for shopping with us. We will keep you posted regarding the status of your order through e-mail";
	
	}
	else if($order_status==="Failure")
	{
		echo "<br>Thank you for shopping with us.However,the transaction has been declined.";
	}
	else
	{
		echo "<br>Security Error. Illegal access detected";
	
	}
 
	echo "<br><br>";
 
	echo "<table cellspacing=4 cellpadding=4>";
	
	 
	 
	$orderid= explode('=',$decryptValues[0]);
	    	$order_id= $orderid[1]; 
	 
	$trackingid= explode('=',$decryptValues[1]);
	    	$trx_id = $trackingid[1]; 
	 
	$sql = "UPDATE orders SET trx_id='$trx_id', status='1' WHERE order_id='$order_id' AND status='0'";

 if ($con->query($sql) === TRUE) {
   echo 'Done';

} 
$sql = "DELETE FROM cart WHERE id_user='$user_id'";

 if ($con->query($sql) === TRUE) {
   echo 'Done';
 }

	
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	    	echo '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>'; 
			 
	}
 
	echo "</table><br>";
	echo "</center>";
?>