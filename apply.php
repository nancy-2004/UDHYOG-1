<?php

//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_user'])) {
	header("Location:user1/index.php");
	exit();
}


function countDetails2($sql,$conn)
{
	$result=$conn->query($sql);
	$row=$result->fetch_assoc();
	$count=25000+$row["counts"];
	return $count;
}

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("db.php");

//If user Actually clicked apply button
if(isset($_GET)) {

	$sql = "SELECT * FROM job_post WHERE id_jobpost='$_GET[id]'";
	  $result = $conn->query($sql);
	  if($result->num_rows > 0) 
	  {
	    	$row = $result->fetch_assoc();
	    	$id_company = $row['id_company'];
	    	$jobtitle= $row['jobtitle'];
	    	$exp_from= $row['exp_from'];
	    	$exp_to= $row['exp_to'];
	    	$email= $row['email'];
	    	$createdat= $row['createdat'];
	   }

	//Check if user has applied to job post or not. If not then add his details to apply_job_post table.
	$sql1 = "SELECT * FROM apply_job_post WHERE id_user='$_SESSION[id_user]' AND id_jobpost='$row[id_jobpost]' ";
    $result1 = $conn->query($sql1);
    if($result1->num_rows == 0) {  
    	
    	$sql = "INSERT INTO apply_job_post(id_jobpost, id_company, id_user,jobtitle,exp_from,exp_to,email,createdat) VALUES ('$_GET[id]', '$id_company', '$_SESSION[id_user]',	'$jobtitle', '$exp_from', '$exp_to','$email','$createdat')";

		if($conn->query($sql)===TRUE) {
		      
$to=$email;
$msg= "Thanks for new Registration.";   
$subject="Udhyog Alert to your Job Postings";
$headers .= 'MIME-Version: 1.0'."\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
$headers .= 'From:UDHYOG - jobpost<info@udhyog.com>'."\r\n";
$msg.="<html><head></head><body style='margin-left:32%;width:500px;'>";
$msg.="<blockquote class='quote' style='margin: 0 0 0 0ex; border-left: 0px; padding-left: 0ex'>
    <div style='margin-left: 25%; width: 500px;'>
<table width='600' border='0' cellspacing='0' cellpadding='0' style='background: #9d87fb' align='center'><tbody><tr><td colspan='4' height='10'>&nbsp;</td>
    </tr><tr><td width='30'>&nbsp;</td>
    <td width='510' style='font-family: Arial, Helvetica, sans-serif; font-size: 16px; color: #fff; font-weight: bold; text-align: center'>
    JOB RESPONSE FOR YOUR LISTED HOT JOBS
    </td>
    <td width='30'><a href='./#NOP' onclick='return false' rel='noreferrer'><img src='https://www.udhyog.com/company1/images/udhyog.png' border='0' style='vertical-align: bottom'></a></td>
    <td width='30'>&nbsp;</td>
    </tr></tbody>
	</table>
	<br><table width='600' border='0' cellspacing='0' cellpadding='0' align='center'><tbody><tr><td width='10'>&nbsp;</td>
    <td width='580' style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #444'>
    <strong>Dear User,</strong><br><br>
	Summary of Job Response based on the job listed.
    </td>
 <td width='10'>&nbsp;</td>
    </tr></tbody></table><br><table width='600' border='0' cellspacing='0' cellpadding='0' align='center' style='background: #f2f6fd'><tbody><tr><td colspan='3' height='10'></td>
    </tr><tr><td width='10'>&nbsp;</td><td width='580' style='border-bottom: #797b7e dotted 1px'><table width='100%' border='0' cellspacing='0' cellpadding='0'><tbody><tr><td colspan='4' height='5'></td>
        </tr><tr><td width='2%'>&nbsp;</td>
        <td width='96%' colspan='2'><strong style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #006eb3; text-transform: capitalize;'>$jobtitle </strong> <span style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #444'> ($exp_from - $exp_to  yrs.)</span></td>
        <td width='2%'>&nbsp;</td>
        </tr><tr><td colspan='4' height='5'></td>
        </tr><tr><td width='2%'>&nbsp;</td>
        <td width='96%' colspan='2'>
        <span style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #444'>Posted by : <a href='mailto:contactus@udhyog.com' rel='noreferrer'>$email</a> on  $createdat</span>
        </td>
        <td width='2%'>&nbsp;</td>
        </tr><tr><td colspan='3' height='10'></td>
        </tr><tr><td width='2%'>&nbsp;</td>
                    <td width='66%' style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #444'>
                    Responses Received : <a href='' target='_blank'>8</a> </td>
                    <td width='30%' rowspan='2' style='font-family: Arial, Helvetica, sans-serif; font-size: 13px; background: #006eb3; text-align: center; font-weight: bold; padding: 8px 0'>
                        <a href='https://udhyog.com/login-company.php' style='color: #fff; font-weight: bold; text-decoration: none; padding: 0 3px' target='_blank' rel='noreferrer'>View profile</a> </td>
                    <td width='2%'>&nbsp;</td>
                </tr><tr><td>&nbsp;</td>                  
                  <td>&nbsp;</td>
                </tr><tr><td colspan='4' height='15'></td>
        </tr></tbody></table></td>
        <td width='10'>&nbsp;</td>
 </tr><tr><td colspan='3' height='10'></td>
    </tr></tbody></table><br><table width='600' border='0' cellspacing='0' cellpadding='0' align='center'><tbody><tr><td style='font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #444'>
    You can have unlimited Job Posting / listing by signing In at <a href='http://www.udhyog.com' target='_blank' >www.udhyog.com</a>
    </td>
    </tr><tr><td height='20'></td>
    </tr><tr><td style='font-family: Arial, Helvetica, sans-serif; color: #444; font-size: 11px'>
    Regards,<br><strong style='color: #189BD6'>Udhyog</strong>
    <strong >.</strong>
    <strong style='color: #1169AC'>com</strong> Team
    </td>
 </tr></tbody></table><br><table width='600' border='0' cellspacing='0' cellpadding='0' align='center' style='background: #f8f8f8; border-bottom: #ececec solid 2px'><tbody><tr><td colspan='3' height='5'></td>
    </tr><tr><td colspan='3' style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-align: center'>
    <div style='display: inline-block; margin: auto; background: #fff; padding: 5px 10px'>You can reach us at</div>
    </td>
    </tr><tr><td colspan='3' height='10'></td>
    </tr><tr><td width='300' style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-align: center; color: #444; line-height: 20px'>
    <a href='./#NOP' onclick='return false' rel='noreferrer'><img src='https://www.udhyog.com/company1/images/call-icon.png' border='0'></a><br><a href='tel:1800-102-5558' target='_blank' rel='noreferrer'>044 3007 3007</a>
    </td>
    <td width='300' style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-align: center; color: #444; line-height: 20px'>
    <a href=''><img src='https://www.udhyog.com/company1/images/support-icon.png' border='0'></a><br><a href='mailto:contactus@udhyog.com'>contactus@udhyog.com</a>
    </td>
    </tr><tr><td colspan='3' height='10'></td>
    </tr></tbody></table><br><table width='600' border='0' cellspacing='0' cellpadding='0' align='center'><tbody><tr><td style='font-family: Arial, Helvetica, sans-serif; font-size: 11px; text-align: center'><a href='http://www.udhyog.com/contactus.php' style='color: #006EB3' target='_blank' rel='noreferrer'>Report a problem</a></td>
    </tr><tr><td height='10'></td>
    </tr><tr><td style='font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #9d9d9d; text-align: center'>This is a Computer-generated email, please do not reply to this message.</td>
    </tr><tr><td>&nbsp;</td>
    </tr></tbody></table></div></blockquote>
</body></html>";
    mail($to,$subject,$msg,$headers);
    echo "<script>alert(' successfully  ');</script>";
    $_SESSION['jobApplySuccess'] = true;
    			header("Location:user/index.php");
    			exit();
    		
		} else {
			echo "Error " . $sql . "<br>" . $conn->error;
		}

		$conn->close();

    }  else {
		header("Location:user/jobs.php");
		exit();
	}
	

} else {
	header("Location:user/jobs.php");
	exit();
}