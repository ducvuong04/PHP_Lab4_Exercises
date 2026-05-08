<?php
function hoan_vi(&$a, &$b) {
    $temp = $a;
    $a = $b;
    $b = $temp;
}

function sap_tang($mang) {
    $n = count($mang);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($mang[$i] > $mang[$j]) {
                hoan_vi($mang[$i], $mang[$j]);
            }
        }
    }
    return $mang;
}

function sap_giam($mang) {
    $n = count($mang);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($mang[$i] < $mang[$j]) {
                hoan_vi($mang[$i], $mang[$j]);
            }
        }
    }
    return $mang;
}

$mang_str = "";
$mang_tang_str = "";
$mang_giam_str = "";

if (isset($_POST["sap_xep"])) {
    $mang_str = $_POST["mang"];
    $mang = explode(",", $mang_str);
    $mang = array_map('trim', $mang);
    
    $mang_tang = sap_tang($mang);
    $mang_tang_str = implode(", ", $mang_tang);
    
    $mang_giam = sap_giam($mang);
    $mang_giam_str = implode(", ", $mang_giam);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 8: Sắp Xếp Mảng</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .result-group {
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            padding: 1.5rem;
            border-radius: 16px;
            margin-top: 2rem;
        }
        .result-title {
            color: #0f766e;
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>SẮP XẾP MẢNG</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="mang">Nhập mảng</label>
                <div style="display: flex; gap: 0.5rem; align-items: center;">
                    <input type="text" name="mang" id="mang" value="<?php echo $mang_str; ?>" required style="flex: 1;">
                    <span style="color: #ef4444; font-weight: 700;">(*)</span>
                </div>
            </div>
            <button type="submit" name="sap_xep">Sắp xếp tăng/giảm</button>
            
            <div class="result-group">
                <div class="result-title">Sau khi sắp xếp:</div>
                <div class="form-group">
                    <label>Tăng dần:</label>
                    <input type="text" readonly value="<?php echo $mang_tang_str; ?>" style="background: #ccfbf1; color: #115e59;">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Giảm dần:</label>
                    <input type="text" readonly value="<?php echo $mang_giam_str; ?>" style="background: #ccfbf1; color: #115e59;">
                </div>
            </div>
            <p style="text-align: center; font-size: 0.75rem; color: var(--text-muted); margin-top: 1.5rem;">
                <span style="color: #ef4444; font-weight: 700;">(*)</span> Các số được nhập cách nhau bằng dấu ","
            </p>
        </form>
        
        <div class="nav-links">
            <a href="index.php" class="nav-link">Quay lại trang chủ</a>
        </div>
    </div>
</body>
</html>
