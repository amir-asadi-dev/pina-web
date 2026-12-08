<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>درباره ما - پینا وب</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#f6f5ff] font-['Vazirmatn',Tahoma,sans-serif] text-[#25235f] antialiased">

  <!-- Header -->
  <header class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-5 sm:px-6">
    <a href="#" class="text-2xl font-extrabold text-[#25235f]">پینا<span class="text-[#6d5bd0]">وب</span></a>

    <nav class="hidden gap-7 text-[15px] font-medium md:flex">
      <a href="#">خانه</a>
      <a href="#">خدمات</a>
      <a href="#">نمونه کارها</a>
      <a href="#" class="font-bold text-[#6d5bd0]">درباره ما</a>
      <a href="#">تماس با ما</a>
    </nav>

    <a href="#" class="hidden rounded-2xl bg-[#25235f] px-6 py-3 text-sm font-bold text-white md:inline-block">مشاوره رایگان</a>

    <!-- منوی موبایل بدون جاوااسکریپت -->
    <details class="relative md:hidden">
      <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-xl bg-white shadow" aria-label="منو">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
      </summary>
      <div class="absolute left-0 z-10 mt-2 flex w-56 flex-col gap-1 rounded-2xl bg-white p-3 text-[15px] shadow-xl">
        <a href="#" class="rounded-lg px-3 py-2 hover:bg-[#f6f5ff]">خانه</a>
        <a href="#" class="rounded-lg px-3 py-2 hover:bg-[#f6f5ff]">خدمات</a>
        <a href="#" class="rounded-lg px-3 py-2 hover:bg-[#f6f5ff]">نمونه کارها</a>
        <a href="#" class="rounded-lg px-3 py-2 font-bold text-[#6d5bd0]">درباره ما</a>
        <a href="#" class="rounded-lg px-3 py-2 hover:bg-[#f6f5ff]">تماس با ما</a>
        <a href="#" class="mt-1 rounded-xl bg-[#25235f] px-3 py-3 text-center font-bold text-white">مشاوره رایگان</a>
      </div>
    </details>
  </header>

  <main>
    <!-- Hero -->
    <section class="mx-auto grid max-w-6xl items-center gap-10 px-4 pb-14 pt-6 sm:px-6 md:pb-20 lg:grid-cols-2 lg:gap-12">
      <div class="flex flex-col gap-5">
        <span class="self-start rounded-full bg-[#e9e5ff] px-4 py-1.5 text-sm font-bold text-[#4b3fb0]">درباره پینا وب</span>
        <h1 class="text-3xl font-extrabold leading-[1.6] sm:text-4xl lg:text-5xl">
          ما کنار کسب‌وکارها می‌مانیم تا
          <span class="rounded-xl bg-[#c8f21d] px-2.5">هوشمندانه</span> رشد کنند
        </h1>
        <p class="text-base leading-8 text-[#4a4a6a] sm:text-lg">
          پینا وب یک تیم طراحی و توسعه وب است که کسب‌وکارهای کوچک و استارتاپ‌ها را از اولین سایت تا رشد پایدار همراهی می‌کند. [توضیح کوتاه درباره سال تأسیس و تیم شما]
        </p>
        <div class="flex flex-col gap-3 sm:flex-row">
          <a href="#" class="rounded-2xl bg-[#c8f21d] px-7 py-3.5 text-center text-[15px] font-extrabold text-[#25235f]">درخواست مشاوره</a>
          <a href="#" class="rounded-2xl bg-white px-7 py-3.5 text-center text-[15px] font-bold shadow">مشاهده نمونه کارها</a>
        </div>
      </div>

      <div class="relative h-72 overflow-hidden rounded-[2rem] bg-[#25235f] sm:h-80 lg:h-[360px]">
        <div class="absolute -left-12 -top-16 h-60 w-60 rounded-full bg-[#6d5bd0] opacity-70"></div>
        <div class="absolute bottom-10 right-10 h-28 w-28 rounded-full bg-[#c8f21d]"></div>
        <div class="absolute inset-x-12 inset-y-14 flex flex-col gap-3 rounded-2xl bg-white p-5 sm:inset-x-16">
          <div class="h-3.5 w-2/5 rounded-lg bg-[#e9e5ff]"></div>
          <div class="flex-1 rounded-xl bg-[#f6f5ff]"></div>
          <div class="h-3.5 w-3/4 rounded-lg bg-[#e9e5ff]"></div>
        </div>
        <p class="absolute bottom-4 left-5 text-sm font-bold text-white">[تصویر تیم یا فضای کار]</p>
      </div>
    </section>

    <!-- Stats -->
    <section class="mx-auto grid max-w-6xl grid-cols-2 gap-4 px-4 pb-14 sm:px-6 md:pb-20 lg:grid-cols-4 lg:gap-5">
      <div class="flex flex-col items-center gap-1 rounded-2xl bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
        <span class="text-3xl font-extrabold text-[#6d5bd0] sm:text-4xl">[عدد]</span>
        <span class="text-[15px] text-[#4a4a6a]">پروژه موفق</span>
      </div>
      <div class="flex flex-col items-center gap-1 rounded-2xl bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
        <span class="text-3xl font-extrabold text-[#6d5bd0] sm:text-4xl">[عدد]</span>
        <span class="text-[15px] text-[#4a4a6a]">مشتری راضی</span>
      </div>
      <div class="flex flex-col items-center gap-1 rounded-2xl bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
        <span class="text-3xl font-extrabold text-[#6d5bd0] sm:text-4xl">[عدد]</span>
        <span class="text-[15px] text-[#4a4a6a]">سال تجربه</span>
      </div>
      <div class="flex flex-col items-center gap-1 rounded-2xl bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
        <span class="text-3xl font-extrabold text-[#6d5bd0] sm:text-4xl">[عدد]</span>
        <span class="text-[15px] text-[#4a4a6a]">عضو تیم</span>
      </div>
    </section>

    <!-- Mission & Vision -->
    <section class="mx-auto grid max-w-6xl gap-5 px-4 pb-14 sm:px-6 md:grid-cols-2 md:pb-20">
      <div class="flex flex-col gap-3 rounded-[1.75rem] bg-[#25235f] p-7 text-white sm:p-10">
        <span class="text-sm font-extrabold text-[#c8f21d]">ماموریت ما</span>
        <h2 class="text-2xl font-bold leading-relaxed sm:text-[28px]">سایت‌سازی که واقعاً به فروش کمک می‌کند</h2>
        <p class="leading-8 text-[#dcd9ff]">می‌خواهیم دسترسی به یک وب‌سایت حرفه‌ای برای هر کسب‌وکاری ساده و مقرون‌به‌صرفه باشد. [متن ماموریت خود را اینجا بنویسید]</p>
      </div>
      <div class="flex flex-col gap-3 rounded-[1.75rem] bg-white p-7 shadow-md shadow-[#25235f]/10 sm:p-10">
        <span class="text-sm font-extrabold text-[#6d5bd0]">چشم‌انداز</span>
        <h2 class="text-2xl font-bold leading-relaxed sm:text-[28px]">شریک رشد دیجیتال کسب‌وکارهای ایرانی</h2>
        <p class="leading-8 text-[#4a4a6a]">[متن چشم‌انداز خود را اینجا بنویسید]</p>
      </div>
    </section>

    <!-- Values -->
    <section class="mx-auto max-w-6xl px-4 pb-14 sm:px-6 md:pb-20">
      <h2 class="text-2xl font-extrabold sm:text-3xl">ارزش‌هایی که به آن‌ها پایبندیم</h2>
      <p class="mb-7 mt-2 text-[#4a4a6a]">اصولی که در هر پروژه همراه ماست</p>
      <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col gap-3 rounded-[1.25rem] bg-white p-7 shadow-md shadow-[#25235f]/10">
          <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#c8f21d] text-lg font-extrabold">۱</div>
          <h3 class="text-lg font-bold">شفافیت</h3>
          <p class="text-[15px] leading-8 text-[#4a4a6a]">هزینه، زمان‌بندی و نتیجه کار از ابتدا روشن است.</p>
        </div>
        <div class="flex flex-col gap-3 rounded-[1.25rem] bg-white p-7 shadow-md shadow-[#25235f]/10">
          <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#c8f21d] text-lg font-extrabold">۲</div>
          <h3 class="text-lg font-bold">نتیجه‌محوری</h3>
          <p class="text-[15px] leading-8 text-[#4a4a6a]">طراحی را برای جذب مشتری و افزایش فروش انجام می‌دهیم.</p>
        </div>
        <div class="flex flex-col gap-3 rounded-[1.25rem] bg-white p-7 shadow-md shadow-[#25235f]/10">
          <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#c8f21d] text-lg font-extrabold">۳</div>
          <h3 class="text-lg font-bold">پشتیبانی همراه</h3>
          <p class="text-[15px] leading-8 text-[#4a4a6a]">بعد از تحویل پروژه هم کنار شما هستیم.</p>
        </div>
        <div class="flex flex-col gap-3 rounded-[1.25rem] bg-white p-7 shadow-md shadow-[#25235f]/10">
          <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#c8f21d] text-lg font-extrabold">۴</div>
          <h3 class="text-lg font-bold">یادگیری مداوم</h3>
          <p class="text-[15px] leading-8 text-[#4a4a6a]">همیشه با ابزارها و روش‌های روز پیش می‌رویم.</p>
        </div>
      </div>
    </section>

    <!-- Team -->
    <section class="mx-auto max-w-6xl px-4 pb-14 sm:px-6 md:pb-20">
      <h2 class="mb-7 text-2xl font-extrabold sm:text-3xl">تیم پینا وب</h2>
      <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-5">
        <div class="flex flex-col items-center gap-2 rounded-[1.25rem] bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
          <div class="h-24 w-24 rounded-full bg-[#e9e5ff]"></div>
          <h3 class="text-lg font-bold">[نام]</h3>
          <p class="text-[15px] text-[#4a4a6a]">[سمت]</p>
        </div>
        <div class="flex flex-col items-center gap-2 rounded-[1.25rem] bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
          <div class="h-24 w-24 rounded-full bg-[#e9e5ff]"></div>
          <h3 class="text-lg font-bold">[نام]</h3>
          <p class="text-[15px] text-[#4a4a6a]">[سمت]</p>
        </div>
        <div class="flex flex-col items-center gap-2 rounded-[1.25rem] bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
          <div class="h-24 w-24 rounded-full bg-[#e9e5ff]"></div>
          <h3 class="text-lg font-bold">[نام]</h3>
          <p class="text-[15px] text-[#4a4a6a]">[سمت]</p>
        </div>
        <div class="flex flex-col items-center gap-2 rounded-[1.25rem] bg-white p-6 text-center shadow-md shadow-[#25235f]/10">
          <div class="h-24 w-24 rounded-full bg-[#e9e5ff]"></div>
          <h3 class="text-lg font-bold">[نام]</h3>
          <p class="text-[15px] text-[#4a4a6a]">[سمت]</p>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="mx-auto max-w-6xl px-4 pb-14 sm:px-6 md:pb-20">
      <div class="flex flex-col gap-6 rounded-[1.75rem] bg-[#25235f] p-7 sm:p-10 md:flex-row md:items-center md:justify-between lg:px-12">
        <div class="flex flex-col gap-2">
          <h2 class="text-xl font-bold leading-relaxed text-white sm:text-[28px]">آماده‌اید کسب‌وکارتان را آنلاین رشد دهید؟</h2>
          <p class="text-[#dcd9ff]">یک مشاوره رایگان بگیرید و مسیر را با هم بسنجیم.</p>
        </div>
        <a href="#" class="rounded-2xl bg-[#c8f21d] px-8 py-3.5 text-center text-[15px] font-extrabold text-[#25235f]">شروع مشاوره رایگان</a>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="mx-auto flex max-w-6xl flex-col gap-3 px-4 pb-8 text-sm text-[#4a4a6a] sm:flex-row sm:justify-between sm:px-6">
    <span>© پینا وب - تمام حقوق محفوظ است</span>
    <span>[تلفن] · [ایمیل]</span>
  </footer>

</body>
</html>
