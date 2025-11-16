<?php
include 'Booking.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: bookings_index.php');
    exit;
}

$bookingObj = new Booking();
$data = $bookingObj->find($id);
if (!$data) {
    die("Booking not found.");
}

$pageTitle = "View Booking";
include 'admin_header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h4 mb-3">Booking Details</h2>

        <p><strong>ID:</strong> <?= $data['id'] ?></p>
        <p><strong>Room:</strong> <?= htmlspecialchars($data['room_name']) ?></p>
        <p><strong>Guest Name:</strong> <?= htmlspecialchars($data['guest_name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($data['guest_email']) ?></p>
        <p><strong>Guests:</strong> <?= $data['guests'] ?></p>
        <p><strong>Check-in:</strong> <?= $data['check_in'] ?></p>
        <p><strong>Check-out:</strong> <?= $data['check_out'] ?></p>
        <p><strong>Total Price:</strong> $<?= number_format($data['total_price'], 2) ?></p>
        <p><strong>Created:</strong> <?= $data['created_at'] ?></p>

        <a href="bookings_index.php" class="btn btn-secondary mt-3">← Back to Bookings</a>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
