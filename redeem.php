<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Metode tidak diizinkan.");
}

$userId = trim($_POST["user_id"] ?? "");
$code = strtoupper(trim($_POST["code"] ?? ""));

if ($userId === "" || $code === "") {
    exit("User ID dan redeem code wajib diisi.");
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id FROM redeem_codes
         WHERE code = ? AND is_active = 1
         AND (expires_at IS NULL OR expires_at > NOW())
         FOR UPDATE"
    );
    $stmt->execute([$code]);
    $redeem = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$redeem) {
        $pdo->rollBack();
        exit("Kode tidak valid atau sudah kedaluwarsa.");
    }

    $stmt = $pdo->prepare(
        "SELECT id FROM claims WHERE code_id = ?"
    );
    $stmt->execute([$redeem["id"]]);

    if ($stmt->fetch()) {
        $pdo->rollBack();
        exit("Kode ini sudah pernah diklaim.");
    }

    $stmt = $pdo->prepare(
        "INSERT INTO claims (code_id, user_id)
         VALUES (?, ?)"
    );
    $stmt->execute([$redeem["id"], $userId]);

    $pdo->commit();

    echo "Klaim berhasil! Terima kasih telah menggunakan KILAT404.";

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo "Terjadi kesalahan. Silakan coba lagi.";
}
