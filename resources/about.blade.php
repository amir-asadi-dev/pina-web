<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#21164f" />
  <title>درباره ما | پیناوب</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: { extend: {
        fontFamily: { sans: ['Vazirmatn', 'sans-serif'] },
        colors: { brand: { 50:'#f4f0ff',100:'#e9e0ff',200:'#d4c4ff',300:'#b59aff',400:'#916cff',500:'#7045f5',600:'#5830d5',700:'#4324a8',800:'#2d1d68',900:'#1d1645' }, ink:'#20184b', lime:'#d8ff00' },
        boxShadow: { soft:'0 12px 35px rgba(54,35,130,.09)', glow:'0 12px 35px rgba(112,69,245,.22)' }
      }}
    }
  </script>
  <style>
    * { scroll-behavior:smooth }
    body { font-family:'Vazirmatn',sans-serif; background:#fbfbff; color:#20184b }
    .hero-grid { background-image:radial-gradient(#b9a5ff 1px,transparent 1px); background-size:18px 18px }
    .float { animation:float 5s ease-in-out infinite }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
    .reveal { animation:rise .8s ease both }
    @keyframes rise { from{opacity:0;transform:translateY(22px)} to{opacity:1;transform:translateY(0)} }
    .faq-content { display:none }
    .faq-item.active .faq-content { display:block }
    .faq-item.active .faq-plus { transform:rotate(45deg) }
    .faq-plus { transition:transform .2s ease }
    .nav-link { transition:color .2s ease }
    .nav-link:hover { color:#7045f5 }
    @media (prefers-reduced-motion:reduce) { *,*::before,*::after { animation-duration:.01ms!important;scroll-behavior:auto!important;transition-duration:.01ms!important } }
  </style>
</head>
<body class="overflow-x-hidden">
  <!-- Header -->
  <header class="sticky top-0 z-50 px-4 pt-3">
    <nav class="mx-auto flex max-w-7xl items-center justify-between rounded-2xl border border-brand-100/70 bg-white/90 px-5 py-3 shadow-soft backdrop-blur-lg">
      <a href="#home" class="flex items-center gap-2 text-2xl font-black text-brand-700"><span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-xl text-white">P</span> پیناوب</a>
      <div class="hidden items-center gap-8 text-sm font-semibold md:flex">
        <a class="nav-link" href="#home">خانه</a><a class="nav-link" href="#story">درباره ما</a><a class="nav-link" href="#team">تیم ما</a><a class="nav-link" href="#values">ارزش‌های ما</a><a class="nav-link" href="#faq">سوالات متداول</a>
      </div>
      <a href="#contact" class="hidden rounded-full bg-brand-700 px-5 py-2.5 text-xs font-bold text-white shadow-glow transition hover:-translate-y-0.5 hover:bg-brand-600 sm:inline-flex">همراه ما باشید <span class="mr-2">←</span></a>
      <button id="menuBtn" aria-label="باز کردن منو" aria-expanded="false" class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-700 md:hidden"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    </nav>
    <div id="mobileMenu" class="mx-auto mt-2 hidden max-w-7xl rounded-2xl border border-brand-100 bg-white p-4 shadow-soft md:hidden">
      <div class="grid gap-1 text-sm font-semibold"><a class="rounded-xl px-3 py-3 hover:bg-brand-50" href="#home">خانه</a><a class="rounded-xl px-3 py-3 hover:bg-brand-50" href="#story">درباره ما</a><a class="rounded-xl px-3 py-3 hover:bg-brand-50" href="#team">تیم ما</a><a class="rounded-xl px-3 py-3 hover:bg-brand-50" href="#values">ارزش‌های ما</a><a class="rounded-xl px-3 py-3 hover:bg-brand-50" href="#faq">سوالات متداول</a><a class="mt-2 rounded-xl bg-brand-700 px-3 py-3 text-center text-white" href="#contact">همراه ما باشید</a></div>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section id="home" class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 pb-14 pt-14 md:grid-cols-2 md:gap-6 md:pt-20">
      <div class="relative order-2 md:order-1">
        <div class="hero-grid absolute -right-3 top-8 h-36 w-36 rounded-full opacity-70"></div>
        <div class="absolute -left-2 top-0 h-24 w-24 rounded-full bg-brand-100 blur-2xl"></div>
        <div class="relative mx-auto max-w-xl">
          <div class="float absolute -left-1 top-2 z-10 grid h-16 w-16 place-items-center rounded-2xl border border-white bg-white text-3xl shadow-glow">✦</div>
          <div class="rounded-[2.5rem] bg-gradient-to-br from-brand-100 via-white to-brand-200 p-5 shadow-soft">
            <div class="rounded-[2rem] border border-white bg-white/80 p-4 shadow-inner">
              <div class="mb-4 flex items-center justify-between"><div class="flex gap-1.5"><i class="h-2.5 w-2.5 rounded-full bg-rose-400"></i><i class="h-2.5 w-2.5 rounded-full bg-yellow-400"></i><i class="h-2.5 w-2.5 rounded-full bg-green-400"></i></div><span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-bold text-brand-600">Pinaweb Studio</span></div>
              <div class="grid gap-3 sm:grid-cols-[1.15fr_.85fr]">
                <div class="rounded-2xl bg-brand-900 p-4 text-white"><div class="mb-7 flex items-center justify-between text-xs"><span>داشبورد پروژه</span><span class="text-brand-200">•••</span></div><div class="flex items-end gap-2"><div class="h-12 flex-1 rounded-t-lg bg-brand-400"></div><div class="h-20 flex-1 rounded-t-lg bg-brand-300"></div><div class="h-16 flex-1 rounded-t-lg bg-brand-500"></div><div class="h-28 flex-1 rounded-t-lg bg-violet-300"></div><div class="h-20 flex-1 rounded-t-lg bg-brand-400"></div></div><div class="mt-3 flex justify-between text-[9px] text-brand-200"><span>طراحی</span><span>توسعه</span><span>رشد</span></div></div>
                <div class="grid gap-3"><div class="rounded-2xl bg-brand-50 p-4"><span class="text-xs text-brand-600">ایده‌های تازه</span><div class="mt-3 text-3xl font-black text-brand-700">∞</div><div class="mt-1 h-1.5 rounded-full bg-brand-200"><div class="h-full w-4/5 rounded-full bg-brand-600"></div></div></div><div class="rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 p-4 text-white"><div class="text-2xl">⌘</div><p class="mt-2 text-xs font-bold">ساختن تجربه‌های بهتر</p></div></div>
              </div>
            </div>
          </div>
          <div class="float absolute -bottom-5 right-5 grid h-14 w-14 place-items-center rounded-2xl bg-lime text-2xl text-brand-900 shadow-lg" style="animation-delay:1s">⌁</div>
        </div>
      </div>
      <div class="order-1 text-center md:order-2 md:text-right">
        <span class="inline-flex items-center gap-2 rounded-full bg-brand-100 px-4 py-2 text-xs font-bold text-brand-700"><span class="h-2 w-2 rounded-full bg-brand-500"></span> درباره پیناوب</span>
        <h1 class="mt-6 text-3xl font-black leading-[1.6] text-ink sm:text-4xl lg:text-5xl">ما کی هستیم؟<br><span class="text-brand-600">تیمی از ایده‌ها، برای ساختن آینده</span></h1>
        <p class="mx-auto mt-5 max-w-xl text-sm leading-8 text-slate-600 md:mx-0">ما در پیناوب، تیمی جوان و خلاق از علاقه‌مندان دنیای فناوری هستیم؛ کنار هم جمع شده‌ایم تا با ترکیب برنامه‌نویسی، طراحی و نگاه کسب‌وکاری، ایده‌ها را به تجربه‌هایی کاربردی و ماندگار تبدیل کنیم.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3 md:justify-start"><a href="#story" class="rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white shadow-glow transition hover:-translate-y-1">بیشتر درباره ما <span class="mr-2">←</span></a><a href="#team" class="rounded-full border border-brand-200 bg-white px-6 py-3 text-sm font-bold text-brand-700 transition hover:bg-brand-50">آشنایی با تیم</a></div>
      </div>
    </section>

    <!-- Values cards -->
    <section id="values" class="mx-auto max-w-7xl px-5 pb-16">
      <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        <article class="group flex items-center gap-4 rounded-2xl border border-brand-100/80 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:shadow-glow"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-2xl text-brand-700">🚀</span><div><h3 class="font-extrabold">نوآوری و خلاقیت</h3><p class="mt-1 text-xs leading-6 text-slate-500">با ایده‌های تازه، مسیرهای تازه می‌سازیم.</p></div></article>
        <article class="group flex items-center gap-4 rounded-2xl border border-brand-100/80 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:shadow-glow"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-2xl text-brand-700">👥</span><div><h3 class="font-extrabold">تیم متخصص</h3><p class="mt-1 text-xs leading-6 text-slate-500">با همکاری و یادگیری، بهتر نتیجه می‌گیریم.</p></div></article>
        <article class="group flex items-center gap-4 rounded-2xl border border-brand-100/80 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:shadow-glow"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-2xl text-brand-700">💎</span><div><h3 class="font-extrabold">کیفیت در کار</h3><p class="mt-1 text-xs leading-6 text-slate-500">کیفیت، بخشی از تعهد ما به شماست.</p></div></article>
        <article class="group flex items-center gap-4 rounded-2xl border border-brand-100/80 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:shadow-glow"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-2xl text-brand-700">🤝</span><div><h3 class="font-extrabold">همراهی بلندمدت</h3><p class="mt-1 text-xs leading-6 text-slate-500">موفقیت شما، بخشی از موفقیت ماست.</p></div></article>
        <article class="group flex items-center gap-4 rounded-2xl border border-brand-100/80 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:shadow-glow"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-2xl text-brand-700">⚡</span><div><h3 class="font-extrabold">پاسخ‌گویی سریع</h3><p class="mt-1 text-xs leading-6 text-slate-500">شفاف، منظم و در دسترس کنار شما هستیم.</p></div></article>
        <article class="group flex items-center gap-4 rounded-2xl border border-brand-100/80 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:shadow-glow"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-2xl text-brand-700">📈</span><div><h3 class="font-extrabold">رشد و پیشرفت</h3><p class="mt-1 text-xs leading-6 text-slate-500">همیشه به دنبال بهتر شدن هستیم.</p></div></article>
      </div>
    </section>

    <!-- Stats -->
    <section class="mx-auto max-w-7xl px-5 pb-16">
      <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-l from-brand-900 via-[#26185c] to-[#39218d] px-6 py-9 text-white shadow-glow sm:px-10">
        <div class="absolute -left-12 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div><div class="absolute bottom-0 right-1/3 h-40 w-40 rounded-full bg-brand-500/20 blur-3xl"></div>
        <div class="relative grid items-center gap-8 md:grid-cols-[.8fr_1.2fr]"><div><span class="text-xs font-bold text-brand-200">با هم، رو به جلو</span><h2 class="mt-3 text-2xl font-black">آمار و دستاوردهای ما</h2><p class="mt-3 max-w-sm text-sm leading-7 text-brand-100/80">هر پروژه برای ما فرصتی تازه برای یادگیری، رشد و خلق ارزش است.</p></div><div class="grid grid-cols-2 gap-5 sm:grid-cols-4"><div class="text-center"><div class="text-3xl">👨‍💻</div><strong class="mt-2 block text-3xl font-black">۱۰+</strong><span class="mt-1 block text-xs text-brand-100">عضو تیم</span></div><div class="text-center"><div class="text-3xl">⏳</div><strong class="mt-2 block text-3xl font-black">۳+</strong><span class="mt-1 block text-xs text-brand-100">سال تجربه</span></div><div class="text-center"><div class="text-3xl">🤝</div><strong class="mt-2 block text-3xl font-black">۱۰۰+</strong><span class="mt-1 block text-xs text-brand-100">مشتری راضی</span></div><div class="text-center"><div class="text-3xl">🏆</div><strong class="mt-2 block text-3xl font-black">۵۰+</strong><span class="mt-1 block text-xs text-brand-100">پروژه موفق</span></div></div></div>
      </div>
      <p class="mt-3 text-center text-[11px] text-slate-400">اعداد این بخش نمونه هستند؛ قبل از انتشار با آمار واقعی پیناوب جایگزین شوند.</p>
    </section>

    <!-- Story -->
    <section id="story" class="mx-auto grid max-w-7xl items-center gap-10 px-5 pb-20 md:grid-cols-2">
      <div class="relative"><div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-brand-100"></div><div class="relative overflow-hidden rounded-[2rem] border-8 border-white bg-gradient-to-br from-brand-100 to-brand-200 p-5 shadow-soft"><div class="flex min-h-[290px] flex-col justify-between rounded-[1.5rem] bg-gradient-to-br from-[#eee9ff] via-white to-[#d7caff] p-6"><div class="flex items-center justify-between"><span class="rounded-full bg-white/80 px-3 py-1 text-xs font-bold text-brand-700">Pinaweb Team</span><span class="text-3xl text-brand-500">✦</span></div><div class="mx-auto grid h-32 w-32 place-items-center rounded-[2rem] bg-gradient-to-br from-brand-500 to-brand-800 text-7xl font-black text-white shadow-glow">P</div><div class="text-center"><p class="text-xl font-black text-brand-900">ایده‌ها را به واقعیت تبدیل می‌کنیم</p><p class="mt-2 text-xs text-slate-500">طراحی · توسعه · رشد کسب‌وکار</p></div></div></div><div class="absolute -bottom-4 left-7 rounded-2xl bg-lime px-5 py-3 text-sm font-black text-brand-900 shadow-lg">با هم می‌سازیم ✦</div></div>
      <div><span class="rounded-full bg-brand-100 px-4 py-2 text-xs font-bold text-brand-700">داستان ما</span><h2 class="mt-5 text-3xl font-black leading-relaxed">از یک ایده تا <span class="text-brand-600">یک تیم حرفه‌ای</span></h2><p class="mt-5 text-sm leading-8 text-slate-600">پیناوب با یک باور ساده شکل گرفت: هر کسب‌وکار شایسته یک تجربه دیجیتال خوب است. ما مسیرمان را با علاقه به تکنولوژی و اشتیاق حل مسئله شروع کردیم و قدم‌به‌قدم کنار هم رشد کردیم.</p><p class="mt-3 text-sm leading-8 text-slate-600">امروز تلاش می‌کنیم با شناخت نیازهای واقعی کسب‌وکارها، راهکارهایی متناسب ارائه دهیم؛ از طراحی و توسعه وب‌سایت تا همراهی در مسیر رشد و تصمیم‌گیری‌های دیجیتال.</p><a href="#contact" class="mt-7 inline-flex rounded-full bg-brand-700 px-6 py-3 text-sm font-bold text-white transition hover:-translate-y-1 hover:bg-brand-600">بیشتر با ما آشنا شوید ←</a></div>
    </section>

    <!-- Team -->
    <section id="team" class="mx-auto max-w-7xl px-5 pb-20">
      <div class="mx-auto mb-9 max-w-xl text-center"><span class="rounded-full bg-brand-100 px-4 py-2 text-xs font-bold text-brand-700">آدم‌های پشت ایده‌ها</span><h2 class="mt-5 text-3xl font-black">تیم حرفه‌ای <span class="text-brand-600">پیناوب</span></h2><p class="mt-3 text-sm leading-7 text-slate-500">ما در کنار هم، برای ساختن آینده‌ای بهتر تلاش می‌کنیم.</p></div>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="rounded-3xl border border-brand-100 bg-white p-6 text-center shadow-soft transition hover:-translate-y-2 hover:shadow-glow"><div class="mx-auto grid h-24 w-24 place-items-center rounded-full border-4 border-brand-100 bg-gradient-to-br from-brand-200 to-brand-500 text-3xl text-white">👨🏻‍💻</div><h3 class="mt-4 font-black">امیر اسدی</h3><p class="mt-1 text-xs text-slate-500">توسعه‌دهنده ارشد</p><div class="mt-4 flex justify-center gap-3 text-sm font-bold text-brand-600"><a href="#contact" aria-label="گیت‌هاب امیر">GH</a><a href="#contact" aria-label="لینکدین امیر">in</a></div></article>
        <article class="rounded-3xl border border-brand-100 bg-white p-6 text-center shadow-soft transition hover:-translate-y-2 hover:shadow-glow"><div class="mx-auto grid h-24 w-24 place-items-center rounded-full border-4 border-brand-100 bg-gradient-to-br from-brand-200 to-brand-500 text-3xl text-white">👨🏻‍🎨</div><h3 class="mt-4 font-black">عضو تیم</h3><p class="mt-1 text-xs text-slate-500">طراح رابط کاربری</p><div class="mt-4 flex justify-center gap-3 text-sm font-bold text-brand-600"><a href="#contact">GH</a><a href="#contact">in</a></div></article>
        <article class="rounded-3xl border border-brand-100 bg-white p-6 text-center shadow-soft transition hover:-translate-y-2 hover:shadow-glow"><div class="mx-auto grid h-24 w-24 place-items-center rounded-full border-4 border-brand-100 bg-gradient-to-br from-brand-200 to-brand-500 text-3xl text-white">👨🏻‍💻</div><h3 class="mt-4 font-black">عضو تیم</h3><p class="mt-1 text-xs text-slate-500">توسعه‌دهنده بک‌اند</p><div class="mt-4 flex justify-center gap-3 text-sm font-bold text-brand-600"><a href="#contact">GH</a><a href="#contact">in</a></div></article>
        <article class="rounded-3xl border border-brand-100 bg-white p-6 text-center shadow-soft transition hover:-translate-y-2 hover:shadow-glow"><div class="mx-auto grid h-24 w-24 place-items-center rounded-full border-4 border-brand-100 bg-gradient-to-br from-brand-200 to-brand-500 text-3xl text-white">👩🏻‍💼</div><h3 class="mt-4 font-black">عضو تیم</h3><p class="mt-1 text-xs text-slate-500">مشاور کسب‌وکار</p><div class="mt-4 flex justify-center gap-3 text-sm font-bold text-brand-600"><a href="#contact">GH</a><a href="#contact">in</a></div></article>
      </div>
      <p class="mt-4 text-center text-xs text-slate-400">نام‌ها، تصاویر و سمت‌ها را با اطلاعات واقعی اعضای تیم جایگزین کن.</p>
    </section>

    <!-- CTA -->
    <section id="contact" class="mx-auto max-w-7xl px-5 pb-16"><div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-l from-brand-900 to-[#39218d] px-6 py-9 text-center text-white shadow-glow sm:px-12 md:flex md:items-center md:justify-between md:text-right"><div class="absolute -left-8 -top-14 h-48 w-48 rounded-full border-[25px] border-white/5"></div><div class="relative"><h2 class="text-2xl font-black">بیایید با هم شروع کنیم!</h2><p class="mt-2 text-sm leading-7 text-brand-100">یک ایده در ذهن دارید؟ خوشحال می‌شویم درباره‌اش با شما صحبت کنیم.</p></div><a href="mailto:hello@pinaweb.ir" class="relative mt-6 inline-flex rounded-full bg-lime px-7 py-3 text-sm font-black text-brand-900 transition hover:-translate-y-1 hover:shadow-lg md:mt-0">تماس با ما ←</a></div></section>

    <!-- FAQ -->
    <section id="faq" class="mx-auto grid max-w-7xl items-center gap-8 px-5 pb-20 md:grid-cols-[.7fr_1.3fr]">
      <div class="text-center md:text-right"><div class="mx-auto grid h-44 w-44 place-items-center rounded-full bg-gradient-to-br from-brand-100 to-brand-200 text-8xl text-brand-600 shadow-inner md:mx-0">؟</div><span class="mt-5 inline-block rounded-full bg-brand-100 px-4 py-2 text-xs font-bold text-brand-700">سوالات متداول</span><h2 class="mt-3 text-2xl font-black">پرسش‌های متداول</h2><p class="mt-2 text-sm leading-7 text-slate-500">پاسخ چند سوالی که ممکن است درباره پیناوب داشته باشید.</p></div>
      <div class="space-y-3">
        <div class="faq-item rounded-2xl border border-brand-100 bg-white shadow-soft"><button class="faq-toggle flex w-full items-center justify-between gap-4 p-5 text-right text-sm font-bold" aria-expanded="false"><span>چطور می‌توانم با پیناوب همکاری کنم؟</span><span class="faq-plus text-xl text-brand-600">＋</span></button><p class="faq-content px-5 pb-5 text-sm leading-7 text-slate-500">از طریق بخش تماس با ما، نیاز یا ایده خود را برایمان ارسال کنید تا در اولین فرصت با شما ارتباط بگیریم.</p></div>
        <div class="faq-item rounded-2xl border border-brand-100 bg-white shadow-soft"><button class="faq-toggle flex w-full items-center justify-between gap-4 p-5 text-right text-sm font-bold" aria-expanded="false"><span>آیا امکان طراحی سایت اختصاصی وجود دارد؟</span><span class="faq-plus text-xl text-brand-600">＋</span></button><p class="faq-content px-5 pb-5 text-sm leading-7 text-slate-500">بله، راهکار و طراحی پروژه با توجه به نیازها و اهداف هر کسب‌وکار بررسی و پیشنهاد می‌شود.</p></div>
        <div class="faq-item rounded-2xl border border-brand-100 bg-white shadow-soft"><button class="faq-toggle flex w-full items-center justify-between gap-4 p-5 text-right text-sm font-bold" aria-expanded="false"><span>پیناوب چه خدماتی ارائه می‌دهد؟</span><span class="faq-plus text-xl text-brand-600">＋</span></button><p class="faq-content px-5 pb-5 text-sm leading-7 text-slate-500">خدمات ما می‌تواند شامل طراحی و توسعه وب‌سایت و مشاوره در مسیر دیجیتال کسب‌وکار باشد.</p></div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-brand-900 px-5 pb-5 pt-12 text-white">
    <div class="mx-auto grid max-w-7xl gap-10 sm:grid-cols-2 lg:grid-cols-4">
      <div><a href="#home" class="flex items-center gap-2 text-2xl font-black"><span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500">P</span> پیناوب</a><p class="mt-4 max-w-xs text-xs leading-7 text-brand-100/70">با پیناوب، ایده‌هایتان را به دنیای دیجیتال بیاورید. همراه شما در مسیر ساختن و رشد کردن.</p><div class="mt-4 flex gap-3 text-sm"><a class="grid h-9 w-9 place-items-center rounded-full bg-white/10 hover:bg-brand-600" href="#contact">in</a><a class="grid h-9 w-9 place-items-center rounded-full bg-white/10 hover:bg-brand-600" href="#contact">✈</a><a class="grid h-9 w-9 place-items-center rounded-full bg-white/10 hover:bg-brand-600" href="#contact">◎</a></div></div>
      <div><h3 class="font-extrabold">لینک‌های سریع</h3><ul class="mt-4 space-y-3 text-xs text-brand-100/70"><li><a class="hover:text-white" href="#home">خانه</a></li><li><a class="hover:text-white" href="#story">درباره ما</a></li><li><a class="hover:text-white" href="#team">تیم ما</a></li><li><a class="hover:text-white" href="#faq">سوالات متداول</a></li></ul></div>
      <div><h3 class="font-extrabold">خدمات ما</h3><ul class="mt-4 space-y-3 text-xs text-brand-100/70"><li>طراحی وب‌سایت</li><li>برنامه‌نویسی وب</li><li>مشاوره کسب‌وکار</li><li>پشتیبانی و توسعه</li></ul></div>
      <div><h3 class="font-extrabold">با ما در ارتباط باشید</h3><p class="mt-4 text-xs leading-7 text-brand-100/70">برای دریافت مشاوره و شروع یک همکاری تازه، پیام خود را برای ما بفرستید.</p><a href="mailto:hello@pinaweb.ir" class="mt-4 inline-flex rounded-full bg-brand-500 px-5 py-2.5 text-xs font-bold hover:bg-brand-400">ارسال پیام</a></div>
    </div>
    <div class="mx-auto mt-10 max-w-7xl border-t border-white/10 pt-5 text-center text-[11px] text-brand-100/50">© تمامی حقوق این وب‌سایت متعلق به پیناوب است.</div>
  </footer>

  <script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn.addEventListener('click', () => {
      const isOpen = !mobileMenu.classList.contains('hidden');
      mobileMenu.classList.toggle('hidden');
      menuBtn.setAttribute('aria-expanded', String(!isOpen));
    });
    mobileMenu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      mobileMenu.classList.add('hidden');
      menuBtn.setAttribute('aria-expanded', 'false');
    }));
    document.querySelectorAll('.faq-toggle').forEach(button => {
      button.addEventListener('click', () => {
        const item = button.closest('.faq-item');
        const isOpen = item.classList.contains('active');
        document.querySelectorAll('.faq-item').forEach(faq => {
          faq.classList.remove('active');
          faq.querySelector('button').setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          item.classList.add('active');
          button.setAttribute('aria-expanded', 'true');
        }
      });
    });
  </script>
</body>
</html>
