<?php
include 'config.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM movies WHERE id=$id");
$movie = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $release_year = mysqli_real_escape_string($conn, $_POST['release_year']);
    $director = mysqli_real_escape_string($conn, $_POST['director']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $sql = "UPDATE movies SET 
            title='$title', 
            genre='$genre', 
            release_year='$release_year', 
            director='$director', 
            rating='$rating', 
            status='$status' 
            WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Movie updated successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Error: " . mysqli_error($conn);
        $_SESSION['msg_type'] = "error";
    }
    
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container form-container">
        <div class="form-card">
            <h1><i class="fas fa-edit"></i> Edit Movie</h1>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">Movie Title *</label>
                    <input type="text" id="title" name="title" required 
                           value="<?php echo $movie['title']; ?>" placeholder="Enter movie title">
                </div>
                
                <div class="form-group">
                    <label for="genre">Genre *</label>
                    <input type="text" id="genre" name="genre" required 
                           value="<?php echo $movie['genre']; ?>" placeholder="e.g., Action, Drama, Comedy">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="release_year">Release Year</label>
                        <input type="number" id="release_year" name="release_year" min="1900" max="2024" 
                               value="<?php echo $movie['release_year']; ?>" placeholder="YYYY">
                    </div>
                    
                    <div class="form-group">
                        <label for="rating">Rating (1-10)</label>
                        <input type="number" id="rating" name="rating" min="1" max="10" step="0.1" 
                               value="<?php echo $movie['rating']; ?>" placeholder="0.0">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="director">Director</label>
                    <input type="text" id="director" name="director" 
                           value="<?php echo $movie['director']; ?>" placeholder="Movie director">
                </div>
                
                <div class="form-group">
                    <label for="status">Watch Status</label>
                    <select id="status" name="status">
                        <option value="Not Started" <?php echo ($movie['status'] == 'Not Started') ? 'selected' : ''; ?>>Not Started</option>
                        <option value="Watching" <?php echo ($movie['status'] == 'Watching') ? 'selected' : ''; ?>>Watching</option>
                        <option value="Completed" <?php echo ($movie['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Movie
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>