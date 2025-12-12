<?php
session_start();
require('../config.php');

// Kiểm tra quyền Admin có thể được thêm vào đây
// if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) { header('Location: ../login.php'); exit; }

// Kết nối cơ sở dữ liệu
$conn = connectDatabase();

// ===========================================
// Hàm kiểm tra trùng tên người dùng (Không thay đổi, logic ổn)
// ===========================================
function isDuplicateUsername($conn, $username, $user_id = null)
{
    $sql = "SELECT COUNT(*) FROM users WHERE username = :username";
    if ($user_id !== null) {
        $sql .= " AND id != :user_id";
    }
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $username);
    if ($user_id !== null) {
        $stmt->bindParam(':user_id', $user_id);
    }
    $stmt->execute();
    return $stmt->fetchColumn() > 0;
}

// ===========================================
// Xử lý XÓA người dùng (Tối ưu hóa kiểm tra đầu vào)
// ===========================================
if (isset($_GET['delete'])) {
    // Đảm bảo user_id là số nguyên dương
    $user_id = filter_var($_GET['delete'], FILTER_VALIDATE_INT);

    if ($user_id === false || $user_id <= 0) {
        $_SESSION['message'] = 'ID người dùng không hợp lệ!';
    } else {
        // Kiểm tra nếu người dùng có tồn tại
        $checkUserSql = "SELECT COUNT(*) FROM users WHERE id = :id";
        $checkStmt = $conn->prepare($checkUserSql);
        $checkStmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        $checkStmt->execute();

        if ($checkStmt->fetchColumn() == 0) {
            $_SESSION['message'] = 'Người dùng không tồn tại!';
        } else {
            // Câu lệnh xóa người dùng
            $sql = "DELETE FROM users WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                $_SESSION['message'] = 'Đã xóa người dùng thành công!';
            } else {
                $_SESSION['message'] = 'Lỗi: Không thể xóa người dùng.';
            }
        }
    }
    header("Location: user.php");
    exit();
}

// ===========================================
// Phân trang & Lấy dữ liệu
// ===========================================
$users_per_page = 7;
// Lọc input để đảm bảo an toàn và là số nguyên
$current_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?? 1;
if ($current_page < 1) $current_page = 1;

$offset = ($current_page - 1) * $users_per_page;

// Chỉ lấy role = 1 (Người dùng thường), không lấy Admin (thường là role = 0 hoặc 2)
$sql = "SELECT * FROM users WHERE role = 1 LIMIT :limit OFFSET :offset";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':limit', $users_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$total_users_sql = "SELECT COUNT(*) FROM users WHERE role = 1";
$total_users = $conn->query($total_users_sql)->fetchColumn();
$total_pages = ceil($total_users / $users_per_page);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Người Dùng</title>
    <link rel="stylesheet" href="./admin.css">
    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #3c763d;
            background-color: #dff0d8;
            border: 1px solid #d6e9c6;
        }

        .btn-delete {
            display: inline-block;
            padding: 5px 10px;
            background-color: #ff5555;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-delete:hover {
            background-color: #cc0000;
        }

        .pagination a {
            padding: 8px 15px;
            margin: 0 4px;
            border: 1px solid #ccc;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
        }

        .pagination a.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="./admin.php">Nhạc cụ</a></li>
                    <li><a href="./cata.php">Danh mục</a></li>
                    <li><a href="./user.php">Người dùng</a></li>
                </ul>
            </nav>
        </aside>
        <main class="main-content">
            <section id="users">
                <h1>Quản Lý Người Dùng</h1>

                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert">
                        <?= $_SESSION['message'] ?>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>

                <table border="1" width="100%" cellspacing="0" cellpadding="10">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên tài khoản</th>
                            <th>Email</th>
                            <th>Điện thoại</th>
                            <th>Địa chỉ</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['username'] ?? '') ?></td>
                                <td><?= htmlspecialchars($user['email'] ?? '') ?></td>

                                <td><?= htmlspecialchars($user['phone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($user['address'] ?? '') ?></td>

                                <td>
                                    <a href="user.php?delete=<?= $user['id'] ?>" class="btn-delete"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng ID <?= $user['id'] ?>?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                        <?php if ($stmt->rowCount() == 0): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Không tìm thấy người dùng nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <nav class="pagination" style="text-align: center; margin-top: 20px;">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>" class="btn <?= $i == $current_page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            </section>
        </main>
    </div>
</body>

</html>