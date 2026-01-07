<?php
// 1. Cek apakah request method adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Tangkap data dan Sanitasi
    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    // 3. Validasi panjang string
    $error = "";

    if (strlen($name) < 3) {
        $error .= "• Nama minimal harus 3 karakter.<br>";
    }

    if (strlen($message) < 10) {
        $error .= "• Pesan minimal harus 10 karakter.<br>";
    }

    // Gaya Font Dasar
    $font_family = "font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;";

    // 4. Cek hasil validasi
    if (!empty($error)) {
        // TEMA ERROR: Kuning Soft (Mengingatkan pada peringatan/warning)
        echo "<div style='$font_family padding: 2rem; color: #856404; background-color: #fff9c4; border: 1px solid #fff176; border-radius: 20px; margin: 2rem auto; max-width: 600px; box-shadow: 0 8px 20px rgba(0,0,0,0.05);'>";
        echo "<h3 style='margin-top: 0; color: #f48fb1;'>⚠️ Ups! Ada Kesalahan</h3>";
        echo "<p style='line-height: 1.6;'>$error</p>";
        echo "<a href='index.php' style='display: inline-block; margin-top: 1rem; color: #f06292; text-decoration: none; font-weight: 600;'>← Kembali dan Perbaiki</a>";
        echo "</div>";
    } else {
        // TEMA SUKSES: Pink Soft (Memberikan kesan hangat dan berhasil)
        echo "<div style='$font_family padding: 2rem; color: #4a4a4a; background-color: #fce4ec; border: 1px solid #f8bbd0; border-radius: 20px; margin: 2rem auto; max-width: 600px; box-shadow: 0 8px 20px rgba(244, 167, 185, 0.2);'>";
        echo "<h3 style='margin-top: 0; color: #ec407a;'>💖 Berhasil Terkirim!</h3>";
        echo "<p style='line-height: 1.6;'>Terima kasih <strong style='color: #d81b60;'>$name</strong>, pesan Anda telah kami terima:</p>";
        echo "<div style='background: rgba(255, 255, 255, 0.6); padding: 1.2rem; border-radius: 15px; border: 1px solid #f48fb1; margin-bottom: 1.5rem; color: #5d4037;'><em>\"$message\"</em></div>";
        echo "<p style='font-size: 0.9rem; opacity: 0.8;'>Kami akan segera membaca pesan cantikmu!</p>";
        echo "<a href='index.php' style='display: inline-block; margin-top: 1rem; color: #ad1457; text-decoration: none; font-weight: 600;'>← Kembali ke Beranda</a>";
        echo "</div>";
    }
} else {
    // Jika diakses langsung tanpa POST, arahkan kembali ke index.php
    header("Location: index.php");
    exit();
}
?>