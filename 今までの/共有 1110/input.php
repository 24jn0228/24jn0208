<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./css/input.css">
        <title>落とし物登録 1-1</title>
    </head>
    <body>
        <?php include 'header.php' ?>
        <hr size="5" color="black">

        <h1 style="text-align: center;">落とし物登録</h1>
        <div class="textInput" >
            <form action="" method="">
                <p>カテゴリ：<br>
                <input type="text" name="name" class="textbox"placeholder="カテゴリを入力してください" /></p>
	            <p>物品：<br>
	            <input type="text" name="sno" class="textbox"placeholder="物品を入力してください" /></p>
                <p>色：<br>
                <input type="text" name="" class="textbox"placeholder="色を入力してください" />
                <div class="where_Q">
                    <p>場所：<br>
                    <div class="radioinput">
                        <label><input type="radio" name="where"value=""/><span>211</span></label>
                        <label><input type="radio" name="where"value=""/><span>322</span></label>
                        <label><input type="radio" name="where"value=""/><span>732</span></label>
                        <label><input type="radio" name="where"value=""/><span>1231</span></label>
                    </div>
                </div>
                <p>日時：<br>
                <input type="date" name="date"/>
                <p>画像：<br>
                <input type="file" name="img" />
            </form>
        <div align="right">
            <input type="button" value="確認" class="btn1" onclick="location.href='cheack.php'">
            <input type="button" value="トップに戻る" class="btn2"onclick="location.href='index.php'">
        </div>

    </body>
</html>