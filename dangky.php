<?php
require_once 'db.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$errors=[]; $name=''; $email=''; $phone='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['fullname']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??'');
    $pass=$_POST['password']??''; $confirm=$_POST['confirm_password']??'';
    if($name==='' || ulen($name)>100) $errors[]='Họ tên cần từ 1 đến 100 ký tự.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>100) $errors[]='Email chưa hợp lệ.';
    if(!preg_match('/^[0-9]{10}$/',$phone)) $errors[]='Số điện thoại cần đúng 10 chữ số.';
    if(strlen($pass)<6) $errors[]='Mật khẩu cần ít nhất 6 ký tự.';
    if($pass!==$confirm) $errors[]='Mật khẩu xác nhận không khớp.';
    if(!$errors){
        $duplicate=$conn->prepare('SELECT email,phone FROM users WHERE email=? OR phone=? LIMIT 1');
        $duplicate->bind_param('ss',$email,$phone);
        $duplicate->execute();
        $existing=$duplicate->get_result()->fetch_assoc();
        if($existing){
            $emailExists=strcasecmp($existing['email'],$email)===0;
            $phoneExists=$existing['phone']===$phone;
            if($emailExists && $phoneExists) $errors[]='Email và số điện thoại này đã được đăng ký. Hãy đăng nhập hoặc dùng thông tin khác.';
            elseif($emailExists) $errors[]='Email này đã được đăng ký. Hãy đăng nhập hoặc dùng email khác.';
            else $errors[]='Số điện thoại này đã được đăng ký. Hãy dùng số khác.';
        }
    }
    if(!$errors){
        $stmt=$conn->prepare('INSERT INTO users(role_id,fullname,email,password,phone) VALUES(?,?,?,?,?)');
        $role='ROLE_CUSTOMER'; $hash=password_hash($pass,PASSWORD_BCRYPT);
        $stmt->bind_param('sssss',$role,$name,$email,$hash,$phone);
        if($stmt->execute()){header('Location: dangnhap.php?registered=1');exit;}
        $errors[]=($stmt->errno===1062)?'Email hoặc số điện thoại này vừa được đăng ký. Hãy thử đăng nhập.':'Không tạo được tài khoản. Hãy kiểm tra kết nối và cấu trúc database cinemax_db.';
    }
}
$page_title='Đăng ký CineMax'; include 'header.php';
?>
<section class="container page-top auth-wrap"><form method="post" class="panel auth-panel"><h1 class="section-title">TẠO TÀI KHOẢN</h1>
<?php if($errors): ?><div class="form-error"><?php foreach($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?></div><?php endif; ?>
<label class="form-label" for="fullname">Họ và tên</label><input class="form-control" id="fullname" name="fullname" value="<?= e($name) ?>" required maxlength="100">
<label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= e($email) ?>" required>
<label class="form-label" for="phone">Số điện thoại (10 chữ số, không dấu cách)</label><input class="form-control" id="phone" name="phone" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" value="<?= e($phone) ?>" required>
<label class="form-label" for="password">Mật khẩu</label><input class="form-control" id="password" name="password" type="password" minlength="6" required>
<label class="form-label" for="confirm_password">Nhập lại mật khẩu</label><input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="6" required>
<button class="btn-red btn-block" type="submit">Đăng ký</button><p class="auth-note">Đã có tài khoản? <a href="dangnhap.php">Đăng nhập</a></p></form></section>
<?php include 'footer.php'; ?>
