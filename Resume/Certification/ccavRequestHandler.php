<?php 
include('Crypto.php');
include('config.php');?>
<?php 
include "db.php";
if(isset($_POST['submit']))
{
	

$order_id = $_POST['order_id'];
$tid = $_POST['tid'];

$sql = "UPDATE orders SET order_id='$order_id' WHERE id_user='$tid' AND status='0'";

 if ($con->query($sql) === TRUE) {
    echo '<html>
<head>
<title> Non-Seamless-kit</title>
</head>
<body>
<center>';
	error_reporting(0);
	
	$merchant_data='';
	$working_key='5326BA477347A0D4D20DA9630AA3F0EF';//Shared by CCAVENUES
	$access_code='AVJE85GF94BB91EJBB';//Shared by CCAVENUES
	
	foreach ($_POST as $key => $value){
		$merchant_data.=$key.'='.$value.'&';
	} 
	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.


echo '<form method="post" name="redirect" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction"> ';

echo "<input type=hidden name=encRequest value=$encrypted_data>";
echo "<input type=hidden name=access_code value=$access_code>";

echo'
</form>
</center>
<script language="javascript">document.redirect.submit();</script>
</body>
</html>';

} else {
    echo "Error updating record: " . $con->error;
}

$conn->close();


}
?> 


