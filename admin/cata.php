<?php
session_start();
require('../config.php');

// Kết nối cơ sở dữ liệu
$conn = connectDatabase();

// Hàm kiểm tra trùng tên loại bánh -> Tên Danh mục
function isDuplicateCategoryName($conn, $category_name, $category_id = null)
{
    // SỬA TÊN BẢNG: categories -> instrument_categories
    $sql = "SELECT COUNT(*) FROM instrument_categories WHERE name = :category_name";
    if ($category_id !== null) {
        $sql .= " AND id != :category_id";
    }
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':category_name', $category_name);
    if ($category_id !== null) {
        $stmt->bindParam(':category_id', $category_id);
    }
    $stmt->execute();
    return $stmt->fetchColumn() > 0;
}

// Xử lý thêm loại bánh -> Thêm Danh mục
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);

    if (isDuplicateCategoryName($conn, $category_name)) {
        echo '<script>alert("Danh mục đã tồn tại");</script>';
    } else {
        try {
            // SỬA TÊN BẢNG: categories -> instrument_categories
            $sql = "INSERT INTO instrument_categories (name) VALUES (:category_name)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':category_name', $category_name);
            $stmt->execute();

            header("Location: cata.php");
            exit();
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}

// Xử lý xóa loại bánh -> Xóa Danh mục
if (isset($_GET['delete'])) {
    $category_id = $_GET['delete'];

    try {
        // SỬA TÊN BẢNG: categories -> instrument_categories
        $sql = "DELETE FROM instrument_categories WHERE id = :category_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: cata.php");
        exit();
    } catch (PDOException $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}

// Xử lý chỉnh sửa loại bánh -> Chỉnh sửa Danh mục
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_category'])) {
    $category_id = $_POST['category_id'];
    $category_name = trim($_POST['category_name']);

    if (isDuplicateCategoryName($conn, $category_name, $category_id)) {
        echo '<script>alert("Danh mục đã tồn tại");</script>';
    } else {
        try {
            // SỬA TÊN BẢNG: categories -> instrument_categories
            $sql = "UPDATE instrument_categories SET name = :category_name WHERE id = :category_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':category_name', $category_name);
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->execute();

            header("Location: cata.php");
            exit();
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}

// Lấy danh sách loại bánh -> Lấy danh sách Danh mục
try {
    // SỬA TÊN BẢNG: categories -> instrument_categories
    $sql = "SELECT * FROM instrument_categories";
    $stmt = $conn->query($sql);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf8mb4">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Danh mục Nhạc cụ</title>
    <script src="./admin.js"></script>
    <link rel="stylesheet" href="./admin.css">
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
            <section id="categories">
                <h1>Quản Lý Danh mục Nhạc cụ</h1> <?php if (!empty($error_message)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <form action="cata.php" method="POST">
                    <label for="category_name">Tên Danh mục:</label> <input type="text" id="category_name" name="category_name" required>
                    <button type="submit" name="add_category" class="btn">Thêm Danh mục</button>
                </form>

                <div id="edit-form" style="display:none;">
                    <h3>Chỉnh Sửa Danh mục</h3>
                    <form action="cata.php" method="POST">
                        <input type="hidden" id="category_id" name="category_id">
                        <label for="edit_category_name">Tên Danh mục:</label> <input type="text" id="edit_category_name" name="category_name" required>
                        <button type="submit" name="edit_category" class="btn">Cập Nhật Danh mục</button>
                    </form>
                </div>

                <h2>Danh Sách Các Danh mục</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên Danh mục</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($categories)) {
                            foreach ($categories as $row) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . "</td>
                                        <td>" . htmlspecialchars($row["name"], ENT_QUOTES, 'UTF-8') . "</td>
                                        <td>
                                            <button class='btn' onclick='editCategory(" . $row["id"] . ", \"" . addslashes($row["name"]) . "\")'>Sửa</button>
                                            <a href='cata.php?delete=" . $row["id"] . "' class='btn' onclick='return confirm(\"Bạn có chắc chắn muốn xóa danh mục này?\")'>Xóa</a>
                                        </td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>Không có danh mục nào</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>

</html>