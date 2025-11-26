<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css\henkyakuzyoho.css">
        <link rel="stylesheet" href="./css/cheack.css">
        <title>返却情報入力</title>
    </head>
    <body>
        <?php include 'header.php' ?>
        <hr size="5" color="black">

        <h1 align="center">返却情報入力1-2-1-1</h1>
        <form action="#" method="post" style="text-align: center;">
	<p>お名前（必須）：<br>
	<input type="text" name="name"></p>
	<p>メールアドレス：<br>
	<input type="text" name="mail"></p>
</form>
        <div style="text-align:center">
                    <button type="button" class="btn" id="showButton">登録</button>
                    <button type="button" class="btn" onclick="location.href='uketuke.php'">受付番号再入力</button>
                </div>

            <dialog id="myDialog" class="modal">
            <div class="inner">
                <div class="header">返却確認</div>
                <div class="body">
                    <p>入力した内容で物品を返却しますか?</p>
                </div>
                <div class="footer">
                    <button class="button ok">YES</button>
                    <button class="button no">NO</button>                   
                </div>
            </div>
            <script src="./js/modal.js"></script>
        </dialog>
    </body>
</html>