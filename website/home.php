<?php
// Personal Portfolio - Arsenio Sabido
// Simple PHP-based version (can be expanded with dynamic content later)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo "Arsenio Sabido | IT Student Portfolio"; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background-color: #f6f5f3; color: #1f1f1f; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 30px 80px; }
    .logo { font-weight: 800; font-size: 22px; }
    nav a { margin: 0 15px; text-decoration: none; color: #1f1f1f; font-weight: 500; }
    .cta { padding: 10px 20px; background-color: #1f1f1f; color: #fff; border-radius: 25px; text-decoration: none; font-size: 14px; }
    .hero { display: grid; grid-template-columns: 1.2fr 1fr; gap: 60px; padding: 80px; align-items: center; }
    .hero h1 { font-size: 64px; line-height: 1.1; font-weight: 800; }
    .hero h1 span { border-bottom: 6px solid #1f1f1f; }
    .info-boxes { display: flex; gap: 40px; }
    .box { max-width: 260px; }
    .icon { font-size: 26px; margin-bottom: 10px; }
    .box h3 { font-size: 18px; margin-bottom: 8px; }
    .box p { font-size: 14px; line-height: 1.6; color: #444; }
    footer { padding: 40px 80px; font-size: 14px; color: #666; }
    @media (max-width: 900px) {
      header { padding: 20px 30px; }
      .hero { grid-template-columns: 1fr; padding: 50px 30px; }
      .hero h1 { font-size: 44px; }
      .info-boxes { flex-direction: column; }
    }
  </style>
</head>
<body>

<?php
$name = "Arsenio Sabido";
$role = "3rd Year Information Technology Student";
?>

<header>
  <div class="logo"><?php echo $name; ?></div>
  <nav>
    <a href="#">Home</a>
    <a href="#">About</a>
    <a href="#">Projects</a>
    <a href="#">Portfolio</a>
  </nav>
  <a href="#" class="cta">Let’s work!</a>
</header>

<section class="hero">
  <div class="hero-text">
    <h1>
      Looking for help with your <span>Tech Ideas? </span>
    </h1>
  </div>

  <div class="info-boxes">
    <div class="box">
      <div class="icon">❓</div>
      <h3>The Background</h3>
      <p>
        I am <?php echo strtolower($role); ?> with a growing passion for web development, mobile applications, and system design.
      </p>
    </div>

    <div class="box">
      <div class="icon">❤</div>
      <h3>The Goal</h3>
      <p>
        To create meaningful and efficient digital solutions while continuously developing my technical and professional skills in the IT field.
      </p>
    </div>
  </div>
</section>

<footer>
  © <?php echo date("Y"); ?> <?php echo $name; ?> • <?php echo $role; ?>
</footer>

</body>
</html>
