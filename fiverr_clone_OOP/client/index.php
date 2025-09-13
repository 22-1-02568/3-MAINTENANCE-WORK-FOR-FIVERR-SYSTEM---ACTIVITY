<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../index.php");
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
      .text-success {
        color: #1DBF73 !important;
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
      .card .card {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      }
      .card-header {
        background: linear-gradient(90deg, #1DBF73 0%, #0077B6 100%);
        color: white;
        font-weight: 600;
      }
      .card-footer {
        background: #f8f9fa;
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
      .offer {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
      }
      .offer h4 {
        color: #0077B6;
        font-weight: 600;
      }
      .offer small {
        color: #999;
      }
      .offer p {
        color: #555;
      }
      hr {
        border-color: #ddd;
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?>. </span> Double click to edit your offers and then press enter to save!</div>
      <div class="text-center">
        <?php  
          if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            $alertClass = ($_SESSION['status'] == "200") ? "alert alert-success" : "alert alert-danger";
            echo "<div class='{$alertClass} text-center' role='alert'>{$_SESSION['message']}</div>";
          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        ?>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-12">
          <?php $getProposals = $proposalObj->getProposals(); ?>
          <?php foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <h2><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id'] ?>"><?php echo $proposal['username']; ?></a></h2>
                  <img src="<?php echo '../images/'.$proposal['image']; ?>" class="img-fluid" alt="">
                  <p class="mt-4 mb-4"><?php echo $proposal['description']; ?></p>
                  <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?> PHP</i></h4>
                </div>
                <div class="col-md-6">
                  <div class="card" style="height: 600px;">
                    <div class="card-header"><h2>All Offers</h2></div>
                    <div class="card-body overflow-auto">

                      <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                      <?php foreach ($getOffersByProposalID as $offer) { ?>
                      <div class="offer">
                        <h4><?php echo $offer['username']; ?> <span class="text-primary">( <?php echo $offer['contact_number']; ?> )</span></h4>
                        <small><i><?php echo $offer['offer_date_added']; ?></i></small>
                        <p><?php echo $offer['description']; ?></p>

                        <?php if ($offer['user_id'] == $_SESSION['user_id']) { ?>
                          <form action="core/handleForms.php" method="POST">
                            <div class="form-group">
                              <input type="hidden" class="form-control" value="<?php echo $offer['offer_id']; ?>" name="offer_id" >
                              <input type="submit" class="btn btn-danger" value="Delete" name="deleteOfferBtn">
                            </div>
                          </form>

                          <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none">
                            <div class="form-group">
                              <label for="#">Description</label>
                              <input type="text" class="form-control" value="<?php echo $offer['description']; ?>" name="description">
                              <input type="hidden" class="form-control" value="<?php echo $offer['offer_id']; ?>" name="offer_id" >
                              <input type="submit" class="btn btn-primary form-control" name="updateOfferBtn">
                            </div>
                          </form>
                        <?php } ?>
                        <hr>
                      </div>
                      <?php } ?>
                    </div>
                    <div class="card-footer">
                      <form action="core/handleForms.php" method="POST">
                        <div class="form-group">
                          <label for="#">Description</label>
                          <input type="text" class="form-control" name="description">
                          <input type="hidden" class="form-control" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                          <input type="submit" class="btn btn-primary float-right mt-4" name="insertOfferBtn"> 
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <script>
       $('.offer').on('dblclick', function (event) {
          var updateOfferForm = $(this).find('.updateOfferForm');
          updateOfferForm.toggleClass('d-none');
        });
    </script>
  </body>
</html>