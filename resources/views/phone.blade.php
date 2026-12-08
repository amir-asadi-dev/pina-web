<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
  <title>Document</title>
</head>
</html>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            background: #faf9ff;
            color: #201744;
            overflow-x: hidden;
        }

        .container {
            width: 92%;
            max-width: 1250px;
            margin: auto;
        }

        .purple {
            color: #6034df;
        }

        .card {
            background: white;
            border: 1px solid #f0edf8;
            border-radius: 24px;
            box-shadow: 0 8px 25px rgba(73, 42, 150, .07);
        }

        .section-space {
            margin-top: 45px;
        }

        /* HERO */

        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 35px;
            margin-top: 30px;
            min-height: 300px;
        }

        .hero-content {
            padding: 15px;
        }

        .hero-label {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #6034df;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .hero-content h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.8;
        }

        .hero-content h1 span {
            color: #6034df;
        }

        .hero-content p {
            color: #77718d;
            font-size: 15px;
            line-height: 2.5;
            margin-top: 15px;
        }

        .hero-line {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 15px;
        }

        .hero-line span:first-child {
            width: 45px;
            height: 4px;
            border-radius: 5px;
            background: #6034df;
        }

        .hero-line span:last-child {
            width: 6px;
            height: 6px;
            background: #6034df;
            border-radius: 50%;
        }

        /* HERO IMAGE */

        .hero-art {
            height: 300px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-bg-circle {
            position: absolute;
            width: 280px;
            height: 280px;
            background: #eee8ff;
            border-radius: 50%;
        }

        .phone {
            width: 150px;
            height: 260px;
            border: 9px solid #4b25ae;
            border-radius: 32px;
            background: white;
            transform: rotate(-11deg);
            box-shadow: 8px 15px 25px rgba(50, 20, 130, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .phone::before {
            content: '';
            position: absolute;
            top: 0;
            width: 65px;
            height: 13px;
            background: #4b25ae;
            border-radius: 0 0 12px 12px;
        }

        .phone-call {
            width: 82px;
            height: 82px;
            background: linear-gradient(140deg, #8155f5, #4820cb);
            color: white;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px #c5b5f5;
        }

        .chat-bubble {
            width: 95px;
            height: 72px;
            background: #f0ebff;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow: 0 8px 18px rgba(80, 40, 150, .1);
            position: absolute;
            z-index: 3;
        }

        .chat-bubble span {
            width: 11px;
            height: 11px;
            background: #6034df;
            border-radius: 50%;
        }

        .bubble-one {
            left: 3%;
            top: 45%;
        }

        .bubble-two {
            right: 3%;
            top: 42%;
        }

        .plane {
            position: absolute;
            right: 15%;
            bottom: 0;
            color: #6034df;
            transform: rotate(-10deg);
        }

        /* CONTACT CARDS */

        .contact-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .info-card {
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .info-icon {
            width: 55px;
            height: 55px;
            min-width: 55px;
            border-radius: 50%;
            background: #f0ebff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6034df;
        }

        .info-content {
            flex: 1;
            min-width: 0;
        }

        .info-content h3 {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .info-content p {
            font-size: 12px;
            color: #858097;
            white-space: nowrap;
        }

        /* FORM */

        .form-card {
            padding: 35px;
            position: relative;
            width: 100%;
        }

        .form-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0ebff;
            color: #6034df;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .form-header h2 {
            font-size: 21px;
            font-weight: 800;
            margin-top: 15px;
        }

        .form-header p {
            color: #858097;
            font-size: 13px;
            margin-top: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .input-wrapper {
            position: relative;
            min-width: 0;
        }

        .input-wrapper.full {
            grid-column: span 2;
        }

        .form-input {
            width: 100%;
            height: 53px;
            border: 1px solid #eae6f2;
            border-radius: 14px;
            padding: 0 45px 0 15px;
            outline: none;
            background: white;
            color: #201744;
            font-size: 13px;
            transition: .3s;
        }

        .form-input:focus,
        .form-textarea:focus {
            border-color: #7044e8;
            box-shadow: 0 0 0 3px rgba(112, 68, 232, .08);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: #9c96ad;
        }

        .input-icon {
            position: absolute;
            right: 14px;
            top: 15px;
            color: #a59bc4;
            pointer-events: none;
        }

        .form-textarea {
            width: 100%;
            height: 115px;
            border: 1px solid #eae6f2;
            border-radius: 14px;
            padding: 17px 45px 15px 15px;
            outline: none;
            resize: vertical;
            font-size: 13px;
            transition: .3s;
        }

        .form-button {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(120deg, #281858, #160b40);
            color: white;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            cursor: pointer;
            transition: .3s;
            margin-top: 15px;
        }

        .form-button:hover {
            opacity: .9;
            transform: translateY(-2px);
        }

        /* FAQ */

        .faq-layout {
            display: grid;
            grid-template-columns: .9fr 1fr 1fr;
            gap: 35px;
            align-items: center;
        }

        .headphone-art {
            width: 220px;
            height: 220px;
            background: #eee8ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }

        .faq-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eee8ff;
            color: #6034df;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .faq-intro h2 {
            font-size: 22px;
            line-height: 1.9;
            font-weight: 800;
            margin-top: 12px;
        }

        .faq-intro p {
            font-size: 13px;
            line-height: 2.3;
            color: #858097;
            margin-top: 10px;
        }

        .faq-item {
            background: white;
            border: 1px solid #eeeaf6;
            border-radius: 15px;
            margin-bottom: 12px;
            box-shadow: 0 5px 15px rgba(70, 39, 130, .05);
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-align: right;
            color: #201744;
        }

        .faq-arrow {
            transition: .3s;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            padding: 0 18px;
            color: #858097;
            font-size: 12px;
            line-height: 2.2;
            transition: max-height .3s ease, padding .3s ease;
        }

        .faq-item.active .faq-answer {
            max-height: 130px;
            padding: 0 18px 17px;
        }

        .faq-item.active .faq-arrow {
            transform: rotate(180deg);
        }

        /* TABLET */

        @media (max-width: 1024px) {

            .container {
                width: 94%;
            }

            .hero-content h1 {
                font-size: 27px;
            }

            .contact-info {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .contact-info .info-card:last-child {
                grid-column: span 2;
            }

            .faq-layout {
                grid-template-columns: 1fr 1fr;
                gap: 25px;
            }

            .faq-art {
                display: none;
            }

            .faq-layout > div:last-child {
                grid-column: span 2;
            }
        }

        /* MOBILE */

        @media (max-width: 767px) {

            .container {
                width: 92%;
            }

            .section-space {
                margin-top: 35px;
            }

            .hero {
                display: flex;
                flex-direction: column-reverse;
                gap: 0;
                margin-top: 15px;
            }

            .hero-content {
                width: 100%;
                padding: 5px;
                text-align: center;
            }

            .hero-label {
                justify-content: center;
                font-size: 15px;
            }

            .hero-content h1 {
                font-size: 24px;
            }

            .hero-content p {
                font-size: 13px;
                line-height: 2.3;
            }

            .hero-line {
                justify-content: center;
            }

            .hero-art {
                width: 100%;
                height: 230px;
            }

            .hero-bg-circle {
                width: 210px;
                height: 210px;
            }

            .phone {
                transform: rotate(-11deg) scale(.8);
            }

            .chat-bubble {
                transform: scale(.8);
            }

            .contact-info {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .contact-info .info-card:last-child {
                grid-column: auto;
            }

            .info-card {
                padding: 14px;
            }

            .form-card {
                width: 100%;
                padding: 24px 16px;
            }

            .form-header h2 {
                font-size: 17px;
                line-height: 1.9;
            }

            .form-header p {
                font-size: 11px;
                line-height: 2;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .input-wrapper.full {
                grid-column: auto;
            }

            .form-input {
                height: 50px;
                font-size: 12px;
            }

            .form-textarea {
                height: 115px;
                font-size: 12px;
            }

            .faq-layout {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 22px;
            }

            .faq-art {
                display: none;
            }

            .faq-intro {
                text-align: center;
            }

            .faq-intro h2 {
                font-size: 20px;
            }

            .faq-intro p {
                font-size: 12px;
            }

            .faq-items {
                width: 100%;
            }

            .faq-question {
                font-size: 12px;
                padding: 16px;
            }
        }

        /* SMALL MOBILE */

        @media (max-width: 380px) {

            .container {
                width: 94%;
            }

            .hero-content h1 {
                font-size: 21px;
            }

            .hero-content p {
                font-size: 12px;
            }

            .hero-art {
                height: 210px;
            }

            .phone {
                transform: rotate(-11deg) scale(.72);
            }

            .info-content h3 {
                font-size: 13px;
            }

            .info-content p {
                font-size: 10px;
            }

            .info-icon {
                width: 45px;
                height: 45px;
                min-width: 45px;
            }

            .form-card {
                padding: 20px 12px;
            }

            .form-header h2 {
                font-size: 15px;
            }

            .faq-intro h2 {
                font-size: 18px;
            }
        }

    </style>
</head>


<body class="bg-[#F9FAFC] pb-10 relative">

    <!-- HERO -->

    <section class="container">

        <div class="hero">

            <div class="hero-content">

                <div class="hero-label">

                    <svg width="37" height="37" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 2 11 13"/>
                        <path d="M22 2 15 22 11 13 2 9Z"/>
                    </svg>

                    تماس با ما

                </div>

                <h1>
                    همیشه در کنار <span>شما</span> هستیم!
                </h1>

                <p>
                    برای دریافت راهنمایی، پاسخ به سوالات یا هر همکاری
                    <br>
                    با ما در ارتباط باشید
                </p>

                <div class="hero-line">
                    <span></span>
                    <span></span>
                </div>

            </div>


            <div class="hero-art">

                <div class="hero-bg-circle"></div>

                <div class="phone">
                    <div class="phone-call">

                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.09 3.18 2 2 0 0 1 4.08 1h3a2 2 0 0 1 2 1.72l.3 2.8a2 2 0 0 1-.57 1.7L7 9a16 16 0 0 0 8 8l1.78-1.81a2 2 0 0 1 1.7-.57l2.8.3a2 2 0 0 1 1.72 2Z"/>
                        </svg>

                    </div>
                </div>

                <div class="chat-bubble bubble-one">
                    <span></span><span></span><span></span>
                </div>

                <div class="chat-bubble bubble-two">
                    <span></span><span></span><span></span>
                </div>

                <div class="plane">

                    <svg width="90" height="80" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22 2 2 10l8 3 3 9L22 2Zm-9 10-3-1 8-6-5 7Z"/>
                    </svg>

                </div>

            </div>

        </div>

    </section>


    <!-- CONTACT INFO -->

    <section class="container section-space">

        <div class="contact-info">

            <div class="card info-card">

                <div class="info-icon">

                    <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.09 3.18 2 2 0 0 1 4.08 1h3a2 2 0 0 1 2 1.72l.3 2.8a2 2 0 0 1-.57 1.7L7 9a16 16 0 0 0 8 8l1.78-1.81a2 2 0 0 1 1.7-.57l2.8.3a2 2 0 0 1 1.72 2Z"/>
                    </svg>

                </div>

                <div class="info-content">
                    <h3>شماره تماس</h3>
                    <p dir="ltr">021-1234 5678</p>
                </div>

            </div>


            <div class="card info-card">

                <div class="info-icon">

                    <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-10 7L2 7"/>
                    </svg>

                </div>

                <div class="info-content">
                    <h3>ایمیل ما</h3>
                    <p dir="ltr">support@digiweb.ir</p>
                </div>

            </div>


            <div class="card info-card">

                <div class="info-icon">

                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>

                </div>

                <div class="info-content">
                    <h3>ساعات پشتیبانی</h3>
                    <p>
                        <span style="color:#a9ed00">●</span>
                        همه روزه از ۹ صبح تا ۱۱ شب
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- CONTACT FORM -->

    <section class="container section-space">

        <div class="card form-card">

            <div class="form-header">

                <div class="form-badge">

                    ارسال پیام

                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 2 11 13"/>
                        <path d="M22 2 15 22 11 13 2 9Z"/>
                    </svg>

                </div>

                <h2>پیام خود را برای ما ارسال کنید</h2>

                <p>
                    در کوتاه‌ترین زمان ممکن پاسخگوی شما خواهیم بود.
                </p>

            </div>


            <form id="contactForm">

                <div class="form-grid">

                    <div class="input-wrapper">

                        <svg class="input-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-10 7L2 7"/>
                        </svg>

                        <input
                            type="email"
                            class="form-input"
                            placeholder="ایمیل شما *"
                            required
                        >

                    </div>


                    <div class="input-wrapper">

                        <svg class="input-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>

                        <input
                            type="text"
                            class="form-input"
                            placeholder="نام و نام خانوادگی *"
                            required
                        >

                    </div>


                    <div class="input-wrapper full">

                        <svg class="input-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M7 8h10M7 12h6"/>
                        </svg>

                        <select class="form-input" required>

                            <option value="">موضوع پیام *</option>
                            <option>پشتیبانی</option>
                            <option>همکاری</option>
                            <option>مشاوره</option>
                            <option>سایر موارد</option>

                        </select>

                    </div>


                    <div class="input-wrapper full">

                        <svg class="input-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
                        </svg>

                        <textarea
                            class="form-textarea"
                            placeholder="متن پیام شما *"
                            required
                        ></textarea>

                    </div>

                </div>


                <button type="submit" class="form-button">

                    ارسال پیام

                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                        <path d="M22 2 11 13"/>
                        <path d="M22 2 15 22 11 13 2 9Z"/>
                    </svg>

                </button>

            </form>

        </div>

    </section>


    <!-- FAQ -->

    <section class="container section-space">

        <div class="faq-layout">

            <div class="faq-art">

                <div class="headphone-art">

                    <svg width="180" height="180" viewBox="0 0 200 200" fill="none">

                        <path d="M30 105V87C30 48 61 17 100 17C139 17 170 48 170 87V105"
                              stroke="#5026C9" stroke-width="20" stroke-linecap="round"/>

                        <rect x="20" y="83" width="40" height="75" rx="17" fill="#6136DE"/>
                        <rect x="140" y="83" width="40" height="75" rx="17" fill="#6136DE"/>

                        <rect x="28" y="93" width="24" height="54" rx="10" fill="#8C6AF0"/>
                        <rect x="148" y="93" width="24" height="54" rx="10" fill="#8C6AF0"/>

                        <path d="M161 150C155 176 135 183 107 183H92"
                              stroke="#6136DE" stroke-width="9" stroke-linecap="round"/>

                        <circle cx="88" cy="183" r="9" fill="#6136DE"/>

                    </svg>

                </div>

            </div>


            <div class="faq-intro">

                <div class="faq-label">

                    سوالات متداول

                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M9.5 9a2.5 2.5 0 1 1 4.5 1.7c-1.2.8-2 1.3-2 3"/>
                        <path d="M12 17h.01"/>
                    </svg>

                </div>

                <h2>
                    پاسخ به سوالات متداول شما
                </h2>

                <p>
                    قبل از ارتباط با ما، ممکن است پاسخ سوال خود را در بخش
                    پرسش‌های متداول پیدا کنید.
                </p>

            </div>


            <div class="faq-items">

                <div class="faq-item">

                    <button class="faq-question">

                        چگونه می‌توانم ثبت‌نام کنم؟

                        <svg class="faq-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>

                    </button>

                    <div class="faq-answer">
                        برای ثبت‌نام کافی است از قسمت ثبت‌نام اقدام کنید و اطلاعات مورد نیاز را وارد نمایید.
                    </div>

                </div>


                <div class="faq-item">

                    <button class="faq-question">

                        آیا امکان تغییر پلن وجود دارد؟

                        <svg class="faq-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>

                    </button>

                    <div class="faq-answer">
                        بله، شما می‌توانید با توجه به نیاز خود پلن مورد نظرتان را تغییر دهید.
                    </div>

                </div>


                <div class="faq-item">

                    <button class="faq-question">

                        روش‌های پرداخت کدامند؟

                        <svg class="faq-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>

                    </button>

                    <div class="faq-answer">
                        پرداخت از طریق درگاه‌های پرداخت آنلاین و روش‌های ارائه شده در سایت امکان‌پذیر است.
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- JAVASCRIPT -->

    <script>

        // FAQ Accordion

        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(function (item) {

            const question = item.querySelector('.faq-question');

            question.addEventListener('click', function () {

                faqItems.forEach(function (otherItem) {

                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }

                });

                item.classList.toggle('active');

            });

        });


        // Contact Form Demo

        const contactForm = document.getElementById('contactForm');

        contactForm.addEventListener('submit', function (e) {

            e.preventDefault();

            alert('پیام شما با موفقیت ثبت شد.');

            contactForm.reset();

        });

    </script>
  
</body>
</html>

