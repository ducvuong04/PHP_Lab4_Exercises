<?php
$mang_dia_danh = array(
    array("ma" => "nt", "ten" => "Biển Nha Trang", "hinh" => "nha_trang.png"),
    array("ma" => "dl", "ten" => "Thành phố Đà Lạt", "hinh" => "da_lat.png"),
    array("ma" => "vt", "ten" => "Biển Vũng Tàu", "hinh" => "vung_tau.png"),
    array("ma" => "hl", "ten" => "Vịnh Hạ Long", "hinh" => "ha_long.png"),
    array("ma" => "pt", "ten" => "Biển Phan Thiết", "hinh" => "phan_thiet.png"),
    array("ma" => "ht", "ten" => "Biển Hà Tiên", "hinh" => "ha_tien.png"),
    array("ma" => "pq", "ten" => "Đảo Phú Quốc", "hinh" => "phu_quoc.png")
);

// Sắp xếp mảng theo tên địa danh Alphabet
function compare($x, $y) {
    return strcasecmp($x['ten'], $y['ten']);
}

usort($mang_dia_danh, "compare");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 10: Thắng Cảnh (Đã sắp xếp)</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            align-items: flex-start;
            padding-top: 5rem;
        }
        .container {
            max-width: 1000px;
        }
        .side-nav ul {
            list-style: none;
            padding: 0;
        }
        .side-nav li {
            margin-bottom: 0.5rem;
        }
        .side-nav a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            display: block;
            padding: 0.5rem;
            border-radius: 8px;
        }
        .side-nav a:hover {
            background: rgba(99, 102, 241, 0.1);
            padding-left: 1rem;
        }
        .nav-card {
            background: rgba(255, 255, 255, 0.5);
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid var(--border);
        }
    </style>
</head>
<body>
    <div class="container" id="top">
        <h1>THẮNG CẢNH (SẮP XẾP)</h1>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">Danh sách đã được sắp xếp theo thứ tự Alphabet</p>
        
        <div class="attraction-container">
            <!-- Side Navigation -->
            <div class="side-nav">
                <div class="nav-card">
                    <h3 style="font-size: 1rem; margin-bottom: 1rem; color: var(--text-muted);">Danh sách địa danh</h3>
                    <ul>
                        <?php foreach ($mang_dia_danh as $dia_danh): ?>
                            <li><a href="#<?php echo $dia_danh['ma']; ?>"><?php echo $dia_danh['ten']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content-area">
                <?php foreach ($mang_dia_danh as $dia_danh): ?>
                    <div class="attraction-card" id="<?php echo $dia_danh['ma']; ?>">
                        <img src="images/<?php echo $dia_danh['hinh']; ?>" alt="<?php echo $dia_danh['ten']; ?>">
                        <div class="attraction-info">
                            <h2 style="font-size: 1.25rem; color: var(--text-main);"><?php echo $dia_danh['ten']; ?></h2>
                            <a href="#top" class="back-to-top">↑ Quay về đầu trang</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="nav-links" style="margin-top: 4rem;">
            <a href="index.php" class="nav-link">Quay lại trang chủ</a>
        </div>
    </div>
</body>
</html>
