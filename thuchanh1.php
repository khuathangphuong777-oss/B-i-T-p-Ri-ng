<?php
// Form liên hệ hỗ trợ - Hệ thống quản lý khóa học và đăng ký học phần
// Buổi 3: kiểm tra dữ liệu phía server, chưa lưu vào CSDL

// Mã hóa dữ liệu trước khi in ra HTML (chống XSS)
function e($s)
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// Lấy 1 trường từ $_POST: chỉ nhận chuỗi UTF-8 hợp lệ, cắt khoảng trắng 2 đầu
function layDuLieu($key)
{
    $raw = $_POST[$key] ?? "";
    if (!is_string($raw) || !mb_check_encoding($raw, "UTF-8")) {
        return "";
    }
    return trim($raw);
}

// Chuẩn hóa dữ liệu trước khi kiểm tra
function chuanHoa($input)
{
    $input["ho_ten"] = preg_replace('/\s+/u', " ", $input["ho_ten"]);
    $input["email"]  = strtolower($input["email"]);
    $input["noi_dung"] = str_replace("\r\n", "\n", $input["noi_dung"]);
    return $input;
}

// Trả về mảng lỗi, key trùng với tên trường
function kiemTra($input, $dsChuDe)
{
    $errors = [];

    if ($input["ho_ten"] === "") {
        $errors["ho_ten"] = "Vui lòng nhập họ tên.";
    } elseif (!preg_match('/^[\p{L}\p{M} ]{2,50}$/u', $input["ho_ten"])) {
        $errors["ho_ten"] = "Họ tên dài 2-50 ký tự, chỉ gồm chữ cái và khoảng trắng.";
    }

    if ($input["email"] === "") {
        $errors["email"] = "Vui lòng nhập email.";
    } elseif (strlen($input["email"]) > 100 || !filter_var($input["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email không đúng định dạng (tối đa 100 ký tự).";
    }

    // Chỉ chấp nhận giá trị có trong danh sách
    if ($input["chu_de"] === "") {
        $errors["chu_de"] = "Vui lòng chọn chủ đề.";
    } elseif (!array_key_exists($input["chu_de"], $dsChuDe)) {
        $errors["chu_de"] = "Chủ đề không hợp lệ.";
    }

    $doDai = mb_strlen($input["noi_dung"], "UTF-8");
    if ($doDai === 0) {
        $errors["noi_dung"] = "Vui lòng nhập nội dung.";
    } elseif ($doDai < 10 || $doDai > 500) {
        $errors["noi_dung"] = "Nội dung phải từ 10 đến 500 ký tự.";
    }

    return $errors;
}

// 3 kiểm tra bắt buộc cho ảnh: có file tải lên thành công, dung lượng, đúng định dạng ảnh
// Trả về [thông báo lỗi, đuôi file]
function kiemTraAnh($file)
{
    $maLoi = $file["error"] ?? UPLOAD_ERR_NO_FILE;
    if ($maLoi === UPLOAD_ERR_INI_SIZE || $maLoi === UPLOAD_ERR_FORM_SIZE) {
        return ["Ảnh không được vượt quá 2MB.", ""];
    }
    // 1. Bắt buộc chọn ảnh và tải lên không lỗi
    if ($maLoi === UPLOAD_ERR_NO_FILE) {
        return ["Vui lòng chọn ảnh đại diện.", ""];
    }
    if ($maLoi !== UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
        return ["Tải ảnh lên thất bại, vui lòng thử lại.", ""];
    }
    // 2. Dung lượng tối đa 2MB
    if ($file["size"] > 2 * 1024 * 1024) {
        return ["Ảnh không được vượt quá 2MB.", ""];
    }
    // 3. Kiểm tra nội dung thật của file, không tin vào tên file
    $thongTin = @getimagesize($file["tmp_name"]);
    $choPhep = ["image/jpeg" => "jpg", "image/png" => "png"];
    if ($thongTin === false || !isset($choPhep[$thongTin["mime"]])) {
        return ["Chỉ chấp nhận ảnh JPG hoặc PNG.", ""];
    }
    return ["", $choPhep[$thongTin["mime"]]];
}

$dsChuDe = [
    "ky_thuat" => "Hỗ trợ kỹ thuật",
    "dang_ky"  => "Đăng ký học phần",
    "khoa_hoc" => "Thông tin khóa học",
    "khac"     => "Khác",
];

$input = ["ho_ten" => "", "email" => "", "chu_de" => "", "noi_dung" => ""];
$errors = [];
$thanhCong = false;
$anh = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (array_keys($input) as $key) {
        $input[$key] = layDuLieu($key);
    }
    $input = chuanHoa($input);
    $errors = kiemTra($input, $dsChuDe);

    [$loiAnh, $duoi] = kiemTraAnh($_FILES["anh"] ?? null);
    if ($loiAnh !== "") {
        $errors["anh"] = $loiAnh;
    }

    // Chỉ lưu ảnh khi toàn bộ form hợp lệ, đặt tên ngẫu nhiên
    if (empty($errors)) {
        $thuMuc = __DIR__ . "/uploads";
        if (!is_dir($thuMuc)) {
            mkdir($thuMuc, 0755, true);
        }
        $tenFile = bin2hex(random_bytes(8)) . "." . $duoi;
        if (move_uploaded_file($_FILES["anh"]["tmp_name"], "$thuMuc/$tenFile")) {
            $anh = "uploads/" . $tenFile;
            $thanhCong = true;
        } else {
            $errors["anh"] = "Không lưu được ảnh, vui lòng thử lại.";
        }
    }
}

// Các ô nhập 1 dòng: tên trường => [nhãn, kiểu]
$oNhap = [
    "ho_ten" => ["Họ tên", "text"],
    "email"  => ["Email", "email"],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liên hệ</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f5f9; margin: 0; padding: 20px 12px; color: #333; }
        .card { max-width: 500px; margin: auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        h2 { text-align: center; color: #1d4e7e; margin-top: 0; }
        .intro { text-align: center; color: #666; }
        label { display: block; margin: 16px 0 6px; font-weight: bold; }
        input, select, textarea { box-sizing: border-box; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font: inherit; }
        .invalid { border-color: #d33; background: #fff4f4; }
        .error { color: #c00; font-size: 14px; margin-top: 6px; }
        .result { padding: 12px; background: #e8f6e8; border-radius: 6px; overflow-wrap: break-word; }
        .result img { max-width: 150px; border-radius: 8px; }
        .content { white-space: pre-wrap; }
        button { width: 100%; margin-top: 18px; padding: 12px; border: 0; border-radius: 6px; background: #1f6fb2; color: #fff; font: inherit; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
    <h2>Liên hệ</h2>
    <p class="intro">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if ($thanhCong): ?>
        <div class="result">
            <p><b>Gửi liên hệ thành công!</b></p>
            <img src="<?= e($anh) ?>" alt="Ảnh đại diện">
            <p>Họ tên: <?= e($input["ho_ten"]) ?></p>
            <p>Email: <?= e($input["email"]) ?></p>
            <p>Chủ đề: <?= e($dsChuDe[$input["chu_de"]]) ?></p>
            <p>Nội dung:</p>
            <p class="content"><?= e($input["noi_dung"]) ?></p>
            <a href="">Gửi liên hệ khác</a>
        </div>
    <?php else: ?>
        <!-- novalidate: tắt kiểm tra của trình duyệt để thử validation phía server -->
        <form method="post" action="" enctype="multipart/form-data" novalidate>
            <?php foreach ($oNhap as $key => [$nhan, $kieu]): ?>
                <label for="<?= $key ?>"><?= $nhan ?></label>
                <input type="<?= $kieu ?>" id="<?= $key ?>" name="<?= $key ?>"
                       value="<?= e($input[$key]) ?>"
                       class="<?= isset($errors[$key]) ? "invalid" : "" ?>">
                <?php if (isset($errors[$key])): ?>
                    <div class="error"><?= e($errors[$key]) ?></div>
                <?php endif; ?>
            <?php endforeach; ?>

            <label for="chu_de">Chủ đề</label>
            <select id="chu_de" name="chu_de" class="<?= isset($errors["chu_de"]) ? "invalid" : "" ?>">
                <option value="">-- Chọn chủ đề --</option>
                <?php foreach ($dsChuDe as $ma => $ten): ?>
                    <option value="<?= e($ma) ?>" <?= $input["chu_de"] === $ma ? "selected" : "" ?>><?= e($ten) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors["chu_de"])): ?>
                <div class="error"><?= e($errors["chu_de"]) ?></div>
            <?php endif; ?>

            <label for="noi_dung">Nội dung</label>
            <textarea id="noi_dung" name="noi_dung" rows="6" placeholder="Nhập nội dung liên hệ..."
                      class="<?= isset($errors["noi_dung"]) ? "invalid" : "" ?>"><?= e($input["noi_dung"]) ?></textarea>
            <?php if (isset($errors["noi_dung"])): ?>
                <div class="error"><?= e($errors["noi_dung"]) ?></div>
            <?php endif; ?>

            <label for="anh">Ảnh đại diện (JPG, PNG, tối đa 2MB)</label>
            <input type="file" id="anh" name="anh" accept="image/jpeg,image/png"
                   class="<?= isset($errors["anh"]) ? "invalid" : "" ?>">
            <?php if (isset($errors["anh"])): ?>
                <div class="error"><?= e($errors["anh"]) ?></div>
            <?php endif; ?>

            <button type="submit">Gửi liên hệ</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>