<?php
session_start();

// Xử lý submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $_SESSION['first_name'] = $_POST['first_name'];
    $_SESSION['last_name']  = $_POST['last_name'];
    $_SESSION['email']      = $_POST['email'];
    $_SESSION['invoice_id'] = $_POST['invoice_id'];
    $_SESSION['pay_for']    = isset($_POST['pay_for']) ? $_POST['pay_for'] : [];
    $_SESSION['info']       = $_POST['info'];

    // Upload file ảnh
    if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] == 0) {
        $target_dir = __DIR__ . "/uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name   = time() . "_" . basename($_FILES["receipt"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["receipt"]["tmp_name"], $target_file)) {
            // Lưu path tương đối để hiển thị
            $_SESSION['receipt'] = "uploads/" . $file_name;
        }
    }

    // Lưu cookie (Bài 2)
    setcookie("user_name", $_SESSION['first_name'] . " " . $_SESSION['last_name'], time() + 3600, "/");
    setcookie("user_email", $_SESSION['email'], time() + 3600, "/");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt Upload Form</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 20px; }
        h2 { text-align: center; color: #333; }
        form { background: #fff; padding: 20px; border-radius: 10px; max-width: 700px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
        .row { display: flex; gap: 10px; margin-bottom: 15px; }
        .row input { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .checkboxes { display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-bottom: 15px; }
        textarea { width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; margin-bottom: 15px; }
        .upload { border: 2px dashed #ccc; padding: 20px; text-align: center; margin-bottom: 15px; }
        input[type="submit"] { padding: 10px 20px; background: black; color: white; border: none; border-radius: 5px; cursor: pointer; display: block; margin: auto; }
        input[type="submit"]:hover { background: gray; }
        .result { background: #fff; padding: 20px; margin-top: 20px; border-radius: 10px; max-width: 700px; margin-left: auto; margin-right: auto; }
        img { max-width: 300px; margin-top: 10px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>

<h2>Payment Receipt Upload Form</h2>

<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
    </div>
    <div class="row">
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="invoice_id" placeholder="Invoice ID" required>
    </div>

    <div class="checkboxes">
        <label><input type="checkbox" name="pay_for[]" value="15K Category"> 15K Category</label>
        <label><input type="checkbox" name="pay_for[]" value="35K Category"> 35K Category</label>
        <label><input type="checkbox" name="pay_for[]" value="55K Category"> 55K Category</label>
        <label><input type="checkbox" name="pay_for[]" value="75K Category"> 75K Category</label>
        <label><input type="checkbox" name="pay_for[]" value="116K Category"> 116K Category</label>
        <label><input type="checkbox" name="pay_for[]" value="Shuttle One Way"> Shuttle One Way</label>
        <label><input type="checkbox" name="pay_for[]" value="Shuttle Two Ways"> Shuttle Two Ways</label>
        <label><input type="checkbox" name="pay_for[]" value="Training Cap Merchandise"> Training Cap Merchandise</label>
        <label><input type="checkbox" name="pay_for[]" value="Compressport T-Shirt Merchandise"> Compressport T-Shirt Merchandise</label>
        <label><input type="checkbox" name="pay_for[]" value="Buf Merchandise"> Buf Merchandise</label>
        <label><input type="checkbox" name="pay_for[]" value="Other"> Other</label>
    </div>

    <div class="upload">
        <p>Please upload your payment receipt.</p>
        <input type="file" name="receipt" accept="image/*" required>
    </div>

    <textarea name="info" placeholder="Additional Information"></textarea>

    <input type="submit" value="Submit">
</form>

<?php if (!empty($_SESSION['first_name'])): ?>
<div class="result">
    <h3>Thông Tin Bạn Đã Nhập</h3>
    <p><b>Name:</b> <?= $_SESSION['first_name'] . " " . $_SESSION['last_name'] ?></p>
    <p><b>Email:</b> <?= $_SESSION['email'] ?></p>
    <p><b>Invoice ID:</b> <?= $_SESSION['invoice_id'] ?></p>
    <p><b>Pay For:</b> <?= implode(", ", $_SESSION['pay_for']) ?></p>
    <p><b>Additional Info:</b> <?= $_SESSION['info'] ?></p>
    <?php if (!empty($_SESSION['receipt'])): ?>
        <p><b>Uploaded Receipt:</b></p>
        <img src="<?= $_SESSION['receipt'] ?>" alt="Receipt">
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if (isset($_COOKIE['user_name']) || isset($_COOKIE['user_email'])): ?>
<div class="result">
    <h3>Stored in Cookies</h3>
    <p><b>Name:</b> <?= $_COOKIE['user_name'] ?? '(chưa có)' ?></p>
    <p><b>Email:</b> <?= $_COOKIE['user_email'] ?? '(chưa có)' ?></p>
</div>
<?php endif; ?>

</body>
</html>
