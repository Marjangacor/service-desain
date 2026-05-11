<?php
/**
 * Reset Admin Password Script
 * Password: admin123
 * Email: admin@sdnusantara.sch.id
 */

require_once __DIR__ . '/config/database.php';

$password = 'admin123';
$email = 'admin@sdnusantara.sch.id';
$hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

echo "🔧 Reset Admin Password\n";
echo "━━━━━━━━━━━━━━━━━━━━━\n\n";

try {
    $db = getDB();
    
    // Update admin password
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->execute([$hashedPassword, $email]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Password admin berhasil direset!\n\n";
        echo "📧 Email: $email\n";
        echo "🔐 Password: $password\n";
        echo "\n✓ Silakan login dengan kredensial di atas.\n";
    } else {
        echo "⚠️  User tidak ditemukan!\n";
        echo "Pastikan sudah jalankan setup.php terlebih dahulu.\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
