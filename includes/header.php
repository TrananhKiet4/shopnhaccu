<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$categories = [];
try {
    // Kết nối CSDL. Giả định hàm connectDatabase() đã được định nghĩa.
    if (function_exists('connectDatabase')) {
        $conn = connectDatabase();

        // Truy vấn CSDL để lấy danh sách các danh mục
        $sql = "SELECT id, name FROM instrument_categories";
        $stmt = $conn->query($sql);

        if ($stmt && $stmt->rowCount() > 0) {
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (PDOException $e) {
    // Bỏ qua hoặc ghi log lỗi CSDL để không làm sập giao diện
    error_log("Database error in header.php: " . $e->getMessage());
    $categories = [];
}
?>

<header class="header">
    <div class="main_header">
        <div class="header_logo">
            <img src="images/logo.png?v=1" alt="Logo">
        </div>
        <div class="header_menu">
            <div class="icon-bar">
                <i class="fa fa-bars" onclick="toggleMenu()"></i>
            </div>
            <ul class="mainmenu">
                <li>
                    <form action="#" method="get" class="search-form">
                        <input type="text" name="query" placeholder="Tìm kiếm..." required>
                        <button type="submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                </li>
                <li>
                    <a href="index.php" id="home-link">TRANG CHỦ</a>
                </li>
                <div class="menubanh">
                    <div><a href="#">MENU NHẠC CỤ</a></div>
                    <span class="menu_danhsach"></span>
                    <ul>
                        <?php
                        // Hiển thị danh mục đã lấy được
                        if (!empty($categories)) {
                            foreach ($categories as $row) {
                                echo '<li><a onclick="closeMenu()" href="listInstrument.php?category_id=' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</a></li>';
                            }
                        } else {
                            echo '<li>Không có danh mục nào.</li>';
                        }
                        ?>
                    </ul>
                </div>
                <li><a href="tintuc.php">TIN TỨC</a></li>
                <li>
                    <a href="giohang.php" class="icon-link">
                        <i class="fa fa-shopping-cart"></i>
                    </a>
                </li>
                <li>
                    <?php
                    // Kiểm tra session user_id
                    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] !== null) {
                        echo '<a href="thongtinuser.php" onclick="closeMenu()" class="icon-link">
        <i class="fa fa-user"></i></a>';
                    } else {
                        echo '<a href="dangnhap.php" onclick="closeMenu()" class="icon-link">
        <i class="fa fa-user"></i></a>';
                    }
                    ?>
                </li>
            </ul>
        </div>
    </div>
</header>