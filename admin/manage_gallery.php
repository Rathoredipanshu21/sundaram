<?php 
include '../config/db.php'; 

// --- START LOGIC ---
$upload_path = '../uploads/gallery/';
if (!is_dir($upload_path)) { mkdir($upload_path, 0777, true); }

// Handle Image Upload
if (isset($_FILES['gallery_file'])) {
    $file = $_FILES['gallery_file'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_name = "SUNDARAM_" . time() . "." . $ext;
    if (move_uploaded_file($file['tmp_name'], $upload_path . $new_name)) {
        $db_path = 'uploads/gallery/' . $new_name;
        mysqli_query($conn, "INSERT INTO gallery (image_path) VALUES ('$db_path')");
        header("Location: manage_gallery.php?success=1");
    }
    exit;
}

// Handle Image Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = mysqli_query($conn, "SELECT image_path FROM gallery WHERE id = '$id'");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        if (file_exists('../' . $row['image_path'])) { unlink('../' . $row['image_path']); }
        mysqli_query($conn, "DELETE FROM gallery WHERE id = '$id'");
        header("Location: manage_gallery.php?deleted=1");
    }
    exit;
}
// --- END LOGIC ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Gallery Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root { --gold: #EBBC14; --black: #0a0a0a; }
        body { background: var(--black); color: white; font-family: 'Montserrat', sans-serif; }
        .admin-card { background: #111; border: 1px solid rgba(235, 188, 20, 0.1); border-radius: 1.5rem; transition: 0.3s; }
        .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 100; align-items: center; justify-content: center; backdrop-filter: blur(8px); }
    </style>
</head>
<body class="p-6">

    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-12 bg-[#111] p-8 rounded-3xl border border-gray-800">
            <div>
                <h1 class="text-3xl font-black uppercase text-[#EBBC14]">Admin Dashboard</h1>
                <p class="text-gray-500 text-sm">Manage Gallery Artworks</p>
            </div>
            <button onclick="$('#addModal').css('display', 'flex')" class="bg-[#EBBC14] text-black px-8 py-3 rounded-xl font-black uppercase hover:bg-white transition-all shadow-lg">
                <i class="fas fa-plus-circle mr-2"></i> ADD NEW IMAGE
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            <?php
            $fetch = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($fetch)) {
                echo '
                <div class="admin-card overflow-hidden group relative">
                    <img src="../'.$row['image_path'].'" class="w-full h-48 object-cover opacity-70 group-hover:opacity-100 transition">
                    <div class="p-3 flex justify-between items-center bg-[#181818]">
                        <span class="text-[10px] text-gray-500">ID: '.$row['id'].'</span>
                        <a href="?delete='.$row['id'].'" onclick="return confirm(\'Delete this image?\')" class="text-red-500 hover:text-white transition">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>

    <div id="addModal" class="modal">
        <div class="bg-[#111] p-10 rounded-[2rem] border border-[#EBBC14]/30 w-full max-w-md mx-4">
            <h3 class="text-2xl font-bold text-[#EBBC14] mb-8 uppercase text-center">Upload Artwork</h3>
            <form action="manage_gallery.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div class="border-2 border-dashed border-gray-700 p-10 rounded-2xl text-center">
                    <i class="fas fa-images text-4xl text-gray-600 mb-4"></i>
                    <input type="file" name="gallery_file" class="block w-full text-xs text-gray-500 file:hidden" required>
                </div>
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-[#EBBC14] text-black py-4 rounded-xl font-black uppercase tracking-widest hover:bg-white transition">UPLOAD</button>
                    <button type="button" onclick="$('#addModal').hide()" class="px-6 text-gray-500 font-bold">CANCEL</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>