<?php
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // ပထမဦးဆုံး ကျောင်းသားရဲ့ ပုံအမည်ကို ယူမယ် (Storage ထဲက ပုံပါဖျက်ဖို့)
        $stmt = $conn->prepare("SELECT photo FROM Users WHERE user_id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if ($user && $user['photo'] != 'default_user.png') {
            unlink("uploads/users/" . $user['photo']); // ပုံကိုပါ ဖျက်လိုက်ခြင်း
        }

        // Database ထဲက Record ကို ဖျက်ခြင်း
        $del = $conn->prepare("DELETE FROM Users WHERE user_id = ?");
        $del->execute([$id]);

        header("Location: view_users.php?msg=deleted");
        exit();
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>