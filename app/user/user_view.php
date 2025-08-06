<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$userType = $_SESSION['userType'];
$count = 1; // Initialize count

// Prepare and execute SQL query to fetch user details
$sql = "SELECT user.id, user.user_name, user.phone, user.email, user.role
        FROM user
        WHERE user.is_deleted = 'N'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $roleId = $row['role'];
        $roleName = "Unknown"; // Default role name

        // Fetch role name if roleId is present
        if ($roleId) {
            $roleSql = "SELECT rolename FROM role_master WHERE id=? AND is_deleted='N'";
            $stmt = $conn->prepare($roleSql);
            $stmt->bind_param("i", $roleId);
            $stmt->execute();
            $roleResult = $stmt->get_result();

            if ($roleResult->num_rows > 0) {
                $roleRow = $roleResult->fetch_assoc();
                $roleName = htmlspecialchars($roleRow['rolename']);
            }
            $stmt->close();
        } else {
            $roleName = 'Super Admin';
        }
        ?>
        <tr>
            <td><?= $count++; ?></td>
            <td><?= htmlspecialchars($row['user_name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['phone']); ?></td>
            <td><?= htmlspecialchars($roleName); ?></td>
            <td>
                <button type="button" class="btn btn-info btn-sm" id="reset_password" data-id="<?= $id; ?>">
                    Reset Password
                </button>
            </td>
            <td>
                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-update"
                        data-id="<?= $id; ?>"
                        data-name="<?= htmlspecialchars($row['user_name']); ?>"
                        data-email="<?= htmlspecialchars($row['email']); ?>"
                        data-phone="<?= htmlspecialchars($row['phone']); ?>"
                        data-role="<?= htmlspecialchars($row['role']); ?>">
                    Edit
                </button>
            </td>
            <td>
			<button type="button" class="btn btn-danger btn-sm" id="delete" data-id="<?= $row['id']; ?>">Delete</button>

            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr>
            <td colspan='8'>No results found!</td>
          </tr>";
}

$conn->close();
?>
