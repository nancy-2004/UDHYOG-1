<?php
//To Handle Session Variables on This Page
session_start();

if (empty($_SESSION['id_company'])) {
	header("Location: ../index.php");
	exit();
}

$qualification = '';

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");

//if user Actually clicked Add Post Button
if (isset($_POST)) {

	// New way using prepared statements. This is safe from SQL INJECTION. Should consider to update to this method when many people are using this method.


	//$stmt = $conn->prepare("INSERT INTO job_post(id_company, jobtitle, description, minimumsalary, maximumsalary, experience, qualification,skills) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?)");

	//$stmt->bind_param($_SESSION['id_company'], $jobtitle, $description, $minimumsalary, $maximumsalary, $experience, $qualification, $skills);

	$jobtitle = mysqli_real_escape_string($conn, $_POST['jobtitle']);
	if (!empty($_POST['website'])) {

		$website = trim($_POST['website']);

		// https:// illa na add pannum
		if (!preg_match("~^(?:f|ht)tps?://~i", $website)) {
			$website = "https://www." . $website;
		}

		// Validate URL format
		if (!filter_var($website, FILTER_VALIDATE_URL)) {
			die("Invalid Website URL");
		}

		// Escape after validation
		$website = mysqli_real_escape_string($conn, $website);
	} else {
		$website = "";
	}
	$description = mysqli_real_escape_string($conn, $_POST['description']);

	$currency = mysqli_real_escape_string($conn, $_POST['currency']);
	$exp_annum = mysqli_real_escape_string($conn, $_POST['exp_annum']);
	$min_salary = str_replace(',', '', $_POST['min_salary']);
	$max_salary = str_replace(',', '', $_POST['max_salary']);

	$min_salary = mysqli_real_escape_string($conn, $min_salary);
	$max_salary = mysqli_real_escape_string($conn, $max_salary);

	$exp_from = mysqli_real_escape_string($conn, $_POST['exp_from']);
	$exp_to = mysqli_real_escape_string($conn, $_POST['exp_to']);
	if (!empty($_POST['qualification'])) {
		$qualification = implode(',', $_POST['qualification']); // array → string
		$qualification = mysqli_real_escape_string($conn, $qualification);
	}
	$skills = isset($_POST['skills'])
		? mysqli_real_escape_string($conn, trim($_POST['skills']))
		: '';

	// $skills = mysqli_real_escape_string($conn, $_POST['skills']);
	$jobtype = mysqli_real_escape_string($conn, $_POST['jobtype']);
	$industrytype = mysqli_real_escape_string($conn, $_POST['industrytype']);
	$joblocation = mysqli_real_escape_string($conn, $_POST['joblocation']);
	$hire = mysqli_real_escape_string($conn, $_POST['hire']);
	//$languagesknown = mysqli_real_escape_string($conn, $_POST['languagesknown']);
	$email = mysqli_real_escape_string($conn, $_POST['email']);
	$address = mysqli_real_escape_string($conn, $_POST['address']);
	$industry = mysqli_real_escape_string($conn, $_POST['industry']);
	$phone = mysqli_real_escape_string($conn, $_POST['phone']);


	// $aemail = mysqli_real_escape_string($conn, $_POST['aemail']);
	$fun_area = mysqli_real_escape_string($conn, $_POST['fun_area']);
	$funother = mysqli_real_escape_string($conn, $_POST['funother']);
	$role = mysqli_real_escape_string($conn, $_POST['role']);
	$loc_other = mysqli_real_escape_string($conn, $_POST['loc_other']);
	$mcq_data = isset($_POST['mcq_data']) ? mysqli_real_escape_string($conn, $_POST['mcq_data']) : '';
	$qualification = implode(', ', (array)$_POST['qualification']);
	$languagesknown = implode(', ', (array)$_POST['languagesknown']);


	//if($stmt->execute()) {
	//If data Inserted successfully then redirect to dashboard
	//$_SESSION['jobPostSuccess'] = true;
	//header("Location: index.php");
	//exit();
	//} else {
	//If data failed to insert then show that error. Note: This condition should not come unless we as a developer make mistake or someone tries to hack their way in and mess up :D
	//echo "Error ";
	//}

	//$stmt->close();

	//THIS IS NOT SAFE FROM SQL INJECTION BUT OK TO USE WITH SMALL TO MEDIUM SIZE AUDIENCE
	$createdat = new DateTime("now", new DateTimeZone("Asia/Kolkata"));
	$createdat = $createdat->format("Y-m-d H:i:s");
	//Insert Job Post Query 
$sql = "INSERT INTO job_post(id_company, jobtitle, website, description, 
	 min_salary, max_salary, currency, exp_annum, exp_from, exp_to, qualification, skills, jobtype, industrytype, joblocation, hire, languagesknown, email, phone, address, industry, role, fun_area, funother, loc_other, createdat, mcq_questions) 
	 VALUES 
	 ('$_SESSION[id_company]', '$jobtitle', '$website', '$description', 
	 '$min_salary', '$max_salary', '$currency', '$exp_annum', '$exp_from', '$exp_to', '$qualification', '$skills', '$jobtype', '$industrytype', '$joblocation', '$hire', '$languagesknown', '$email', '$phone', '$address', '$industry', '$role', '$fun_area', '$funother', '$loc_other', '$createdat', '$mcq_data')";
	if ($conn->query($sql)) {
		$job_id = $conn->insert_id;

		// Important Skills Insert
		if (!empty($_POST['important_skills'])) {

			$importantSkills = mysqli_real_escape_string($conn, $_POST['important_skills']);

			$conn->query("INSERT INTO job_important_skills 
                  (jobpost_id, important_skills) 
                  VALUES 
                  ('$job_id', '$importantSkills')");
		}
		$to = "$email";
		$msg = "Thanks for new Registration.";
		$subject = "Welcome to udhyog.com - JobPost Confirmation Mail";
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headers .= 'From:UDHYOG - jobpost<info@udhyog.com>' . "\r\n";

		$ms = "<html><head></head><body style='margin-left:8%;width:500px;'>";
		$ms .= "<blockquote class='quote' style='margin: 0 0 0 0ex; border-left: 0px; padding-left: 0ex'>
    <div style='margin-left: 25%; width: 500px;'>
    <table width='600' border='0' cellspacing='0' cellpadding='0' style='background: #00c0ef' align='center'><tbody><tr><td width='30'>&nbsp;</td>
    <td width='510' style='font-family: Arial, Helvetica, sans-serif; font-size: 16px; color: #fff; font-weight: bold; text-align: center'>
    STATUS OF YOUR LISTED HOT JOBS
    </td>
    <td width='30'><a href='./#NOP' onclick='return false' rel='noreferrer'><img src='https://www.udhyog.com/img/udhyog.png' border='0' style='vertical-align: bottom'></a></td>
    <td width='30'>&nbsp;</td>
    </tr></tbody>
	</table>
	<br><table width='600' border='0' cellspacing='0' cellpadding='0' align='center'><tbody><tr><td width='10'>&nbsp;</td>
    <td width='580' style='font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #444'>
    <p>Dear Member,</p>
    <strong>Greetings from Udhyog.com,</strong>
    </td>
 <td width='10'>&nbsp;</td>
    </tr></tbody></table><br><table width='600' border='0' cellspacing='0' cellpadding='0' align='center' style='background: #f2f6fd'><tbody><tr><td colspan='3' height='10'></td>
    </tr><tr><td width='10'>&nbsp;</td><td width='580' style='border-bottom: #797b7e dotted 1px'><table width='100%' border='0' cellspacing='0' cellpadding='0'><tbody><tr><td colspan='4' height='5'></td>
        </tr><tr>
        <td width='96%' colspan='2' style='font-family: Arial , Helvetica, sans-serif; font-size: 12px;'>We have listed your Hot Jobs in our site udhyog.com.<br>
		Please Check your Dashboard by sign in the link <a href='https://www.udhyog.com/login-company.php' target='_blank'><span style='color:#03a9f4;'> www.udhyog.com</span></a><br>
		If you need any assistance, please write to us,<span><a href='mailto:info@udhyog.com'>info@udhyog.com</a></span>
		</td>
        <td width='2%'>&nbsp;</td>
        </tr><tr><td colspan='4' height='5'></td>
        </tr><tr><td width='2%'>&nbsp;</td>
        <td width='2%'>&nbsp;</td>
        <tr>
			<td align='center' valign='top'>
			<table  width='200%' align='center' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse background:green;'>
			<tbody>
			<tr>
			<td align='center' style='font-weight:700;text-transform:uppercase;background: #9fb99f;' valign='top' width='370'>
            LISTED JOBS
            </td>
			</tr>
			</tbody>
			</table>
			</td>
			</tr>			
			<tr><td height='10' style='border-bottom:'1px solid #7a11ef'></td></tr>
        <tr>
			<td valign='top' align='left'>
			<a href='https://www.udhyog.com/login-candidates.php'style='text-decoration:none' target='_blank'>
			<table width='200%' border='0'  cellpadding='0' cellspacing='0' style='border-collapse:collapse;background: #e9e9ef;'>
			<tbody>
			<tr>
			<td valign='top' align='left'>
			<table width='100%' border='0' align='left' cellpadding='0' cellspacing='0' style='border-collapse:collapse'>
			<tbody>
			<tr>
			<td align='left' valign='top' style='font-family:'Roboto',Arial;font-size:16px;text-align:left;font-weight:700;color:#4a90e2;line-height:20px'>
			<a href='https://www.udhyog.com/login-candidates.php' style='text-decoration:none;color:#4a90e2' target='_blank' >$jobtitle
			<br>
			
			</span>
			</a>
			</td>
			</tr>
			</tbody>
			</table>
			</td>
			</tr>
			
			<tr><td valign='top' align='left'>
			<table width='100%' border='0' align='left' cellpadding='0' cellspacing='0' style='border-collapse:collapse'>
			<tbody>
			<tr>
			<td align='center' width='10'>
			<img src='https://ci3.googleusercontent.com/proxy/hKpkI-T21TlBPYtjeDu9g7n2TgrvXQvpCl7d_m1nkn8c-XbKX6XzZh1NXAdQA79g4Bd2Du0M3YoGacHYvD1Ybd-nEF2RBom_M1TN6oX5opRo=s0-d-e1-ft#http://ieplads.com/mailers/2018/naukri/9may/images/icon-ex.png' alt='' border='0' class='CToWUd'>
			</td>
			<td width='7'></td>
			<td align='left' style='font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px'>$exp_from - $exp_to yrs
			</td>
			</tr>
			
			<tr>
			<td valign='middle' align='center'>
			<img src='https://ci3.googleusercontent.com/proxy/WVJF0613rSaFMrmlY22PtMqXdu-U_sUD-hJmTQH7bo50YdeeJUKrJz7HERyrZhi1Z4nWQDgtYS9ckmMl1Copdmgn-seRIei6K0RfPge2Mpy6Iw=s0-d-e1-ft#http://ieplads.com/mailers/2018/naukri/9may/images/icon-loc.png' alt='' border='0' class='CToWUd'>
			</td>
			<td width='7'></td>
			<td align='left' style='font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px'>$joblocation
			</td>
			</tr>
			
			<tr>
			<td valign='middle' align='center'>
			<img src='https://ci5.googleusercontent.com/proxy/XrZsTRCOUcs30aZ8wdXlf-HW5tpF98VPDykUJdC3o5frfb2RsatpfVdrLqUF5oI7ElnIWImIro3JbPw_WhW4eVlhFgCnV5A3ZM2bkiGN5cXu3JV9=s0-d-e1-ft#http://ieplads.com/mailers/2018/naukri/9may/images/icon-tools.png' alt='' border='0' class='CToWUd'>
			</td>
			<td width='7'></td>
			<td align='left' style='font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px'> $skills
			</td>
			</tr>
			</tbody>
			</table>
			</td>
			</tr>
			</tbody>
			</table>
			</a>
			</td>
			</tr>
            <tr><td height='10' style='border-bottom:1px solid #eeeeee'></td></tr>
        </tr><br>
        <tr><td colspan='3' height='10'>Note:</td></tr><br>
        
		<tr>                   
            <tr>
        <td width='96%' colspan='2' style='font-family: Arial , Helvetica, sans-serif; font-size: 12px;'>1.If it is not relavent to you, Kindly ignore this mail.<br><br>
		2.If you are Interested in continuing to receive Job Seekers response, Kindly register with us. (If not registered).
		<a href='https://www.udhyog.com/register-company.php' target='_blank'><span style='color:#03a9f4;'> www.udhyog.com</span></a><br><br>
		3.<strong style='font-family: Arial , Helvetica, sans-serif; font-size: 14px;'>IT'S ABSOLUTELY FREE</strong> (No hidden charges).<br><br>
		4.Please<a href='https://www.udhyog.com/contactus.php'> UNSUBSCRIBE</a>, If you wish not to receive this mail.
		</td>
        <td width='2%'>&nbsp;</td>
        </tr><td width='2%'>&nbsp;</td>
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
		mail($to, $subject, $ms, $headers);
		echo "<script>alert('Thanks for the jobpost. ');</script>";
		echo "<script>window.location = 'index.php';</script>";
		exit();
	} else {
		//If data failed to insert then show that error. Note: This condition should not come unless we as a developer make mistake or someone tries to hack their way in and mess up :D
		echo "Error " . $sql . "<br>" . $conn->error;
	}

	//Close database connection. Not compulsory but good practice.
	$conn->close();
} else {
	//redirect them back to dashboard page if they didn't click Add Post button
	header("Location: create-job-post.php");
	exit();
}
