<?php
include '../config/db.php';

$upload_dir = '../uploads/services/';
if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }

// Handle Delete Service
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = $conn->query("SELECT images FROM salon_services WHERE id=$id");
    $row = $res->fetch_assoc();
    $imgs = json_decode($row['images'], true);
    if($imgs) {
        foreach($imgs as $img) { @unlink($upload_dir . $img); }
    }
    $conn->query("DELETE FROM salon_services WHERE id=$id");
    header("Location: manage_services.php");
}

// Handle Add Service
if (isset($_POST['add_service'])) {
    $name = $_POST['service_name'];
    $spec = $_POST['speciality'];
    $short = $_POST['short_details'];
    $long = $_POST['long_description'];
    $price = $_POST['price'];
    
    $uploaded_images = [];
    if(!empty($_FILES['images']['tmp_name'][0])){
        foreach($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $filename = time() . '_' . $_FILES['images']['name'][$key];
            if(move_uploaded_file($tmp_name, $upload_dir . $filename)) {
                $uploaded_images[] = $filename;
            }
        }
    }
    $images_json = json_encode($uploaded_images);
    
    $stmt = $conn->prepare("INSERT INTO salon_services (service_name, images, speciality, short_details, long_description, price) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $images_json, $spec, $short, $long, $price);
    $stmt->execute();
    header("Location: manage_services.php");
}

// Handle Update Service
if (isset($_POST['update_service'])) {
    $id = $_POST['service_id'];
    $name = $_POST['service_name'];
    $spec = $_POST['speciality'];
    $short = $_POST['short_details'];
    $long = $_POST['long_description'];
    $price = $_POST['price'];
    
    // Get existing images from DB
    $res = $conn->query("SELECT images FROM salon_services WHERE id=$id");
    $row = $res->fetch_assoc();
    $existing_imgs = json_decode($row['images'], true) ?: [];
    
    // Get the list of images the user chose to KEEP (from the hidden input)
    $kept_imgs = isset($_POST['kept_images']) ? json_decode($_POST['kept_images'], true) : $existing_imgs;

    // Delete images from server that were removed by the user
    $removed_imgs = array_diff($existing_imgs, $kept_imgs);
    foreach($removed_imgs as $rem) { @unlink($upload_dir . $rem); }

    // Upload any NEW images
    if (!empty($_FILES['images']['name'][0])) {
        foreach($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            if(!empty($tmp_name)){
                $filename = time() . '_' . $_FILES['images']['name'][$key];
                if(move_uploaded_file($tmp_name, $upload_dir . $filename)) {
                    $kept_imgs[] = $filename;
                }
            }
        }
    }

    $final_images_json = json_encode(array_values($kept_imgs));
    $stmt = $conn->prepare("UPDATE salon_services SET service_name=?, images=?, speciality=?, short_details=?, long_description=?, price=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $final_images_json, $spec, $short, $long, $price, $id);
    $stmt->execute();
    header("Location: manage_services.php");
}

$services = $conn->query("SELECT * FROM salon_services ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services | Rlaunch Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --red: #E32619; --plum: #5C3749; --peach: #FFEBE8; }
        body { font-family: 'Poppins', sans-serif; background: #fdf8f7; padding: 30px; margin: 0; }
        
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid var(--red); padding-bottom: 15px; }
        .add-btn { background: var(--red); color: white; border: none; padding: 12px 25px; border-radius: 50px; cursor: pointer; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .s-card { background: white; border-radius: 15px; padding: 20px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .s-card h3 { color: var(--plum); margin: 0 0 10px; font-size: 1.1rem; }
        .action-icons { position: absolute; top: 15px; right: 15px; display: flex; gap: 10px; }
        .action-icons i { cursor: pointer; font-size: 1rem; }
        .edit-i { color: #2ecc71; }
        .del-i { color: var(--red); }

        /* Modal Styles */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(92, 55, 73, 0.9); backdrop-filter: blur(5px); display: none; justify-content: center; align-items: center; z-index: 2000; padding: 20px; }
        .modal-card { background: white; width: 100%; max-width: 600px; max-height: 90vh; border-radius: 20px; padding: 40px; position: relative; overflow-y: auto; }
        
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; font-size: 0.8rem; color: #666; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; }
        .submit-btn { background: var(--red); color: white; width: 100%; padding: 15px; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; text-transform: uppercase; margin-top: 10px; }

        /* Image Preview Gallery */
        .preview-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; margin-bottom: 15px; }
        .preview-box { position: relative; width: 80px; height: 80px; border-radius: 8px; overflow: hidden; border: 1px solid #eee; }
        .preview-box img { width: 100%; height: 100%; object-fit: cover; }
        .remove-img-btn { position: absolute; top: 2px; right: 2px; background: rgba(227, 38, 25, 0.8); color: white; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>

<div class="header-flex">
    <h2 style="color:var(--plum)">Salon Services</h2>
    <button class="add-btn" onclick="openAddModal()"><i class="fas fa-plus"></i> Add Service</button>
</div>

<div class="grid">
    <?php while($row = $services->fetch_assoc()): 
        $imgs = json_decode($row['images'], true); ?>
        <div class="s-card">
            <div class="action-icons">
                <i class="fas fa-edit edit-i" onclick='openEditModal(<?= json_encode($row) ?>)'></i>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete service?')"><i class="fas fa-trash del-i"></i></a>
            </div>
            <?php if(!empty($imgs)): ?>
                <img src="../uploads/services/<?= $imgs[0] ?>" style="width:60px; height:60px; border-radius:10px; object-fit:cover; margin-bottom:10px;">
            <?php endif; ?>
            <h3><?= htmlspecialchars($row['service_name']) ?></h3>
            <p style="font-size:0.8rem; color:#777;"><?= htmlspecialchars($row['short_details']) ?></p>
        </div>
    <?php endwhile; ?>
</div>

<div class="modal-overlay" id="serviceModal">
    <div class="modal-card">
        <span onclick="closeModal()" style="position:absolute; top:20px; right:20px; cursor:pointer; font-size:1.5rem;">&times;</span>
        <h2 id="modalTitle" style="color:var(--plum); margin-bottom:20px;"><i class="fas fa-magic"></i> New Service</h2>
        
        <form id="serviceForm" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="service_id" id="service_id">
            <input type="hidden" name="kept_images" id="kept_images_input">
            
            <div class="form-group">
                <label>Service Name</label>
                <input type="text" name="service_name" id="service_name" required>
            </div>
            
            <div id="existingImagesSection" style="display:none;">
                <label style="font-size: 0.8rem; color: #666;">Current Images (Click × to remove)</label>
                <div class="preview-container" id="imagePreviewArea"></div>
            </div>

            <div class="form-group">
                <label id="imgLabel">Upload New Images</label>
                <input type="file" name="images[]" id="images" multiple>
            </div>
            
            <div class="form-group">
                <label>Specialities (Comma Separated)</label>
                <input type="text" name="speciality" id="speciality" placeholder="Hair Cut, Styling, Wash">
            </div>
            
            <div class="form-group">
                <label>Price</label>
                <input type="text" name="price" id="price" placeholder="e.g. ₹499">
            </div>
            
            <div class="form-group">
                <label>Short Details</label>
                <textarea name="short_details" id="short_details" rows="2"></textarea>
            </div>
            
            <div class="form-group">
                <label>Long Description</label>
                <textarea name="long_description" id="long_description" rows="4"></textarea>
            </div>
            
            <button type="submit" name="add_service" id="submitBtn" class="submit-btn">Save Service</button>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('serviceModal');
    const form = document.getElementById('serviceForm');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');
    const previewArea = document.getElementById('imagePreviewArea');
    const keptImagesInput = document.getElementById('kept_images_input');
    
    let currentImageList = [];

    function openAddModal() {
        form.reset();
        document.getElementById('service_id').value = "";
        modalTitle.innerHTML = '<i class="fas fa-magic"></i> New Service';
        submitBtn.name = "add_service";
        submitBtn.innerText = "Save Service";
        document.getElementById('existingImagesSection').style.display = 'none';
        document.getElementById('images').required = true;
        modal.style.display = 'flex';
    }

    function openEditModal(data) {
        form.reset();
        modalTitle.innerHTML = '<i class="fas fa-pen"></i> Edit Service';
        submitBtn.name = "update_service";
        submitBtn.innerText = "Update Service";
        
        document.getElementById('service_id').value = data.id;
        document.getElementById('service_name').value = data.service_name;
        document.getElementById('speciality').value = data.speciality;
        document.getElementById('price').value = data.price;
        document.getElementById('short_details').value = data.short_details;
        document.getElementById('long_description').value = data.long_description;
        document.getElementById('images').required = false;

        // Image Handling
        currentImageList = JSON.parse(data.images || "[]");
        renderImagePreviews();
        document.getElementById('existingImagesSection').style.display = 'block';
        
        modal.style.display = 'flex';
    }

    function renderImagePreviews() {
        previewArea.innerHTML = "";
        currentImageList.forEach((imgName, index) => {
            const box = document.createElement('div');
            box.className = "preview-box";
            box.innerHTML = `
                <img src="../uploads/services/${imgName}">
                <button type="button" class="remove-img-btn" onclick="removeImage(${index})">&times;</button>
            `;
            previewArea.appendChild(box);
        });
        keptImagesInput.value = JSON.stringify(currentImageList);
    }

    function removeImage(index) {
        currentImageList.splice(index, 1);
        renderImagePreviews();
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target == modal) closeModal();
    }
</script>
</body>
</html>