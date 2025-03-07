<?php
require_once 'db_connect.php';
session_start();

// Check if user is admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$pageTitle = "Add New Blog Post";
$message = '';

// Fetch existing tags
$tags_result = mysqli_query($conn, "SELECT * FROM blog_tags ORDER BY name");
$existing_tags = mysqli_fetch_all($tags_result, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $excerpt = $_POST['excerpt'];
    $status = $_POST['status'];
    $tags = isset($_POST['tags']) ? $_POST['tags'] : [];
    $new_tags = isset($_POST['new_tags']) ? array_filter(array_map('trim', explode(',', $_POST['new_tags']))) : [];
    $author_id = $_SESSION['admin_id']; // Ensure this is set correctly

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Handle file upload
        $target_dir = "uploads/blog/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . time() . '_' . basename($_FILES["image"]["name"]);

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Insert blog post
            $stmt = mysqli_prepare($conn, "INSERT INTO blog_posts (title, content, excerpt, image_url, author_id, status) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssssss", $title, $content, $excerpt, $target_file, $author_id, $status);
            mysqli_stmt_execute($stmt);
            $post_id = mysqli_insert_id($conn);

            // Handle existing tags
            if (!empty($tags)) {
                $tag_values = str_repeat('?,', count($tags) - 1) . '?';
                $stmt = mysqli_prepare($conn, "INSERT INTO blog_post_tags (post_id, tag_id) VALUES " . str_repeat("($post_id,?),", count($tags) - 1) . "($post_id,?)");
                mysqli_stmt_bind_param($stmt, str_repeat('i', count($tags)), ...$tags);
                mysqli_stmt_execute($stmt);
            }

            // Handle new tags
            foreach ($new_tags as $tag_name) {
                // Insert new tag if it doesn't exist
                $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO blog_tags (name) VALUES (?)");
                mysqli_stmt_bind_param($stmt, "s", $tag_name);
                mysqli_stmt_execute($stmt);

                // Get tag ID
                $stmt = mysqli_prepare($conn, "SELECT id FROM blog_tags WHERE name = ?");
                mysqli_stmt_bind_param($stmt, "s", $tag_name);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $tag = mysqli_fetch_assoc($result);

                // Link tag to post
                $stmt = mysqli_prepare($conn, "INSERT INTO blog_post_tags (post_id, tag_id) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, "ii", $post_id, $tag['id']);
                mysqli_stmt_execute($stmt);
            }

            mysqli_commit($conn);
            $message = "Blog post " . ($status === 'draft' ? 'saved as draft' : 'published') . " successfully!";
        } else {
            throw new Exception("Error uploading file.");
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $message = "Error: " . $e->getMessage();
    }
}

ob_start();
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Create New Blog Post</h1>

    <?php if ($message): ?>
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded-lg p-6">
        <div class="mb-6">
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Title</label>
            <input type="text" id="title" name="title" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-6">
            <label for="excerpt" class="block text-gray-700 text-sm font-bold mb-2">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="3" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                placeholder="Write a brief summary of your post..."></textarea>
        </div>

        <div class="mb-6">
            <label for="content" class="block text-gray-700 text-sm font-bold mb-2">Content</label>
            <textarea id="content" name="content" rows="20" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>

            <!-- Include TinyMCE -->
            <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
            <!-- <script>
                tinymce.init({
                    selector: '#content',
                    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
                    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
                    images_upload_url: 'upload_image.php',
                    images_upload_handler: function (blobInfo, success, failure) {
                        var xhr, formData;
                        xhr = new XMLHttpRequest();
                        xhr.withCredentials = false;
                        xhr.open('POST', 'upload_image.php');
                        xhr.onload = function () {
                            var json;
                            if (xhr.status != 200) {
                                failure('HTTP Error: ' + xhr.status);
                                return;
                            }
                            json = JSON.parse(xhr.responseText);
                            if (!json || typeof json.location != 'string') {
                                failure('Invalid JSON: ' + xhr.responseText);
                                return;
                            }
                            success(json.location);
                        };
                        formData = new FormData();
                        formData.append('file', blobInfo.blob(), blobInfo.filename());
                        xhr.send(formData);
                    }
                });
            </script> -->
        </div>

        <div class="mb-6">
            <label for="image" class="block text-gray-700 text-sm font-bold mb-2">Featured Image</label>
            <input type="file" id="image" name="image" accept="image/*" required class="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-violet-50 file:text-violet-700
                    hover:file:bg-violet-100">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Existing Tags</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                <?php foreach ($existing_tags as $tag): ?>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="tags[]" value="<?php echo $tag['id']; ?>"
                            class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                        <span class="ml-2"><?php echo htmlspecialchars($tag['name']); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mb-6">
            <label for="new_tags" class="block text-gray-700 text-sm font-bold mb-2">
                New Tags (comma-separated)
            </label>
            <input type="text" id="new_tags" name="new_tags" placeholder="fashion, summer, trends"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" name="status" value="draft"
                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Save as Draft
            </button>
            <button type="submit" name="status" value="published"
                class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Publish Post
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
include 'admin_layout.php';
?>