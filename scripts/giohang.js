document.addEventListener('DOMContentLoaded', function () {

    // Lấy container chính của nội dung giỏ hàng (chứa bảng và nút)
    const mainContent = document.querySelector('.main_content');

    // Hàm định dạng số thành tiền tệ VND
    function formatVND(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'decimal' }).format(amount) + ' đ';
    }

    // Hàm TÍNH TOÁN và CẬP NHẬT Tổng tiền Giỏ hàng
    function updateCartTotals() {
        let grandTotal = 0;

        // Chỉ lặp qua các hàng sản phẩm (không phải hàng tổng cộng)
        document.querySelectorAll('.cart-table tbody tr:not(.total-row)').forEach(row => {
            const priceElement = row.querySelector('.item-price');
            // Dùng selector input[name^="quantity"] để lấy input số lượng
            const quantityInput = row.querySelector('input[name^="quantity"]');
            const totalElement = row.querySelector('.item-total');

            const price = parseFloat(priceElement.getAttribute('data-price')) || 0;
            const quantity = parseInt(quantityInput.value) || 0;

            const itemTotal = price * quantity;
            if (totalElement) {
                totalElement.textContent = formatVND(itemTotal);
            }

            grandTotal += itemTotal;
        });

        const grandTotalElement = document.getElementById('grand-total');
        if (grandTotalElement) {
            grandTotalElement.textContent = formatVND(grandTotal);
        }
    }


    // 1. Xử lý Xóa Sản phẩm (Sử dụng AJAX - KHÔNG TẢI LẠI TRANG)
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function () {
            const cartId = this.getAttribute('data-cart-id');
            const row = this.closest('tr');
            const cartForm = document.querySelector('.cart-form');
            const checkoutForm = document.querySelector('.checkout-form');

            if (confirm('Bạn có chắc chắn muốn xóa nhạc cụ này khỏi giỏ hàng?')) {
                fetch('giohang.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'remove',
                        cart_id: cartId
                    })
                })
                    .then(response => {
                        // Kiểm tra HTTP Status trước khi phân tích JSON
                        if (!response.ok) {
                            throw new Error(`Lỗi HTTP status: ${response.status}`);
                        }
                        return response.json(); // Cố gắng phân tích JSON
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            // XÓA hàng khỏi DOM
                            if (row) {
                                row.remove();

                                // Đếm chính xác số lượng hàng sản phẩm còn lại
                                const remainingProductItems = document.querySelectorAll('.cart-table tbody tr:not(.total-row)').length;

                                if (remainingProductItems === 0) {
                                    // Xử lý Giỏ hàng trống hoàn toàn (Không tải lại trang)

                                    const emptyMessage = document.createElement('p');
                                    emptyMessage.style.textAlign = 'center';
                                    emptyMessage.innerHTML = 'Giỏ hàng của bạn đang trống. <a href="index.php">Tiếp tục mua sắm</a>';

                                    // Xóa form cập nhật và form thanh toán
                                    if (cartForm) cartForm.remove();
                                    if (checkoutForm) checkoutForm.remove();

                                    // Tìm H2 hiện có để giữ lại tiêu đề, sau đó thêm thông báo
                                    const h2Element = mainContent.querySelector('h2');

                                    // Dọn dẹp nội dung cũ (trừ H2)
                                    mainContent.innerHTML = '';
                                    if (h2Element) {
                                        mainContent.appendChild(h2Element);
                                    } else {
                                        // Nếu H2 không có, tự thêm lại H2
                                        const newH2 = document.createElement('h2');
                                        newH2.textContent = 'Giỏ hàng Nhạc cụ của bạn';
                                        mainContent.appendChild(newH2);
                                    }

                                    // Thêm thông báo trống
                                    mainContent.appendChild(emptyMessage);

                                } else {
                                    // Vẫn còn sản phẩm, chỉ cập nhật lại Tổng tiền
                                    updateCartTotals();
                                }
                            }
                        } else {
                            // Lỗi từ PHP (ví dụ: Lỗi xóa CSDL.)
                            alert('Lỗi xóa sản phẩm: ' + data.message);
                        }
                    })
                    .catch(error => {
                        // Lỗi AJAX, lỗi HTTP, hoặc lỗi parsing JSON
                        console.error('Lỗi AJAX khi xóa:', error);
                        alert('Lỗi kết nối hoặc xử lý dữ liệu. Vui lòng kiểm tra console.');
                    });
            }
        });
    });

    // KHÔNG CẦN XỬ LÝ SỰ KIỆN 'CHANGE' CHO INPUT SỐ LƯỢNG 
});