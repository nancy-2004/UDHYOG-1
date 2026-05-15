<?php

//To Handle Session Variables on This Page
session_start();

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("db.php");

//If user Actually clicked register button
if(isset($_POST)) {
       
	//Escape Special Characters In String First
	$firstname = mysqli_real_escape_string($conn, $_POST['fname']);
	$email = mysqli_real_escape_string($conn, $_POST['email']);   
	 $password = mysqli_real_escape_string($conn, $_POST['password']);
	//Encrypt Password
	$password = base64_encode(strrev(md5($password)));
	$contactno = mysqli_real_escape_string($conn, $_POST['contactno']);
	$quali = mysqli_real_escape_string($conn, $_POST['quali']);  
	$exp = mysqli_real_escape_string($conn, $_POST['exp']);	
	$skills = mysqli_real_escape_string($conn, $_POST['skills']); 
	$companyname = mysqli_real_escape_string($conn, $_POST['companyname']);
	$designation = mysqli_real_escape_string($conn, $_POST['designation']);
	$ctc_lac = mysqli_real_escape_string($conn, $_POST['ctc_lac']); 
	$ctc_tho = mysqli_real_escape_string($conn, $_POST['ctc_tho']); 
	$exp_lac = mysqli_real_escape_string($conn, $_POST['exp_lac']); 
	$exp_tho = mysqli_real_escape_string($conn, $_POST['exp_tho']); 
	$loc = mysqli_real_escape_string($conn, $_POST['loc']);
	$no_period = mysqli_real_escape_string($conn, $_POST['no_period']);
			
			$sql = "SELECT email FROM users WHERE email='$email'";
			$result = $conn->query($sql);

			if(!checkMobileNo($contactno,$conn))
			{
				$target_dir = "uploads/resume/";
				$base = basename($_FILES['resume']['name']); 
				//$target_file = $target_dir .random_string(5).basename($_FILES["resume"]["name"]);
				
				$uploadOk = 1;
				$resumeFileType = pathinfo($base,PATHINFO_EXTENSION);
				$file = uniqid() . "." . $resumeFileType;
				$filename = $target_dir .$file;  

				if ($_FILES["resume"]["size"] > 50000000)
				{
					echo "Sorry, your CV/ Resume size is too large.";
					$uploadOk = 0;
				}
				if($resumeFileType != "doc" && $resumeFileType != "docx" && $resumeFileType != "pdf") 
				{
					echo "Sorry, only Doc and PDF files are allowed.";
					$uploadOk = 0;
				}
				if ($uploadOk == 0) 
				{
					echo "Sorry, your Resume was not uploaded.";
				} 
				else 
					
				{
						$hash = md5(uniqid());
					if (move_uploaded_file($_FILES["resume"]["tmp_name"], $filename)) 
					{
	            echo $sql = "INSERT INTO users(firstname, email,password, contactno, exp, quali, skills, companyname, ctc_lac, ctc_tho, exp_lac, exp_tho, resume,hash, designation,loc,no_period) VALUES 
											  ('$firstname', '$email', '$password', '$contactno', '$exp', '$quali', '$skills', '$companyname', '$ctc_lac','$ctc_tho','$exp_lac','$exp_tho', '$file','$hash', '$designation', '$loc', '$no_period')";
							
	  
							
							if($conn->query($sql))
	  					{
								$to=$email;
                                $msg= "Thanks for new Registration.";   
                                $subject="Email verification (udhyog.com)";
                                $headers = "MIME-Version: 1.0"."\r\n";
                                $headers .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
                                $headers .= 'From:UDHYOG <info@udhyog.com>'."\r\n";
                                $ms="<html><body><div></br></br>";
                                $ms.="<div>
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
                <td width='389'><font face='montserrat MS' color='#5e82a7' style='font-size:30px;line-height:38px'>Welcome to UDHYOG<span style='font-size:1px'> </span>.COM</font></td>
                
              </tr>
              <tr>
                <td><font face='Arial, Helvetica, sans-serif' color='#787878' style='font-size:14px'>Dear $firstname,</font></td>
                <td height='45' vspace='0' hspace='0' align='left'></td>
              </tr>
            </tbody></table></td>
          <td width='46'></td>
        </tr>
        <tr>
          <td></td>
          <td style='font-family:Arial,Times New Roman,Times,serif;font-size:14px;color:#787878' valign='top'> Don't miss the updated <strong>Job Oppourtunities</strong> posted in udhyog.com
		  .<br>
            <br>
            Kindly activate you udhyog account by clicking the below link 			
			<center><br><a href='http://www.udhyog.com/email_verification.php?code=$hash'>Click Here</a></center></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td height='18'></td>
          <td></td>
        </tr>
        
        <tr>
          <td></td>
          <td height='25'></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td><table width='100%' border='0' cellspacing='0' cellpadding='0' bgcolor='#ffffff' style='border:1px solid #dfdfdf;font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>
              <tbody><tr>
                <td width='28' height='47'></td>
                <td colspan='7' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><strong>Your Login Details:</strong></td>
              </tr>
              <tr valign='top'>
                <td height='25'></td>
                <td width='22'></td>
                <td width='110' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>Email address</td>
                <td width='20'>:</td>
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><span><a href='mailto:contactus@udhyog.com' target='_blank'>$email</a><span style='font-size:1px'></span></span></td>                               
                <td width='20'></td>
              </tr>
              <tr valign='top'>
                <td height='35'></td>
                <td></td>
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>Password</td>
                <td>:</td> 
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><span>123456</span></td>
                
                <td></td>
              </tr>
              <tr>
                <td></td>
                <td colspan='6' bgcolor='#e7e7e7' height='1' style='font-size:1px'></td>
                <td></td>
              </tr>
              <tr>
                <td height='42'></td>
                <td colspan='6'>
               <a href='https://www.udhyog.com/login-candidates.php' style='text-decoration:none;color:#1e82c1;font-size:12px' target='_blank' data-saferedirecturl='https://www.udhyog.com/login-candidates.php'>Login to your profile</a>
		</td>
              </tr>
            </tbody></table></td>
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

</div></div>
                                </body></html>";
                                mail($to,$subject,$ms,$headers);
                                echo "<script>alert('Thanks for Registering with us. Kindly verify the mail sent to your Registered Mail ID, for the effective Job search. ');</script>";
                                echo "<script>window.location = 'login-candidates.php';</script>";
								}
								
					} 
					else 
					{
						echo "Sorry, there was an error uploading your Resume.";
						
					}
				}
			}
			else
			{
				echo "<div class='alert alert-danger'>Mobile No Already Exists<span class='close'>&times;</span></div>";
				
			}
		
}	
	function checkMobileNo($no,$conn)
{
	$isPresent=false;
	$sql="select* from users where contactno='$no'";							
	$res=$conn->query($sql);
	if($res->num_rows>0)
	{
		$isPresent=true;
	}
	return $isPresent;
}

function random_string($length) {
    $key = '';
    $keys = array_merge(range(0, 9), range('a', 'z'));

    for ($i = 0; $i < $length; $i++) {
        $key .= $keys[array_rand($keys)];
    }

    return $key;
}

?>	

