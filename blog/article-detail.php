<!DOCTYPE html>

<html lang="vi"><head>
<?php include __DIR__ . '/../includes/theme-init.php'; ?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Axeron Sport | Axeron ra mắt công nghệ đệm Aero-Foam mới</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&amp;family=Noto+Sans:ital,wght@0,100..900;1,100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "on-primary-fixed-variant": "#930019",
                      "tertiary-fixed-dim": "#85d1ef",
                      "primary": "#98001b",
                      "inverse-surface": "#303030",
                      "on-secondary-container": "#fefcff",
                      "surface-container-highest": "#e5e2e1",
                      "error-container": "#ffdad6",
                      "on-error-container": "#93000a",
                      "secondary-fixed-dim": "#b0c6ff",
                      "surface-tint": "#b91a2a",
                      "on-secondary-fixed": "#001945",
                      "surface-container-low": "#f6f3f2",
                      "tertiary-container": "#006a85",
                      "primary-fixed": "#ffdad8",
                      "outline": "#8f6f6e",
                      "on-error": "#ffffff",
                      "white": "#FFFFFF",
                      "secondary": "#0056c5",
                      "error": "#ba1a1a",
                      "inverse-on-surface": "#f3f0ef",
                      "surface-bright": "#fcf9f8",
                      "surface-variant": "#e5e2e1",
                      "on-primary-fixed": "#410006",
                      "primary-container": "#be1e2d",
                      "on-tertiary-fixed-variant": "#004d62",
                      "outline-variant": "#e3bebb",
                      "on-tertiary-fixed": "#001f29",
                      "on-surface-variant": "#5b403f",
                      "surface-gray": "#F5F5F5",
                      "text-dark": "#212121",
                      "surface-container-lowest": "#ffffff",
                      "on-primary": "#ffffff",
                      "primary-fixed-dim": "#ffb3b0",
                      "surface-container-high": "#eae7e7",
                      "on-secondary-fixed-variant": "#00429b",
                      "on-background": "#1b1c1c",
                      "inverse-primary": "#ffb3b0",
                      "on-tertiary-container": "#abe6ff",
                      "on-tertiary": "#ffffff",
                      "axeron-blue": "#2979FF",
                      "surface-container": "#f0eded",
                      "tertiary-fixed": "#baeaff",
                      "secondary-fixed": "#d9e2ff",
                      "background": "#fcf9f8",
                      "tertiary": "#005066",
                      "secondary-container": "#0f6df3",
                      "on-secondary": "#ffffff",
                      "on-primary-container": "#ffd3d1",
                      "surface-dim": "#dcd9d9",
                      "surface": "#fcf9f8",
                      "on-surface": "#1b1c1c",
                      "axeron-red": "#BE1E2D"
              },
              "borderRadius": {
                      "DEFAULT": "0.125rem",
                      "lg": "0.25rem",
                      "xl": "0.5rem",
                      "full": "0.75rem"
              },
              "spacing": {
                      "margin-mobile": "16px",
                      "margin-desktop": "24px",
                      "container-max": "1200px",
                      "gutter": "16px",
                      "base": "8px"
              },
              "fontFamily": {
                      "body-lg": [
                              "notoSans"
                      ],
                      "headline-lg": [
                              "montserrat"
                      ],
                      "headline-md": [
                              "montserrat"
                      ],
                      "display-lg": [
                              "montserrat"
                      ],
                      "headline-lg-mobile": [
                              "montserrat"
                      ],
                      "label-lg": [
                              "notoSans"
                      ],
                      "body-md": [
                              "notoSans"
                      ],
                      "label-sm": [
                              "notoSans"
                      ]
              },
              "fontSize": {
                      "body-lg": [
                              "18px",
                              {
                                      "lineHeight": "28px",
                                      "fontWeight": "400"
                              }
                      ],
                      "headline-lg": [
                              "32px",
                              {
                                      "lineHeight": "40px",
                                      "fontWeight": "700"
                              }
                      ],
                      "headline-md": [
                              "24px",
                              {
                                      "lineHeight": "32px",
                                      "fontWeight": "600"
                              }
                      ],
                      "display-lg": [
                              "48px",
                              {
                                      "lineHeight": "56px",
                                      "letterSpacing": "-0.02em",
                                      "fontWeight": "800"
                              }
                      ],
                      "headline-lg-mobile": [
                              "24px",
                              {
                                      "lineHeight": "32px",
                                      "fontWeight": "700"
                              }
                      ],
                      "label-lg": [
                              "14px",
                              {
                                      "lineHeight": "20px",
                                      "fontWeight": "700"
                              }
                      ],
                      "body-md": [
                              "16px",
                              {
                                      "lineHeight": "24px",
                                      "fontWeight": "400"
                              }
                      ],
                      "label-sm": [
                              "12px",
                              {
                                      "lineHeight": "16px",
                                      "fontWeight": "500"
                              }
                      ]
              }
      },
          },
        }
      </script>
</head>
<body class="bg-background text-on-background font-body-md">
<!-- TopAppBar -->
<header class="bg-surface dark:bg-on-background border-b border-outline-variant dark:border-outline w-full top-0 z-40 sticky">
<div class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-container-max mx-auto">
<!-- Brand Logo -->
<a class="font-display-lg text-headline-lg font-black text-axeron-red" href="#">
                Axeron
            </a>
<!-- Navigation Links (Desktop) -->
<nav class="hidden md:flex gap-gutter items-center">
<a class="font-label-lg text-label-lg text-on-surface dark:text-on-surface-variant hover:text-axeron-red transition-colors duration-200" href="#">NAM</a>
<a class="font-label-lg text-label-lg text-on-surface dark:text-on-surface-variant hover:text-axeron-red transition-colors duration-200" href="#">NỮ</a>
<a class="font-label-lg text-label-lg text-on-surface dark:text-on-surface-variant hover:text-axeron-red transition-colors duration-200" href="#">THỂ THAO</a>
<a class="font-label-lg text-label-lg text-on-surface dark:text-on-surface-variant hover:text-axeron-red transition-colors duration-200" href="#">ĐỘI TUYỂN</a>
<a class="font-label-lg text-label-lg text-on-surface dark:text-on-surface-variant hover:text-axeron-red transition-colors duration-200" href="#">NHÃN HIỆU</a>
<a class="font-label-lg text-label-lg text-axeron-red font-bold border-b-2 border-axeron-red pb-1 opacity-80" href="#">SALE SỐC</a>
</nav>
<!-- Trailing Icons -->
<div class="flex items-center gap-4 text-axeron-red dark:text-primary-fixed">
<button aria-label="Search" class="hover:text-axeron-red transition-colors duration-200">
<span class="material-symbols-outlined font-label-lg text-headline-md" data-icon="search">search</span>
</button>
<button aria-label="Profile" class="hover:text-axeron-red transition-colors duration-200">
<span class="material-symbols-outlined font-label-lg text-headline-md" data-icon="person">person</span>
</button>
<button aria-label="Cart" class="hover:text-axeron-red transition-colors duration-200">
<span class="material-symbols-outlined font-label-lg text-headline-md" data-icon="shopping_cart">shopping_cart</span>
</button>
</div>
</div>
</header>
<!-- Main Content -->
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12 flex flex-col lg:flex-row gap-8">
<!-- Article Section -->
<article class="flex-1 min-w-0">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex text-surface-variant mb-6 font-label-sm text-label-sm">
<ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
<li class="inline-flex items-center">
<a class="text-on-surface-variant hover:text-axeron-red transition-colors" href="/home.html">
                            Trang chủ
                        </a>
</li>
<li>
<div class="flex items-center">
<span class="material-symbols-outlined text-[16px] text-on-surface-variant mx-1" data-icon="chevron_right">chevron_right</span>
<a class="text-on-surface-variant hover:text-axeron-red transition-colors" href="#">
                                Tin tức
                            </a>
</div>
</li>
<li aria-current="page">
<div class="flex items-center">
<span class="material-symbols-outlined text-[16px] text-on-surface-variant mx-1" data-icon="chevron_right">chevron_right</span>
<span class="text-axeron-red font-medium">
                                Công nghệ
                            </span>
</div>
</li>
</ol>
</nav>
<!-- Article Header -->
<header class="mb-8">
<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-background mb-4">
                    Axeron ra mắt công nghệ đệm Aero-Foam mới
                </h1>
<div class="flex items-center gap-4 text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]" data-icon="calendar_today">calendar_today</span> 24 Tháng 10, 2024</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]" data-icon="person">person</span> Đội ngũ Axeron</span>
</div>
</header>
<!-- Featured Image -->
<figure class="mb-8 rounded-xl overflow-hidden shadow-sm border border-outline-variant">
<img alt="Hình ảnh banner công nghệ Aero-Foam" class="w-full h-auto object-cover aspect-[2.40]" src="https://lh3.googleusercontent.com/aida/ADBb0uiU8IdLJSx4KfxuJ7rUGImE1GQEPEHYAv3JVjqtac08xnwG-pMHwYWxnsrvxhUEtUPKSwIFbR3muV79hkfI6dVweGw7U6s0f7k2P1Dhb53NZUQDkJ9X7CJB0UUuuLJLYBFxoG8kRI4BUeQ15HqVwZKz81arj_wA4xrMRMVgzQML6DkLDQ-4cJmIFHPhSf6eLQwWnBEDlQOnY1xkf27z4hoR1uKiBSD3ATnzypWdG96Ws1vz60fmXmKgKceT"/>
</figure>
<!-- Article Body -->
<div class="prose prose-lg max-w-none text-on-background font-body-md text-body-md space-y-6">
<p class="font-headline-md text-[20px] leading-relaxed text-on-surface font-semibold border-l-4 border-axeron-red pl-4">
                    Axeron Sport tự hào giới thiệu thế hệ đệm giảm chấn hoàn toàn mới mang tên Aero-Foam. Đây là bước đột phá công nghệ hướng đến sự cân bằng hoàn hảo giữa trọng lượng siêu nhẹ, khả năng phản hồi lực và độ bền bỉ đáng kinh ngạc.
                </p>
<p>
                    Được phát triển trong hơn 2 năm tại phòng nghiên cứu hiệu suất cao của Axeron, Aero-Foam không chỉ đơn thuần là một bản cập nhật vật liệu. Chúng tôi đã tái cấu trúc lại hoàn toàn các phân tử bọt xốp, tích hợp các khoang khí siêu vi cấu trúc tổ ong để tạo ra một lớp đệm có khả năng hấp thụ chấn động tức thì và hoàn trả năng lượng vượt trội trong mỗi bước chạy.
                </p>
<h3 class="font-headline-md text-headline-md text-on-surface mt-8 mb-4">Các điểm mạnh vượt trội của Aero-Foam:</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
<!-- Feature Card 1 -->
<div class="bg-surface-container-low p-6 rounded-lg border border-outline-variant hover:shadow-md transition-shadow">
<div class="text-axeron-red mb-3">
<span class="material-symbols-outlined text-[32px]" data-icon="speed" data-weight="fill">speed</span>
</div>
<h4 class="font-label-lg text-[16px] font-bold text-on-surface mb-2">Trọng lượng nhẹ hơn 30%</h4>
<p class="font-body-md text-[14px] text-on-surface-variant">So với vật liệu EVA truyền thống, cấu trúc vi bọt giúp giảm thiểu tối đa khối lượng vật lý mà không làm mất đi form dáng tổng thể.</p>
</div>
<!-- Feature Card 2 -->
<div class="bg-surface-container-low p-6 rounded-lg border border-outline-variant hover:shadow-md transition-shadow">
<div class="text-axeron-blue mb-3">
<span class="material-symbols-outlined text-[32px]" data-icon="bolt" data-weight="fill">bolt</span>
</div>
<h4 class="font-label-lg text-[16px] font-bold text-on-surface mb-2">Hoàn trả năng lượng lên đến 75%</h4>
<p class="font-body-md text-[14px] text-on-surface-variant">Mỗi bước chạm đất, Aero-Foam lưu trữ lực tác động và giải phóng ngay lập tức để đẩy người chạy về phía trước.</p>
</div>
<!-- Feature Card 3 -->
<div class="bg-surface-container-low p-6 rounded-lg border border-outline-variant hover:shadow-md transition-shadow">
<div class="text-secondary mb-3">
<span class="material-symbols-outlined text-[32px]" data-icon="shield" data-weight="fill">shield</span>
</div>
<h4 class="font-label-lg text-[16px] font-bold text-on-surface mb-2">Độ bền bỉ theo thời gian</h4>
<p class="font-body-md text-[14px] text-on-surface-variant">Khả năng chống xẹp lún cực tốt, duy trì được 90% hiệu suất ban đầu sau 500km chạy liên tục.</p>
</div>
<!-- Feature Card 4 -->
<div class="bg-surface-container-low p-6 rounded-lg border border-outline-variant hover:shadow-md transition-shadow">
<div class="text-tertiary mb-3">
<span class="material-symbols-outlined text-[32px]" data-icon="thermostat" data-weight="fill">thermostat</span>
</div>
<h4 class="font-label-lg text-[16px] font-bold text-on-surface mb-2">Thích ứng nhiệt độ đa dạng</h4>
<p class="font-body-md text-[14px] text-on-surface-variant">Vật liệu không bị cứng lại trong thời tiết lạnh giá hay biến dạng dưới sức nóng mặt đường khắc nghiệt.</p>
</div>
</div>
<p>
                    Sự kết hợp giữa Aero-Foam và thiết kế khí động học đặc trưng của Axeron hứa hẹn sẽ mang đến những kỷ lục mới trên đường chạy. Công nghệ này sẽ lần lượt được áp dụng trên các dòng giày flagship sắp ra mắt trong quý tới, mở đầu là dòng Axeron Phantom 3.0.
                </p>
<!-- Secondary Image -->
<figure class="my-8 rounded-xl overflow-hidden shadow-sm border border-outline-variant max-w-[600px] mx-auto">
<img alt="Cận cảnh kết cấu bọt xốp đệm Aero-Foam trên đế giày" class="w-full h-auto object-cover aspect-square" src="https://cdn.shopify.com/s/files/1/0456/5070/6581/files/dem-giay-chay-bo-la-gi-co-nhung-loai-nao-cach-chon-dem-giay-chay-bo-phu-hop-5.jpg?v=1710472525"/>
<figcaption class="text-center font-label-sm text-label-sm text-on-surface-variant mt-2 p-2">Kết cấu vi bọt tổ ong siêu nhỏ của Aero-Foam dưới kính hiển vi.</figcaption>
</figure>
<p>
                    "Chúng tôi không thỏa hiệp giữa sự thoải mái và tốc độ. Aero-Foam là câu trả lời của Axeron dành cho những người không ngừng theo đuổi sự hoàn hảo," - Giám đốc R&amp;D của Axeron chia sẻ trong sự kiện ra mắt kín tuần qua.
                </p>
</div>
<!-- Tags/Share -->
<div class="mt-12 pt-6 border-t border-outline-variant flex flex-col sm:flex-row justify-between items-center gap-4">
<div class="flex gap-2">
<span class="bg-surface-variant text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full">#CôngNghệ</span>
<span class="bg-surface-variant text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full">#AeroFoam</span>
<span class="bg-surface-variant text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full">#Running</span>
</div>
<div class="flex items-center gap-3">
<span class="font-label-sm text-label-sm text-on-surface-variant">Chia sẻ:</span>
<button aria-label="Share on Facebook" class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface hover:bg-axeron-blue hover:text-white transition-colors">
<span class="material-symbols-outlined text-[18px]" data-icon="share">share</span>
</button>
<button aria-label="Copy Link" class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface hover:bg-axeron-blue hover:text-white transition-colors">
<span class="material-symbols-outlined text-[18px]" data-icon="link">link</span>
</button>
</div>
</div>
</article>
<!-- Sidebar -->
<aside class="w-full lg:w-80 flex-shrink-0 space-y-8">
<!-- Widget: Danh mục tin -->
<div class="bg-surface rounded-xl border border-outline-variant p-6 shadow-sm">
<h3 class="font-headline-md text-[18px] font-bold text-on-surface mb-4 pb-2 border-b border-outline-variant">Danh mục tin</h3>
<ul class="space-y-3">
<li>
<a class="flex justify-between items-center group" href="#">
<span class="font-body-md text-body-md text-on-surface-variant group-hover:text-axeron-red transition-colors">Sự kiện</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">12</span>
</a>
</li>
<li>
<a class="flex justify-between items-center group" href="#">
<span class="font-body-md text-body-md text-axeron-red font-medium transition-colors">Công nghệ</span>
<span class="bg-primary-container text-on-primary-container font-label-sm text-[10px] px-2 py-0.5 rounded-full">8</span>
</a>
</li>
<li>
<a class="flex justify-between items-center group" href="#">
<span class="font-body-md text-body-md text-on-surface-variant group-hover:text-axeron-red transition-colors">Mẹo tập luyện</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">24</span>
</a>
</li>
<li>
<a class="flex justify-between items-center group" href="#">
<span class="font-body-md text-body-md text-on-surface-variant group-hover:text-axeron-red transition-colors">Khuyến mãi</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">5</span>
</a>
</li>
</ul>
</div>
<!-- Widget: Xem nhiều nhất -->
<div class="bg-surface rounded-xl border border-outline-variant p-6 shadow-sm">
<h3 class="font-headline-md text-[18px] font-bold text-on-surface mb-4 pb-2 border-b border-outline-variant">Xem nhiều nhất</h3>
<div class="space-y-4">
<!-- Popular Post Item -->
<a class="flex gap-3 group items-start" href="#">
<div class="w-20 h-20 rounded-md bg-surface-container-high flex-shrink-0 overflow-hidden relative" data-alt="A macro shot of a runner's shoe hitting the pavement, conveying speed and motion blur. High contrast lighting with red accents in a modern, athletic aesthetic.">
<div class="absolute inset-0 bg-gradient-to-tr from-on-background/20 to-transparent"></div>
<span class="absolute inset-0 flex items-center justify-center text-outline-variant font-bold text-2xl opacity-20">01</span>
</div>
<div>
<h4 class="font-label-lg text-label-lg text-on-surface group-hover:text-axeron-red line-clamp-2 transition-colors">Top 5 bài tập tăng cường sức bền cho dân chạy bộ</h4>
<span class="font-label-sm text-[11px] text-on-surface-variant mt-1 block">15/10/2024</span>
</div>
</a>
<!-- Popular Post Item -->
<a class="flex gap-3 group items-start" href="#">
<div class="w-20 h-20 rounded-md bg-surface-container-high flex-shrink-0 overflow-hidden relative" data-alt="A sleek, aerodynamic running jacket displayed on an invisible mannequin against a dark grey background. Vibrant blue accents highlight the technological fabric.">
<div class="absolute inset-0 bg-gradient-to-tr from-on-background/20 to-transparent"></div>
<span class="absolute inset-0 flex items-center justify-center text-outline-variant font-bold text-2xl opacity-20">02</span>
</div>
<div>
<h4 class="font-label-lg text-label-lg text-on-surface group-hover:text-axeron-red line-clamp-2 transition-colors">Bí quyết chọn trang phục thể thao mùa thu đông</h4>
<span class="font-label-sm text-[11px] text-on-surface-variant mt-1 block">02/10/2024</span>
</div>
</a>
<!-- Popular Post Item -->
<a class="flex gap-3 group items-start" href="#">
<div class="w-20 h-20 rounded-md bg-surface-container-high flex-shrink-0 overflow-hidden relative" data-alt="A dynamic portrait of a professional athlete crossing a finish line, bathed in dramatic stadium lighting. Focus on the determination and premium Axeron gear.">
<div class="absolute inset-0 bg-gradient-to-tr from-on-background/20 to-transparent"></div>
<span class="absolute inset-0 flex items-center justify-center text-outline-variant font-bold text-2xl opacity-20">03</span>
</div>
<div>
<h4 class="font-label-lg text-label-lg text-on-surface group-hover:text-axeron-red line-clamp-2 transition-colors">Axeron ký hợp đồng tài trợ đội tuyển điền kinh quốc gia</h4>
<span class="font-label-sm text-[11px] text-on-surface-variant mt-1 block">28/09/2024</span>
</div>
</a>
</div>
</div>
<!-- Promotional Banner Placeholder -->
<div class="rounded-xl overflow-hidden shadow-sm relative h-64 bg-on-background flex flex-col justify-end p-6 group cursor-pointer" data-alt="A dramatic product shot of a sleek running shoe emerging from shadows, illuminated by harsh red neon light. The text 'PHANTOM 3.0' is subtly suggested in the background. Modern, high-performance aesthetic.">
<div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
<div class="relative z-20">
<span class="bg-axeron-red text-white font-label-sm text-[10px] px-2 py-1 uppercase rounded-sm mb-2 inline-block">Sắp ra mắt</span>
<h3 class="font-headline-md text-headline-md text-white mb-2 group-hover:text-primary-fixed transition-colors">Axeron Phantom 3.0</h3>
<p class="font-body-md text-[13px] text-surface-variant flex items-center gap-1 group-hover:underline">Khám phá ngay <span class="material-symbols-outlined text-[14px]" data-icon="arrow_forward">arrow_forward</span></p>
</div>
</div>
</aside>
</main>
<!-- SideNavBar (Floating Support) -->
<div class="fixed right-4 bottom-24 z-50 flex flex-col space-y-3 shadow-md bg-transparent">
<button aria-label="Zalo" class="bg-inverse-surface rounded-full p-3 text-white hover:scale-110 transition-transform flex items-center justify-center group relative">
<span class="material-symbols-outlined" data-icon="chat">chat</span>
<span class="absolute right-full mr-3 bg-inverse-surface text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Zalo</span>
</button>
<button aria-label="Hotline" class="bg-inverse-surface rounded-full p-3 text-white hover:scale-110 transition-transform flex items-center justify-center group relative">
<span class="material-symbols-outlined" data-icon="call">call</span>
<span class="absolute right-full mr-3 bg-inverse-surface text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Hotline</span>
</button>
<button aria-label="Messenger" class="bg-axeron-blue rounded-full p-3 text-white hover:scale-110 transition-transform scale-95 flex items-center justify-center group relative shadow-lg">
<span class="material-symbols-outlined" data-icon="forum">forum</span>
<span class="absolute right-full mr-3 bg-inverse-surface text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Messenger</span>
</button>
<button aria-label="Lên đầu trang" class="bg-inverse-surface rounded-full p-3 text-white hover:scale-110 transition-transform flex items-center justify-center group relative" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
<span class="material-symbols-outlined" data-icon="arrow_upward">arrow_upward</span>
<span class="absolute right-full mr-3 bg-inverse-surface text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Lên đầu trang</span>
</button>
</div>
<!-- Footer -->
<footer class="w-full py-12 pb-6 px-margin-desktop bg-inverse-surface text-white full-width mt-12">
<div class="max-w-container-max mx-auto">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12 border-b border-surface-variant/20 pb-8">
<!-- Brand Col -->
<div>
<a class="text-headline-md font-headline-lg text-white mb-4 block" href="#">Axeron</a>
<p class="font-body-md text-body-md text-surface-variant mb-4">Sức mạnh. Tốc độ. Hiệu suất đỉnh cao.</p>
<div class="flex gap-4">
<a aria-label="Facebook" class="text-surface-variant hover:text-white transition-colors" href="#">
<svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewbox="0 0 24 24"><path clip-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" fill-rule="evenodd"></path></svg>
</a>
<a aria-label="Instagram" class="text-surface-variant hover:text-white transition-colors" href="#">
<svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewbox="0 0 24 24"><path clip-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" fill-rule="evenodd"></path></svg>
</a>
</div>
</div>
<!-- Links Col 1 -->
<div>
<h4 class="font-headline-md text-[16px] text-white mb-4">Liên kết nhanh</h4>
<ul class="flex flex-col gap-2 font-label-lg text-label-lg">
<li><a class="text-surface-variant hover:text-white transition-colors block py-1" href="#">VỀ CHÚNG TÔI</a></li>
<li><a class="text-surface-variant hover:text-white transition-colors block py-1" href="#">HỆ THỐNG CỬA HÀNG</a></li>
<li><a class="text-surface-variant hover:text-white transition-colors block py-1" href="#">SALE SỐC</a></li>
</ul>
</div>
<!-- Links Col 2 -->
<div>
<h4 class="font-headline-md text-[16px] text-white mb-4">Hỗ trợ</h4>
<ul class="flex flex-col gap-2 font-label-lg text-label-lg">
<li><a class="text-surface-variant hover:text-white transition-colors block py-1" href="#">CHÍNH SÁCH BẢO HÀNH</a></li>
<li><a class="text-surface-variant hover:text-white transition-colors block py-1" href="#">HỖ TRỢ KHÁCH HÀNG</a></li>
<li><a class="text-surface-variant hover:text-white transition-colors block py-1" href="#">ĐIỀU KHOẢN DỊCH VỤ</a></li>
<li><a class="text-surface-variant hover:text-white transition-colors block py-1" href="#">BẢO MẬT THÔNG TIN</a></li>
</ul>
</div>
<!-- Newsletter Col -->
<div>
<h4 class="font-headline-md text-[16px] text-white mb-4">Đăng ký nhận tin</h4>
<p class="font-body-md text-[14px] text-surface-variant mb-4">Nhận thông tin mới nhất về sản phẩm và khuyến mãi.</p>
<form class="flex gap-2">
<input class="bg-transparent border border-surface-variant/40 rounded px-3 py-2 text-white font-body-md text-[14px] w-full focus:outline-none focus:border-axeron-red transition-colors" placeholder="Email của bạn" type="email"/>
<button class="bg-axeron-red text-white px-4 py-2 rounded font-label-lg text-label-lg hover:bg-primary-container transition-colors" type="submit">Gửi</button>
</form>
</div>
</div>
<div class="text-center font-body-md text-[14px] text-surface-variant/60">
<p>© 2026 <strong class="font-bold text-white">Axeron Sport</strong> - Developed by <strong class="font-bold text-white">iloilee</strong></p>
</div>
</div>
</footer>
</body></html>