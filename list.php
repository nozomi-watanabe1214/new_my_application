<?php

session_start();

mb_internal_encoding("UTF8");

$dsn = "mysql:dbname=recruitment_management;host=localhost;charset=utf8";

$user = "root";
$password = "";

$rec_list = [];

$dbh = new PDO($dsn, $user, $password, 
            [PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION]);

$search = isset($_POST['search']) ? trim ($_POST['search']) : "";

$conditions = array();
if (isset($_POST["search_family_name"]) && $_POST["search_family_name"]!='') {
    $conditions[] = "family_name like '%".$_POST["search_family_name"]."%'";
}
if (isset($_POST["search_last_name"]) && $_POST["search_last_name"]!='') {
    $conditions[] = "last_name like '%".$_POST["search_last_name"]."%'";
}
if (isset($_POST["search_family_name_kana"]) && $_POST["search_family_name_kana"]!='') {
    $conditions[] = "family_name_kana '%".$_POST["search_family_name_kana"]."%'";
}
if (isset($_POST["search_last_name_kana"]) && $_POST["search_last_name_kana"]!='') {
    $conditions[] = "last_name_kana like '%".$_POST["search_last_name_kana"]."%'";
}
if (isset($_POST["search_gender"]) && $_POST["search_gender"]!='') {
    $conditions[] = "gender = $search_gender";
}
if (isset($_POST["search_educational_background"]) && $_POST["search_educational_background"]!='') {
    $conditions[] = "educational_background = $search_educational_background";
}
if (isset($_POST["search_workplace"]) && $_POST["search_workplace"]!='') {
    $conditions[] = "workplace = $search_workplace";
}
if (isset($_POST["search_status"]) && $_POST["search_status"]!='') {
    $conditions[] = "status = $search_status";
}

$sql = "SELECT * FROM applicant";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY ID DESC";

$stmt = $dbh->prepare($sql);
$stmt->execute($conditions);

$rec_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>採用応募者一覧画面</title>
        <link rel = "stylesheet" type = "text/css" href = "list.css">
    </head>
    
    <body>
        <header></header>
        
    <h1>採用応募者一覧画面</h1>
        <!--検索-->
<form action="" method = "POST">
    <table>
        <tr>
            <th>名前（性）</th>
            <td>
                <input type = "text" name = "search_family_name" 
                       size = "50" value = "<?php 
                                              if(!empty($_POST['search_family_name'])){
                                              echo $_POST['search_family_name']; } ?>"> 
            </td>
        
        <th>名前（名）</th>
            <td>
                <input type = "text" name = "search_last_name" 
                       size = "50" value = "<?php 
                                                  if(!empty($_POST['search_last_name'])){
                                              echo $_POST['search_last_name']."\n"; } ?>">
            </td>
        </tr>
        
        <tr>
            <th>カナ（性）</th>
            <td>
                <input type = "text" name = "search_family_name_kana" 
                       size = "50" value = "<?php 
                                                  if(!empty($_POST['search_family_name_kana'])){
                                              echo $_POST['search_family_name_kana']; } ?>">
            </td>
            
            <th>カナ（名）</th>
            <td>
                <input type = "text" name = "search_last_name_kana" 
                       size = "50" value = "<?php 
                                                  if(!empty($_POST['search_last_name_kana'])){
                                                 echo $_POST['search_last_name_kana']."\n"; } ?>">
            </td>
        </tr>
        
        <tr>
            <th>性別</th>
            <td>
                <input type = "radio" name = "search_gender" value = "0" checked>男
                <input type = "radio" name = "search_gender" value = "1">女 
                <input type = "radio" name = "search_gender" value = "">両方 
            </td>
        
            <th>最終学歴</th>
            <td>
                <select name = "search_educational_background">
                <input type = "radio" name = "search_gender" value = "1">女 
                <input type = "radio" name = "search_gender" value = "">両方
                </select>
            </td>
        </tr>  
        
        <tr>
            <th>アカウント権限</th>
            <td>
                <select name = "search_authority">
                    <option value="" disabled selected></option>
                    <option value = "1">中学校卒業</option>
                    <option value = "2">高等学校卒業</option>
                    <option value = "3">専門学校卒業</option>
                    <option value = "4">短期大学卒業</option>
                    <option value = "5">四年制大学卒業</option>
                    <option value = "6">大学院修了</option>
                    <option value = "0">その他</option>
                </select>
            </td>
            
            <th>希望勤務地</th>
            <td>
                <select name = "search_authority">
                    <option value="" disabled selected></option>
                    <option value = "1">中学校卒業</option>
                    <option value = "2">高等学校卒業</option>
                    <option value = "3">専門学校卒業</option>
                    <option value = "4">短期大学卒業</option>
                    <option value = "5">四年制大学卒業</option>
                    <option value = "6">大学院修了</option>
                    <option value = "0">その他</option>
                </select>
            </td>
            
            <th></th>
            <td></td>
        </tr>
            </table>
    <div>
                <input type = "submit" name = "search" value="検索">
    </div>
        
    
</form>
<br />

         <?php
        if ($search !== ''): ?>
        <table>
            <thead>
            <tr>
                    <th>ID</th>
                    <th>名前（性）</th>
                    <th>名前（名）</th>
                    <th>カナ（性）</th>
                    <th>カナ（名）</th>
                    <th>メールアドレス</th>
                    <th>性別</th>
                    <th>アカウント権限</th>
                    <th>削除フラグ</th>
                    <th>登録日時</th>
                    <th>更新日時</th>
                    <th colspan = "2">操作</th>
                </tr>
            </thead>
            
            <tbody>
            
            <?php
                foreach ($rec_list as $rec):
                ?>

                <tr>
                    <td><?php 
                        echo ($rec['id']) ?></td>
                    
                    <td><?php 
                            echo ($rec['family_name'])?></td>
                    
                    <td><?php 
                            echo ($rec['last_name'])?></td>
                    
                    <td><?php 
                            echo ($rec['family_name_kana'])?></td>
                    
                    <td><?php 
                            echo ($rec['last_name_kana'])?></td>
                    
                    <td><?php 
                            echo ($rec['mail'])?></td>
                    
                    <td>
                        <?php 
                            if($rec['gender'] == 0){
                                echo "男";
                            } else if($rec['gender'] == 1){
                                echo "女";
                            } ?>
                         <?php if (isset($_POST['example']) && $_POST['example'] == "1") echo 'checked'; ?>
                    </td>
                    
                    <td>
                        <?php 
                            if($rec['authority'] == 0){
                                echo "一般";
                            } else if($rec['authority'] == 1){
                                echo "管理者";
                            } ?>
                    </td>
                    <td>
                        <?php 
                            if($rec['delete_flag'] == 0){
                                echo "有効";
                            } else if($rec['delete_flag'] == 1){
                                echo "無効";
                            } ?>
                    </td>
                    <td>
                        <?php
                            if(empty($rec['registered_time'])){
                                echo "";
                            } elseif($rec_list = new DateTime($rec['registered_time'])){
                                echo $rec_list -> format('Y-m-d');
                                // 何も表示しない場合はここを空欄にする
                            } ?>
                    </td>
                    <td>
                        <?php
                            if(empty($rec['update_time'])){
                                echo "";
                            } elseif($rec_list = new DateTime($rec['update_time'])){
                                echo $rec_list -> format('Y-m-d');
                            } ?>
                        
                    </td>
                    <?php 
                    echo "<form action = update.php method = post>";
                    echo "<input type = hidden name = id value =".$rec['id'].">";
                    echo "<td><input type = submit value = 更新></td>";
                    echo"</form>";
                        ?>
                    
                    <?php 
                    echo "<form action = delete.php method = post>";
                    echo "<input type = hidden name = id value =".$rec['id'].">";
                    echo "<td><input type = submit value = 削除></td>";
                    
                    echo "</form>";
                        ?>
                    </tr>
                
                <?php endforeach; ?>
                
        </table>
        <?php endif; ?>
        

<footer></footer>