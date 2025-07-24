<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Welcome To Family - Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      background: white;
      border-radius: 20px;
      padding: 40px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      position: relative;
      overflow: hidden;
    }

    .login-container::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 60px;
      height: 100%;
      border-radius: 0 20px 20px 0;
    }

    .welcome-text {
      text-align: center;
      margin-bottom: 30px;
    }

    .welcome-text h1 {
      color: #007bff;
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .welcome-text p {
      color: #718096;
      font-size: 14px;
      line-height: 1.4;
    }

    .form-group {
      margin-bottom: 20px;
      position: relative;
    }

    .form-group input {
      width: 100%;
      padding: 15px 20px;
      border: 2px solid #e2e8f0;
      border-radius: 25px;
      font-size: 14px;
      outline: none;
      transition: all 0.3s ease;
      padding-left: 50px;
    }

    .form-group input:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
    }

    .form-group .icon {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #a0aec0;
      font-size: 16px;
    }

    .form-group input::placeholder {
      color: #a0aec0;
    }

    .remember-forgot {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      font-size: 14px;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #718096;
    }

    .remember-me input[type="checkbox"] {
      width: auto;
      margin: 0;
    }

    .forgot-password {
      color: #007bff;
      text-decoration: none;
      font-weight: 500;
    }

    .forgot-password:hover {
      text-decoration: underline;
    }

    .login-btn {
      width: 100%;
      padding: 15px;
      background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
      color: white;
      border: none;
      border-radius: 25px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(0, 123, 255, 0.3);
    }

    .login-btn:active {
      transform: translateY(0);
    }

    /* Icons using Unicode characters */
    .user-icon::before {
      content: "👤";
    }

    .password-icon::before {
      content: "🔒";
    }

    @media (max-width: 480px) {
      .login-container {
        margin: 20px;
        padding: 30px;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="welcome-text">
      <h1>Welcome To OneClick</h1>
      <p>Provide Your Health is Our Power </p>
    </div>

    <form action="index.php?page=login-process" method="POST">
      <div class="form-group">
        <div class="icon user-icon"></div>
        <input type="text" name="username" id="username" placeholder="Username/email" required />
      </div>

      <div class="form-group">
        <div class="icon password-icon"></div>
        <input type="password" name="password" id="password" placeholder="Password" required />
      </div>

      <div class="remember-forgot">
        <label class="remember-me">
          <input type="checkbox" name="remember" />
          Remember me
        </label>
        <a href="#" class="forgot-password">Forgot password?</a>
      </div>

      <button type="submit" class="login-btn">Login</button>
    </form>
  </div>
</body>
</html>
