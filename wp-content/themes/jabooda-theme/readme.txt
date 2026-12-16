=== Jabooda Theme ===
Version: 1.0.0 | WordPress 6.0+ (tested 7.1.3) | PHP 7.4+ | Bootstrap 5.3.3 (bundled)

Theme WordPress thuần (classic theme), không cần Elementor / ACF.

--- KÍCH HOẠT ---
1. Giao diện → Giao diện → kích hoạt "Jabooda Theme".
2. Giao diện → Jabooda Settings → tab "Setup & demo content" → bấm "Run setup":
   - gán template "isHomePage" cho trang Home và đặt làm Trang chủ
   - tạo/gán template cho các trang con (tìm theo slug, có rồi thì chỉ gán template):
       about-us → isAboutPage · portfolio → isPortfolioPage · give-back → isGiveBackPage
       press → isPressPage · blogs → isBlogPage · contact-us → isContactPage
   - tạo tab dự án (Past Projects ẩn ở trang chủ) + dự án mẫu cho tab còn trống
   - tạo 6 bài viết mẫu trong 3 chuyên mục (chỉ khi site chưa có bài viết nào)
   - tạo & gán menu header (chỉ khi chưa có menu nào được gán)
   (Hoặc làm tay: Trang → sửa trang Home → Thuộc tính trang → Giao diện mẫu: isHomePage →
    Cài đặt → Đọc → Trang chủ hiển thị: Một trang tĩnh → Home.)

--- SỬA NỘI DUNG TRANG CHỦ ---
Trang → sửa trang Home → hộp "Homepage content (isHomePage template)":
 Hero banner · Vision & Mission · Legacy of Excellence · Our Portfolio · Why choose Jabooda ·
 Explore Projects · Contact call-to-action · Partner with us.
 - Mỗi phần có ô "Show this section" để ẩn/hiện.
 - Danh sách (block, thẻ portfolio, thẻ why...) thêm / xoá / kéo-thả sắp xếp được.
 - Ảnh: "Choose image" để chọn từ Thư viện; "Reset to default" quay về ảnh thiết kế.
 - Ô văn bản cho phép <strong>, <em>, <br>, <a>.

--- CÁC TRANG KHÁC ---
Trang → sửa trang → Thuộc tính trang → Giao diện mẫu: chọn isAboutPage / isPortfolioPage /
isGiveBackPage / isPressPage / isBlogPage / isContactPage → hộp nội dung tương ứng hiện ra
(mỗi tab là một phần của trang; nội dung cũ của Elementor không được dùng nữa).
 - Portfolio: mỗi khối dự án chọn một "Project tab" (Past / Current / Upcoming) và số dự án hiển thị.
 - Blogs: để trống "Groups" = tự hiển thị mọi chuyên mục có bài; hoặc tự chọn chuyên mục + tiêu đề.
 - Blog details = bài viết (Bài viết → Viết bài mới): ảnh đại diện, chuyên mục, nội dung;
   "Related News" tự lấy bài cùng chuyên mục.
 - Contact: email nhận thư, địa chỉ bản đồ, hoặc dán shortcode Contact Form 7 để thay form có sẵn.
   Thư gửi từ form được lưu ở menu "Messages" và gửi email tới địa chỉ nhận thư.

--- TRANG THƯỜNG (Giao diện mẫu mặc định) ---
Trang không chọn template (Privacy Policy, Terms, FAQ...) dùng page.php:
 banner + nội dung soạn bằng trình soạn thảo WordPress + khối call-to-action cuối trang.
Hộp "Page options (default template)" nằm dưới trình soạn thảo (trong trình soạn thảo khối,
 bấm thanh "Meta Boxes" ở đáy màn hình để mở):
 - Banner: Automatic (có Ảnh đại diện → banner ảnh, không có → banner tối có hoa văn như bài viết),
   Photo banner, Dark patterned banner, hoặc No banner; chữ nhỏ phía trên, tiêu đề (trống = tên trang), phụ đề.
 - Layout: rộng 750px (như bài viết) hoặc 1200px (cho cột, gallery, bảng lớn).
 - Call-to-action: ẩn/hiện, tiêu đề, nội dung, nút và link.
Các khối Heading, List, Table, Buttons, Columns, Image, Quote... đã có sẵn kiểu chữ/màu của theme.

--- DỰ ÁN (Explore Jabooda’s Projects) ---
Menu "Projects": mỗi dự án = tiêu đề + ảnh đại diện + "Project tabs".
"Project tabs" = các tab (Current Developments, Upcoming Projects...), thứ tự theo "Tab order"; tick "Hide this tab on the homepage" để tab chỉ hiện ở Portfolio.

--- HEADER / FOOTER ---
Giao diện → Jabooda Settings: logo, địa chỉ, điện thoại, email, website, newsletter, mạng xã hội.
Menu header: Giao diện → Menu → vị trí "Primary menu (header)".
Newsletter: email đăng ký được lưu trong menu "Subscribers" (có thể thay bằng shortcode Contact Form 7).
