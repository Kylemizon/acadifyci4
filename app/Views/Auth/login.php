<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acadify - School Management System</title>
    <link
      rel="icon"
      href="<?= base_url('assets/')?>img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="<?= base_url('assets/')?>js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["<?= base_url('assets/')?>css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/plugins.min.css" />

    <style>
      :root {
        --acadify-orange: #fb8500;
        --acadify-yellow: #ffb703;
        --acadify-navy: #023047;
        --acadify-cyan: #219ebc;
        --acadify-redorange: #f42b03;
        --acadify-bg: #f2f8fb;
        --acadify-text: #0f2f45;
        --acadify-primary-gradient: linear-gradient(135deg, #023047 0%, #219ebc 55%, #8ad8ea 100%);
      }

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: "Public Sans", sans-serif;
        background: linear-gradient(135deg, #023047 0%, #219ebc 55%, #8ad8ea 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .login-container {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
        margin: 20px;
      }

      .login-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 500px;
      }

      .login-left {
        background: var(--acadify-primary-gradient);
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
      }

      .login-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
      }

      .logo-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        border: 3px solid rgba(255, 255, 255, 0.4);
        overflow: hidden;
      }

      .logo-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .logo-text h2 {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        color: white;
        letter-spacing: -0.5px;
      }

      .logo-text p {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.8);
        margin: 5px 0 0 0;
        letter-spacing: 1px;
        text-transform: uppercase;
      }

      .login-intro {
        text-align: center;
        margin-top: 40px;
      }

      .login-intro h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 15px;
        color: white;
      }

      .login-intro p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.6;
        max-width: 300px;
      }

      .login-right {
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
      }

      .login-right h4 {
        font-size: 26px;
        color: var(--acadify-navy);
        font-weight: 700;
        margin-bottom: 10px;
      }

      .login-right p {
        font-size: 13px;
        color: #999;
        margin-bottom: 30px;
      }

      .form-group {
        margin-bottom: 20px;
      }

      .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--acadify-navy);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }

      .form-group input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e8e8e8;
        border-radius: 8px;
        font-size: 14px;
        font-family: "Public Sans", sans-serif;
        transition: all 0.3s ease;
      }

      .form-group input:focus {
        outline: none;
        border-color: var(--acadify-cyan);
        box-shadow: 0 0 0 3px rgba(33, 158, 188, 0.1);
      }

      .form-group input::placeholder {
        color: #ccc;
      }

      .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        font-size: 13px;
      }

      .form-check input {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        cursor: pointer;
        border: 2px solid #ddd;
        border-radius: 4px;
        accent-color: var(--acadify-orange);
      }

      .form-check label {
        margin: 0;
        cursor: pointer;
        color: #666;
      }

      .forgot-password {
        text-align: right;
      }

      .forgot-password a {
        color: var(--acadify-cyan);
        text-decoration: none;
        font-size: 13px;
        transition: color 0.3s ease;
      }

      .forgot-password a:hover {
        color: var(--acadify-orange);
      }

      .login-btn {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, var(--acadify-navy) 0%, var(--acadify-cyan) 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 20px;
      }

      .login-btn:hover {
        box-shadow: 0 8px 20px rgba(2, 48, 71, 0.3);
        transform: translateY(-2px);
      }

      .login-btn:active {
        transform: translateY(0);
      }

      .admin-btn {
        width: 100%;
        padding: 12px;
        display: inline-block;
        text-align: center;
        border: 2px solid var(--acadify-cyan);
        border-radius: 8px;
        color: var(--acadify-cyan);
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 10px;
      }

      .admin-btn:hover {
        background: var(--acadify-cyan);
        color: #ffffff;
      }

      .divider {
        text-align: center;
        margin: 25px 0;
        position: relative;
        color: #999;
        font-size: 12px;
      }

      .divider::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        width: 100%;
        height: 2px;
        background: linear-gradient(to right, transparent, #ddd, transparent);
        transform: translateY(-50%);
      }

      .divider span {
        background: white;
        padding: 0 10px;
        position: relative;
      }

      .signup-link {
        text-align: center;
        font-size: 13px;
        color: #666;
      }

      .signup-link a {
        color: var(--acadify-orange);
        text-decoration: none;
        font-weight: 700;
        transition: color 0.3s ease;
      }

      .signup-link a:hover {
        color: var(--acadify-redorange);
      }

      .error-message {
        background: #fff3cd;
        border: 1px solid #ffc107;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        color: #856404;
        display: none;
      }

      .error-message.show {
        display: block;
      }

      .success-message {
        background: #d1e7dd;
        border: 1px solid #0f5132;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        color: #0f5132;
      }

      .info-message {
        background: #cff4fc;
        border: 1px solid #055160;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        color: #055160;
      }

      /* Responsive Design */
      @media (max-width: 768px) {
        .login-row {
          grid-template-columns: 1fr;
          min-height: auto;
        }

        .login-left {
          padding: 30px 20px;
          min-height: auto;
        }

        .login-right {
          padding: 30px 20px;
        }

        .login-intro {
          margin-top: 20px;
        }

        .login-intro h3 {
          font-size: 18px;
        }

        .login-logo {
          margin-bottom: 20px;
        }

        .logo-icon {
          width: 50px;
          height: 50px;
          font-size: 28px;
        }

        .logo-text h2 {
          font-size: 24px;
        }

        .login-right h4 {
          font-size: 22px;
        }
      }

      @media (max-width: 480px) {
        .login-container {
          border-radius: 10px;
        }

        .login-left,
        .login-right {
          padding: 25px 15px;
        }

        .logo-text h2 {
          font-size: 20px;
        }

        .logo-icon {
          width: 45px;
          height: 45px;
          font-size: 24px;
        }

        .login-right h4 {
          font-size: 20px;
        }

        .form-group input {
          padding: 10px 12px;
          font-size: 13px;
        }

        .login-intro h3 {
          font-size: 16px;
        }
      }
    </style>
  </head>
  <body>
    <div class="login-container">
      <div class="login-row">
        <!-- Left Side -->
        <div class="login-left">
          <div class="login-logo">
            <div class="logo-icon">
              <img src="<?= base_url('assets/')?>img/623381410_1468931061469393_6590592323862709608_n.jpg" alt="Acadify Logo" />
            </div>
            <div class="logo-text">
              <h2>Acadify</h2>
            </div>
          </div>

          <div class="login-intro">
            <h3>Welcome Back!</h3>
          </div>
        </div>

        <!-- Right Side -->
        <div class="login-right">
          <h4>Login</h4>
          <p>Sign in to your account to continue</p>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="error-message show">
              <i class="fas fa-exclamation-circle"></i>
              <span><?= esc((string) session()->getFlashdata('error')) ?></span>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('success')): ?>
            <div class="success-message">
              <i class="fas fa-check-circle"></i>
              <span><?= esc((string) session()->getFlashdata('success')) ?></span>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('info')): ?>
            <div class="info-message">
              <i class="fas fa-info-circle"></i>
              <span><?= esc((string) session()->getFlashdata('info')) ?></span>
            </div>
          <?php endif; ?>

          <!-- Login Form -->
          <form method="POST" action="<?= site_url('auth/authenticate') ?>" id="loginForm">
            <?= csrf_field() ?>

            <!-- Username Input -->
            <div class="form-group">
              <label for="username">Username</label>
              <input
                type="text"
                id="username"
                name="username"
                value="<?= old('username') ?>"
                placeholder="Enter your username"
                required
                autofocus
              />
            </div>

            <!-- Password Input -->
            <div class="form-group">
              <label for="password">Password</label>
              <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
              />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div class="form-check">
                <input type="checkbox" id="remember" name="remember" value="1" />
                <label for="remember">Remember me</label>
              </div>
            </div>

            <!-- Login Button -->
            <button type="submit" class="login-btn" id="loginBtn">
              <i class="fas fa-sign-in-alt"></i> Login
            </button>

            <!-- <a href="<?= site_url('auth/test-admin') ?>" class="admin-btn">
              <i class="fas fa-flask"></i> Open Admin (Test Only)
            </a> -->
          </form>
        </div>
      </div>
    </div>

    <!-- JavaScript -->
    <script src="<?= base_url('assets/')?>js/core/jquery-3.7.1.min.js"></script>
    <script src="<?= base_url('assets/')?>js/core/bootstrap.bundle.min.js"></script>

    <script>
      const loginForm = document.getElementById('loginForm');
      const loginBtn = document.getElementById('loginBtn');

      function resetLoginButtonState() {
        if (!loginBtn) {
          return;
        }

        loginBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Login';
        loginBtn.disabled = false;
      }

      // Reset on initial load and on back-forward cache restores.
      resetLoginButtonState();
      window.addEventListener('pageshow', resetLoginButtonState);

      // Handle form submission and loading state.
      if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', function () {
          loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
          loginBtn.disabled = true;
        });
      }

      // Password is intentionally not repopulated for security.
    </script>
  </body>
</html>
