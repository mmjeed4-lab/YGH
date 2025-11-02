<?php
// تفعيل عرض الأخطاء (للتشخيص)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "yanbu_health");
if ($conn->connect_error) {
    die("خطأ في الاتصال: " . $conn->connect_error);
}

// تلقي البيانات من النموذج
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$service = $_POST['service'] ?? '';
$request_text = $_POST['request_text'] ?? '';
$center = $_POST['center'] ?? 'غير محدد';

// التحقق من البيانات
if (empty($name) || empty($phone) || empty($service) || empty($request_text)) {
    die("خطأ: يجب ملء جميع الحقول!");
}

// إدخال البيانات (مع حماية من SQL Injection بسيطة)
$stmt = $conn->prepare("INSERT INTO requests (name, phone, service, request_text, center) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $phone, $service, $request_text, $center);

if ($stmt->execute()) {
    echo "<!DOCTYPE html><html lang='ar' dir='rtl'><head><meta charset='UTF-8'><title>نجح الإرسال</title><style>body{font-family:Tahoma;text-align:center;padding:50px;background:#f0f0f0;}</style></head><body>
    <h2 style='color:green;'>✅ تم إرسال الطلب بنجاح!</h2>
    <p>سنتصل بك قريبًا على: " . htmlspecialchars($phone) . "</p>
    <a href='index.html' style='background:#007bff;color:white;padding:10px 20px;border-radius:5px;text-decoration:none;'>العودة للصفحة الرئيسية</a>
    </body></html>";
} else {
    echo "<h2 style='color:red;'>خطأ في الإرسال: " . $stmt->error . "</h2><a href='index.html'>العودة</a>";
}

$stmt->close();
$conn->close();
?>