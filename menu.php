<?php
include 'db.php';

$sql = "SELECT * FROM menu";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<div class="menu-item">';
        echo '<img src="assets/images/'.$row['image'].'" alt="'.$row['item_name'].'">';
        echo '<h3>'.$row['item_name'].'</h3>';
        echo '<p>'.$row['description'].'</p>';
        echo '<span>$'.$row['price'].'</span>';
        echo '</div>';
    }
} else {
    echo "<p>No menu items available.</p>";
}
?>
