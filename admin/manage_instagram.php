<?php
include '../config/db.php'; 

if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM instagram_posts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_instagram.php");
    exit;
}

if (isset($_POST['submit_post'])) {
    $embed_code = $_POST['embed_code'];
    if (!empty($embed_code)) {
        $stmt = $conn->prepare("INSERT INTO instagram_posts (embed_code) VALUES (?)");
        $stmt->bind_param("s", $embed_code);
        $stmt->execute();
        header("Location: manage_instagram.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Sundaram Salon Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background: #111; color: white; }
        .glass { background: #222; border: 1px solid #333; border-radius: 15px; }
        .gold-border { border-color: #EBBC14; }
        .text-gold { color: #EBBC14; }
        .bg-gold { background: #EBBC14; }
    </style>
</head>
<body class="p-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold">Sundaram Salon <span class="text-gold">Admin</span></h1>
                <p class="text-gray-500 text-sm italic">Control your Instagram Feed</p>
            </div>
            <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-gold text-black px-6 py-3 rounded-full font-bold flex items-center gap-2">
                <i data-lucide="plus-circle"></i> Add New Post
            </button>
        </div>

        <div class="glass p-6 mb-10 border-l-4 border-gold">
            <h3 class="font-bold mb-3 text-gold underline">Steps to get Embed Code:</h3>
            <ul class="text-sm space-y-2 text-gray-300">
                <li>1. Open Instagram.com on your computer.</li>
                <li>2. Open the Post/Reel you want to add.</li>
                <li>3. Click the <strong>(...)</strong> menu in the top right.</li>
                <li>4. Click <strong>Embed</strong> and then <strong>Copy Embed Code</strong>.</li>
                <li>5. Paste that code into the "Add New Post" box here.</li>
            </ul>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php
            $result = $conn->query("SELECT * FROM instagram_posts ORDER BY id DESC");
            while ($row = $result->fetch_assoc()):
            ?>
                <div class="glass relative group overflow-hidden h-64">
                    <div class="scale-50 origin-top-left p-2">
                        <?php echo $row['embed_code']; ?>
                    </div>
                    <div class="absolute inset-0 bg-black/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this post?')" class="bg-red-600 p-4 rounded-full">
                            <i data-lucide="trash-2"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="addModal" class="fixed inset-0 bg-black/90 hidden flex items-center justify-center z-50 p-4">
        <div class="glass w-full max-w-lg p-8 relative">
            <button onclick="document.getElementById('addModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                <i data-lucide="x"></i>
            </button>
            <h2 class="text-2xl font-bold mb-6">Add Instagram <span class="text-gold">Post</span></h2>
            <form method="POST">
                <textarea name="embed_code" rows="10" required placeholder="Paste blockquote code here..." class="w-full bg-black/50 border border-gray-700 p-4 rounded-lg text-xs mb-4 outline-none focus:border-gold"></textarea>
                <button name="submit_post" class="w-full bg-gold text-black py-4 rounded-lg font-bold uppercase">Publish Post</button>
            </form>
        </div>
    </div>

    <script async src="//www.instagram.com/embed.js"></script>
    <script>lucide.createIcons();</script>
</body>
</html>