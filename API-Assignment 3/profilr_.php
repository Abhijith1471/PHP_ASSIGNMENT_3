<?php
include 'Profile.php';
include 'header.php';

$user = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $profile = new Profile();
    $id = (int)$_GET['id'];
    $user = $profile->getProfileById($id);
}
?>

<div class="text-center">
<?php if ($user): ?>
    <img src="<?= htmlspecialchars($user['image'] ?: 'https://via.placeholder.com/200') ?>" class="rounded-circle mb-3" width="200" alt="Profile Picture">
    <h3><?= htmlspecialchars($user['name']) ?></h3>
    <p><?= htmlspecialchars($user['email']) ?></p>
    <p><?= htmlspecialchars($user['bio']) ?></p>
<?php else: ?>
    <p>User not found.</p>
<?php endif; ?>
</div>

<?php include 'footer.php'; ?>
