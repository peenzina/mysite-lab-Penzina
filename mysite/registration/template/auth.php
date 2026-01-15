<html>
    <head>
        <meta charset="utf-8" />
        <title>MySite</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <div class="form-box">
            <?php

            if (empty($UID)) {
                if (!empty($error) && is_array($error) && count($error) > 0) {
                    echo '<h5>'.$error[0].'</h5>';
                }
                echo '
                <form action="/" method="post">
                Логин: <input type="text" name="login" required/>

                Пароль: <input type="password" name="password" required/>
                <input type="submit" value="Войти" name="log_in" />
                </form>
                <a href="http://'.$_SERVER['HTTP_HOST'].'/registration/">Зарегистрироваться</a><br>
                ';
            }
            else
                include ('./main/main.php');
            ?>
        </div>
    </body>
</html>