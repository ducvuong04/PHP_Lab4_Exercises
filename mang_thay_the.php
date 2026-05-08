<?php
function thay_the($mang, $cu, $moi) {
    for ($i = 0; $i < count($mang); $i++) {
        if ($mang[$i] == $cu) {
            $mang[$i] = $moi;
        }
    }
    return $mang;
}

$mang_str = "";
$gia_tri_cu = "";
$gia_tri_moi = "";
$mang_cu_str = "";
$mang_moi_str = "";

if (isset($_POST["thay_the"])) {
    $mang_str = $_POST["mang"];
    $gia_tri_cu = $_POST["gia_tri_cu"];
    $gia_tri_moi = $_POST["gia_tri_moi"];
    
    $mang = explode(",", $mang_str);
    $mang = array_map('trim', $mang);
    
    $mang_cu_str = implode("  ", $mang);
    
    $mang_moi = thay_the($mang, $gia_tri_cu, $gia_tri_moi);
    $mang_moi_str = implode("  ", $mang_moi);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 7: Thay Thế</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .mang-box {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>THAY THẾ</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="mang">Nhập các phần tử</label>
                <input type="text" name="mang" id="mang" value="<?php echo $mang_str; ?>" required>
            </div>
            <div class="form-group">
                <label for="gia_tri_cu">Giá trị cần thay thế</label>
                <input type="text" name="gia_tri_cu" id="gia_tri_cu" value="<?php echo $gia_tri_cu; ?>" required>
            </div>
            <div class="form-group">
                <label for="gia_tri_moi">Giá trị thay thế</label>
                <input type="text" name="gia_tri_moi" id="gia_tri_moi" value="<?php echo $gia_tri_moi; ?>" required>
            </div>
            <button type="submit" name="thay_the">Thay thế</button>
            
            <div class="form-group" style="margin-top: 2rem;">
                <label>Mảng cũ</label>
                <div class="mang-box"><?php echo $mang_cu_str; ?></div>
            </div>
            <div class="form-group">
                <label>Mảng sau khi thay thế</label>
                <div class="mang-box" style="background: #dcfce7; color: #15803d; border-color: #86efac;"><?php echo $mang_moi_str; ?></div>
            </div>
            <p style="text-align: center; font-size: 0.75rem; color: var(--text-muted);">(<span style="color: #ef4444;">Ghi chú:</span> Các phần tử trong mảng sẽ cách nhau bằng dấu ",")</p>
        </form>
        
        <div class="nav-links">
            <a href="index.php" class="nav-link">Quay lại trang chủ</a>
        </div>
    </div>
</body>
</html>
