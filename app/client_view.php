<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$userType = $_SESSION['userType'];
$count = 1; // Initialize count

// Prepare and execute SQL query to fetch client details
$sql = "SELECT client.id, client.name, client.phone, client.email, client.GST_number, client.state, client.city, client.vendor_code
        FROM client
        WHERE client.is_deleted = 'N'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        ?>
        <tr>
            <td><?= $count++; ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['phone']); ?></td>
            <td><?= htmlspecialchars($row['GST_number']); ?></td>
            <td><?= htmlspecialchars($row['state']); ?></td>
            <td><?= htmlspecialchars($row['city']); ?></td>
            <td><?= htmlspecialchars($row['vendor_code']); ?></td>
            <td>
                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-update"
                        data-id="<?= $id; ?>"
                        data-name="<?= htmlspecialchars($row['name']); ?>"
                        data-email="<?= htmlspecialchars($row['email']); ?>"
                        data-phone="<?= htmlspecialchars($row['phone']); ?>"
                        data-gst="<?= htmlspecialchars($row['GST_number']); ?>"
                        data-state="<?= htmlspecialchars($row['state']); ?>"
                        data-city="<?= htmlspecialchars($row['city']); ?>"
                        data-vendor_code="<?= htmlspecialchars($row['vendor_code']); ?>">
                    Edit
                </button>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" id="delete_client" data-id="<?= $row['id']; ?>">Delete</button>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr>
            <td colspan='10'>No results found!</td>
          </tr>";
}

$conn->close();
?>
