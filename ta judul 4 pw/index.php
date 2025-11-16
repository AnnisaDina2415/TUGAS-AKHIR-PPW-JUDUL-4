<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

$contacts = &$_SESSION['contacts'];
$errors = [];
$form_data = ['nama' => '', 'telepon' => '', 'email' => ''];

// FUNGSI VALIDASI & SANITASI 
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// LOGIKA TAMBAH KONTAK 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_contact'])) {
    $form_data['nama'] = validate_input($_POST['nama']);
    $form_data['telepon'] = validate_input($_POST['telepon']);
    $form_data['email'] = validate_input($_POST['email']);

    
    if (empty($form_data['nama'])) {
        $errors[] = "Nama harus diisi.";
    }

    
    if (empty($form_data['telepon']) || !preg_match("/^[0-9\s\+\-]+$/", $form_data['telepon'])) {
        $errors[] = "Nomor Telepon harus diisi dan hanya mengandung angka, spasi, + atau -.";
    }

    
    if (!empty($form_data['email']) && !filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format Email tidak valid.";
    }

    if (empty($errors)) {
        $new_id = time() . uniqid(); 
        
        $contacts[$new_id] = [
            'id' => $new_id,
            'nama' => $form_data['nama'],
            'telepon' => $form_data['telepon'],
            'email' => $form_data['email']
        ];
        
        $form_data = ['nama' => '', 'telepon' => '', 'email' => ''];
        $success_message = "Kontak berhasil ditambahkan!";
    }
}

// LOGIKA HAPUS KONTAK 
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $contact_id = validate_input($_GET['id']);
    if (isset($contacts[$contact_id])) {
        unset($contacts[$contact_id]);
        header('Location: index.php?status=deleted');
        exit();
    }
}

$status_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'deleted') {
        $status_message = "<div style='color: green;'>Kontak berhasil dihapus.</div>";
    } elseif ($_GET['status'] == 'updated') {
        $status_message = "<div style='color: green;'>Kontak berhasil diperbarui.</div>";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kontak Sederhana</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .error-list { color: red; list-style-type: none; padding: 10px; border: 1px solid red; background: #ffe6e6; border-radius: 4px; }
        .success { color: green; padding: 10px; border: 1px solid green; background: #e6ffe6; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manajemen Kontak</h2>
        <p>Anda login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a href="login.php?logout=true">Logout</a></p>
        
        <hr>

        <h3>➕ Tambah Kontak Baru</h3>
        <?php if (!empty($errors)): ?>
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php elseif (isset($success_message)): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div style="margin-bottom: 10px;">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($form_data['nama']); ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 10px;">
                <label for="telepon">Telepon:</label>
                <input type="text" id="telepon" name="telepon" value="<?php echo htmlspecialchars($form_data['telepon']); ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="email">Email (Opsional):</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_data['email']); ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>
            <button type="submit" name="add_contact" style="padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Simpan Kontak</button>
        </form>

        <hr>

        <h3>📚 Daftar Kontak</h3>
        <?php echo $status_message; ?>

        <?php if (empty($contacts)): ?>
            <p>Belum ada kontak yang tersimpan.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($contact['nama']); ?></td>
                            <td><?php echo htmlspecialchars($contact['telepon']); ?></td>
                            <td><?php echo htmlspecialchars($contact['email']); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $contact['id']; ?>">Edit</a> | 
                                <a href="index.php?action=delete&id=<?php echo $contact['id']; ?>" onclick="return confirm('Yakin ingin menghapus kontak ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>
</body>
</html>