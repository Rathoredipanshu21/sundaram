<?php
session_start();
include '../config/db.php';

// Create directory if not exists
$target_dir = "../uploads/reels/";
if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

// Handle Delete
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT video_path FROM salon_reels WHERE id = $id");
    if($row = $res->fetch_assoc()) { unlink("../uploads/reels/".$row['video_path']); }
    $conn->query("DELETE FROM salon_reels WHERE id = $id");
    header("Location: manage_reels.php");
}

// Handle Upload
if(isset($_POST['upload_reel'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $file_name = time() . '_' . basename($_FILES["video"]["name"]);
    $target_file = $target_dir . $file_name;

    if(move_uploaded_file($_FILES["video"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO salon_reels (video_path, title) VALUES ('$file_name', '$title')");
        header("Location: manage_reels.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Cinematic Reels | Sundaram Salon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 p-6 font-sans">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-2xl font-extrabold text-gray-800 uppercase tracking-tighter">Cinematic <span class="text-yellow-500">Reels Manager</span></h1>
            <button onclick="document.getElementById('uploadModal').classList.remove('hidden')" class="bg-black text-white px-6 py-3 rounded-xl font-bold hover:bg-yellow-500 transition-all flex items-center gap-2">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload New Reel
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $reels = $conn->query("SELECT * FROM salon_reels ORDER BY id DESC");
            while($reel = $reels->fetch_assoc()): ?>
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 group">
                <div class="aspect-video bg-black relative">
                    <video class="w-full h-full object-cover opacity-80" muted>
                        <source src="../uploads/reels/<?php echo $reel['video_path']; ?>" type="video/mp4">
                    </video>
                    <a href="?delete=<?php echo $reel['id']; ?>" onclick="return confirm('Delete this Reel?')" class="absolute top-3 right-3 bg-red-500 text-white w-10 h-10 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                        <i class="fa-solid fa-trash-can"></i>
                    </a>
                </div>
                <div class="p-4 flex justify-between items-center">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest"><?php echo $reel['title']; ?></span>
                    <i class="fa-solid fa-circle-check text-green-500"></i>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="uploadModal" class="fixed inset-0 bg-black/60 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-3xl p-8 shadow-2xl relative">
            <button onclick="document.getElementById('uploadModal').classList.add('hidden')" class="absolute top-6 right-6 text-gray-400 hover:text-black"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="text-xl font-black mb-6">Upload Studio Work</h3>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="text" name="title" placeholder="Reel Title (e.g. Bridal Glow)" class="w-full bg-gray-50 border border-gray-200 p-4 rounded-xl outline-none focus:border-yellow-500" required>
                <div class="border-2 border-dashed border-gray-200 p-8 rounded-xl text-center">
                    <input type="file" name="video" accept="video/mp4" class="hidden" id="videoInput" required>
                    <label for="videoInput" class="cursor-pointer">
                        <i class="fa-solid fa-video text-3xl text-gray-300 mb-2"></i>
                        <p class="text-xs text-gray-500 font-bold uppercase">Select 16:9 MP4 File</p>
                    </label>
                </div>
                <button type="submit" name="upload_reel" class="w-full bg-yellow-500 text-black py-4 rounded-xl font-bold uppercase tracking-widest">Publish Reel</button>
            </form>
        </div>
    </div>
</body>
</html>