<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="Blood_drop.png" type="image/ico" />
    <title>Blood Donation</title>


    <link href="vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
 
    <link href="vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  
    <link href="build/css/custom.min.css" rel="stylesheet">

    <style>
      input:-internal-autofill-selected {
        background-color: white !important;
        color: #f2db87 !important;
      }

      .login_content {
        margin: 15px;
      }

      .form_container {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2),
          0 6px 20px rgba(0, 0, 0, 0.19);
        border-radius: 5px;
        padding: 20px;
        background-color: rgba(255, 255, 255, 0.1);
      }

      .field-icon {
        transition: transform 0.2s ease;
      }

      .fa-eye-slash {
        transform: rotate(10deg);
      }
    </style>
  </head>

  <body class="login" style="background-image: url('blood.jpg'); background-repeat: no-repeat; background-size: cover;">
    <section class="vh-100">
      <div class="container py-5 h-100">
        <div class="row d-flex align-items-center justify-content-center h-100">
          <div class="col-md-6 col-lg-6 col-xl-6 d-none d-sm-block">
          
          </div>

          <div class="form_container col-md-3">
            <section class="login_content">
              <form method="post" action="post/sign.php">
                <h1 style="color: black;">Sign In</h1>

                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Email or Mobile"
                    name="sign_input" style="background-color: black; color: #f2db87;" id="sign_input"
                    oninput="togglePasswordField()" />
                </div>

             
                <div id="password-wrapper" style="position: relative; display: none;">
                  <input type="password" class="form-control" placeholder="Admin Password"
                    style="background-color: black; color: #f2db87;" name="admin_pass" id="admin_pass" />

                  <span id="toggleAdminPassword" class="fa fa-eye field-icon fa-lg"
                    style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%);
                    cursor: pointer; color: #f2db87;"></span>
                </div>

          
                <div id="userpassword-wrapper" style="position: relative; display: none;">
                  <input type="password" class="form-control" placeholder="User Password"
                    style="background-color: black; color: #f2db87;" name="user_pass" id="user_pass" />

                  <span id="toggleUserPassword" class="fa fa-eye field-icon fa-lg"
                    style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%);
                    cursor: pointer; color: #f2db87;"></span>
                </div>

                <br />
                <button class="btn btn-success btn-block" id="btn_login" name="btn_login"
                  style="background-color: black; color: white;">Sign In </button>
              </form>

              <div class="separator text-center" style="color: white; background-color: red; margin-top: 15px;padding:5px">
                <div class="clearfix"></div>
                <h6>Developed By :
                    Dharmendra Laxkar
                  
                </h6>
              </div>
            </section>
          </div>
        </div>
      </div>
    </section>

    <script>
     
      document.addEventListener("DOMContentLoaded", function () {
     
        const toggleAdmin = document.getElementById("toggleAdminPassword");
        const adminInput = document.getElementById("admin_pass");

        toggleAdmin.addEventListener("click", function () {
          const isPassword = adminInput.type === "password";
          adminInput.type = isPassword ? "text" : "password";
          this.classList.toggle("fa-eye");
          this.classList.toggle("fa-eye-slash");
        });

        const toggleUser = document.getElementById("toggleUserPassword");
        const userInput = document.getElementById("user_pass");

        toggleUser.addEventListener("click", function () {
          const isPassword = userInput.type === "password";
          userInput.type = isPassword ? "text" : "password";
          this.classList.toggle("fa-eye");
          this.classList.toggle("fa-eye-slash");
        });
      });

      
      function togglePasswordField() {
        const input = document.getElementById('sign_input').value;
        const passwordDiv = document.getElementById('password-wrapper');
        const userpasswordDiv = document.getElementById('userpassword-wrapper');

        if (input.includes('@')) {
          passwordDiv.style.display = 'block';
          userpasswordDiv.style.display = 'none';
        } else {
          passwordDiv.style.display = 'none';
          userpasswordDiv.style.display = 'block';
        }
      }

      window.onload = function () {
        togglePasswordField();
        document.getElementById('sign_input').addEventListener('input', togglePasswordField);
      };
    </script>
  </body>
</html>
