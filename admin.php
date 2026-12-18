<?php
session_start();
require_once "config.php";

$adminPassword = getenv("KILAT404_ADMIN_PASSWORD");

if (!$adminPassword) {
    http_response_code(503);
    exit("Admin belum dikonfigurasi.");
}

if (isset($_POST["password"])) {
    if (hash_equals($adminPassword, $_POST["password"])) {
        session_regenerate_id(true);
        $_SESSION["kilat_admin"] = true;
    }
}

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (empty($_SESSION["kilat_admin"])) {
?>
<form method="POST">
  <h2>KILAT404 ADMIN</h2>
  <input type="password" name="password"
    placeholder="Password admin" required>
  <button type="submit">LOGIN</button>
</form>
<?php
exit;
}

$claims = $pdo->query(
    "SELECT claims.user_id, redeem_codes.code,
     claims.claimed_at
     FROM claims
     JOIN redeem_codes
     ON claims.code_id = redeem_codes.id
     ORDER BY claims.id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>KILAT404 ADMIN DASHBOARD</h1>
<a href="?logout=1">Logout</a>

<h2>Riwayat Klaim</h2>
<table border="1" cellpadding="10">
<tr>
  <th>User ID</th>
  <th>Redeem Code</th>
  <th>Tanggal</th>
</tr>
<?php foreach ($claims as $claim): ?>
<tr>
  <td><?= htmlspecialchars($claim["user_id"]) ?></td>
  <td><?= htmlspecialchars($claim["code"]) ?></td>
  <td><?= htmlspecialchars($claim["claimed_at"]) ?></td>
</tr>
<?php endforeach; ?>
</table>
