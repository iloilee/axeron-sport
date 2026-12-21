# Axeron Sport — Full-Stack Sportswear E-Commerce

[![Live Demo](https://img.shields.io/badge/Live%20Demo-axeronsport.xyz-0284c7?style=for-the-badge)](https://www.axeronsport.xyz)
[![PHP & MySQL](https://img.shields.io/badge/PHP-MySQL-4F5B93?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-UI-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Portfolio](https://img.shields.io/badge/Portfolio-iloilee.xyz-0f172a?style=for-the-badge)](https://iloilee.xyz)

[🇻🇳 Tiếng Việt](#tiếng-việt) · [🇬🇧 English](#english)

---

## Tiếng Việt

**Axeron Sport** là nền tảng thương mại điện tử bán lẻ dụng cụ, trang phục và phụ kiện thể thao (Pickleball, Cầu lông, Bóng đá...) kết hợp **Cửa hàng (Storefront)**, **Bảng quản trị (Admin Panel)** và dịch vụ **AI Chatbot / Tìm kiếm hình ảnh**.

- **Bản chạy thử (Live Demo):** https://www.axeronsport.xyz
- **Portfolio:** https://iloilee.xyz

### ✨ Tính năng nổi bật
- **Storefront & Chiến dịch:** Giao diện Tailwind CSS, Mega Menu đa cấp, danh mục vợt/giày/trang phục thể thao, huy hiệu giảm giá, danh sách yêu thích, tìm kiếm tức thì, giỏ hàng và thanh toán nhanh.
- **Tích hợp AI (`ai_server/`):** Chatbot tư vấn sản phẩm theo ngữ cảnh và tìm kiếm sản phẩm tương đồng bằng hình ảnh (ResNet).
- **Admin Dashboard & CMS:** Theo dõi đơn hàng hằng ngày, biểu đồ doanh thu 30 ngày, quản lý sản phẩm, khuyến mãi, bài viết, banner và đơn vị vận chuyển.

### 🛠 Công nghệ sử dụng
- **Backend:** PHP (MySQLi) · PHPMailer · Python (`ai_server/`)
- **Frontend:** HTML5 · Tailwind CSS · Vanilla JavaScript
- **Dịch vụ & Bảo mật:** MySQL · Cloudinary · Google OAuth · Cloudflare Turnstile · CSRF & Rate Limiting

### 🚀 Chạy thử trên máy (Local Quick Start)
```bash
cp .env.example .env
# Điền thông tin MySQL, SMTP, Cloudinary / OAuth (tùy chọn) vào .env
# Import schema CSDL vào MySQL và trỏ Apache/Nginx (hoặc Laragon/XAMPP) về thư mục gốc dự án
```

> **Lưu ý:** Đây là dự án đồ án học phần được mở public mã nguồn để phục vụ tham khảo và đánh giá kỹ thuật (không có dữ liệu giao dịch thật).

---

## English

**Axeron Sport** is a full-stack sportswear e-commerce platform pairing a conversion-focused **Storefront** with an **Admin Dashboard** and **Python AI services** (context-aware Chatbot & ResNet visual product search).

- **Live Demo:** https://www.axeronsport.xyz
- **Portfolio:** https://iloilee.xyz

### ✨ Key Features
- **Storefront & Campaigns:** Responsive Tailwind CSS UI, multi-level Mega Menu, promo badges, wishlists, instant search, persistent cart, and quick checkout.
- **AI Capabilities (`ai_server/`):** Product recommendation chatbot and visual similarity search powered by ResNet.
- **Admin & Analytics:** Daily order tracking, 30-day revenue charts, product/promotion/shipping management, and CMS tools.

### 🛠 Tech Stack
- **Backend:** PHP (MySQLi) · PHPMailer · Python (`ai_server/`)
- **Frontend:** HTML5 · Tailwind CSS · Vanilla JS
- **Services & Security:** MySQL · Cloudinary · Google OAuth · Cloudflare Turnstile · CSRF & Rate Limiting

### 🚀 Local Quick Start
```bash
cp .env.example .env
# Configure MySQL credentials and optional integrations in .env
# Import the database schema into MySQL and serve the root directory via Apache/Nginx
```

> **Note:** Academic coursework project open-sourced for portfolio and technical review purposes (no real customer/payment data).

---

Part of [iloilee.xyz](https://iloilee.xyz) portfolio · Developed by **Le Huu Loi (iloilee)**
