<?php
// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$host     = "sql203.infinityfree.com";
$username = "if0_42203244";       // Username ของคุณ
$password = "Shizuai095";           // Password ของคุณ
$dbname   = "if0_42203244_students"; // ชื่อฐานข้อมูลของคุณ

try {
    // เชื่อมต่อฐานข้อมูลด้วย PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ข้อความแสดงเมื่อเชื่อมต่อสำเร็จ (ใช้สำหรับ Capture หน้าจอ)
    echo "<div style='font-family: Tahoma, sans-serif; text-align: center; margin-top: 50px;'>";
    echo "<h2 style='color: #28a745;'>✅ เชื่อมต่อฐานข้อมูลสำเร็จ!</h2>";
    echo "<h3 style='color: #333;'>ผู้พัฒนา: <span style='color: #007bff;'>[อิษฎาอร โชคมงคลเสถียร]</span></h3>";
    echo "<p style='color: #6c757d;'>วันที่ตรวจสอบ: " . date('Y-m-d H:i:s') . "</p>";
    echo "</div>";

} catch(PDOException $e) {
    // กรณีเชื่อมต่อล้มเหลว
    echo "<div style='font-family: Tahoma, sans-serif; text-align: center; margin-top: 50px;'>";
    echo "<h2 style='color: #dc3545;'>❌ เชื่อมต่อฐานข้อมูลล้มเหลว</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>