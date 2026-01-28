<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CAMPUSBITE</title>
  <link rel="stylesheet" href="homepage.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
</head>
<body>

  <?php include 'navbar.php'; ?>

  <!-- Header Section -->
  <div class="header">
    <h1>Welcome to CampusBite</h1>
    <p>Fast,Easy and Accurate College Canteen Service </p>
  </div>

  <!-- Our Speciality Section -->
  <section class="specility-section">
    <h2 class="section-title">Our Speciality</h2>

    <div class="row">
      <div class="feature-box">
        <img src="./image/3.jpg" alt="Hot Chocolate" />
        <p>Sp. Hot Chocolate</p>
      </div>
      <div class="feature-box text-box">
        <h2>Made with Rich Cocoa</h2>
        <p>Rich, velvety, and comforting – our hot chocolate is made with premium cocoa and topped with creamy froth. A warm hug in a cup!</p>
      </div>
    </div>

    <div class="row">
      <div class="feature-box text-box">
        <h2>Cheesy & Crispy Nachos</h2>
        <p>Crispy corn tortilla chips loaded with melted cheese, tangy salsa, jalapeños, and sour cream – the ultimate snack to share (or not!).</p>
      </div>
      <div class="feature-box">
        <img src="./image/18.jpg" alt="Nachos" />
        <p>Nachos Masti</p>
      </div>
    </div>

    <div class="row">
      <div class="feature-box">
        <img src="./image/4.jpg" alt="Coffee" />
        <p>Cappuccino</p>
      </div>
      <div class="feature-box text-box">
        <h2>Refreshing Coffee</h2>
        <p>Freshly brewed, aromatic, and bold – our coffee is the perfect energy booster, crafted to wake up your senses anytime of the day.</p>
      </div>
    </div>
  </section>

  <!-- Client Testimonials -->
  <div class="testimonial-section">
    <h2>What clients say about us</h2>
    <p class="subtitle">Your trust makes us stronger every day.</p>

    <div class="testimonial-carousel">
      <button class="carousel-button left">&lt;</button>
      <div class="testimonial-container"></div>
      <button class="carousel-button right">&gt;</button>
    </div>
  </div>

  <!-- Why Choose Us Section -->
  <div class="container-choose-us">
    <h1>Why Choose Us</h1>
    <section class="why-choose-us">
      <div class="feature-item">
        <img src="public.png" alt="Clients Trust Us" />
        <h3>500+ Customers Trust Us</h3>
      </div>
      <div class="feature-item">
        <img src="client.png" alt="Certified" />
        <h3>FSSAI Certified</h3>
      </div>
      <div class="feature-item">
        <img src="update.png" alt="Updated" />
        <h3>Daily Updated</h3>
      </div>
    </section>
  </div>

  <!-- Footer Section -->
  <footer class="footer">
    <div class="footer-column">
      <h3>CampusBite</h3>
      <p>&copy; 2025 CampusBite | All Rights Reserved</p>
    </div>

    <div class="footer-column">
      <h4>Contact Us</h4>
      <p>📞 ‪+91 98765 43210‬</p>
      <p>📧 campusbite@gmail.com</p>
    </div>

    <div class="footer-column">
      <h4>Opening Hours</h4>
      <p>Mon - Fri: 9:00 AM - 9:00 PM</p>
      <p>Sat - Sun: 10:00 AM - 6:00 PM</p>
    </div>
  </footer>

  <script>
    // Clear cart from localStorage if user just logged out
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('logout') === '1') {
      localStorage.removeItem('cart');
      // Clean URL
      window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    function exploreMore() {
      alert("More stories coming soon! Stay tuned.");
    }

    // Testimonials Carousel
    const testimonials = [
      {
        quote: "CampusBite made our college events so much smoother. The UI is intuitive and the branding feels premium!",
        author: "SHUBH MITHAWALA",
        image: "campusbitespics/homepagepics/person.png"
      },
      {
        quote: "I love how easy it is to order food and pay securely. The design is clean and welcoming.",
        author: "RAHUL MEHTA",
        image: "campusbitespics/homepagepics/person2.png"
      },
      {
        quote: "The contact form validation is spot on. I felt heard and supported instantly.",
        author: "ANIKA SHARMA",
        image: "campusbitespics/homepagepics/person1.png"
      }
    ];

    let currentIndex = 0;
    const container = document.querySelector(".testimonial-container");

    function renderTestimonial(index) {
      const testimonial = testimonials[index];
      container.innerHTML = `
        <div class="testimonial" style="opacity:0;">
          <img src="${testimonial.image}" alt="${testimonial.author}" />
          <div>
            <blockquote>${testimonial.quote}</blockquote>
            <p class="author">– ${testimonial.author}</p>
          </div>
        </div>
      `;
      requestAnimationFrame(() => {
        container.querySelector(".testimonial").style.opacity = 1;
      });
    }

    document.querySelector(".carousel-button.left").addEventListener("click", () => {
      currentIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
      renderTestimonial(currentIndex);
    });

    document.querySelector(".carousel-button.right").addEventListener("click", () => {
      currentIndex = (currentIndex + 1) % testimonials.length;
      renderTestimonial(currentIndex);
    });

    renderTestimonial(currentIndex);
  </script>
</body>
</html>
