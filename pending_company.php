<?php

//Your Mysql Config

include "db.php";

//Create New Database Connection
$conn = new mysqli($servername, $username, $password, $dbname);

//Check Connection
if($conn->connect_error) {
	die("Connection Failed: ". $conn->connect_error);

}
?>
<?php

	     $sql="SELECT email,companyname,hash from company where active='2' ";
            $result = $conn->query($sql);
            if($result->num_rows > 0) {                
                while($row = $result->fetch_assoc()) 
                {
                $to=$row['email'];
                print_r($to); 
                $companyname  = $row['companyname'];	
                 //print_r($companyname); 
                $hash  = $row['hash'];
                //$subject="Teal mail Cron Job";
                $message="<div>
<table style='max-width:600px;min-width:320px;border:1px solid #e9e9e9' align='center' border='0' cellpadding='0' cellspacing='0'>
  <tbody><tr>
    <td colspan='3' height='13'></td>
  </tr>
  <tr>
    <td width='13'></td>
    <td width='574'><table width='265' border='0' align='left' cellpadding='0' cellspacing='0'>
        <tbody><tr>          
          <td width='2230' align='right' valign='top'><strong>
		  <a href='' style='font-family:Verdana;font-size:35px;color:#00c0ef;text-decoration:none' target='_blank' data-saferedirecturl='https://www.udhyog.com'>UDHYOG<font style='font-family:montserrat' color='#ed1b24'>.</font><font color='#00c0ef'>com</font></a></strong></td>
          <td valign='top' rowspan='2'></td>
        </tr>
        <tr>
          <td valign='top' align='right'></td>
        </tr>
      </tbody></table></td>
    <td width='13'></td>
  </tr>
  <tr>
    <td colspan='3' height='16'></td>
  </tr>
  <tr>
    <td></td>
    <td><table border='0' cellpadding='0' cellspacing='0' width='100%' bgcolor='#eeeeee' style='border:1px dashed #dbdbdb;font-family:Arial;color:#787878;font-size:14px;line-height:18px'>
        <tbody><tr>
          <td width='29'></td>
          <td><table width='100%' border='0' cellspacing='0' cellpadding='0'>
              <tbody><tr>
                <td colspan='2' height='16'></td>
              </tr>
              <tr>
                <td width='389'><font face='montserrat MS' color='#5e82a7' style='font-size:30px;line-height:38px'>Welcome to udhyog<span style='font-size:1px'> </span>.com</font></td>
                
              </tr>
              <tr>
                <td><font face='Arial, Helvetica, sans-serif' color='#787878' style='font-size:14px'>Dear $companyname,</font></td>
                <td height='45' vspace='0' hspace='0' align='left'></td>
              </tr>
			  <tr>
                <td><font face='Arial, Helvetica, sans-serif' color='#787878' style='font-size:14px'>Greetings from Udhyog.com,</font></td>
                <td height='30' vspace='0' hspace='0' align='left'></td>
              </tr>
			  
            </tbody></table></td>
          <td width='46'></td>
        </tr>
        <tr>
          <td></td>
          <td style='font-family:Arial,Times New Roman,Times,serif;font-size:14px;color:#787878' valign='top'> Thanks for registering with us, Please click the below link.
            <br>
            Kindly activate your udhyog account by clicking the below link 
				 
			<center><br><a href='http://www.udhyog.com/email_company.php?code=$hash'>Click Here to activate your account</a></center></td>
			
          <td></td>
		  
        </tr>
        <tr>
          <td></td>
          <td height='45'><br>If you need any support, please write to us, <a href='mailto:contactus@udhyog.com'>contactus@udhyog.com</a></td>
          <td></td>
        </tr>
        <tr>
          <td colspan='3' height='32'></td>
        </tr>
        <tr>
          <td></td>
          <td style='font-family:Arial,Times New Roman,Times,serif;font-size:14px;color:#787878'>Thanks &amp; Regards,<br>
            <font color='#00adef'>udhyog</font><span style='font-size:1px'> </span><font color='#ed1b24'>.</font><font color='#00c0ef'>com</font> Team</td>
          <td></td>
        </tr>
        <tr>
          <td colspan='3' height='22'></td>
        </tr>
      </tbody></table></td>
    <td></td>
  </tr>
  <tr>
    <td colspan='3' height='20'></td>
  </tr>
  
  <tr>
    <td colspan='3' height='13'></td>
  </tr>
</tbody></table>
</div></body></html>";

$headers = "MIME-Version: 1.0"."\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
$headers .= 'From:Activation mail - UDHYOG <info@udhyog.com>'."\r\n";
mail($to,'ACTIVATE MEMBERSHIP AT UDHYOG.COM',$message,$headers);
}
}
?>