<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta</title>
    <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background-color: #0be7f7;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background-color: #e2e6e7;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 90%;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #555;
      font-size: 14px;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 15px;
      border: 1px solid #f9fbfc;
      border-radius: 8px;
      transition: border-color 0.3s;
      font-size: 15px;
    }

    input[type="text"]:focus,
    input[type="number"]:focus {
      border-color: #4e73df;
      outline: none;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #df884e;
      color: rgb(247, 250, 250);
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #f80ac5;
    }

    @media (max-width: 480px) {
      .container {
        padding: 20px;
      }
    }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login Peserta</h2>
        <form action="homepeserta.html" method="post">
            <label for="Username">UserName</label>
            <input type="text"  placeholder=" Enter UserName" name="UserName" required>
            <label for="Password">Password</label>
            <input type="password" placeholder="Enter Password" name="Password" required>
            
            <button type="submit" href="homepeserta.html">Login</button>
        </form>
    </div>

</body>
</html>
