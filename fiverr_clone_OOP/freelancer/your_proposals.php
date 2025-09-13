<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../client/index.php");
}  
?>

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
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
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
        color: #1DBF73;
        margin-bottom: 2rem;
      }
      .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        margin-bottom: 2rem;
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
        max-height: 300px;
        object-fit: cover;
      }
      .card h2 a {
        color: #0077B6;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
      }
      .card h2 a:hover {
        color: #1DBF73;
      }
      .card p {
        color: #666;
        line-height: 1.6;
      }
      .card h4 {
        color: #1DBF73;
        font-weight: 600;
      }
      .btn-primary {
        background: linear-gradient(90deg, #1DBF73 0%, #0077B6 100%);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: transform 0.3s ease;
      }
      .btn-primary:hover {
        transform: scale(1.05);
        background: linear-gradient(90deg, #0077B6 0%, #1DBF73 100%);
      }
      .btn-danger {
        background: linear-gradient(90deg, #dc3545 0%, #c82333 100%);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: transform 0.3s ease;
      }
      .btn-danger:hover {
        transform: scale(1.05);
      }
      .form-control {
        border-radius: 10px;
        border: 1px solid #ddd;
        padding: 0.75rem;
        transition: border-color 0.3s ease;
      }
      .form-control:focus {
        border-color: #1DBF73;
        box-shadow: 0 0 0 0.2rem rgba(29, 191, 115, 0.25);
      }
      .form-group label {
        font-weight: 500;
        color: #333;
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Double click to edit!</div>
      <div class="text-center">
        <?php  
          if (isset($_SESSION['message']) && isset($_SESSION['status'])) {

            if ($_SESSION['status'] == "200") {
              echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
            }

            else {
              echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
            }

          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        ?>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <?php $getProposalsByUserID = $proposalObj->getProposalsByUserID($_SESSION['user_id']); ?>
          <?php foreach ($getProposalsByUserID as $proposal) { ?>
          <div class="card proposalCard shadow mt-4 mb-4">
            <div class="card-body">
              <h2><a href="#"><?php echo $proposal['username']; ?></a></h2>
              <img src="<?php echo "../images/".$proposal['image']; ?>" class="img-fluid" alt="">
              <p class="mt-4"><i><?php echo $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?php echo $proposal['description']; ?></p>
              <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?></i></h4>
              <form action="core/handleForms.php" method="POST">
                <div class="form-group">
                  <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                  <input type="hidden" name="image" value="<?php echo $proposal['image']; ?>">
                  <input type="submit" name="deleteProposalBtn" class="btn btn-danger float-right" value="Delete">
                </div>
              </form>
                <form action="core/handleForms.php" method="POST" class="updateProposalForm d-none">
                  <div class="row mt-4">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="#">Minimum Price</label>
                        <input type="number" class="form-control" name="min_price" value="<?php echo $proposal['min_price']; ?>">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="#">Maximum Price</label>
                        <input type="number" class="form-control" name="max_price" value="<?php echo $proposal['max_price']; ?>">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="#">Description</label>
                        <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                        <textarea name="description" class="form-control"><?php echo $proposal['description']; ?></textarea>
                        <input type="submit" class="btn btn-primary form-control mt-2" name="updateProposalBtn">
                      </div>
                    </div>
                  </div>
                </form>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <script>
       $('.proposalCard').on('dblclick', function (event) {
          var updateProposalForm = $(this).find('.updateProposalForm');
          updateProposalForm.toggleClass('d-none');
        });
    </script>
  </body>
</html>