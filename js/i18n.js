(function () {
    'use strict';

    var STORAGE_KEY = 'lang';

    // Exact static UI phrase dictionary (Vietnamese -> English)
    var PHRASE_MAP = {
        // Brand & Navigation
        'Trang chủ': 'Home',
        'Sản phẩm': 'Products',
        'Tất cả sản phẩm': 'All Products',
        'Sản Phẩm Nổi Bật': 'Featured Products',
        'Nổi bật': 'Featured',
        'Tin tức': 'News',
        'Tin tức & Sự kiện': 'News & Events',
        'Về chúng tôi': 'About Us',
        'Về Axeron': 'About Axeron',
        'Liên hệ': 'Contact',
        'Hệ thống cửa hàng': 'Store Locator',
        'Tra cứu đơn hàng': 'Track Order',
        'Dự án': 'Projects',
        'Khám phá ngay': 'Explore Now',
        'Xem tất cả': 'View All',
        'Xem chi tiết': 'View Details',
        'Xem thêm': 'See More',
        'Tìm kiếm sản phẩm...': 'Search products...',
        'Tìm kiếm...': 'Search...',

        // Header / Account / Theme
        'Tài khoản': 'Account',
        'Hồ sơ cá nhân': 'Profile',
        'Đơn hàng của tôi': 'My Orders',
        'Lịch sử đơn hàng': 'Order History',
        'Lịch Sử Đơn Hàng': 'Order History',
        'Đánh giá của tôi': 'My Reviews',
        'Đánh Giá Của Tôi': 'My Reviews',
        'Yêu thích': 'Wishlist',
        'Sản phẩm yêu thích': 'Wishlist',
        'Sản phẩm đã xem': 'Recently Viewed',
        'Trang quản trị': 'Admin Panel',
        'Giao diện Tối': 'Dark Mode',
        'Giao diện Sáng': 'Light Mode',
        'Chuyển giao diện Sáng/Tối': 'Toggle Light/Dark Mode',
        'Đăng nhập': 'Login',
        'Đăng Nhập': 'Login',
        'Đăng ký': 'Register',
        'Đăng Ký': 'Register',
        'Đăng ký ngay': 'Sign up now',
        'Đăng xuất': 'Logout',
        'Giỏ hàng': 'Cart',

        // Auth Pages
        'Chào mừng trở lại': 'Welcome Back',
        'Đăng nhập để tiếp tục mua sắm và theo dõi đơn hàng của bạn.': 'Sign in to continue shopping and tracking your orders.',
        'Mật khẩu': 'Password',
        'Mật khẩu *': 'Password *',
        'Mật khẩu hiện tại': 'Current Password',
        'Mật khẩu mới': 'New Password',
        'Xác nhận mật khẩu': 'Confirm Password',
        'Xác nhận mật khẩu *': 'Confirm Password *',
        'Xác nhận mật khẩu mới': 'Confirm New Password',
        'Ghi nhớ đăng nhập': 'Remember me',
        'Quên mật khẩu?': 'Forgot password?',
        'Quên Mật Khẩu?': 'Forgot Password?',
        'Quên Mật Khẩu': 'Forgot Password',
        'Hoặc tiếp tục với': 'Or continue with',
        'Chưa có tài khoản?': "Don't have an account?",
        'Đã có tài khoản?': 'Already have an account?',
        'Đăng nhập ngay': 'Sign in now',
        'Tạo Tài Khoản': 'Create Account',
        'Điền thông tin bên dưới để tạo tài khoản mới.': 'Fill in the details below to create a new account.',
        'Họ và tên': 'Full Name',
        'Họ và tên *': 'Full Name *',
        'Số điện thoại': 'Phone Number',
        'Số điện thoại *': 'Phone Number *',
        'Nhập số điện thoại': 'Enter phone number',
        'Địa chỉ Email': 'Email Address',
        'Mật khẩu phải có:': 'Password must contain:',
        'Ít nhất 8 ký tự': 'At least 8 characters',
        'Ít nhất 1 chữ hoa (A-Z)': 'At least 1 uppercase letter (A-Z)',
        'Ít nhất 1 chữ số (0-9)': 'At least 1 number (0-9)',
        'Ít nhất 1 ký tự đặc biệt (!@#$%...)': 'At least 1 special character (!@#$%...)',
        'Gửi Yêu Cầu': 'Send Request',
        'Gửi Mã OTP': 'Send OTP Code',
        'Quay lại trang Đăng nhập': 'Back to Login',
        'Nhập mã xác thực': 'Enter Verification Code',
        'Mã xác thực (6 số)': 'Verification Code (6 digits)',
        'Xác Thực': 'Verify',
        'Xác thực OTP': 'OTP Verification',
        'Xác Thực OTP': 'OTP Verification',
        'Không nhận được mã?': "Didn't receive the code?",
        'Gửi lại': 'Resend',
        'Gửi lại mã': 'Resend code',
        'Đặt Lại Mật Khẩu': 'Reset Password',
        'Tạo mật khẩu mới cho tài khoản của bạn.': 'Create a new password for your account.',
        'Cập Nhật Mật Khẩu': 'Update Password',
        'Đổi Mật Khẩu': 'Change Password',
        'Đổi mật khẩu': 'Change Password',
        'Cập nhật mật khẩu để bảo vệ tài khoản của bạn': 'Update your password to keep your account secure',
        'Vượt Mọi': 'Beyond Every',
        'Giới Hạn': 'Limit',
        'Tham gia cộng đồng Axeron để khám phá những bộ sưu tập thể thao đỉnh cao và ưu đãi độc quyền.': 'Join the Axeron community to discover premier sports collections and exclusive offers.',
        'Nhập địa chỉ email liên kết với tài khoản của bạn và chúng tôi sẽ gửi cho bạn mã OTP 6 chữ số để đặt lại mật khẩu.': 'Enter the email address linked to your account and we will send you a 6-digit OTP code to reset your password.',
        'Mã xác thực đã được gửi đến': 'A verification code has been sent to',
        'Mã có hiệu lực trong': 'Code expires in',
        'Hết hạn': 'Expired',
        'Đóng': 'Close',

        // Account / Profile
        'Thông tin tài khoản': 'Account Information',
        'Cập nhật thông tin': 'Update Profile',
        'Lưu thay đổi': 'Save Changes',
        'Hủy': 'Cancel',
        'Xác nhận': 'Confirm',

        // Cart & Checkout
        'Giỏ Hàng Của Bạn': 'Your Shopping Cart',
        'Giỏ hàng của bạn đang trống': 'Your cart is empty',
        'Tiếp tục mua sắm': 'Continue Shopping',
        'Tạm tính': 'Subtotal',
        'Phí vận chuyển': 'Shipping Fee',
        'Giảm giá': 'Discount',
        'Tổng cộng': 'Total',
        'Thành tiền': 'Total',
        'Thanh toán': 'Checkout',
        'Thanh Toán': 'Checkout',
        'Tiến hành thanh toán': 'Proceed to Checkout',
        'Đặt hàng': 'Place Order',
        'Đặt hàng ngay': 'Place Order Now',
        'Đặt hàng thành công': 'Order Placed Successfully',
        'Thêm vào giỏ hàng': 'Add to Cart',
        'Mua ngay': 'Buy Now',
        'Áp dụng': 'Apply',
        'Mã giảm giá': 'Promo Code',
        'Phương thức thanh toán': 'Payment Method',
        'Địa chỉ giao hàng': 'Shipping Address',
        'Ghi chú đơn hàng': 'Order Notes',
        'Số lượng': 'Quantity',
        'Xóa': 'Remove',

        // Footer & Policies
        'Chính sách bảo mật': 'Privacy Policy',
        'Chính sách quyền riêng tư': 'Privacy Policy',
        'Chính sách mua hàng': 'Purchase Policy',
        'Chính sách đổi và trả hàng': 'Return & Exchange Policy',
        'Chính sách vận chuyển': 'Shipping Policy',
        'Chính sách bảo hành': 'Warranty Policy',
        'Hướng dẫn chọn size': 'Size Guide',
        'Điều khoản dịch vụ': 'Terms of Service',
        'Hỗ trợ khách hàng': 'Customer Support',
        'Thông tin liên hệ': 'Contact Information',
        'Kết nối với chúng tôi': 'Connect With Us',
        'Đăng ký nhận tin': 'Newsletter',
        'Chính sách': 'Policies',

        // Home & Common
        'Danh mục nổi bật': 'Featured Categories',
        'Sản phẩm mới nhất': 'Latest Products',
        'Bán chạy nhất': 'Best Sellers',
        'Khuyến mãi': 'Promotions',
        'Còn hàng': 'In Stock',
        'Hết hàng': 'Out of Stock',
        'Tất cả': 'All',
        'Lọc': 'Filter',
        'Sắp xếp theo': 'Sort by',
        'Mới nhất': 'Newest',
        'Giá tăng dần': 'Price: Low to High',
        'Giá giảm dần': 'Price: High to Low',
        'Gửi tin nhắn': 'Send Message',
        'Gửi': 'Send',
        'Trực tuyến': 'Online',
        'Nhập câu hỏi của bạn...': 'Ask your question...'
    };

    var origTextMap = new WeakMap();
    var origAttrMap = new WeakMap();

    function getLang() {
        try {
            var l = localStorage.getItem(STORAGE_KEY);
            return (l === 'en' || l === 'vi') ? l : 'vi';
        } catch (e) {
            return 'vi';
        }
    }

    function t(key) {
        var lang = getLang();
        if (lang === 'vi') return key;
        return PHRASE_MAP[key] || key;
    }

    function shouldSkipNode(node) {
        var el = node.parentElement;
        if (!el) return true;
        var tag = el.tagName;
        if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT' || tag === 'TEXTAREA' || tag === 'CODE' || tag === 'PRE') {
            return true;
        }
        if (el.closest('[data-no-i18n], .material-symbols-outlined, .cf-turnstile')) {
            return true;
        }
        return false;
    }

    function isUnifiedAuthInput(el) {
        if (!el || el.tagName !== 'INPUT') return false;
        var type = (el.getAttribute('type') || '').toLowerCase();
        var name = (el.getAttribute('name') || '').toLowerCase();
        if (type === 'password' || type === 'email' || type === 'tel') return true;
        if (name === 'full_name' || name === 'fullname' || name === 'name' || name === 'phone') return true;
        return false;
    }

    function translateDocument(lang) {
        if (!document.body) return;

        // 1. Update explicit data-i18n elements
        var explicitEls = document.querySelectorAll('[data-i18n]');
        for (var i = 0; i < explicitEls.length; i++) {
            var el = explicitEls[i];
            var viText = el.getAttribute('data-i18n-vi');
            if (viText === null) {
                viText = el.textContent;
                el.setAttribute('data-i18n-vi', viText);
            }
            var enText = el.getAttribute('data-i18n-en') || PHRASE_MAP[viText.trim()] || viText;
            el.textContent = lang === 'en' ? enText : viText;
        }

        // 2. Walk text nodes for static phrase mapping
        var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
        var node;
        while ((node = walker.nextNode())) {
            if (shouldSkipNode(node)) continue;
            var raw = node.nodeValue;
            if (!raw || !raw.trim()) continue;

            if (!origTextMap.has(node)) {
                origTextMap.set(node, raw);
            }
            var orig = origTextMap.get(node);
            if (lang === 'vi') {
                if (node.nodeValue !== orig) {
                    node.nodeValue = orig;
                }
            } else {
                var trimmed = orig.trim();
                if (PHRASE_MAP[trimmed]) {
                    var leading = orig.match(/^\s*/)[0];
                    var trailing = orig.match(/\s*$/)[0];
                    node.nodeValue = leading + PHRASE_MAP[trimmed] + trailing;
                }
            }
        }

        // 3. Translate placeholders (skipping unified Name/Email/Password inputs) & title attributes
        var inputs = document.querySelectorAll('input[placeholder], textarea[placeholder]');
        for (var j = 0; j < inputs.length; j++) {
            var inp = inputs[j];
            if (isUnifiedAuthInput(inp)) continue;
            if (!origAttrMap.has(inp)) {
                origAttrMap.set(inp, inp.getAttribute('placeholder'));
            }
            var origPh = origAttrMap.get(inp);
            if (lang === 'vi') {
                inp.setAttribute('placeholder', origPh);
            } else if (PHRASE_MAP[origPh]) {
                inp.setAttribute('placeholder', PHRASE_MAP[origPh]);
            }
        }

        // 4. Update password visibility toggle aria-labels
        updatePasswordToggles(lang);

        // 5. Update VI / EN toggle buttons
        var toggleBtns = document.querySelectorAll('[data-lang-toggle]');
        for (var k = 0; k < toggleBtns.length; k++) {
            var btn = toggleBtns[k];
            var badge = btn.querySelector('[data-lang-badge]') || btn;
            badge.textContent = lang.toUpperCase();
            btn.setAttribute('aria-label', lang === 'en' ? 'Switch language to Vietnamese' : 'Chuyển ngôn ngữ sang Tiếng Anh');
            btn.setAttribute('title', lang === 'en' ? 'Switch to Vietnamese (VI)' : 'Chuyển sang Tiếng Anh (EN)');
        }
    }

    function updatePasswordToggles(lang) {
        var currentLang = lang || getLang();
        var toggles = document.querySelectorAll('[data-pw-toggle]');
        for (var i = 0; i < toggles.length; i++) {
            var btn = toggles[i];
            var isVisible = btn.getAttribute('aria-pressed') === 'true';
            if (currentLang === 'en') {
                btn.setAttribute('aria-label', isVisible ? 'Hide password' : 'Show password');
            } else {
                btn.setAttribute('aria-label', isVisible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            }
        }
    }

    function setLang(lang) {
        var next = (lang === 'en') ? 'en' : 'vi';
        try {
            localStorage.setItem(STORAGE_KEY, next);
        } catch (e) {}
        document.documentElement.lang = next;
        translateDocument(next);
        if (typeof window.axeronRefreshTurnstile === 'function') {
            window.axeronRefreshTurnstile();
        }
    }

    function toggleLang() {
        setLang(getLang() === 'vi' ? 'en' : 'vi');
    }

    // Shared accessible password visibility toggle handler
    window.toggleAxeronPassword = function (btn, targetId) {
        var input = document.getElementById(targetId);
        if (!input || !btn) return;
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        var eyeOpen = btn.querySelector('.pw-eye-open');
        var eyeClosed = btn.querySelector('.pw-eye-closed');
        if (eyeOpen && eyeClosed) {
            eyeOpen.classList.toggle('hidden', !show);
            eyeClosed.classList.toggle('hidden', show);
        }
        updatePasswordToggles(getLang());
    };

    window.AxeronI18n = {
        getLang: getLang,
        setLang: setLang,
        toggleLang: toggleLang,
        t: t,
        applyTranslations: function () { translateDocument(getLang()); },
        updatePasswordToggles: updatePasswordToggles
    };
    window.toggleLang = toggleLang;

    document.addEventListener('DOMContentLoaded', function () {
        translateDocument(getLang());
    });
})();
