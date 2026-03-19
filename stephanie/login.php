<?php include 'views/header.php'; ?>
        <div class="registration-form">
        <form action=" models/login_account.php" method="POST">
            <?php
            if(asset($_GET[err])) {
                echo"<p class=\"alert\">";
                echo"Invalid email or password";
                echo"</p>";
            }
            ?>

           <label for ="email">  Email </label>
            <input type="email" id="email" name="email" placeholder="steffyninal@gmail.com">
         
         <label for ="password">  Password </label>
            <input type="password" id="password" name="password" placeholder="******">
       
            <input type="submit" value="login">
        </div>
        </form>
            <?php include 'views/footer.php';
    