<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./css/cheack.css">
        <link rel="stylesheet" href="./css/btnStyle.css">
        <title>登録情報確認 1-1-1</title>
    </head>
    <body>
        <?php include 'header.php' ?>
        <hr size="5" color="black">

        <h1 align="center">登録情報確認 1-1-1</h1>

        <div align="right">
            <input type="button" class="btn" id="showButton" value="登録">
            <input type="button" value="入力情報修正" class="btn"onclick="location.href='input.php'">
        </div>

        <dialog id="myDialog" class="modal">
            <div class="inner">
                <div class="header">入力確認</div>
                <div class="body">
                    <p>この内容で登録しますか？</p>
                </div>
                <div class="footer">
                    <button class="button ok">OK</button>
                    <button class="button no">NO</button>                   
                </div>
            </div>
            <script src="./js/modal.js"></script>
        </dialog>


    </body>
</html>