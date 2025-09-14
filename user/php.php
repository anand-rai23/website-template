<!DOCTYPE html>
<html>
<head>
  <title>Smooth Scroll Example</title>
  <style>
    /* Smooth scrolling enable */
    html {
      scroll-behavior: smooth;
    }

    section {
      height: 600px;
      padding: 50px;
      text-align: center;
      font-size: 24px;
    }

    #top {
      background: lightcoral;
    }

    #about {
      background: lightblue;
    }

    #contact {
      background: lightgreen;
    }

    /* Image button style */
    .img-btn {
      border: none;
      background: none;
      cursor: pointer;
    }

    .img-btn img {
      width: 150px;
      height: auto;
      border-radius: 10px;
      transition: 0.3s;
    }

    .img-btn img:hover {
      transform: scale(1.1);
    }
  </style>
</head>
<body>

<!-- Top Section -->
<section id="top">
  <h1>Welcome to My Page</h1>
  <!-- Image button linking to about section -->
  <a href="#about" class="img-btn">
    <img src="https://via.placeholder.com/150" alt="Go to About">
  </a>
</section>

<!-- About Section -->
<section id="about">
  <h2>About Section</h2>
  <p>This is the about section.</p>
  <a href="#contact" class="img-btn">
    <img src="https://via.placeholder.com/150/00ff00" alt="Go to Contact">
  </a>
</section>

<!-- Contact Section -->
<section id="contact">
  <h2>Contact Section</h2>
  <p>This is the contact section.</p>
  <a href="#top" class="img-btn">
    <img src="https://via.placeholder.com/150/0000ff" alt="Back to Top">
  </a>
</section>

</body>
</html>
