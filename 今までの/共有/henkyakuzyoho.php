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
        <h1 style="text-align: center;">返却情報入力</h1>
        <div class="textInput" >
            <form action="" method="">
                <p>名前：<br>
                <input type="text" name="name" class="textbox"placeholder="氏名を入力してください"></p>
	            <p>学籍番号：<br>
	            <input type="text" name="sno" class="textbox"placeholder="学籍番号を入力してください"></p>
                <p>職員番号：<br>
                <input type="text" name="" class="textbox"placeholder="対応した職員の番号を入力してください">
            </form>
            <div align="center">
            <input type="button" class="btn1" id="showButton" value="登録">
            <input type="button" value="入力情報修正" class="btn2"onclick="location.href='input.php'">
        </div>
        </div>
        <!-- <h1 align="center">返却情報入力1-2-1-1</h1>
        <div class="container mt-4 p-4">
                <div class="mb-3">
                    <label class="form-label">氏名：</label>
                    <input type="text"class="form-control"name="name"placeholder="氏名を入力して下さい">
                </div>
                <div class="mb-3">
                    <label class="form-label">学籍番号：</label>
                    <input type="text"class="form-control"name="name"placeholder="学籍番号を入力して下さい">
                </div>
                <div class="mb-3">
                    <label class="form-label">職員番号：</label>
                    <input type="text"class="form-control"name="name"placeholder="対応した職員の番号を入力して下さい">
                </div>
                <div class="section1 text-center">
                    <button type="button" class="btn btn-primary w-25" id="showButton">登録</button>
                    <button type="button" class="btn btn-secondary w-25" onclick="location.href='uketuke.php'">受付番号再入力</button>
                </div>
        </div> -->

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