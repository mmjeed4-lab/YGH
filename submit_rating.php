<?php
// تفعيل عرض الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 1);

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "yanbu_health");
if ($conn->connect_error) {
    die("خطأ في الاتصال: " . $conn->connect_error);
}

$rating = (int)($_POST['rating'] ?? 0);
if ($rating < 1 || $rating > 5) {
    echo "خطأ: التقييم غير صالح!";
} else {
    $stmt = $conn->prepare("INSERT INTO ratings (rating) VALUES (?)");
    $stmt->bind_param("i", $rating);
    if ($stmt->execute()) {
        echo "تم حفظ التقييم بنجاح!";
    } else {
        echo "خطأ: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>