<?php
require_once 'db_connect.php';
session_start();

// Set the page title
$pageTitle = "Fashion Blog - Latest Trends";

// Search parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$tag = isset($_GET['tag']) ? $_GET['tag'] : '';

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 9;
$offset = ($page - 1) * $per_page;

// Base query
$query = "
    SELECT DISTINCT b.*, u.username as author_name, GROUP_CONCAT(t.name) as tags
    FROM blog_posts b 
    JOIN users u ON b.author_id = u.id 
    LEFT JOIN blog_post_tags pt ON b.id = pt.post_id
    LEFT JOIN blog_tags t ON pt.tag_id = t.id
";

$count_query = "SELECT COUNT(DISTINCT b.id) as total FROM blog_posts b";
$where_conditions = [];
$params = [];
$param_types = "";

// Add search conditions
if ($search) {
    $where_conditions[] = "(b.title LIKE ? OR b.content LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $param_types .= "ss";
}

if ($tag) {
    $where_conditions[] = "t.name = ?";
    $params[] = $tag;
    $param_types .= "s";
}

// Combine conditions
if (!empty($where_conditions)) {
    $where_clause = " WHERE " . implode(" AND ", $where_conditions);
    $query .= $where_clause;
    $count_query .= $where_clause;
}

$query .= " GROUP BY b.id ORDER BY b.created_at DESC LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;
$param_types .= "ii";

// Get total posts count
$count_stmt = mysqli_prepare($conn, $count_query);
if (!empty($where_conditions)) {
    mysqli_stmt_bind_param($count_stmt, substr($param_types, 0, -2), ...array_slice($params, 0, -2));
}
mysqli_stmt_execute($count_stmt);
$total_posts_result = mysqli_stmt_get_result($count_stmt);
$total_posts = mysqli_fetch_assoc($total_posts_result)['total'];
$total_pages = ceil($total_posts / $per_page);

// Get posts
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, $param_types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Get all tags for the sidebar
$tags_result = mysqli_query($conn, "
    SELECT t.name, COUNT(DISTINCT pt.post_id) as post_count 
    FROM blog_tags t 
    JOIN blog_post_tags pt ON t.id = pt.tag_id 
    GROUP BY t.id 
    ORDER BY post_count DESC
    LIMIT 10
");

ob_start();
?>

<div class="container mx-auto px-4 py-8">
    <header class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-4">Fashion Trends & Style Guide</h1>
        <p class="text-gray-600 max-w-2xl mx-auto mb-8">Discover the latest fashion trends, style tips, and fashion
            inspiration from our expert fashion editors.</p>

        <!-- Search Form -->
        <form action="" method="GET" class="max-w-xl mx-auto">
            <div class="flex gap-2">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="Search blog posts..."
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                <button type="submit"
                    class="bg-purple-600 text-white px-6 py-2 rounded-md hover:bg-purple-700 transition-colors">
                    Search
                </button>
            </div>
        </form>
    </header>

    <div class="flex flex-col md:flex-row gap-8">
        <!-- Main Content -->
        <main class="md:w-3/4">
            <?php if ($tag): ?>
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-2">Posts tagged with: <?php echo htmlspecialchars($tag); ?></h2>
                    <a href="blog.php" class="text-purple-600 hover:text-purple-800">← Remove tag filter</a>
                </div>
            <?php endif; ?>

            <?php if ($search): ?>
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-2">Search results for: <?php echo htmlspecialchars($search); ?></h2>
                    <a href="blog.php" class="text-purple-600 hover:text-purple-800">← Clear search</a>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php while ($post = mysqli_fetch_assoc($result)): ?>
                    <article
                        class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform duration-300 hover:-translate-y-1">
                        <div class="relative">
                            <img src="<?php echo htmlspecialchars($post['image_url']); ?>"
                                alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-48 object-cover">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                                <h2 class="text-white text-xl font-bold mb-2">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </h2>
                                <div class="flex items-center text-white/80 text-sm">
                                    <span>By <?php echo htmlspecialchars($post['author_name']); ?></span>
                                    <span class="mx-2">•</span>
                                    <time datetime="<?php echo $post['created_at']; ?>">
                                        <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                    </time>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-gray-600 mb-4">
                                <?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 150)) . '...'); ?>
                            </p>
                            <?php if ($post['tags']): ?>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <?php foreach (explode(',', $post['tags']) as $post_tag): ?>
                                        <a href="?tag=<?php echo urlencode(trim($post_tag)); ?>"
                                            class="text-sm bg-purple-100 text-purple-800 px-2 py-1 rounded-full hover:bg-purple-200">
                                            #<?php echo htmlspecialchars(trim($post_tag)); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <a href="blog-post.php?id=<?php echo $post['id']; ?>"
                                class="inline-block bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">
                                Read More
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="mt-8 flex justify-center">
                    <div class="inline-flex rounded-md shadow">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $tag ? '&tag=' . urlencode($tag) : ''; ?>"
                                class="<?php echo $i === $page ? 'bg-purple-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'; ?> px-4 py-2 text-sm font-medium border <?php echo $i === 1 ? 'rounded-l-md' : ''; ?><?php echo $i === $total_pages ? 'rounded-r-md' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>
        </main>

        <!-- Sidebar -->
        <aside class="md:w-1/4">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold mb-4">Popular Tags</h2>
                <div class="flex flex-wrap gap-2">
                    <?php while ($tag = mysqli_fetch_assoc($tags_result)): ?>
                        <a href="?tag=<?php echo urlencode($tag['name']); ?>"
                            class="text-sm bg-purple-100 text-purple-800 px-3 py-1 rounded-full hover:bg-purple-200">
                            #<?php echo htmlspecialchars($tag['name']); ?>
                            <span class="text-purple-600">(<?php echo $tag['post_count']; ?>)</span>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        </aside>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>