<?php
mb_internal_encoding("utf8");

$success_message = '';
$error_message = '';

try{

$pdo = new PDO("mysql:dbname=employee_management;host=localhost;","root","");

$password_after = password_hash($_POST['password'],PASSWORD_DEFAULT);
    
    if(isset($_POST['password'])){
    $password_after = password_hash($_POST['password'],
                              PASSWORD_DEFAULT);
    
    }

$registered_time = date('Y-m-d H:i:s');

    $pdo -> exec("insert into employee(family_name,last_name,family_name_kana,last_name_kana,mail,password,gender,department,authority,registered_time)
values('".$_POST['family_name']."','".$_POST['last_name']."','".$_POST['family_name_kana']."','".$_POST['last_name_kana']."','".$_POST['mail']."','".$password_after."','".$_POST['gender']."','".$_POST['department']."','".$_POST['authority']."','".$registered_time."');");
    
    $success_message = "登録完了しました";

} catch(PDOException $e){
    $error_message = "エラーが発生したため社員登録できませんでした";
}
?>

<?php
ini_set('display_errors', 0);
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>社員登録完了画面</title>
        <link rel = "stylesheet" type = "text/css" href = "registration3.css">
    </head>
    
    <body>
        <header></header>
        
        <h1>社員登録完了画面</h1>
        
        <div class = "complete">
            <?php if ($success_message): ?>
            <h2 style = "color:black">
            <?php echo ($success_message); ?></h2>
            
            <?php endif; ?>
            
            <?php if ($error_message): ?>
            <h2 style = "color:red;"><?php echo ($error_message); ?></h2>
            
            <?php endif; ?>
        
            <form action="employee-registration1.php">
            <input type = "submit" class = "submit" value = "登録画面へ戻る"></form> 
        </div>
        
        <footer></footer>
        
    </body>
</html>