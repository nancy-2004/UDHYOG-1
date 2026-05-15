<?php

//Your Mysql Config
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "udhyog_db";

include "../udhyog_last/db.php";

//Create New Database Connection
$conn = new mysqli($servername, $username, $password, $dbname);

//Check Connection
if($conn->connect_error) {
	die("Connection Failed: ". $conn->connect_error);

}
?>
<?php
   
    $subject ="Udhyog Recommended  jobs";
    $ms="<html><head></head><body style='margin-left:8%;width:500px;'>";
    $ms.="<div>
	<table align='center' bgcolor='#eff2f7' border='0' cellpadding='0' cellspacing='0' height='100%' style='border-collapse:collapse' width='100%'>
		<tbody>
		<tr><td align='center' height='20' valign='top'></td></tr>
		<tr><td align='center' valign='top' width='600'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='max-width:600px;border-collapse:collapse;border:1px solid #f0f1f6'>
			<tbody>
			<tr><td align='center' bgcolor='#FFFFFF' style='max-width:600px' valign='top' width='600'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse' width='100%'>
			<tbody>
			<tr><td align='center' bgcolor='#9d87fb' valign='top'>
			<table align='center'  border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse' width='95%'>
			<tbody>
			<tr><td height='18' valign='top'></td></tr>
			<tr>
			<td valign='top'>
			<table align='left' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse' width='105'>
			<tbody>
			<tr>
			<td height='29'>
			<a href='https://www.udhyog.com' style='color:#0e82a9;text-decoration:none' target='_blank'>
			<img alt='udhyog.com' src='https://www.udhyog.com/img/udhyog.png' style='font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#006ab9' class='CToWUd'>
			</a>
			</td>
			</tr>
			</tbody>
			</table>
			<table align='right' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse'>
			<tbody>
			<tr>
			<td width='3'></td>
			<td align='right' valign='top'>
			<a href='https://www.udhyog.com' target='_blank'>
			<img alt='' src='https://ci4.googleusercontent.com/proxy/OC1vd_K_4sGTfXUDKsH3SAkuG_XFrNBq3LAzLBxyDTKpNfY2tb2uuIPUhMV5CRYndhr8Xex-d_3dooNgWfQaUd3E1hj0NwaoTLwEIebYyFIEeIggV0JgPsyEIHWumvQDl5nJ9IYGfkyNirz_dTNM4Az3Fw=s0-d-e1-ft#https://p.naukimg.com/jphoto/s150b41b3b27e5f087a9bf60b4ca1924f45febe3f049fb69e0aeaa1d4e6097a18f1' style='border-radius:50%' class='CToWUd'>
			</a>
			</td>
			<td width='7'></td>
			</tr>
			</tbody>
			</table>
			</td>
			</tr>
			<tr><td height='15' valign='top'></td></tr>
			</tbody>
			</table>
			</td>
			</tr>
			<tr>
			<td align='center' valign='top'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse' width='92%'>
			<tbody>
			<tr><td height='30'></td></tr>
			<tr>
			<td align='center' valign='top'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse'>
			<tbody>
			<tr>
			<td align='center' style='font-family:'Roboto',Arial;font-size:20px;text-align:center;color:#333333;font-weight:bold;line-height:23px' valign='top' width='370'>
             Job Recommendations
            </td>
			</tr>
			</tbody>
			</table>
			</td>
			</tr>			
			<tr><td height='10' style='border-bottom:1px solid #eeeeee'></td></tr>";
			 
			
           $sql2="SELECT email,desigantion,fun_area,role from users";
            $result2 = $conn->query($sql2);
            if($result2->num_rows > 0) {
                
                while($row2 = $result2->fetch_assoc()) 
                {
                 $to ='selvamgk22@gmail.com';
                   //print_r($to); 
                 $query ="SELECT fun_area,jobtitle,exp_from,exp_to,skills,joblocation,role from  job_post WHERE jobtitle ='".$row2['designation']."' or fun_area ='".$row2['fun_area']."' or role='".$row2['role']."' and fun_area!='' ORDER BY id_jobpost DESC limit 0,5 ";    
                  $results = $conn->query($query);
                  while($row1 = $results->fetch_assoc())     
                  {
                   $fun_area  = $row1['fun_area'];	
                   $job_title = $row1['jobtitle'];
                   $expfrom = $row1['exp_from'];
                   $expto = $row1['exp_to'];
                   $skill = $row1['skills'];
                   $location = $row1['joblocation'];
			$ms.="<tr>
			<td valign='top' align='left'>
			<a href='https://www.udhyog.com/login-candidates.php'style='text-decoration:none' target='_blank'>
			<table width='100%' border='0' align='left' cellpadding='0' cellspacing='0' style='border-collapse:collapse'>
			<tbody>
			<tr>
			<td valign='top' align='left'>
			<table width='100%' border='0' align='left' cellpadding='0' cellspacing='0' style='border-collapse:collapse'>
			<tbody>
			<tr>
			<td align='left' valign='top' style='font-family:'Roboto',Arial;font-size:15px;text-align:left;font-weight:500;color:#4a90e2;line-height:20px'>
			<a href='https://www.udhyog.com/login-candidates.php' style='text-decoration:none;color:#4a90e2' target='_blank' > $job_title
			<br>
			<tr><td height='15'></td></tr>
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
			<td align='left' style='font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px'>$expfrom - $expto 
			</td>
			</tr>
			
			<tr>
			<td valign='middle' align='center'>
			<img src='https://ci3.googleusercontent.com/proxy/WVJF0613rSaFMrmlY22PtMqXdu-U_sUD-hJmTQH7bo50YdeeJUKrJz7HERyrZhi1Z4nWQDgtYS9ckmMl1Copdmgn-seRIei6K0RfPge2Mpy6Iw=s0-d-e1-ft#http://ieplads.com/mailers/2018/naukri/9may/images/icon-loc.png' alt='' border='0' class='CToWUd'>
			</td>
			<td width='7'></td>
			<td align='left' style='font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px'>$location
			</td>
			</tr>
			
			<tr>
			<td valign='middle' align='center'>
			<img src='https://ci5.googleusercontent.com/proxy/XrZsTRCOUcs30aZ8wdXlf-HW5tpF98VPDykUJdC3o5frfb2RsatpfVdrLqUF5oI7ElnIWImIro3JbPw_WhW4eVlhFgCnV5A3ZM2bkiGN5cXu3JV9=s0-d-e1-ft#http://ieplads.com/mailers/2018/naukri/9may/images/icon-tools.png' alt='' border='0' class='CToWUd'>
			</td>
			<td width='7'></td>
			<td align='left' style='font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px'>$skill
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
			<tr><td height='10' style='border-bottom:1px solid #eeeeee'></td></tr>";
			
            }
                }
            $ms.="<tr><td align='center' bgcolor='#f1f5fe' valign='top'>
			<table align='center' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse' width='95%'>
			<tbody>
			<tr><td height='15'></td></tr>
			</tbody></table>
			</td>
			</tr>
				
			<tr>
					<td align='center' valign='top'>
					<table align='center' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse' width='95%'>
					<tbody>
					<tr><td height='30'></td></tr>
					<tr><td align='center' valign='top'>
					<table align='center' border='0' cellpadding='0' cellspacing='0' style='border-collapse:collapse'>
					<tbody>
					<tr>
					<td align='center' bgcolor='#429FFC' height='40' width='270'>
					<a href='https://www.udhyog.com/login-candidates.php' style='font-family:'Roboto',Arial;font-weight:bold;font-size:14px;color:#fff!important;text-decoration:none!important;display:block;line-height:40px;text-transform:uppercase' target='_blank' >
                       VIEW ALL RECOMMENDATIONS
                     </a>
					 </td>
					 </tr>
					 </tbody>
					 </table>					
					 </td>
					 </tr>									
						</tbody>
						</table>
						</td>
						</tr>						
						
				</tbody>
				</table>
				</td>
				</tr>
				</tbody>
				</table>
				</td>
				</tr>
				</tbody>
				</table>
				</td>
				</tr>
				<tr>
				</tr>
				</tbody>
				</table>
				</div>
</body></html>";

$headers = "MIME-Version: 1.0"."\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
$headers .= 'From:UDHYOG - Recommended Jobs<udhyogalert@udhyog.com>'."\r\n";
//$headers .= 'Cc: selvamgk22@gmail.com' . "\r\n";
// $headers .= 'Bcc: myboss3@example.com, myboss4@example.com' . "\r\n";
                    
mail($to,$subject,$ms,$headers);

}

?>