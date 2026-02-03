<?php
session_start();
include "db.php"; // الاتصال بالقاعدة

// تأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// إضافة بوست جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO posts (user_id, title, content) 
            VALUES ('$user_id', '$title', '$content')";
    mysqli_query($conn, $sql);
}

// <-- هنا تحطي الكود ده لجلب جميع البوستات مع اسم وصورة المستخدم -->
$posts = mysqli_query($conn, "SELECT posts.*, users.name, users.profile_img 
                              FROM posts 
                              JOIN users ON posts.user_id = users.id
                              ORDER BY posts.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog Posts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin:0; padding:0;}
        header { background: #667eea; color: white; padding: 20px; text-align:center;}
        header a { color:white; text-decoration:none; margin-left:20px; font-size:14px; }
        .container { max-width: 800px; margin:20px auto; padding:0 15px; }

        /* Add Post Form */
        .add-post { background:white; padding:20px; margin-bottom:30px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .add-post input, .add-post textarea { width:100%; padding:10px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc; font-size:14px; }
        .add-post button { background:#667eea; color:white; border:none; padding:10px 15px; border-radius:5px; cursor:pointer; font-size:16px; }
        .add-post button:hover { background:#5a67d8; }

        /* Posts */
        .post { background:white; padding:15px 20px; margin-bottom:20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); display:flex; }
        .post img { width:50px; height:50px; border-radius:50%; margin-right:15px; }
        .post-content { flex:1; }
        .post-content h3 { margin:0 0 5px; color:#333; }
        .post-content p { color:#555; margin:5px 0; }
        .post-content small { color:#888; }
        .post { background:white; padding:15px; margin-bottom:20px; border-radius:8px; display:block; }
        .post-header { display:flex; align-items:center; margin-bottom:10px; }
        .profile-img { width:40px; height:40px; border-radius:50%; margin-right:10px; }
        .like-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 18px;
    display: inline-flex; /* بدل flex */
    align-items: center;
    gap: 6px;
    vertical-align: middle; /* يحافظ على محاذاة الرقم */
}

.like-btn i {
    color: #65676b;
    line-height: 1; /* يحافظ على نفس ارتفاع الأيقونة */
    transition: 0.2s;
}

.like-btn i.liked {
    color: #e0245e;
}


    </style>
</head>
<body>

<header>
    <h1>Welcome, <?= $_SESSION['user_name']; ?>!</h1>
    <a href="logout.php">Logout</a>
</header>

<div class="container">
    <div class="add-post">
        <h2>Add New Post</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="content" placeholder="Content" rows="4" required></textarea>
            <button type="submit">Add Post</button>
        </form>
    </div>

<?php 
$user_id = $_SESSION['user_id'];
while($row = mysqli_fetch_assoc($posts)) { 
    $liked = mysqli_num_rows(
    mysqli_query($conn, 
    "SELECT * FROM post_likes WHERE user_id=$user_id AND post_id={$row['id']}")
) > 0;?>

    <div class="post">

        <div class="post-header">
            <img src="uploads/<?= $row['profile_img']; ?>" class="profile-img">
            <strong><?= $row['name']; ?></strong>
        </div>

        <p><?= $row['content']; ?></p>
<hr>
        <button class="like-btn" onclick="likePost(<?= $row['id']; ?>)">
    <i class="fa-regular fa-heart" id="heart-<?= $row['id']; ?>"></i>
    <span id="likes-<?= $row['id']; ?>"><?= $row['likes']; ?></span>
</button>



    </div>
<?php } ?>

</div>
<script>
function likePost(postId) {
    fetch("like.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "post_id=" + postId
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("likes-" + postId).innerText = data;

        let heart = document.getElementById("heart-" + postId);
        heart.classList.toggle("fa-regular");
        heart.classList.toggle("fa-solid");
        heart.classList.toggle("liked");
    });
}
</script>



</body>
</html>
