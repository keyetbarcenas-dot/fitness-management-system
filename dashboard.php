<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: index.html");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Halo Fitness Dashboard</title>
  <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #fff;
      color: #222;
      display: flex;
      flex-direction: column;
      align-items: center;
      overflow-x: hidden;
    }

    header {
      width: 100%;
      max-width: 1200px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 30px 50px;
    }

    header h2 {
      font-weight: 700;
      color: #000;
    }

    header nav a {
      margin: 0 20px;
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: color 0.3s;
    }

    header nav a:hover {
      color: #007bff;
    }

    .contact-btn, .logout-btn {
      background: #000;
      color: #fff;
      padding: 10px 24px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s;
      margin-left: 10px;
    }

    .contact-btn:hover, .logout-btn:hover {
      background: #333;
    }

    main {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      max-width: 1200px;
      padding: 40px 50px;
      gap: 40px;
    }

    .text-section {
      max-width: 480px;
    }

    .text-section h1 {
      font-size: 72px;
      font-weight: 700;
      line-height: 1.1;
      color: #000;
    }

    .text-section p {
      color: #777;
      margin: 25px 0 35px;
      font-size: 17px;
      line-height: 1.6;
    }

    /* ✅ Updated Image Section Only */
    .image-section {
      display: flex;
      gap: 25px;
      overflow-x: auto;
      scroll-behavior: smooth;
      padding: 20px 0;
      width: 100%;
      max-width: 1200px;
    }

    .image-section::-webkit-scrollbar {
      height: 10px;
    }

    .image-section::-webkit-scrollbar-thumb {
      background-color: rgba(0, 0, 0, 0.2);
      border-radius: 10px;
    }

    .image-box {
      position: relative;
      flex: 0 0 auto;
      width: 240px;
      height: 340px;
      border-radius: 25px;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .image-box:hover {
      transform: scale(1.05);
      box-shadow: 0 15px 25px rgba(0, 0, 0, 0.25);
    }

    .image-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 25px;
    }

    .member-tag {
      position: absolute;
      top: 12px;
      right: 12px;
      background: rgba(255, 255, 255, 0.9);
      color: #333;
      padding: 6px 12px;
      border-radius: 30px;
      font-size: 13px;
      font-weight: 500;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    footer {
      margin-top: 80px;
      text-align: center;
      width: 100%;
      padding-bottom: 40px;
    }

    footer p {
      color: #555;
      margin-bottom: 25px;
      font-size: 16px;
    }

    .categories {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .categories span {
      color: #777;
      cursor: pointer;
      transition: color 0.3s;
    }

    .categories span:hover {
      color: #000;
    }

    .categories .active {
      font-weight: bold;
      color: #000;
    }

    .welcome-text {
      font-size: 14px;
      color: #555;
      margin-top: 8px;
    }
  </style>
</head>
<body>
  <?php
    // Show flash message (if any) then remove it
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        // ensure it's only shown once
        unset($_SESSION['flash']);
        // Print a small inline script to call SweetAlert after page load
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire({
                    icon: '" . addslashes($flash['icon']) . "',
                    title: '" . addslashes($flash['title']) . "',
                    text: '" . addslashes($flash['text']) . "',
                    confirmButtonColor: '#6a1b9a'
                  });
                });
              </script>";
    }
  ?>
  <header>
    <div>
      <h2>WorkOut</h2>
      <?php if (isset($_SESSION['email'])): ?>
        <p class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?>!</p>
      <?php endif; ?>
    </div>

    <nav>
      <a href="#">Home</a>
      <a href="#">Success stories</a>
      <a href="#">Pricing</a>
    </nav>

    <div>
      <a href="#" class="contact-btn">Contact</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </header>

  <main>
    <div class="text-section">
      <h1>Train<br>Different</h1>
      <p>At Halo Fitness, we believe that greatness is built one day at a time. Every stretch, every rep, every breath — it all adds up to something powerful.
         Whether you’re training at home or hitting the gym, Halo Fitness is your space to grow stronger, sharper, and more confident. 
        Because fitness isn’t just about looking good — it’s about living better, every day.</p>
    </div>

    <div class="image-section">
      <div class="image-box">
        <span class="member-tag">1.4k views</span>
        <img src="images/7f912b092e71134f0e7db187be68f37b.jpg" alt="Workout Image 1" />
      </div>
      <div class="image-box">
        <span class="member-tag">1.6k views</span>
        <img src="images/17cc3ffd4f08aa104c1d4e04eb2a0f53.jpg" alt="Workout Image 2" />
      </div>
      <div class="image-box">
        <span class="member-tag">500k views</span>
        <img src="images/b6b4869b114bbcdb95aedee43e00f88a.jpg" alt="Workout Image 3" />
      </div>
      <div class="image-box">
        <span class="member-tag">800.5k views</span>
        <img src="images/6c19f02b3a2d6c1d8377c9feed5ea503.jpg" alt="Workout Image 4" />
      </div>
      <div class="image-box">
        <span class="member-tag">1.9k views</span>
        <img src="images/7923a02a292883a741bfa115374bacff.jpg" alt="Workout Image 5" />
      </div>
      <div class="image-box">
        <span class="member-tag">400k views</span>
        <img src="images/dbbae6096ac31969b0d4bf9fd036d857.jpg" alt="Workout Image 6" />
      </div>
    </div>
  </main>

  <footer>
    <p>These are words often used in combination with gym.</p>
    <div class="categories">
      <span class="active">All Categories</span>
      <span>Art</span>
      <span>Design</span>
      <span>Music</span>
      <span>Lifestyle</span>
      <span>Writing</span>
      <span>Business</span>
      <span>Work</span>
      <span>Food</span>
    </div>
  </footer>
</body>
</html>
