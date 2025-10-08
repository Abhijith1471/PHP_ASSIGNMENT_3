<?php
include 'Profile.php';
include 'header.php';

$profile = new Profile();
$users = $profile->getProfiles();
?>

<h3 class="mb-4">All User Profiles</h3>
<div class="row">
<?php if (!empty($users)): ?>
    <?php foreach ($users as $row): ?>
        <div class="col-md-3 mb-4">
            <div class="card">
                <img src="<?= htmlspecialchars($row['image'] ?: 'https://via.placeholder.com/150') ?>" class="card-img-top" alt="Profile Picture">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars(substr($row['bio'], 0, 60)) ?>...</p>
                    <a href="profile.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-dark">View Profile</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No users found.</p>
<?php endif; ?>
</div>

<?php include 'footer.php'; ?>
