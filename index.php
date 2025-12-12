<?php
// index.php

// 1. Đảm bảo config.php được include để có hàm connectDatabase()
require_once('./config.php');

// 2. Tên hàm kết nối trong code của bạn là connectDatabase()
// Khởi tạo session và kết nối
// session_start() đã có trong config.php nên bỏ lệnh này ở đây.
$conn = connectDatabase();

include('./includes/link.php');
?>
<!DOCTYPE html>
<html lang="en">

<body onload="myFunction()">
    <div id="loader"></div>
    <div id="myDiv" style="display:none;">
        <div class="frm-main">
            <?php
            // header.php sẽ sử dụng biến $conn đã được thiết lập ở trên
            include('./includes/header.php')
            ?>

            <div class="main_content">
                <div class="banner">
                    <img src="./images/banner.jpg" alt="Banner Nhạc Cụ">
                    <div class="banner-text">
                        <h1>Âm nhạc là niềm đam mê</h1>
                        <h2>Khám phá Nhạc cụ của bạn</h2>
                    </div>
                </div>

                <div class="mainslider">
                    <div class="slider-wrapper">
                        <button id="prev-slide" class="slide-button material-symbols-rounded">chevron_left</button>
                        <div class="image-list">
                            <?php
                            // LẤY DỮ LIỆU CHO SLIDER
                            $sql_slider = "
                                SELECT instrument_id, image
                                FROM instrument_images
                                GROUP BY instrument_id
                                ORDER BY RAND()
                                LIMIT 9
                            ";
                            // Sử dụng PDO::query và fetch
                            $stmt_slider = $conn->query($sql_slider);

                            if ($stmt_slider->rowCount() > 0) {
                                while ($row = $stmt_slider->fetch(PDO::FETCH_ASSOC)) {
                                    $image_url = htmlspecialchars($row['image']);
                                    $instrument_id = $row['instrument_id'];
                                    echo '<a href="instrument.php?instrument_id=' . $instrument_id . '"><img src="' . $image_url . '" alt="product-image" class="image-item"></a>';
                                }
                            } else {
                                echo '<p>Chưa có ảnh nhạc cụ nào.</p>';
                            }
                            ?>
                        </div>
                        <button id="next-slide" class="slide-button material-symbols-rounded">chevron_right</button>
                    </div>
                    <div class="slider-scrollbar">
                        <div class="scrollbar-track">
                            <div class="scrollbar-thumb"></div>
                        </div>
                    </div>
                </div>

                <div class="gioithieu_main">
                    <div>
                        <img src="./images/gioithieu.png" alt="Giới thiệu về Nhạc cụ">
                    </div>
                    <div class="text">
                        <h3>Không chỉ là Nhạc cụ, mà là Hành trình Âm nhạc của bạn</h3>
                        <p>Dù bạn là ai, chúng tôi mong rằng, bạn sẽ luôn tìm được nhạc cụ phù hợp với khẩu vị của riêng mình tại K Music Store.</p>
                        <p>Từ việc tư vấn, đóng gói cẩn thận hay cách chúng tôi trao tới bạn tận tay nhạc cụ ấy, đều sẽ được chuẩn bị thật chu đáo.</p>
                    </div>
                </div>

                <div class="monmoi">
                    <div class="main">
                        <h1>Sản Phẩm Nổi Bật</h1>
                    </div>
                    <div class="dsSP">
                        <?php
                        // LẤY DỮ LIỆU CHO SẢN PHẨM NỔI BẬT
                        $sql_products = "SELECT p.id, p.name, pi.image, p.price 
                                FROM instruments p
                                JOIN instrument_images pi ON p.id = pi.instrument_id
                                GROUP BY p.id
                                ORDER BY RAND() 
                                LIMIT 8";
                        $stmt_products = $conn->query($sql_products);

                        if ($stmt_products->rowCount() > 0) {
                            while ($row = $stmt_products->fetch(PDO::FETCH_ASSOC)) {
                                $image_url = htmlspecialchars($row['image']);
                                $product_name = htmlspecialchars($row['name']);
                                $product_price = number_format($row['price'], 0, ',', '.');
                                $product_id = $row['id'];

                                echo '<div>
                                        <a href="instrument.php?instrument_id=' . $product_id . '">
                                            <img src="' . $image_url . '" height="400" alt="' . $product_name . '" />
                                            <h2>' . $product_name . '</h2>
                                            <p>' . $product_price . " đ" . '</p>
                                        </a>
                                    </div>';
                            }
                        } else {
                            echo '<p>Chưa có sản phẩm nhạc cụ nào.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php include('./includes/footer.php') ?>
    </div>
</body>

</html>