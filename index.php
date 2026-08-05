<?php
// ดึงไฟล์เชื่อมต่อฐานข้อมูลเข้ามาใช้งาน
require_once 'connect.php';

try {
    // ------------------------------------------------------------------
    // ดึงข้อมูลจริงจากฐานข้อมูล
    // *หากชื่อตารางในฐานข้อมูลของคุณไม่ใช่ students ให้เปลี่ยนคำว่า students เป็นชื่อตารางของคุณ
    // ------------------------------------------------------------------
    $stmt = $conn->prepare("SELECT * FROM students WHERE full_name LIKE '%อิษฎาอร%'");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อนักเรียน - Bootstrap DataTable</title>
    
    <!-- 1. Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- 2. DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Google Fonts (Prompt) เพื่อความสวยงาม -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .highlight-me {
            background-color: #e8f4ff !important;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-primary m-0">📊 ตารางแสดงรายชื่อนักเรียน</h3>
            <div>
                <!-- เพิ่มปุ่ม GitHub ตรงนี้ -->
                <a href="วางลิ้งก์_GITHUB_ของคุณที่นี่" target="_blank" class="btn btn-dark btn-sm me-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-github mb-1" viewBox="0 0 16 16">
                        <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.012 8.012 0 0 0 16 8c0-4.42-3.58-8-8-8z"/>
                    </svg> Source Code
                </a>
                
                <span class="badge bg-success fs-6">สถานะ: ดึงข้อมูลสำเร็จ</span>
            </div>
        </div>

        <!-- ตารางแสดงผล -->
        <div class="table-responsive">
            <table id="myTable" class="table table-striped table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width: 10%;">ลำดับ (id)</th>
                        <th style="width: 20%;">เลขประจำตัว</th>
                        <th style="width: 35%;">ชื่อ-นามสกุล</th>
                        <th style="width: 15%;">ห้อง</th>
                        <th style="width: 20%;">ชื่อผู้ใช้ (Username)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // วนซ้ำ Loop ข้อมูลจากฐานข้อมูลจริง
                    foreach ($students as $row): 
                        // เช็คเงื่อนไขถ้า id เป็น 1 ให้ไฮไลต์แถวเป็นพิเศษ
                        $is_first = ($row['id'] == 1) ? 'highlight-me' : '';
                    ?>
                        <tr class="<?= $is_first ?>">
                            <td class="text-center">
                                <span class="badge <?= ($row['id'] == 1) ? 'bg-primary' : 'bg-secondary' ?>">
                                    <?= htmlspecialchars($row['id']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td>
                                <?= htmlspecialchars($row['full_name']) ?>
                                <?php if($row['id'] == 1): ?>
                                    <span class="badge bg-warning text-dark ms-1">เลขที่ 1</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['classroom']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Scripts (jQuery, Bootstrap, DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // เรียกใช้งาน DataTables พร้อมรองรับภาษาไทย
        $('#myTable').DataTable({
            "language": {
                "lengthMenu": "แสดง _MENU_ รายการ ต่อหน้า",
                "zeroRecords": "ไม่พบข้อมูลที่ค้นหา",
                "info": "แสดงหน้า _PAGE_ จาก _PAGES_",
                "infoEmpty": "ไม่มีข้อมูล",
                "infoFiltered": "(ค้นหาจากทั้งหมด _MAX_ รายการ)",
                "search": "🔍 ค้นหา:",
                "paginate": {
                    "first": "หน้าแรก",
                    "last": "หน้าสุดท้าย",
                    "next": "ถัดไป",
                    "previous": "ก่อนหน้า"
                }
            }
        });
    });
</script>

</body>
</html>