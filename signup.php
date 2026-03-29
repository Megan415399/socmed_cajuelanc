<?php include 'views/header.php'; ?>

<div class="registration_form">
    <p class="title">SIGNUP</p>
    
    <form action="models/signup_account.php" method="POST">
        <label for="email">Email</label>
        <input type="email" name="email" placeholder="crongeline@gmail.com" required>

        <label for="fname">First Name</label>
        <input type="text" name="firstname" placeholder="Rongeline Megan" required>

        <label for="lname">Last Name</label>
        <input type="text" name="lastname" placeholder="Cajuelan" required>

        <label for="password">Password</label>
        <input type="password" name="password" placeholder="********" required>

        <label for="cpassword">Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="********" required>
        
        <input type="submit" name="btnSignup" value="Signup">
    </form>
</div>

<?php include 'views/footer.php';