<?php
include 'db/dbconnect.php';
$aid = $_SESSION['aid'];
$sql = "SELECT * FROM post WHERE aid=$aid ORDER BY pid DESC";

$result = $con->query($sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='post-card'>";
        
        echo "<div class='post-header'>";
            echo "<img src='views/res/profile_pic.jpg' class='post-mini-pic'>";
            
            echo "<div class='post-user-info'>";
                echo "<div class='post-user-name'>" . $_SESSION['firstname'] . " " . $_SESSION['lastname'] . "</div>";
                echo "<div class='post-timestamp'>" . $row['post_date'] . " | " . $row['post_time'] . "</div>";
            echo "</div>";
        echo "</div>";

        echo "<div class='post-content'>" . $row['post_text'] . "</div>";

        echo "<div class='post-footer'>";
            echo "<span class='sticker-btn'><i class='fa-regular fa-heart'></i> Like</span>";
            echo "<span class='sticker-btn'><i class='fa-regular fa-comment'></i> Comment</span>";
            echo "<span class='sticker-btn'><i class='fa-solid fa-share-nodes'></i> Share</span>";
        echo "</div>";

    echo "</div>";
}