<?php
session_start();
require_once('funcs.php');
loginCheck();


$pdo = db_conn(); //returnした関数内の$pdoを代入

//２．データ登録SQL作成
$stmt = $pdo->prepare('SELECT * FROM gs_one_table;');
$status = $stmt->execute();

//３．データ表示
$view = '';
if ($status === false) {
    $error = $stmt->errorInfo();
    exit('SQLError:' . print_r($error, true));
} else {
    $hasData = false;
    $view .= '<table border="1" cellpadding="10" cellspacing="0">';
    $view .= '<thead>';
    $view .= '<tr>';
    $view .= '<th>ID</th>';
    $view .= '<th>名前</th>';
    $view .= '<th>職種</th>';
    $view .= '<th>年収</th>';
    $view .= '<th>2025上期評価</th>';
    $view .= '<th>2025下期評価</th>';
    $view .= '<th>操作</th>';
    $view .= '</tr>';
    $view .= '</thead>';
    $view .= '<tbody>';
    
    while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hasData = true;
        $view .= '<tr>';
        $view .= '<td>' . h($result['id']) . '</td>';
        $view .= '<td>' . h($result['name']) . '</td>';
        $view .= '<td>' . h($result['job_type']) . '</td>';
        $view .= '<td>' . h($result['annual_salary']) . '</td>';
        $view .= '<td>' . h($result['evaluation_2025h1']) . '</td>';
        $view .= '<td>' . h($result['evaluation_2025h2']) . '</td>';
        $view .= '<td class="action-cell">';
        $view .= '<a href="detail.php?id=' . $result['id'] . '" class="edit-btn">✏️ 編集</a>';
        $view .= '<a href="delete.php?id=' . $result['id'] . '" class="delete-btn" onclick="return confirm(\'本当に削除しますか？\');">🗑️ 削除</a>';
        $view .= '</td>';
        $view .= '</tr>';
    }
    
    if (!$hasData) {
        $view = '<div class="empty-state"><h3>データがありません</h3><p>CSVファイルをアップロードしてください</p></div>';
    } else {
        $view .= '</tbody>';
        $view .= '</table>';
    }
}
?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>登録データ表示</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        header {
            background-color: rgba(0, 0, 0, 0.1);
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        header nav div div {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            transition: background-color 0.3s ease;
            display: inline-block;
        }
        
        header a:hover {
            background-color: rgba(255, 255, 255, 0.4);
        }
        /* Header action buttons */
        .header-actions{display:flex;gap:8px;align-items:center}
        .header-actions .btn{padding:8px 12px;border-radius:8px;background:#667eea;color:#fff;text-decoration:none;font-weight:700}
        .header-actions .btn-outline{background:transparent;border:2px solid rgba(255,255,255,0.15);color:#fff}
        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .header-section {
            margin-bottom: 30px;
        }
        
        h2 {
            color: white;
            font-size: 32px;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .table-wrapper {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #a9a2a2;
            color: #2c2c2c;
        }
        
        th {
            padding: 20px 15px;
            text-align: left;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.5px;
            border-bottom: 3px solid #667eea;
            background-color: #323334;
            color: #ffff;
        }
        
        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: background-color 0.3s ease;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9ff;
        }
        
        tbody tr:hover {
            background-color: #eff0ff;
        }
        
        tbody tr:last-child {
            border-bottom: 2px solid #667eea;
        }
        
        td {
            padding: 18px 15px;
            font-size: 15px;
            color: #333;
            vertical-align: middle;
        }
        
        td:nth-child(4), td:nth-child(5), td:nth-child(6) {
            text-align: center;
        }
        
        .action-cell {
            display: flex;
            gap: 6px;
            justify-content: center;
        }
        
        .action-cell a {
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            cursor: pointer;
            white-space: nowrap;
            border: none;
            display: inline-block;
            background-color: transparent;
            border: 2px solid;
        }
        
        .edit-btn {
            border-color: #667eea;
            color: #667eea;
            background-color: rgba(102, 126, 234, 0.1);
        }
        
        .edit-btn:hover {
            background-color: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .delete-btn {
            border-color: #ff6b6b;
            color: #ff6b6b;
            background-color: rgba(255, 107, 107, 0.1);
        }
        
        .delete-btn:hover {
            background-color: #ff6b6b;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4);
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: white;
        }
        
        .empty-state h3 {
            font-size: 28px;
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .empty-state p {
            font-size: 18px;
            opacity: 0.9;
        }
    </style>
</head>

<body id="main">
    <!-- Head[Start] -->
    <header>
        <nav>
            <div style="display:flex;align-items:center;justify-content:space-between;max-width:1200px;margin:0 auto;padding:0 20px;">
                <div>
                    <a href="index.php">📤 データ登録に戻る</a>
                </div>
                <div class="header-actions">
                    <?php
                    if (session_status() == PHP_SESSION_NONE) session_start();
                    if (isset($_SESSION['chk_ssid']) && $_SESSION['chk_ssid'] === session_id()) {
                        echo '<a class="btn" href="logout.php">🔓 ログアウト</a>';
                    } else {
                        echo '<a class="btn btn-outline" href="login.php">🔐 ログイン</a>';
                    }
                    ?>
                </div>
            </div>
        </nav>
    </header>
    <!-- Head[End] -->

    <!-- Main[Start] -->
    <div class="main-container">
        <div class="header-section">
            <h2>📊 登録データ一覧</h2>
        </div>
        
        <div class="table-wrapper">
            <?= $view ?>
        </div>
    
    </div>
    <!-- Main[End] -->

</body>

</html>