<?php
require 'config.php';
if(is_logged_in()) redirect('index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $username=trim($_POST['username']??''); $email=trim($_POST['email']??'');
 $name=trim($_POST['full_name']??''); $pw=$_POST['password']??'';
 if(strlen($username)<3 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pw)<8 || $name===''){
  $error='Enter a valid name, email, username and a password of at least 8 characters.';
 } else {
  $hash=password_hash($pw,PASSWORD_DEFAULT);
  $s=$conn->prepare("INSERT INTO users(username,email,password,full_name) VALUES(?,?,?,?)");
  $s->bind_param("ssss",$username,$email,$hash,$name);
  if($s->execute()){ $_SESSION['user']=['id'=>$s->insert_id,'username'=>$username,'role'=>'customer','full_name'=>$name]; log_event($conn,'REGISTER','New customer registered'); redirect('index.php'); }
  $error='Username or email may already be registered.';
 }
}
$page_title='Register'; require 'partials/header.php';
?>
<div class="form-card"><h1>Create account</h1>
<?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Full name</label><input name="full_name" required>
<label>Username</label><input name="username" required>
<label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" minlength="8" required>
<div class="actions"><button class="btn">Register</button><a class="btn secondary" href="<?=BASE_URL?>/login.php">Already have an account?</a></div>
</form></div>
<?php require 'partials/footer.php'; ?>
