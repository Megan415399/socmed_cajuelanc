<?php
include 'db/dbconnect.php';

$aid = isset($_SESSION['aid']) ? $_SESSION['aid'] : ""; 

$sql = "SELECT account.aid, "
     . "account.firstname, "
     . "post.pid, "
     . "post.post_text, "
     . "post.post_date, "
     . "post.post_time "
     . "FROM account INNER JOIN post "
     . "ON account.aid = post.aid " 
     . "ORDER BY post.pid DESC;";  

$result=$con->query($sql);

while ($row = mysqli_fetch_assoc($result)) {
   echo "<div class='post-card'>";
    echo "<div class='post-header'>";
        echo "<img src='views/res/profile_pic.jpg' class='post-mini-pic'>";
        echo "<div>";
            echo "<div class='post-user-name'>" . $row['firstname'] . "</div>";
            echo "<div class='post-timestamp'>" . $row['post_date'] . " | " . $row['post_time'] . "</div>";
        echo "</div>";
    echo "</div>";

    echo "<div style='color: white; margin-bottom: 15px;'>" . $row['post_text'] . "</div>";

    echo "<div class='post-footer'>";
        echo "<span class='sticker-btn'><i class='fa-regular fa-heart'></i> Like</span>";
        echo "<span class='sticker-btn'><i class='fa-regular fa-comment'></i> Comment</span>";
        echo "<span class='sticker-btn'><i class='fa-solid fa-share-nodes'></i> Share</span>";
    echo "</div>";
echo "</div>";
}