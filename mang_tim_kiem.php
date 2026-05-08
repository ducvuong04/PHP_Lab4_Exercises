<?php
function tim_kiem($mang, $so) {
    for ($i = 0; $i < count($mang); $i++) {
        if ($mang[$i] == $so) {
            return $i;
        }
    }
    return -1;
}

$mang_str = "";
$so_can_tim = "";
$ket_qua = "";
$mang_hien_thi = "";

if (isset($_POST["tim_kiem"])) {
    $mang_str = $_POST["mang"];
    $so_can_tim = $_POST["so_can_tim"];
    
    $mang = explode(",", $mang_str);
    $mang = array_map('trim', $mang);
    
    $vi_tri = tim_kiem($mang, $so_can_tim);
    
    $mang_hien_thi = implode(", ", $mang);
    
    if ($vi_tri != -1) {
        $ket_qua = "Tìm thấy $so_can_tim tại vị trí thứ " . ($vi_tri + 1) . " của mảng";
    } else {
        $ket_qua = "Không tìm thấy $so_can_tim trong mảng";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 6: Tìm Kiếm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>TÌM KIẾM</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="mang">Nhập mảng (cách nhau bằng dấu ",")</label>
                <input type="text" name="mang" id="mang" value="<?php echo $mang_str; ?>" required placeholder="Ví dụ: 1, 3, 5, 7, 9">
            </div>
            <div class="form-group">
                <label for="so_can_tim">Nhập số cần tìm</label>
                <input type="text" name="so_can_tim" id="so_can_tim" value="<?php echo $so_can_tim; ?>" required>
            </div>
            <button type="submit" name="tim_kiem">Tìm kiếm</button>
            
            <div class="form-group" style="margin-top: 2rem;">
                <label>Mảng</label>
                <input type="text" readonly value="<?php echo $mang_hien_thi; ?>">
            </div>
            <div class="form-group">
                <label>Kết quả tìm kiếm</label>
                <input type="text" readonly class="result-text" value="<?php echo $ket_qua; ?>">
            </div>
            <p style="text-align: center; font-size: 0.75rem; color: var(--text-muted);">(Các phần tử trong mảng sẽ cách nhau bằng dấu ",")</p>
        </form>
        
        <div class="nav-links">
            <a href="index.php" class="nav-link">Quay lại trang chủ</a>
        </div>
    </div>
</body>
</html>
