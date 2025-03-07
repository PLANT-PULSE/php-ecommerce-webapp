<?php
require_once 'db_connect.php';
session_start();

if (!isset($_GET['id'])) {
    header("Location: blog.php");
    exit();
}

$post_id = intval($_GET['id']);

// Fetch blog post with tags
$stmt = mysqli_prepare($conn, "
    SELECT b.*, u.username as author_name, GROUP_CONCAT(t.name) as tags
    FROM blog_posts b 
    JOIN users u ON b.author_id = u.id 
    LEFT JOIN blog_post_tags pt ON b.id = pt.post_id
    LEFT JOIN blog_tags t ON pt.tag_id = t.id
    WHERE b.id = ?
    GROUP BY b.id
");
mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: blog.php");
    exit();
}

$post = mysqli_fetch_assoc($result);
$pageTitle = $post['title'];

// Fetch comments
$stmt = mysqli_prepare($conn, "
    SELECT c.*, u.username 
    FROM blog_comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.post_id = ?
    ORDER BY c.created_at DESC
");
mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);
$comments = mysqli_stmt_get_result($stmt);

// Fetch related posts (posts with similar tags)
$stmt = mysqli_prepare($conn, "
    SELECT DISTINCT b.*, u.username as author_name
    FROM blog_posts b
    JOIN users u ON b.author_id = u.id
    JOIN blog_post_tags pt1 ON b.id = pt1.post_id
    JOIN blog_post_tags pt2 ON pt2.tag_id = pt1.tag_id
    WHERE pt2.post_id = ? AND b.id != ?
    LIMIT 3
");
mysqli_stmt_bind_param($stmt, "ii", $post_id, $post_id);
mysqli_stmt_execute($stmt);
$related_posts = mysqli_stmt_get_result($stmt);

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $comment = $_POST['comment'];
    $user_id = $_SESSION['user_id'];

    $stmt = mysqli_prepare($conn, "INSERT INTO blog_comments (post_id, user_id, content) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iis", $post_id, $user_id, $comment);
    mysqli_stmt_execute($stmt);

    // Redirect to prevent form resubmission
    header("Location: blog-post.php?id=" . $post_id);
    exit();
}

ob_start();
?>

<article class="max-w-4xl mx-auto px-4 py-8">
    <header class="mb-8">
        <h1 class="text-4xl font-bold mb-4"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="flex items-center text-gray-600 mb-4">
            <span>By <?php echo htmlspecialchars($post['author_name']); ?></span>
            <span class="mx-2">•</span>
            <time datetime="<?php echo $post['created_at']; ?>">
                <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
            </time>
        </div>
        <?php if ($post['tags']): ?>
            <div class="flex flex-wrap gap-2">
                <?php foreach (explode(',', $post['tags']) as $tag): ?>
                    <a href="blog.php?tag=<?php echo urlencode($tag); ?>"
                        class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm hover:bg-purple-200">
                        #<?php echo htmlspecialchars(trim($tag)); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </header>

    <div class="mb-8">
        <img src="<?php echo htmlspecialchars($post['image_url']); ?>"
            alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-96 object-cover rounded-lg shadow-lg">
    </div>

    <div class="prose prose-lg max-w-none mb-8">
        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
    </div>

    <!-- Social Sharing Buttons -->
    <div class="flex items-center space-x-4 mb-8 pt-4 border-t">
        <span class="text-gray-600">Share this post:</span>
        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($post['title']); ?>"
            target="_blank" class="text-blue-400 hover:text-blue-500">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
            </svg>
        </a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>"
            target="_blank" class="text-blue-600 hover:text-blue-700">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
            </svg>
        </a>
    </div>

    <!-- Related Posts -->
    <?php if (mysqli_num_rows($related_posts) > 0): ?>
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Related Posts</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php while ($related = mysqli_fetch_assoc($related_posts)): ?>
                    <a href="blog-post.php?id=<?php echo $related['id']; ?>" class="group block">
                        <div class="aspect-w-16 aspect-h-9 mb-3">
                            <img src="<?php echo htmlspecialchars($related['image_url']); ?>"
                                alt="<?php echo htmlspecialchars($related['title']); ?>"
                                class="object-cover rounded-lg group-hover:opacity-90 transition-opacity">
                        </div>
                        <h3 class="font-semibold group-hover:text-purple-600 transition-colors">
                            <?php echo htmlspecialchars($related['title']); ?>
                        </h3>
                    </a>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Comments Section -->
    <section class="mb-8">
        <h2 class="text-2xl font-bold mb-6">Comments</h2>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="POST" class="mb-8">
                <div class="mb-4">
                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                        Add a comment
                    </label>
                    <textarea id="comment" name="comment" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                </div>
                <button type="submit"
                    class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">
                    Post Comment
                </button>
            </form>
        <?php else: ?>
            <p class="mb-8">
                Please <a href="login.php" class="text-purple-600 hover:text-purple-800">log in</a> to leave a comment.
            </p>
        <?php endif; ?>

        <div class="space-y-6">
            <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-semibold"><?php echo htmlspecialchars($comment['username']); ?></span>
                        <time class="text-sm text-gray-500" datetime="<?php echo $comment['created_at']; ?>">
                            <?php echo date('M j, Y', strtotime($comment['created_at'])); ?>
                        </time>
                    </div>
                    <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <div class="mt-8 pt-8 border-t">
        <a href="blog.php" class="text-purple-600 hover:text-purple-800">
            ← Back to Blog
        </a>
    </div>
</article>

<?php
$content = ob_get_clean();
include 'layout.php';
?>