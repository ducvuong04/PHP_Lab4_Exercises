<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài Thực Hành 4 - PHP Arrays</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .grid-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        .menu-item {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            text-decoration: none;
            color: var(--text-main);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: var(--primary);
        }
        .menu-item h3 {
            font-size: 1.1rem;
            color: var(--primary);
        }
        .menu-item p {
            font-size: 0.875rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1000px;">
        <h1>Danh Sách Bài Thực Hành</h1>
        <p style="text-align: center; color: var(--text-muted); margin-top: -1rem;">Học phần: Lập trình PHP - Bài Tập Thực Hành 4</p>
        
        <div class="grid-menu">
            <a href="mang_tim_kiem.php" class="menu-item">
                <h3>Bài 6: Tìm Kiếm</h3>
                <p>Tìm vị trí của một số trong mảng một chiều bằng vòng lặp For.</p>
            </a>
            <a href="mang_thay_the.php" class="menu-item">
                <h3>Bài 7: Thay Thế</h3>
                <p>Thay thế các phần tử trong mảng bằng giá trị mới.</p>
            </a>
            <a href="mang_sap_xep.php" class="menu-item">
                <h3>Bài 8: Sắp Xếp Mảng</h3>
                <p>Sắp xếp mảng tăng dần và giảm dần sử dụng thuật toán đổi chỗ.</p>
            </a>
            <a href="mang_2chieu_dia_danh.php" class="menu-item">
                <h3>Bài 9: Danh Lam Thắng Cảnh</h3>
                <p>Hiển thị danh sách địa danh sử dụng mảng hai chiều và Foreach.</p>
            </a>
            <a href="mang_2chieu_dia_danh_sap_xep.php" class="menu-item">
                <h3>Bài 10: Thắng Cảnh Mở Rộng</h3>
                <p>Sắp xếp danh sách địa danh theo thứ tự Alphabet.</p>
            </a>
        </div>
    </div>
</body>
</html>
