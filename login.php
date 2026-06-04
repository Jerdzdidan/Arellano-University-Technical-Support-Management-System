<?php
if (isset($_POST['btnLogin'])) {
    // require config file
    require_once 'config.php';

    // build template for the login sql statement
    $sql = "SELECT * FROM tblaccounts WHERE username = ? AND password = ?";

    // check if the template is correct by prepararing the statement to the database
    if ($stmt = mysqli_prepare($link, $sql)) {

        // bind the parameters to the sql statement
        mysqli_stmt_bind_param($stmt, "ss", $_POST['txtUsername'], $_POST['txtPassword']);

        // execute the statement
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) > 0) {
                // fetch the result to an array
                $accounts = mysqli_fetch_array($result, MYSQLI_ASSOC);

                if($accounts['status'] == "ACTIVE"){
                    // create session
                    session_start();

                    // record session
                    $_SESSION['username'] = $accounts['username'];
                    $_SESSION['usertype'] = $accounts['usertype'];
                    $_SESSION['status'] = $accounts['status'];
                    $_SESSION['alertshow'] = true;

                    header("location: home.php");
                }
                else{
                    $error = true;
                    $error_text = "Your account is INACTIVE. Please contact the administrator.";
                }

            } 
            else {
                $error = true;
                $error_text = "Invalid username or password.";
            }
            
        }
    } 
    else {
        $error = true;
        $error_text = "Error on select statement.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page - AU Technical Support Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="login.css">
    
</head>

<body>

    <!-- ALERTS -->
    <div class="modal fade" id="exampleModal" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"id="modal_title"></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <p id="modal_p"></p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
    </div>

    <div class="mybody mycontainer fade-in">
        <!-- Carousel -->
        <div id="carouselExampleAutoplaying" class="hero-carousel carousel slide mycr carousel-fade" data-bs-ride="carousel"
            data-bs-interval="2400" data-bs-touch="false" data-bs-pause="false">
            <div class="carousel-inner">
            <div class="carousel-item active c-item">
                <img src="images/carousel/au-main_1.jpg" class="d-block w-100 c-image" alt="...">
                <div class="overlay"></div>
            </div>
            <div class="carousel-item c-item">
                <img src="images/carousel/au-pasay-mabini.jpg" class="d-block w-100 c-image" alt="...">
                <div class="overlay"></div>
            </div>
            <div class="carousel-item c-item">
                <img src="images/carousel/au-pasig.jpg" class="d-block w-100 c-image" alt="...">
                <div class="overlay"></div>
            </div>
            <div class="carousel-item c-item">
                <img src="images/carousel/au-pasay-abad.jpg" class="d-block w-100 c-image" alt="...">
                <div class="overlay"></div>
            </div>
            <div class="carousel-item c-item">
                <img src="images/carousel/au-plaridel-1.jpg" class="d-block w-100 c-image" alt="...">
                <div class="overlay"></div>
            </div>
            <div class="carousel-item c-item">
                <img src="images/carousel/au-malabon-rizal.jpg" class="d-block w-100 c-image" alt="...">
                <div class="overlay"></div>
            </div>
            <div class="carousel-item c-item">
                <img src="images/carousel/au-malabon-elisa.jpg" class="d-block w-100 c-image" alt="...">
                <div class="overlay"></div>
            </div>
            </div>
            <div class="content-overlay">
                <div class="card p-4" style="max-width: 460px;">
                    <div class="container text-center mt-3">
                        <img src="images/Arellano_University_New_Logo.png" class="img-fluid" alt="Responsive image" style="max-width: 100px; height: auto;">
                        <h1 class="fw-bold" style="color: #004EA8; font-size: calc(1rem + 1vw);">
                            ARELLANO UNIVERSITY
                        </h1>
                        <h2 class="fw-bold" style="color: #004EA8; font-size: calc(0.5rem + 1vw);">
                            TECHNICAL SUPPORT & MANAGEMENT SYSTEM
                        </h2>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                            <div class="mb-3 text-start">
                                <label class="form-label fw-bold mb-1" style="font-size: calc(0.5rem + 0.5vw);">Username:</label>
                                <input type="text" name="txtUsername" class="form-control border border-dark-subtle" placeholder="ex. admin">
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label fw-bold mb-1" style="font-size: calc(0.5rem + 0.5vw);">Password:</label>
                                <!-- <input type="password" name="txtPassword" class="form-control border border-dark-subtle" style="box-shadow: 3px 3px 0px rgba(0, 0, 0, 0.23);" placeholder="Enter password"> -->
                                <div class="input-group mb-3">
                                    <input type="password" name="txtPassword" id="txtPassword" class="form-control border border-dark-subtle" placeholder="Enter password">
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        <i class="ri-eye-off-line" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="d-grid">
                                <input type="submit" name="btnLogin" value="Login" class="btn btn-warning fw-bold py-2 border-dark-subtle" style="font-size: calc(0.5rem + 0.5vw);">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    
    
    <script>
        $(document).ready(function() {
            <?php if (isset($error) && $error): ?>
                $('#modal_title').text('ERROR').addClass('text-danger');
                $('#modal_p').text('<?php echo $error_text; ?>');
                $('#exampleModal').modal('show');
            <?php elseif (isset($_GET['inactive'])): ?>
                $('#modal_title').text('ERROR').addClass('text-danger');
                $('#modal_p').text('Your account is INACTIVE. Please contact the administrator.');
                $('#exampleModal').modal('show');
            <?php endif; ?>
        });

        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('txtPassword');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('ri-eye-off-line');
                toggleIcon.classList.add('ri-eye-line');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('ri-eye-line');
                toggleIcon.classList.add('ri-eye-off-line');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>