<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Form</title>
  <link rel="stylesheet" href="SignStyle.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <main>
    <!-- Login Form -->
    <form id="login" method="POST" action="login.php">
      <header>
        <h2>Login</h2>
        <p>Login here using your username and password</p>
      </header>
      <div class="wrapper">
        <i class="material-symbols-outlined">Person</i>
        <input name="username" id="username" type="text" placeholder="Username" />
      </div>
      <div class="wrapper">
        <i class="material-symbols-outlined">Lock</i>
        <input name="password" id="password" type="password" placeholder="Password" />
      </div>
      <div class="wrapper remember">
        <input id="check" type="checkbox" />
        <label for="check">Remember me</label>
      </div>
      <button type="submit">Log in</button>
      <p class="footer">Don't have account <a onclick="switchMode()" href="#">Register</a></p>
    </form>

    <!-- Register Form -->
    <form id="singup" method="POST" action="register.php">
      <header>
        <h2>Register</h2>
        <p>Register here using your username and password</p>
      </header>
      <div class="wrapper">
        <i class="material-symbols-outlined">Person</i>
        <input name="username" type="text" placeholder="Username" />
      </div>
      <div class="wrapper">
        <i class="material-symbols-outlined">Mail</i>
        <input name="email" type="email" placeholder="Email" />
      </div>
      <div class="wrapper">
        <i class="material-symbols-outlined">Call</i>
        <input name="phone" type="number" placeholder="Phone" />
      </div>
      <div class="wrapper">
        <i class="material-symbols-outlined">Lock</i>
        <input name="password" type="password" placeholder="Password" />
      </div>
      <div class="wrapper remember">
        <input id="check1" type="checkbox" />
        <label for="check1">I agree to term & conditions</label>
      </div>
      <button>Register</button>
      <p class="footer">Already have account <a onclick="switchMode()" href="#">Login</a></p>
    </form>
  </main>

  <!-- Mode Switch -->
  <script>
    function switchMode() {
      document.body.classList.toggle("active");
    }

    // SweetAlert2 Popups
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');

    if (status === 'invalid') {
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: 'Invalid username or password!',
      });
    } else if (status === 'empty') {
      Swal.fire({
        icon: 'warning',
        title: 'Missing Fields',
        text: 'Please enter both username and password!',
      });
    } else if (status === 'registered') {
      Swal.fire({
        icon: 'success',
        title: 'Registration Successful',
        text: 'You can now log in!',
      });
    } else if (status === 'regerror') {
      Swal.fire({ 
        icon: 'error', 
        title: 'Registration Failed', 
        text: 'Something went wrong. Try again.'
      });
    } else if (status === 'regempty') {
      Swal.fire({ 
        icon: 'warning', 
        title: 'Missing Fields', 
        text: 'Please fill in all registration fields.' 
      });
    }
  </script>
</body>
</html>
