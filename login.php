<?php
session_start();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = pg_connect("postgresql://neondb_owner:npg_cgRPOV6GsM5X@ep-summer-boat-b88oghke-pooler.c-14.us-east-1.aws.neon.tech/neondb?sslmode=require");
    if (!$conn) {
        $message = "Server error";
    } else {
        $user = $_POST["email"] ?? "";
        $pass = $_POST["password"] ?? "";

        $result = pg_query_params(
            $conn,
            "SELECT password FROM users WHERE username = $1",
            [$user]
        );

        $row = $result ? pg_fetch_assoc($result) : false;

        if ($pass==$row['pasddsword']) {












































            $message = "Login successful";
            header("Location: index.php");
            exit;
        } else {
            $message = "Invalid username or password";
        }

    }
}
?>

<!DOCTYPE html>
    <head>
        <title>ADHDEWEY</title>
        <link rel="stylesheet" href="css/login.css">
        <link rel="stylesheet" href="shared.css">
        <script src="js/login.js"></script>
    </head>
    <body>
        <div class="heads">
            <nav >
                
            <h1 style="text-align: center;">login</h1>    
        </nav>
        </div>
        <div class="spacer"></div>
            <form id="login-form" method="POST" action="login.php">
                  <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                    <div class="floating-input-group">
                    <input type="text" class="floating-input" placeholder=" " id="email" name="email">
                    <label class="floating-label" for="email">Email Address</label>
                    </div>
                    <div class="floating-input-group">
                    <input type="text" class="floating-input" placeholder=" " id="password" name="password">
                    <label class="floating-label" for="email">Email Address</label>
                    </div>
                </div>
                <div style="text-align: center;">
        <div class="buttons">
  <button type="submit" class="blob-btn">
    login
    <span class="blob-btn__inner">
      <span class="blob-btn__blobs">
        <span class="blob-btn__blob"></span>
        <span class="blob-btn__blob"></span>
        <span class="blob-btn__blob"></span>
        <span class="blob-btn__blob"></span>
      </span>
    </span>
  </button>
  <br/>
  <svg xmlns="http://www.w3.org/2000/svg" version="1.1">
  <defs>
    <filter id="goo">
      <feGaussianBlur in="SourceGraphic" result="blur" stdDeviation="10"></feGaussianBlur>
      <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0 0 1 0 0 0 0 0 1 0 0 0 0 0 21 -7" result="goo"></feColorMatrix>
      <feBlend in2="goo" in="SourceGraphic" result="mix"></feBlend>
    </filter>
  </defs>
</svg>













                </form>
                <div><?= htmlspecialchars($message) ?></div>
            <p id="error-box"></p>

</div>












    </body>















</html>