<!DOCTYPE html>
<html lang="en">
<?php include('./config.php');
include('./includes/link.php'); ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : "Trang tin tức"; ?></title>
    <link rel="stylesheet" href="styles/tintuc.css">
    <link rel="stylesheet" href="styles/main.css">
</head>

<body>
    <div class="frm-main">
        <?php
        include('./includes/header.php')
        ?>
        <div class="main">
            <div class="gioithieu">
                <div class="tieude">
                    <p>The VG Cake</p>
                </div>
                <div class="content">
                    <p>
                        Ở tiệm bánh The VG Cake, mỗi chiếc bánh là một câu chuyện riêng với hơi thở và tinh thần
                        chẳng thể lẫn vào đâu được.
                    </p>
                    <p>
                        Chúng mình – những người thợ làm bánh thủ công luôn cố gắng tôn trọng tính nguyên bản,
                        tự nhiên và chân thật nhất của từng nguyên liệu. Để dù có những bất toàn trong mỗi
                        thứ riêng rẽ nhưng sau cùng vẫn tạo nên một ổ bánh hài hòa và ngon nhất.
                    </p>
                    <p>
                        Vậy nên, bất cứ khi nào bạn cần những hương vị mộc mạc, tinh tế nhưng chẳng kém phần
                        hấp dẫn, hãy đến với chúng mình. Luôn có rất nhiều những điều đặc biệt đợi bạn khám
                        phá đó nhé!
                    </p>
                </div>
            </div>

            <div class="gioithieu">
                <div class="tieude">
                    <p>Thông tin liên hệ</p>
                </div>
                <div class="content">
                    <p>Hotline: <a href="tel:19002727">1900 2727</a></p>
                    <p>Giải quyết khiếu nại: <a href="tel:0947937893">0947 937 893</a></p>
                    <p>Email: contact@thevgcake.com</p>
                    <p>
                        Chi nhánh 1: 180 Cao Lỗ, Phường 4, Quận 8, TPHCM<br>
                        Chi nhánh 2: 36 Nguyễn Thị Thập, Phường Bến Thành, Quận 5, TPHCM<br>
                        Chi nhánh 3: 07-09 Hoa Hồng, Phường 02, Quận 7, TPHCM
                    </p>
                    <p>Ngày làm việc: Tất cả các ngày trong tuần</p>
                    <p>Giờ làm việc: 09h00 – 21h30</p>
                </div>
            </div>

            <div class="gioithieu">
                <div class="tieude">
                    <p>Bản đồ</p>
                </div>
                <div class="content">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.957613580459!2d106.67448577508658!3d10.738090889392265!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f40a3b4f9f7%3A0xf0289f816c141d5b!2zMTgwIEhpxrAuIEPDom8gTOG7lywgUGjGsOG7nW5nIDQsIFF14bqtbiA4LCBUaMOgbmggcGjhu5EgSOG7kyBDaMOtIE1pbmgsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1703649527961!5m2!1svi!2s"
                        width="100%"
                        height="450"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>

    </div>
    <?php include('./includes/footer.php') ?>
</body>

</html>