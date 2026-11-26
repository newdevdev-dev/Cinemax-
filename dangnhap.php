<?php
require_once 'db.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error=''; $account=trim($_POST['account']??'');
$next='index.php';
$requestedNext=$_GET['next']??'';
if($requestedNext==='profile.php') $next='profile.php';
elseif(preg_match('/^select_seats\.php\?showtime_id=([0-9]+)$/',$requestedNext,$m)) $next='select_seats.php?showtime_id='.(int)$m[1];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $pass=$_POST['password']??'';
    if($account===''||$pass==='') $error='Nhập email/số điện thoại và mật khẩu.';
    else{
        $stmt=$conn->prepare('SELECT user_id,role_id,fullname,email,password,phone FROM users WHERE email=? OR phone=? LIMIT 1');
        $stmt->bind_param('ss',$account,$account); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc();
        $saved=$user['password']??'';
        $valid=$user && (password_verify($pass,$saved)||hash_equals($saved,$pass));
        if(!$valid) $error='Tài khoản hoặc mật khẩu không đúng.';
        else{
            session_regenerate_id(true);
            $_SESSION['user_id']=(int)$user['user_id']; $_SESSION['fullname']=$user['fullname']; $_SESSION['role_id']=$user['role_id'];
            if(!password_get_info($saved)['algo'] || password_needs_rehash($saved,PASSWORD_BCRYPT)){
                $hash=password_hash($pass,PASSWORD_BCRYPT);$upd=$conn->prepare('UPDATE users SET password=? WHERE user_id=?');$upd->bind_param('si',$hash,$user['user_id']);$upd->execute();
            }
            header('Location: '.$next);exit;
        }
    }
}
$page_title='Đăng nhập CineMax'; include 'header.php';
?>
<section class="container page-top auth-wrap"><form method="post" class="panel auth-panel"><h1 class="section-title">ĐĂNG NHẬP</h1>
<?php if(isset($_GET['registered'])): ?><div class="form-success">Đăng ký thành công. Mời bạn đăng nhập.</div><?php endif; ?>
<?php if($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?>
<label class="form-label" for="account">Email hoặc số điện thoại</label><input class="form-control" id="account" name="account" value="<?= e($account) ?>" required autocomplete="username">
<label class="form-label" for="password">Mật khẩu</label><input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">
<button class="btn-red btn-block" type="submit">Đăng nhập</button><p class="auth-note">Chưa có tài khoản? <a href="dangky.php">Đăng ký</a></p></form></section>
<?php include 'footer.php'; ?>
