<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberTech University | Registration</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
    
  
<!-- Navigation -->
   <header> 
      <nav class = "nav">
            <h1>CyberTech University</h1>
            <div class ="nav-button">
                <a href="dashboard.php" class = "button">Dashboard</a>
                <a href="login.php" class="button">Log In</a>
                <a href="registration.php" class="button">Register</a>
            </div>
        </nav>
</header>      

<!-- Main Message - Content -->
<div class = "container">
    <section class = "info">
    <h2 id = "welcome-message">Welcome to the Future of Education</h2>

    <div class = "content-all">
    <img src="../Images/university.jpg" alt="University Campus" id = "img">

    <div class = "content-text">
            <p>
                 CyberTech University stands at the forefront of technological innovation. 
                Our mission is to empower the next generation of digital leaders through 
                hands-on experience and world-class academic excellence.
            
                Explore our cutting-edge programs in <strong>Cybersecurity</strong>, 
                <strong>Artificial Intelligence</strong>, and <strong>Software Engineering</strong>. 
                Join a community where innovation meets opportunity.
            </p>
</div>
</div>


</section>


</div>



<!-- Map -->
<div class = "map">

        <section id="campus-map">
            <h2>Our Campus Location</h2>
            <div id="map" style="height: 400px; width: 100%;"></div>
</section>

            <script>
            
                var map = L.map('map').setView([37.9838, 23.7275], 15); 

                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(map);

               
                L.marker([37.9838, 23.7275]).addTo(map)
                    .bindPopup('CyberTech University Campus')
                    .openPopup();
            </script>
        

</div>

<!-- Footer -->

<footer>
    <div class = "footer">
        <p>© 2026 CyberTech University. All rights reserved.</p>

        <div class = "socials">
            <a href = "#">Facebook</a>
            <a href = "#">Instagram</a>
            <a href = "#">LinkedIn</a>
        </div>

        <p>Email: info@cybertech.edu.gr | Phone: +30 123-456-7890</p>
    </div>
     

</footer>
 
</body>
</html>