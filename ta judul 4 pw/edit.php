<?php
session_start();

// Cek login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$contacts = &$_SESSION['contacts'];
$errors = [];
$contact_id = $_GET['id'] ?? null;

// Pastikan ID kontak ada
if (!$contact_id || !isset($contacts[$contact_id])) {
    die("Kontak tidak ditemukan!");
}

$contact_to_edit = $contacts[$contact_id];

// FUNGSI VALIDASI & SANITASI
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// LOGIKA UPDATE KONTAK (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_contact'])) {
    $new_data['nama'] = validate_input($_POST['nama']);
    $new_data['telepon'] = validate_input($_POST['telepon']);
    $new_data['email'] = validate_input($_POST['email']);

    if (empty($new_data['nama'])) {
        $errors[] = "Nama harus diisi.";
    }

    if (empty($new_data['telepon']) || !preg_match("/^[0-9\s\+\-]+$/", $new_data['telepon'])) {
        $errors[] = "Nomor Telepon harus diisi dan hanya mengandung angka, spasi, + atau -.";
    }

    if (!empty($new_data['email']) && !filter_var($new_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format Email tidak valid.";
    }

    if (empty($errors)) {
        $contacts[$contact_id]['nama'] = $new_data['nama'];
        $contacts[$contact_id]['telepon'] = $new_data['telepon'];
        $contacts[$contact_id]['email'] = $new_data['email'];

        header('Location: index.php?status=updated');
        exit();
    } else {
        $contact_to_edit = $new_data; 
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kontak</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .error-list { color: red; list-style-type: none; padding: 10px; border: 1px solid red; background: #ffe6e6; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit Kontak</h2>

        <?php if (!empty($errors)): ?>
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?php echo htmlspecialchars($contact_id); ?>">
            <div style="margin-bottom: 10px;">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($contact_to_edit['nama']); ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 10px;">
                <label for="telepon">Telepon:</label>
                <input type="text" id="telepon" name="telepon" value="<?php echo htmlspecialchars($contact_to_edit['telepon']); ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="email">Email (Opsional):</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($contact_to_edit['email']); ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>
            
            <button type="submit" name="update_contact" style="padding: 10px 15px; background-color: #ffc107; color: black; border: none; border-radius: 4px; cursor: pointer;">Perbarui Kontak</button>
            <a href="index.php" style="margin-left: 10px; padding: 10px 15px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none;">Batal</a>
        </form>

    </div>
</body>
</html>