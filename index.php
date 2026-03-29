<?php include 'views/header.php'; ?>
        
        <div class="registration_form">
            <p class ="title">SIGNUP</p>
              <form action="models/signup_account.php" method="POST">  
                  <label for="email">Email</label>
                  <input type="email" name="email" id="email" placeholder="crongeline@gmail.com">
                   <label for="firstname">First Name</label>
                  <input type="text" name="firstname" id="firstname" placeholder="Rongeline Megan">
                   <label for="lastname">Last name</label>
                  <input type="text" name="lastname" id="lastname" placeholder="Cajuelan">
                   <label for="password">Password</label>
                  <input type="password" name="password" id="password" placeholder="*******">
                   <label for="cpassword">Confirm Password</label>
                   <input type="password" name="cpassword" id="cpassword" placeholder="*******">
                   <input type="submit" value="Signup">
              </form>   
        </div>

<?php include 'views/footer.php'; 
        