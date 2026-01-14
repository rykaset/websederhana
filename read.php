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
        
        // Status dengan warna berbeda
        $status_class = '';
        if ($row['status'] == 'Completed') $status_class = 'status-completed';
        elseif ($row['status'] == 'Watching') $status_class = 'status-watching';
        else $status_class = 'status-not-started';
        
        echo "<td><span class='status $status_class'>" . $row['status'] . "</span></td>";
        
        echo "<td class='actions'>";
        echo "<a href='includes/update.php?id=" . $row['id'] . "' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a>";
        echo "<a href='includes/delete.php?id=" . $row['id'] . "' class='btn btn-delete' onclick=\"return confirm('Are you sure you want to delete this movie?')\"><i class='fas fa-trash'></i> Delete</a>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8' class='no-data'>No movies found in the database.</td></tr>";
}
?>