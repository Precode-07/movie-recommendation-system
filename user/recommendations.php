<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$fav_genre = isset($_SESSION['last_genre']) ? $_SESSION['last_genre'] : "Action";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recommended Movies</title>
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
    <h2>Recommended Movies for You</h2>
    <h4>Based on Your Last Viewed Genre: <?php echo htmlspecialchars($fav_genre); ?></h4>
    <div class="d-flex justify-content-end mt-3 me-3">
        <button id="theme-toggle" class="btn btn-secondary">Toggle Theme</button>
    </div>

    <div class="row">
        <?php
        $query = "SELECT * FROM movies WHERE genres LIKE '%$fav_genre%' LIMIT 10";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($movie = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h5>
                            <p class="card-text">
                                <?php
                                $genres = explode("|", $movie['genres']);
                                foreach ($genres as $g) {
                                    echo '<span class="badge bg-info me-1">'.htmlspecialchars($g).'</span>';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No movies available in this genre</p>";
        }
        ?>
    </div>

    <h4>Recent Movies</h4>
    <div class="row">
        <?php
        $query2 = "SELECT * FROM movies ORDER BY movie_id DESC LIMIT 5";
        $result2 = mysqli_query($conn, $query2);

        while ($movie = mysqli_fetch_assoc($result2)) {
            ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-success">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h5>
                        <p class="card-text">
                            <?php
                            $genres = explode("|", $movie['genres']);
                            foreach ($genres as $g) {
                                echo '<span class="badge bg-warning text-dark me-1">'.htmlspecialchars($g).'</span>';
                            }
                            ?>
                        </p>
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

