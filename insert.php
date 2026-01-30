<?php

session_start();
require_once('funcs.php');
loginCheck();

//1. POSTデータ取得
//ファイルは＄_POSTではなく$_FILESで受け取る
// $csv_file = $_FILES['csv_file']; 

    // echo '<pre>';
    // var_dump($csv_file);
    // echo '</pre>';

$fileName = $_FILES['csv_file']['name'];
$fileTmpName = $_FILES['csv_file']['tmp_name'];

// ファイルパス
$file = __DIR__ . '/csv/'. $fileName;

// CSVファイルをcsvディレクトリに保存する
// ターミナルへ↓を入力しないとアップロードできなかった。どうやらxampでのphp書き込み権限がないらしい
//chmod 777 /Applications/XAMPP/xamppfiles/htdocs/php_0116kadai/csv/
if(!move_uploaded_file($fileTmpName, $file)){
    echo "ファイルのアップロードに失敗しました。";
    exit();
}

// csvディレクトリに保存したCSVファイルを読み込み、配列に置き換える。
$data = array_map('str_getcsv', file($file));



//２. DB接続します
require_once('funcs.php');
$pdo = db_conn(); //returnした関数内の$pdoを代入
    

foreach ($data as $key => $row) {
    // ヘッダー行をスキップ
    if($key === 0) {
        continue;
    }
    
    $stmt = $pdo->prepare("INSERT INTO gs_one_table (id,name,job_type,annual_salary,evaluation_2025h1,evaluation_2025h2) VALUES (:id,:name,:job_type,:annual_salary,:evaluation_2025h1,:evaluation_2025h2)");
    $stmt->bindParam(':id', $row[0], PDO::PARAM_INT);
    $stmt->bindParam(':name', $row[1], PDO::PARAM_STR);
    $stmt->bindParam(':job_type', $row[2], PDO::PARAM_STR);
    $stmt->bindParam(':annual_salary', $row[3], PDO::PARAM_INT);
    $stmt->bindParam(':evaluation_2025h1', $row[4], PDO::PARAM_STR);
    $stmt->bindParam(':evaluation_2025h2', $row[5], PDO::PARAM_STR);
    $stmt->execute();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アップロード完了</title>
</head>
<body>
    <script>
        alert('アップロード完了しました！');
        window.location.href = 'select.php';
    </script>
</body>
</html>