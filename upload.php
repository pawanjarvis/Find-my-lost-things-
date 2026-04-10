<?php
// upload.php
$targetDir = "uploads/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['movie'])) {
    $file = $_FILES['movie'];
    $fileName = basename($file['name']);
    $fileSize = $file['size'];
    $fileTmp = $file['tmp_name'];
    $fileError = $file['error'];

    // केवल वीडियो फाइल (MP4, AVI, MKV आदि)
    $allowedTypes = ['video/mp4', 'video/x-msvideo', 'video/x-matroska', 'video/quicktime'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fileTmp);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        die("❌ सिर्फ वीडियो फाइल (MP4, AVI, MKV, MOV) अपलोड करें।");
    }

    // साइज लिमिट (यहाँ 500MB, आप बदल सकते हैं)
    $maxSize = 500 * 1024 * 1024; // 500 MB
    if ($fileSize > $maxSize) {
        die("❌ फाइल बहुत बड़ी है (max 500MB)");
    }

    if ($fileError !== UPLOAD_ERR_OK) {
        die("❌ अपलोड एरर: " . $fileError);
    }

    // सुरक्षित नाम बनाएँ
    $newFileName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $fileName);
    $destination = $targetDir . $newFileName;

    if (move_uploaded_file($fileTmp, $destination)) {
        echo "✅ मूवी सफलतापूर्वक अपलोड हुई!<br>";
        echo "📁 फाइल: " . htmlspecialchars($newFileName);
    } else {
        echo "❌ फाइल सेव करने में त्रुटि।";
    }
} else {
    echo "❌ गलत अनुरोध।";
}
?>