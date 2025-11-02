<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    if ($_POST['password'] ?? '' === 'Aa123456') {
        $_SESSION['admin'] = true;
    } else {
        echo '<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8"><title>دخول الأدمن</title><style>body{font-family:Tahoma;background:#f0f0f0;padding:50px;text-align:center;}input,button{padding:12px;margin:10px;width:300px;font-size:16px;border-radius:5px;}</style></head><body>
        <h2>لوحة الإدارة</h2>
        <form method="post">
            <input type="password" name="password" placeholder="كلمة المرور" required />
            <button type="submit">دخول</button>
        </form>
        </body></html>';
        exit;
    }
}

$conn = new mysqli("localhost", "root", "", "yanbu_health");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM requests WHERE status='pending' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>لوحة الإدارة</title>
    <style>
        body { font-family: Tahoma; padding: 20px; background: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background: #007bff; color: white; }
        .confirm { background: #28a745; color: white; padding: 8px 12px; border: none; cursor: pointer; border-radius: 5px; }
        .logout { background: #dc3545; color: white; padding: 10px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 20px; }
    </style>
</head>
<body>
    <h1>الطلبات الجديدة</h1>
    <a href="?logout=1" class="logout">خروج</a>
    <?php 
    if (isset($_GET['logout'])) { session_destroy(); header("Location: admin.php"); exit; }
    if ($result->num_rows == 0): ?>
        <p>لا توجد طلبات جديدة</p>
    <?php else: ?>
    <table>
        <tr>
            <th>الاسم</th><th>الجوال</th><th>الخدمة</th><th>الطلب</th><th>المركز</th><th>الوقت</th><th>إجراء</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['service']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['request_text'])) ?></td>
            <td><?= htmlspecialchars($row['center']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <form method="post" action="confirm_request.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>" />
                    <button class="confirm">تأكيد</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php endif; ?>
</body>
</html>