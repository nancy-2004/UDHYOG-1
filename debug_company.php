<?php
session_start();
require_once("db.php");

// PUT THE COMPANY EMAIL HERE
$company_email = "rainbowmultitech@gmail.com";  // ← CHANGE THIS
$test_password = "Rimpl@2026";

echo "<h2>Company Login Debug</h2>";

// Generate all formats
$format1 = md5($test_password);
$format2 = base64_encode(md5($test_password));
$format3 = strrev(md5($test_password));
$format4 = base64_encode(strrev(md5($test_password)));

echo "Testing password: $test_password<br><br>";
echo "Format 1 (Plain MD5): $format1<br>";
echo "Format 2 (Base64 MD5): $format2<br>";
echo "Format 3 (Reversed MD5): $format3<br>";
echo "Format 4 (Base64 Reversed): $format4<br><br>";

// Check database
$sql = "SELECT id_company, companyname, email, contactno, password, is_verified 
        FROM company 
        WHERE email = '$company_email'";

$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    echo "<h3>Company Found:</h3>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Contact No: " . $row['contactno'] . "<br>";
    echo "Stored Password: " . $row['password'] . "<br>";
    echo "is_verified: " . $row['is_verified'] . "<br><br>";
    
    // Check which format matches
    if ($row['password'] == $format1) {
        echo "<span style='color:green'>✅ Matches Format 1</span><br>";
    } elseif ($row['password'] == $format2) {
        echo "<span style='color:green'>✅ Matches Format 2</span><br>";
    } elseif ($row['password'] == $format3) {
        echo "<span style='color:green'>✅ Matches Format 3</span><br>";
    } elseif ($row['password'] == $format4) {
        echo "<span style='color:green'>✅ Matches Format 4</span><br>";
    } else {
        echo "<span style='color:red'>❌ NO MATCH! Password format unknown</span><br>";
    }
    
    // Check verification
    if ($row['is_verified'] != 1) {
        echo "<br><span style='color:red'>❌ is_verified = " . $row['is_verified'] . " (Account not verified)</span><br>";
        echo "Run: UPDATE company SET is_verified = 1 WHERE email = '$company_email';<br>";
    }
    
} else {
    echo "<span style='color:red'>❌ Company not found with email: $company_email</span><br>";
}
?>