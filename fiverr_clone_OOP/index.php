<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: 'Roboto', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        color: #333;
      }
      .navbar {
        background: linear-gradient(90deg, #1DBF73 0%, #0077B6 100%) !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      }
      .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
      }
      .container-fluid {
        padding: 2rem;
      }
      .display-4 {
        font-weight: 700;
        color: #fff;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        margin-bottom: 2rem;
      }
      .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
      }
      .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
      }
      .card-body {
        padding: 2rem;
      }
      .card img {
        border-radius: 10px;
        margin-bottom: 1rem;
      }
      .card h1 {
        color: #1DBF73;
        font-weight: 600;
      }
      .card p {
        color: #666;
        line-height: 1.6;
      }
      .card a {
        color: #0077B6;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.3s ease;
      }
      .card a:hover {
        color: #1DBF73;
      }
      .card-img-top {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        display: block;
        margin: 0 auto 1rem auto;
      }
      .card-title {
        color: #1DBF73;
        font-weight: 600;
      }
      .card-text {
        color: #555;
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #0077B6;">
      <a class="navbar-brand" href="#">Fiver Clone Homepage</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </nav>
    <div class="container-fluid">
      <div class="display-4 text-center mt-4 mb-4">Hello there and welcome to the Fiver Clone!</div>
      <div class="row">
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-body">
              <h1>Are you looking for a talent?</h1>
              <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid rounded-top">
              <p>Content writers create clear, engaging, and informative content that helps businesses communicate their services or products effectively, build brand authority, attract and retain customers, and drive web traffic and conversions.</p>
              <h3><a href="client/login.php">Get started here as client</a></h3>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-body">
              <h1>Are you looking for a job?</h1>
              <img src="https://plus.unsplash.com/premium_photo-1661582394864-ebf82b779eb0?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid rounded-top">
              <p>Admin writers play a key role in content team development. They are the highest-ranking editorial authority responsible for managing the entire editorial process, and aligning all published material with the publication’s overall vision and strategy. </p>
              <h3><a href="freelancer/index.php">Get started here as freelancer</a></h3>
            </div>
          </div>
        </div>
      </div>
      <div class="display-4 text-center mt-4">Testimonials From Users</div>
      <div class="row justify-content-center">
        <!-- Card Template -->
        <div class="col-md-4 mt-4">
          <div class="card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80" class="card-img-top rounded-top" alt="User 1" />
            <div class="card-body">
              <h5 class="card-title">Sophia M.</h5>
              <p class="card-text">This talent search app helped me discover amazing job opportunities quickly. The personalized matches made all the difference!</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mt-4">
          <div class="card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="User 2" />
            <div class="card-body">
              <h5 class="card-title">Liam K.</h5>
              <p class="card-text">Easy to use and very effective. Found a great match for my skills within a week. Highly recommend for job seekers.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mt-4">
          <div class="card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1520813792240-56fc4a3765a7?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="User 3" />
            <div class="card-body">
              <h5 class="card-title">Emma T.</h5>
              <p class="card-text">The app’s user interface is smooth and the application process was seamless. It really boosted my career search experience.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mt-4">
          <div class="card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="User 5" />
            <div class="card-body">
              <h5 class="card-title">Olivia W.</h5>
              <p class="card-text">I love how the app customizes recommendations based on my profile. It truly feels personalized and effective.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mt-4">
          <div class="card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1511367461989-f85a21fda167?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="User 6" />
            <div class="card-body">
              <h5 class="card-title">Ethan L.</h5>
              <p class="card-text">The interview scheduling feature saved me so much time. The app is intuitive and recruiter communication is excellent.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mt-4">
          <div class="card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="User 7" />
            <div class="card-body">
              <h5 class="card-title">Adam R.</h5>
              <p class="card-text">Found roles that matched my skill set perfectly. The app helped me showcase my talents in the best light. So thankful!</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mt-4">
          <div class="card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="User 9" />
            <div class="card-body">
              <h5 class="card-title">Ava J.</h5>
              <p class="card-text">Quick, efficient, and easy-to-use. This app significantly improved my job search and helped me land my dream position.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>