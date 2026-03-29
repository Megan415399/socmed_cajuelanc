<?php include 'views/header.php'; ?>

<div class="container">
    <div class="banner"></div>

    <div class="profile-header">
        <div class="pro-pic"><img src="views/res/profile_pic.jpg" alt="Profile Picture"></div>
        <div class="banner-name"><?php echo $_SESSION['firstname'] . " " . $_SESSION['lastname']; ?></div>
    </div>

    <div class="profile-content">
        <form action="models/add_post.php" method="POST">
            <textarea name="post_text" id="post-area" placeholder="What's on your mind?"></textarea>
            <button type="submit" id="post-button">Post</button>
        </form>
    </div>
</div> <div class="timeline-container">
    <div class="timeline-area">
        <?php include 'models/load_user_posts.php'; ?>
    </div>
</div>

<?php include 'views/footer.php';