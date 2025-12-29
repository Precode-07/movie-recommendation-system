<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie List</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
body {
    background-image: url('../images/background.jpg'); /* path to your image */
    background-size: cover;       /* make image cover whole page */
    background-repeat: no-repeat;
    background-attachment: fixed; /* keeps background fixed when scrolling */
    background-position: center;
    font-family: Arial, sans-serif;
    color: #fff; /* default text color for better visibility */
}

body.light-theme {
    background: linear-gradient(to right, #e0eafc, #cfdef3);
    color: #000;
}

body.dark-theme {
    background: linear-gradient(to right, #141e30, #243b55);
    color: #fff;
}

.card.light-theme {
    background-color: rgba(255, 255, 255, 0.9);
    color: #000;
}

.card.dark-theme {
    background-color: rgba(0, 0, 0, 0.7);
    color: #fff;
}

h2, h3, h4 {
    margin-top: 1rem;
}

.badge {
    margin-right: 0.25rem;
}
</style>

</head>
<body>
<div class="container mt-4">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>
    <h3>Available Movies</h3>
    <div class="d-flex justify-content-end mt-3 me-3">
    <button id="theme-toggle" class="btn btn-secondary">Toggle Theme</button>
</div>

    <div class="row">
        <?php
        $query = "SELECT * FROM movies";
        $result = mysqli_query($conn, $query);

        while ($movie = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h5>
                        <p class="card-text">
                            <?php
                            // Display genres as badges
                            $genres = explode("|", $movie['genres']);
                            foreach ($genres as $g) {
                                echo '<span class="badge bg-info me-1">'.htmlspecialchars($g).'</span>';
                            }
                            ?>
                        </p>
                        <a href="view_movie.php?id=<?php echo $movie['movie_id']; ?>&genre=<?php echo urlencode($movie['genres']); ?>" class="btn btn-primary">View</a>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleBtn = document.getElementById('theme-toggle');
const body = document.body;
const cards = document.querySelectorAll('.card');

// Set default theme
body.classList.add('dark-theme');
cards.forEach(card => card.classList.add('dark-theme'));

toggleBtn.addEventListener('click', () => {
    body.classList.toggle('dark-theme');
    body.classList.toggle('light-theme');
    
    cards.forEach(card => {
        card.classList.toggle('dark-theme');
        card.classList.toggle('light-theme');
    });
});
</script>

</body>
</html>
