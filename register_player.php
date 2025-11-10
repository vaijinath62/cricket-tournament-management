<?php
// Database connection details
// $host = "localhost";
include('db_config.php');

// Create connection
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


/// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the player ID (for update)
    $player_id = isset($_POST['player_id']) ? $_POST['player_id'] : null;

    // Get form data and sanitize it
    $aadhar_no = $_POST['aadharNo'];
    $full_name = $_POST['fullName'];
    $jersey_no = $_POST['jersey_no'];
    $base_price = $_POST['base_price'];
    $mobile = $_POST['mobile'];
    $village = $_POST['village'];
    $taluka = $_POST['taluka'];
    $district = $_POST['district'];
    $role = $_POST['role'];
    $sub_role = $_POST['sub_role'];
    $birth_date = $_POST['birthDate'];

    // Sanitize the full name for use in file names
    $sanitized_name = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($full_name));

    // Handle file uploads (if files are uploaded)
    $photo = $_FILES['photo']['name'];
    $aadhar_copy = $_FILES['aadharCopy']['name'];

    $photo_tmp = $_FILES['photo']['tmp_name'];
    $aadhar_copy_tmp = $_FILES['aadharCopy']['tmp_name'];

    // Define upload directories
    $photo_dir = "uploads/photos/";
    $aadhar_dir = "uploads/aadhar/";

    // Create directories if they don't exist
    if (!is_dir($photo_dir)) {
        mkdir($photo_dir, 0755, true);
    }

    if (!is_dir($aadhar_dir)) {
        mkdir($aadhar_dir, 0755, true);
    }

    // Set default values for photo and aadhar copy if no files are uploaded
    if (empty($photo)) {
        $photo_new_name = null;  // No new photo, use existing or set as NULL
    } else {
        // Generate unique file name and resize photo
        $photo_ext = pathinfo($photo, PATHINFO_EXTENSION);
        $photo_new_name = $sanitized_name . "-photo-" . $aadhar_no . "." . $photo_ext;
        resizeAndSaveImage($photo_tmp, $photo_dir . $photo_new_name);
    }

    if (empty($aadhar_copy)) {
        $aadhar_copy_new_name = null;  // No new Aadhar copy, use existing or set as NULL
    } else {
        // Generate unique file name and resize Aadhar copy
        $aadhar_ext = pathinfo($aadhar_copy, PATHINFO_EXTENSION);
        $aadhar_copy_new_name = $sanitized_name . "-aadharcopy-" . $aadhar_no . "." . $aadhar_ext;
        resizeAndSaveImage($aadhar_copy_tmp, $aadhar_dir . $aadhar_copy_new_name);
    }

    // Check if we are updating or inserting a new player
    if ($player_id) {
        // Update query (with or without photo and aadhar copy)
        $query = "UPDATE players SET 
                    aadhar_no = '$aadhar_no',
                    full_name = '$full_name',
                    jersey_no = '$jersey_no',
                    base_price = '$base_price',
                    mobile = '$mobile',
                    village = '$village',
                    taluka = '$taluka',
                    district = '$district',
                    role = '$role',
                    sub_role = '$sub_role',
                    birth_date = '$birth_date',
                    photo = " . ($photo_new_name ? "'$photo_new_name'" : "photo") . ",  -- Keep existing if no new photo
                    aadhar_copy = " . ($aadhar_copy_new_name ? "'$aadhar_copy_new_name'" : "aadhar_copy") . "  -- Keep existing if no new aadhar copy
                  WHERE id = '$player_id'";
    } else {
        // Insert query
        $query = "INSERT INTO players (aadhar_no, full_name, jersey_no, base_price, mobile, village, taluka, district, role, sub_role, birth_date, photo, aadhar_copy) 
                  VALUES ('$aadhar_no', '$full_name', '$jersey_no', '$base_price', '$mobile', '$village', '$taluka', '$district', '$role', '$sub_role', '$birth_date', 
                          " . ($photo_new_name ? "'$photo_new_name'" : "NULL") . ", 
                          " . ($aadhar_copy_new_name ? "'$aadhar_copy_new_name'" : "NULL") . ")";
    }

    // Execute query
    if (mysqli_query($conn, $query)) {
        // Redirect after successful registration
        header("Location: update_player.php");
        exit;
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }

    // Close the connection
    mysqli_close($conn);
} else {
    // Redirect to home page if accessed directly
    header("Location: index.php");
    exit;
}

function resizeAndSaveImage($image_tmp, $destination) {
    // Resize logic for image files
    $max_width = 800;
    $max_height = 600;

    list($orig_width, $orig_height, $image_type) = getimagesize($image_tmp);
    $aspect_ratio = $orig_width / $orig_height;

    if ($orig_width > $orig_height) {
        $new_width = $max_width;
        $new_height = $max_width / $aspect_ratio;
    } else {
        $new_height = $max_height;
        $new_width = $max_height * $aspect_ratio;
    }

    $src_image = createImageFromFile($image_tmp, $image_type);
    $dst_image = imagecreatetruecolor($new_width, $new_height);
    if ($image_type == IMAGETYPE_PNG) {
        imagealphablending($dst_image, false);
        imagesavealpha($dst_image, true);
    }
    imagecopyresampled($dst_image, $src_image, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);
    saveImageToFile($dst_image, $destination, $image_type);
    imagedestroy($src_image);
    imagedestroy($dst_image);
}

function createImageFromFile($file, $image_type) {
    switch ($image_type) {
        case IMAGETYPE_JPEG:
            return imagecreatefromjpeg($file);
        case IMAGETYPE_PNG:
            return imagecreatefrompng($file);
        case IMAGETYPE_GIF:
            return imagecreatefromgif($file);
        default:
            die("Unsupported image type");
    }
}

function saveImageToFile($image, $file_path, $image_type) {
    switch ($image_type) {
        case IMAGETYPE_JPEG:
            imagejpeg($image, $file_path, 90); // Save as JPEG with 90% quality
            break;
        case IMAGETYPE_PNG:
            imagepng($image, $file_path);
            break;
        case IMAGETYPE_GIF:
            imagegif($image, $file_path);
            break;
    }
}
?>

?>
