<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./css/index.css">
        <link rel="stylesheet" href="bootstrap-5.0.0-dist/css/bootstrap.min.css">
        <title>管理者トップ</title>
    </head>
    <body>
        <?php include 'header.php' ?>
        <hr size="5" color="black">

        <h1 align="center">管理者トップ</h1>

        <div align="center">
            <input type="button" value="登録" class="btn" onclick="location.href='input.php'">
            <input type="button" value="受付番号入力" class="btn" onclick="location.href='uketuke.php'">
            <input type="button" value="検索" class="btn" class="btn" onclick="location.href='kensaku.php'">
        </div>
</html>