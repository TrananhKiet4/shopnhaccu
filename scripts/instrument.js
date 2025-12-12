document.addEventListener('DOMContentLoaded', function () {

    // Hàm định dạng số thành tiền tệ VND
    function formatVND(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'decimal' }).format(amount) + ' đ';
    }

    // Hàm TÍNH TOÁN và CẬP NHẬT Tổng tiền Giỏ hàng
    function updateCartTotals() {
        console.log("--> Bắt đầu tính toán lại tổng tiền..."); // DEBUG
        let grandTotal = 0;

        document.querySelectorAll('.cart-table tbody tr').forEach(row => {
            const priceElement = row.querySelector('.item-price');
            const quantityInput = row.querySelector('.update-quantity');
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
        console.log("--> Tổng tiền mới đã được cập nhật: " + formatVND(grandTotal)); // DEBUG
    }


    // 1. Xử lý Xóa Sản phẩm
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function () {
            const cartId = this.getAttribute('data-cart-id');
            const row = this.closest('tr');

            if (confirm('Bạn có chắc chắn muốn xóa nhạc cụ này khỏi giỏ hàng?')) {
                fetch('giohang.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'remove',
                        cart_id: cartId
                    })
                }).then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            console.log("Xóa sản phẩm thành công."); // DEBUG
                            if (row) {
                                row.remove();
                                updateCartTotals();
                            }
                        } else {
                            alert('Lỗi xóa sản phẩm: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Lỗi AJAX khi xóa:', error); // DEBUG lỗi kết nối
                        // KHÔNG LÀM GÌ, KHÔNG TẢI LẠI TRANG
                    });
                // CHẶN HÀNH VI MẶC ĐỊNH (Không cần thiết nếu là button type="button")
                // Vẫn thêm phòng ngừa nếu nút này được chuyển thành <a> hoặc có form bao quanh
                // event.preventDefault(); // Tuy nhiên, vì nó là button, ta bỏ qua
            }
        });
    });

    // 2. Xử lý Cập nhật Số lượng
    document.querySelectorAll('.update-quantity').forEach(input => {
        input.addEventListener('change', function (event) { // Thêm event
            const cartId = this.getAttribute('data-cart-id');
            const quantity = this.value;

            if (quantity < 1 || isNaN(quantity)) {
                alert("Số lượng phải lớn hơn hoặc bằng 1.");
                this.value = 1;
            }

            const finalQuantity = this.value;

            fetch('giohang.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'update',
                    cart_id: cartId,
                    quantity: finalQuantity
                })
            }).then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        console.log("Cập nhật CSDL thành công."); // DEBUG
                        updateCartTotals();
                    } else {
                        alert('Lỗi cập nhật số lượng: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Lỗi AJAX khi cập nhật:', error); // DEBUG lỗi kết nối
                    // KHÔNG LÀM GÌ, KHÔNG TẢI LẠI TRANG
                });
            // CHẶN HÀNH VI MẶC ĐỊNH (Chặn nếu có form bao quanh)
            // event.preventDefault(); // Giữ lại nếu input nằm trong form tổng
        });
    });
});