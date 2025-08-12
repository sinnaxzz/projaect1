<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Photographer Portfolio</title>
  <link rel="stylesheet" href="card.css">
  <link rel="stylesheet" href="style.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php include 'config.php'; ?>
<header class="header">
    <div><img src="img/logo.jpg" class="img-header"></div>
    <nav class="nav">
      <a href="#">Home</a>
      <a href="#">About</a>
      <a href="#">Service</a>
      <a href="#">Contact</a>
    </nav>
  </header>
  <div class="bg-header"></div>

  <main class="container">
    <aside class="sidebar">
      <div><img src="img/logo.jpg" class="img-circle"></div>
      <h4 class="mt-5">George's Marketing Australia </h4>
      <p><i class="fas fa-camera"></i> Photographer</p>
      <p><i class="fas fa-globe"></i> Sydney, Australia</p>

      <h3><i class="fas fa-plus-circle mt-2"></i> Follow Us</h3>
      <div class="but">
      <a href="https://www.facebook.com/profile.php?id=100065440331333" class="btn btn-primary w-100 mb-2 mt-3">
        <i class="fab fa-facebook me-2"></i> Facebook
      </a>
      </div>
      <div class="but">
      <a href="Instagram.com/georgeshere_" class="btn btn-danger w-100">
        <i class="fab fa-instagram me-2"></i> Instagram
      </a>
      </div>

      <h4 class="mt-3">Contact</h4>
      <div class="but">
      <a href="fn_gamil.php" class="btn btn-secondary w-100">
        <i class="fas fa-envelope me-2"></i> Gmail
      </a>
      </div>
      <div class="but">
      <a href="tel:<?php echo $phone_number; ?>" class="btn btn-success w-100">
        <i class="fas fa-phone"> tel</i>
      </a>
      </div>
    </aside>
    <hr>
    
    <aside class="portfolio">
      <div >
        <div class="card cardpro" style="transform: none; cursor: default;">
          <video width="100%" height="300px" autoplay muted loop>
            <source src="test.mp4" type="video/mp4">
          </video>
        </div>  
      </div>

      <div class="card-container">
        <!-- Card 1 -->
        <div class="card" onclick="openModal('modal1')">
          <img src="img/logo1.jpg" height="50%" alt="Thumbnail" />
          <div class="card-info">
            <h3>All About George</h3>
            <p>George's Marketing Australia</p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="card" onclick="openModal('modal2')">
          <img src="img/Photogarphy/18.jpg" alt="Thumbnail" />
          <div class="card-info">
            <h3>Photography & Videography works</h3>
            <p>George's Marketing Australia</p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="card" onclick="openModal('modal3')">
          <img src="img/cat3.jpg" alt="Thumbnail" />
          <div class="card-info">
            <h3>Collaborations</h3>
            <p>George's Marketing Australia</p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="card" onclick="openModal('modal4')">
          <img src="img/cat3.jpg" alt="Thumbnail" />
          <div class="card-info">
            <h3>Graphic & AE Designs</h3>
            <p>George's Marketing Australia</p>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="card" onclick="openModal('modal5')">
          <img src="img/cat2.webp" alt="Thumbnail" />
          <div class="card-info">
            <h3>Contact</h3>
            <p>George's Marketing Australia</p>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="card" onclick="openModal('modal6')">
          <img src="img/cat2.webp" alt="Thumbnail" />
          <div class="card-info">
            <h3>Trusted by</h3>
            <p>George's Marketing Australia</p>
          </div>
        </div>

      </div>
    </aside>
  </main>
  <div class="modal" id="modal1">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modal1')">×</span>
    <div class="modal-header">
      <img src="img/logo.jpg" class="modal-logo" />
      <div class="modal-title-group">
        <h4>All About George</h4>
        <p>George's Marketing Australia</p>
      </div>
    </div>
    <div class="modal-image-container">
      <div style="background-color: rgba(16, 55, 16, 0.54); border-radius: 15px; ">
        <p class="modal00 mt-3 ms-3 me-3">Hey, I’m George — originally from Thailand but now based in Australia. I’ve been in the food <br> photography scene since 2017, though I actually started off just being a foodie in Sydney <br> with zero photography experience. <br><br>
          Bit by bit, I taught myself everything — from snapping my lunch with a phone to creating <br> content that tells a real story. Between 2019 and 2022, I worked with one of <br> Sydney’s biggest online marketing companies, which helped me sharpen my skills <br> and understand how powerful content can be when it comes to connecting with people. <br><br>
          Since then, I’ve built my own photography and content creation business — working <br> with restaurants, cafes, and food brands not just in Sydney, but across Australia. <br> My goal is simple: help small businesses grow by creating unique, scroll-stopping <br> content that brings their food and story to life.
        </p>
      </div>
      <div class="modal2-container">
        <div class="me-5">
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/George’s reel Final.mp4" type="video/mp4">
          </video>
        </div>
        <div class="ms-5">
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/กร 02_5.mp4" type="video/mp4">
          </video>
        </div>
      </div>
    </div>
  </div>
</div>



  <!-- Modal 2 -->
<div class="modal" id="modal2">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modal2')">×</span>
    <div class="modal-header">
      <img src="img/logo.jpg" class="modal-logo" />
      <div class="modal-title-group">
        <h4>Photography & Videography works</h4>
        <p>George's Marketing Australia</p>
      </div>
    </div>
    <div class="modal-image-container">
      <div style="background-color: rgba(16, 55, 16, 0.54); border-radius: 15px; ">
        <p class="modal00 mt-3 ms-3 me-3">From 2017 to today, I’ve worked with a wide range of restaurants, cafes, and food brands — capturing <br> everything from sizzling street-style dishes to high-end dining experiences. <br><br>
          What started as a casual passion quickly turned into a full-time gig, and now I shoot both photography <br> and video content that helps businesses stand out online. Whether it’s styled food shoots, behind-the-scenes <br> kitchen action, or short-form videos for social media — I’m all about capturing the flavour and feeling behind <br> every dish. <br><br>
          Scroll through to see some of my work over the years — each project tells a different story, but they all have <br> one thing in common: making food look as good as it tastes.
        </p>
      </div>
      <div class="modal2-container">
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/Gibbon St Cafe.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/4.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/Gibbon St Cafe-2.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/12.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/7.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/14.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/16.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/15.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/Gibbon St Cafe-3.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/17.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/28.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/6.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/13.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/24.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/2 (1).jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Photogarphy/27.jpg" height="50%" alt="Thumbnail" />
        </div> 
        </div>
    </div>
  </div>
</div>

<!-- Modal 3 -->
<div class="modal" id="modal3">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modal3')">×</span>
    <div class="modal-header">
      <img src="img/logo.jpg" class="modal-logo" />
      <div class="modal-title-group">
        <h2>Collaborations</h2>
        <p>George's Marketing Australia</p>
      </div>
    </div>
    <div class="modal-image-container">
      <div style="background-color: rgba(16, 55, 16, 0.54); border-radius: 15px; ">
        
        <p class="modal00 mt-3 ms-3 me-3">Over the years, I’ve had the pleasure of working with a wide range of businesses — from local hidden <br> gems to well-known names across Australia. Each collaboration has been a chance to bring <br> their brand to life through photography, videography, and content that connects. <br><br>
          Below are some of the amazing brands I’ve teamed up with — click through the logos to explore <br> more about our work together. <br><br>
         <center style="font-size: 25px;color: #EDE7B7;font-family: sans-serif;"> Big thanks to every client who’s trusted me to help tell their story.</center>
        </p>
      </div>
      <div class="modal2-container">
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/11.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/20.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/Gibbon St Cafe-4.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/8.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/19.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/9.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/22.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/23.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/10.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/25.jpg" height="50%"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Collaboration/26.jpg" height="50%"/>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 4 -->
<div class="modal" id="modal4">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modal4')">×</span>
    <div class="modal-header">
      <img src="img/logo.jpg" class="modal-logo" />
      <div class="modal-title-group">
        <h2>Graphic & AE Designs</h2>
        <p>George's Marketing Australia</p>
      </div>
    </div>
    <div class="modal-image-container">
      <div style="background-color: rgba(16, 55, 16, 0.54); border-radius: 15px; ">
      
        <p class="modal00 mt-3 ms-3 me-3">Alongside photography and video, I also create custom graphic designs to help businesses elevate <br> their visual branding — whether it’s for menus, social media posts, promotional posters, <br> or digital ads. <br><br>
          I focus on clean, modern, and eye-catching designs that align with each brand’s personality and <br> purpose. Whether you're after something bold and fun or minimal and refined, <br> I’ve got you covered. <br><br>
          Check out some of my graphic design projects below — all crafted to stand out both online <br> and in print. <br><br>
        </p>
      </div>
      <div class="modal2-container">
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Sweet Corn Milk Tea & Pearls.mp4" type="video/mp4">
          </video>
        </div>
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Sweet Corn Matcha Milk Tea.mp4" type="video/mp4">
          </video>
        </div>
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Chai Latte.mp4" type="video/mp4">
          </video>
        </div>
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Iced Matcha Coconut.mp4" type="video/mp4">
          </video>
        </div>
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Chilli Basil Sauce .mp4" type="video/mp4">
          </video>
        </div>
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Panang Curry Sauce .mp4" type="video/mp4">
          </video>
        </div>
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Tiramisu Martini Motion.mp4" type="video/mp4">
          </video>
        </div>
        <div>
          <video height="550px" autoplay muted loop>
            <source src="img/Designs/Gin Martini Motion.mp4" type="video/mp4">
          </video>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/Arcadia.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/ig01.jpg" height="100px" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/Sunday.jpg" height="1px"/>
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/POSTER .jpg" height="100%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/1.jpg" height="45%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/2.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/3.jpg" height="50%" alt="Thumbnail" />
        </div>
        <div class="card cur" style="transform: none;">
          <img src="img/Designs/1290.jpg" height="50%" alt="Thumbnail" />
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 5 -->
<div class="modal" id="modal5">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modal5')">×</span>
    <div class="modal-header">
      <img src="img/logo.jpg" class="modal-logo" />
      <div class="modal-title-group">
        <h2>Contact</h2>
        <p>George's Marketing Australia</p>
      </div>
    </div>
    <div class="modal-image-container">
      <div style="background-color: rgba(16, 55, 16, 0.54); border-radius: 15px; width: 50%;">
        <p class="modal00 mt-3 ms-2 me-2" style="padding: 0px 30px 0px 30px;">Got a project in mind or want to work together? I’d love to hear from you. <br><br>
          📞 Phone: 0411 186 117 <br><br>
          📧 Email: info.georgesma@gmail.com <br><br>
          Whether it’s photography, video, graphic design, or just a quick chat about ideas — feel free to reach out anytime.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Modal 6 -->
<div class="modal" id="modal6">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modal6')">×</span>
    <div class="modal-header">
      <img src="img/logo.jpg" class="modal-logo" />
      <div class="modal-title-group">
        <h2>Trusted by</h2>
        <p>George's Marketing Australia</p>
      </div>
    </div>
    <div class="modal-image-container">
      <div style="background-color: rgba(16, 55, 16, 0.54); border-radius: 15px; ">

        <p class="modal00 mt-3 ms-3 me-3">Over the years, I’ve had the opportunity to work with a variety of brands and businesses <br> across Australia — from local favourites to nationally recognised names. <br><br>
            These collaborations have helped shape my journey and reflect the trust <br> clients place in my work. <br><br>
            Below are some of the brands who’ve trusted me to bring their vision to life.<br><br>
        </p>
      </div>
      <div class="modal2-container">
        <div style="background-color: rgba(16, 55, 16, 0.54); border-radius: 15px; ">
          <img src="img/Logo/AYADA Thai.png" class="logo-trus ms-5" height="200px"/>
          <img src="img/Logo/Bangkok Brothers.jpeg" class="logo-trus ms-5" height="200px"/>
          <img src="img/Logo/Bread and Butter.jpeg" class="logo-trus ms-5" height="200px"/>
          <img src="img/Logo/Two sis.jpeg" class="logo-trus ms-5" height="200px"/>
          <img src="img/Logo/Flavaz.jpeg" class="logo-trus ms-5" height="200px"/>
          <img src="img/Logo/Gibbons.jpeg" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/Little Turtle Thai.png" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/Luma Restaurant & Bar.jpeg" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/Oliver Brown Australia .jpeg" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/Satang thai Infinity.png" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/Shangri La Hotel.png" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/Space Rabbit Cake Studio.jpeg" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/The Charles.jpeg" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/The Grounds.jpeg" class="logo-trus ms-5 mt-3" height="200px"/>
          <img src="img/Logo/Capital Thai Restaurant.jpeg" class="logo-trus ms-5 mt-3" width="200px" height="200px"/>
        </div>
      </div>
    </div>
  </div>
</div>


  <!-- Footer -->
   <center>
  <footer class="footer">
  <div class="footer-section">
    <h4>George's Marketing Australia</h4>
  </div>

  <div class="footer-section">
    <h5>Menu</h5>
    <ul>
      <li><a href="#">Home</a></li>
      <li>text 2</li>
      <li>text 3</li>
      <li>text 4</li>
      <li>text 5</li>
    </ul>
  </div>

  <div class="footer-section">
    <h5>Follow</h5>
    <ul>
      <li><a href="https://www.facebook.com/profile.php?id=100065440331333">Facebook</a></li>
      <li>Line</li>
      <li>Instagram</li>
    </ul>
  </div>

  <div class="footer-section">
    <h5>Contact</h5>
    <ul>
      <li>
          
      </li>
      <li>text 2</li>
    </ul>
  </div>
</footer>

  </center>

  <script>
  function openModal(id) {
    document.getElementById(id).style.display = "flex";
  }

  function closeModal(id) {
    document.getElementById(id).style.display = "none";
  }

  // ✅ ปิด modal เมื่อคลิกพื้นที่ด้านนอก
  window.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
      if (event.target === modal) {
        modal.style.display = "none";
      }
    });
  });
</script>

</body>
</html>
