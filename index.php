<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Watchlist Manager</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-film"></i> Movie Watchlist Manager</h1>
            <p class="subtitle">Manage your movie collection with CRUD operations</p>
        </header>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['msg_type']; ?>">
                <?php 
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                    unset($_SESSION['msg_type']);
                ?>
            </div>
        <?php endif; ?>
        
        <main>
            <div class="dashboard">
                <div class="card stats-card">
                    <h3><i class="fas fa-chart-bar"></i> Statistics</h3>
                    <?php
                    $total_movies = mysqli_query($conn, "SELECT COUNT(*) as total FROM movies")->fetch_assoc()['total'];
                    $completed = mysqli_query($conn, "SELECT COUNT(*) as completed FROM movies WHERE status='Completed'")->fetch_assoc()['completed'];
                    $watching = mysqli_query($conn, "SELECT COUNT(*) as watching FROM movies WHERE status='Watching'")->fetch_assoc()['watching'];
                    $not_started = mysqli_query($conn, "SELECT COUNT(*) as not_started FROM movies WHERE status='Not Started'")->fetch_assoc()['not_started'];
                    ?>
                    <div class="stats">
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $total_movies; ?></span>
                            <span class="stat-label">Total Movies</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $completed; ?></span>
                            <span class="stat-label">Completed</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $watching; ?></span>
                            <span class="stat-label">Watching</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $not_started; ?></span>
                            <span class="stat-label">Not Started</span>
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <a href="create.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add New Movie
                    </a>
                </div>

                <div class="movies-table">
                    <h2><i class="fas fa-list"></i> Movie List</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Genre</th>
                                <th>Year</th>
                                <th>Director</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($conn, "SELECT * FROM movies ORDER BY created_at DESC");

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $row['id'] . "</td>";
                                    echo "<td><strong>" . $row['title'] . "</strong></td>";
                                    echo "<td><span class='genre'>" . $row['genre'] . "</span></td>";
                                    echo "<td>" . $row['release_year'] . "</td>";
                                    echo "<td>" . $row['director'] . "</td>";
                                    echo "<td><span class='rating'>" . $row['rating'] . "</span></td>";
                                    
                                    $status_class = '';
                                    if ($row['status'] == 'Completed') $status_class = 'status-completed';
                                    elseif ($row['status'] == 'Watching') $status_class = 'status-watching';
                                    else $status_class = 'status-not-started';
                                    
                                    echo "<td><span class='status $status_class'>" . $row['status'] . "</span></td>";
                                    
                                    echo "<td class='actions'>";
                                    echo "<a href='update.php?id=" . $row['id'] . "' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a>";
                                    echo "<a href='delete.php?id=" . $row['id'] . "' class='btn btn-delete' onclick=\"return confirm('Are you sure you want to delete this movie?')\"><i class='fas fa-trash'></i> Delete</a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='no-data'>No movies found in the database.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <footer class="footer">
            <div class="footer-content">
                <p>Movie Watchlist Manager &copy; <?php echo date('Y'); ?> - CRUD Application using PHP & MySQL</p>
                <p class="footer-info">Total movies in database: <?php echo $total_movies; ?></p>
            </div>
        </footer>
    </div>

    <script>
        setTimeout(() => {
            const messages = document.querySelectorAll('.message');
            messages.forEach(msg => {
                msg.style.opacity = '0';
                msg.style.transform = 'translateY(-10px)';
                setTimeout(() => msg.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>