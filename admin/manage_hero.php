<?php 
include '../config/db.php'; 

// Logic to handle form submission
if(isset($_POST['add_hero'])) {
    $heading = mysqli_real_escape_string($conn, $_POST['heading']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $target_dir = "../uploads/hero-banner/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $file_name = time() . "_" . basename($_FILES["banner_image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["banner_image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO hero_banners (banner_image, heading, description) VALUES ('$file_name', '$heading', '$description')";
        mysqli_query($conn, $sql);
        header("Location: manage_hero.php?success=1");
    }
}

// Fetch all banners
$banners = mysqli_query($conn, "SELECT * FROM hero_banners ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7f6; padding: 40px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .table-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .btn-add { background: #111; color: #EBBB15; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 700; cursor: pointer; border: none; }
        
        /* Modal Style */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center; }
        .modal-box { background: white; width: 500px; padding: 40px; border-radius: 20px; position: relative; }
        .modal-box h2 { margin-bottom: 20px; color: #111; }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; }
        .close-modal { position: absolute; top: 20px; right: 20px; font-size: 24px; cursor: pointer; }
    </style>
</head>
<body>

<div class="admin-header">
    <h1>Hero Banner Management</h1>
    <button class="btn-add" onclick="toggleModal()"><i class="fas fa-plus"></i> Add New Banner</button>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Heading</th>
                <th>Description</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($banners)): ?>
            <tr>
                <td><img src="../uploads/hero-banner/<?php echo $row['banner_image']; ?>" width="100" style="border-radius: 5px;"></td>
                <td><strong><?php echo $row['heading']; ?></strong></td>
                <td><?php echo substr($row['description'], 0, 50); ?>...</td>
                <td><span style="color: green;"><i class="fas fa-check-circle"></i> Active</span></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="heroModal">
    <div class="modal-box">
        <span class="close-modal" onclick="toggleModal()">&times;</span>
        <h2><i class="fas fa-image"></i> Add Hero Banner</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Banner Image (Recommended 1920x1080)</label>
            <input type="file" name="banner_image" required>
            <input type="text" name="heading" placeholder="Main Heading (Max 8 words)" required>
            <textarea name="description" placeholder="Short Description (Max 25 words)" rows="4" required></textarea>
            <button type="submit" name="add_hero" class="btn-add" style="width: 100%; margin-top: 10px;">Upload & Save Banner</button>
        </form>
    </div>
</div>

<script>
    function toggleModal() {
        const modal = document.getElementById('heroModal');
        modal.style.display = (modal.style.display === 'flex') ? 'none' : 'flex';
    }
</script>

</body>
</html>




