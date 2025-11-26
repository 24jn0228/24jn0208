<?php
    require_once './helpers/MemberDAO.php';


    $email='';
    $errs=[];


    session_start();


    if(isset($_SESSION['member'])){
        header('Location: index.php');
        exit;
    }


    if($_SERVER['REQUEST_METHOD']==='POST'){
        $email=$_POST['email'];
        $password=$_POST['password'];


        if($email===''){
            $errs[]='職員番号を入力してください。';
        }
      
        if($password===''){
            $errs[]='パスワードを入力して下さい。';
        }


        if(empty($errs)){


        $memberDAO=new MemberDAO();
        $member=$memberDAO->get_member($email,$password);
        if($member!==false){
            session_regenerate_id(true);
            $_SESSION['member']=$member;


            header('Location: index.php');
            exit;
        }
        else{
            $errs[]='職員番号またはパスワードに誤りがあります。';
        }
    }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/adminloginstyle.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/input.css">
    <title>ログイン</title>
</head>
<body>
    
    
    <?php include 'header.php' ?>
        <hr size="5" color="black">
        <form action="login.php" method="POST">
                <h1 style="text-align: center;">管理者ログイン</h1>
                <h3 style="text-align: center;">必要情報を入力してください。</h3><br>
                <div class="textInput" >
            </tr>
            <tr>
                <p>学籍番号:
                    <input type="text" name="name" class="textbox"placeholder="管理者番号を入力してください" /></p>
                <p>パスワード：
	            <input type="text" name="sno" class="textbox"placeholder="パスワードを入力してください" /></p>
            </tr>
            <tr>
                <td>
                <input type="button" value="ログイン" class="btn1" onclick="location.href='admin.php'">
                <input type="reset" value="クリア" class ="btn2">
                </td>
            </tr>    
            <tr>
                <td colspan="2">
                    <?php foreach($errs as $e): ?>
                        <span style="color:red"><?=$e ?></span>
                        <br>
                        <?php endforeach;?>
                </td>
            </tr>
        </table>


    </form>

      <a href="student_login.php" class="login-btn"> 学生ログインに戻る</a>
       </div>
</body>
</html>