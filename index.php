<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRデータレイク</title>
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
            display: flex;
            flex-direction: column;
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
        }
        
        header a:hover {
            background-color: rgba(255, 255, 255, 0.4);
        }
        /* Header action buttons */
        .header-actions{display:flex;gap:8px;align-items:center}
        .header-actions .btn{padding:8px 12px;border-radius:8px;background:#667eea;color:#fff;text-decoration:none;font-weight:700}
        .header-actions .btn-outline{background:transparent;border:2px solid rgba(255,255,255,0.15);color:#fff}
        
        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }
        
        form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
        }
        
        fieldset {
            border: 2px solid #667eea;
            border-radius: 8px;
            padding: 30px;
            background-color: #f8f9ff;
        }
        
        legend {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            padding: 0 15px;
            margin-left: -10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }
        
        input[type="file"] {
            display: block;
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: border-color 0.3s ease;
            background-color: #fafafa;
        }
        
        input[type="file"]:hover {
            border-color: #667eea;
        }
        
        input[type="file"]:focus {
            outline: none;
            border-color: #667eea;
            background-color: white;
        }
        
        button {
            width: 100%;
            padding: 15px;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .info-text {
            font-size: 12px;
            color: #666;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <div style="display:flex;align-items:center;justify-content:space-between;max-width:1200px;margin:0 auto;padding:0 20px;">
                <div><a href="select.php">📊 データ一覧</a></div>
                <div class="header-actions">
                    <?php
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

    <div class="container">
        <form method="POST" action="insert.php" enctype="multipart/form-data">
            <fieldset>
                <legend>📤 HRデータアップロード</legend>
                
                <div class="form-group">
                    <label for="csvFile">CSVファイルを選択してください：</label>
                    <input type="file" id="csvFile" name="csv_file" accept=".csv" required>
                    <p class="info-text">※ CSV形式のファイルのみアップロード可能です</p>
                </div>
                
                <button type="submit">アップロード</button>
            </fieldset>
        </form>
           
    </div>
</body>

</html>