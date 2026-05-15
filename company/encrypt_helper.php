<?php
define('ENCRYPT_KEY', 'your-secret-key-32chars!!change!!'); // 32 chars, keep secret

function encryptId($id) {
    $iv = openssl_random_pseudo_bytes(16);
    $encrypted = openssl_encrypt($id, 'AES-256-CBC', ENCRYPT_KEY, 0, $iv);
    return urlencode(base64_encode($iv . '::' . $encrypted));
}

function decryptId($token) {
    if ($token === null || $token === '') {
        return false;
    }

    $decoded = base64_decode(urldecode($token), true);
    if ($decoded === false || strpos($decoded, '::') === false) {
        return false;
    }

    $parts = explode('::', $decoded, 2);
    if (count($parts) !== 2 || strlen($parts[0]) !== 16 || $parts[1] === '') {
        return false;
    }

    list($iv, $encrypted) = $parts;
    return openssl_decrypt($encrypted, 'AES-256-CBC', ENCRYPT_KEY, 0, $iv);
}

function encodeShareToken($token) {
    return rtrim(strtr(base64_encode($token), '+/', '-_'), '=');
}

function decodeShareToken($token) {
    if ($token === null || $token === '') {
        return false;
    }

    $padded = str_pad(strtr($token, '-_', '+/'), strlen($token) + (4 - strlen($token) % 4) % 4, '=');
    $decoded = base64_decode($padded, true);
    if ($decoded !== false) {
        return $decoded;
    }

    $legacyPadded = str_pad(strtr($token, '-x', '+/'), strlen($token) + (4 - strlen($token) % 4) % 4, '=');
    return base64_decode($legacyPadded, true);
}

function decodeJobSlug($jobSlug) {
    if ($jobSlug === null || $jobSlug === '') {
        return false;
    }

    $candidates = [];
    $tildePos = strpos($jobSlug, '~');
    if ($tildePos !== false) {
        $candidates[] = substr($jobSlug, 0, $tildePos);
    } else {
        $candidates[] = $jobSlug;
        $offset = 0;
        $positions = [];
        while (($pos = strpos($jobSlug, '-', $offset)) !== false) {
            $positions[] = $pos;
            $offset = $pos + 1;
        }
        for ($i = count($positions) - 1; $i >= 0; $i--) {
            $candidates[] = substr($jobSlug, 0, $positions[$i]);
        }
    }

    foreach (array_unique($candidates) as $candidate) {
        $decodedToken = decodeShareToken($candidate);
        $decryptedId = $decodedToken ? decryptId($decodedToken) : false;
        if ($decryptedId && is_numeric($decryptedId)) {
            return $decryptedId;
        }
    }

    return false;
}

function createJobDescriptionSlug($description) {
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', trim(strip_tags(stripcslashes($description ?? '')))));
    return trim($slug, '-');
}

function findJobPostIdByDescriptionSlug($conn, $descriptionSlug, $companyId = null) {
    if ($descriptionSlug === null || $descriptionSlug === '') {
        return false;
    }

    if ($companyId !== null) {
        $stmt = $conn->prepare("SELECT id_jobpost, description FROM job_post WHERE id_company = ? ORDER BY id_jobpost DESC");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("i", $companyId);
    } else {
        $stmt = $conn->prepare("SELECT id_jobpost, description FROM job_post ORDER BY id_jobpost DESC");
        if (!$stmt) {
            return false;
        }
    }

    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        if (createJobDescriptionSlug($row['description']) === $descriptionSlug) {
            $stmt->close();
            return $row['id_jobpost'];
        }
    }

    $stmt->close();
    return false;
}
function createJobTitleSlug($jobtitle, $companyname = '', $location = '') {
    $parts = array_filter([$jobtitle, $companyname, $location]);
    $combined = implode('-', $parts);
    $slug = strtolower(trim($combined));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    return trim($slug, '-');
}

function findJobPostIdByTitleSlug($conn, $slug) {
    // Fetch all jobs and match slug
    $result = $conn->query("SELECT j.id_jobpost, j.jobtitle, j.joblocation, c.companyname 
                            FROM job_post j JOIN company c ON j.id_company = c.id_company");
    while ($row = $result->fetch_assoc()) {
        $candidate = createJobTitleSlug($row['jobtitle'], $row['companyname'], $row['joblocation']);
        if ($candidate === $slug) {
            return $row['id_jobpost'];
        }
    }
    return null;
}
?>

