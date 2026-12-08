<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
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
<body class="bg-[#F9FAFC] pb-10 relative">
    <header class="fixed container max-w-[1700px] mx-auto w-11/12 top-6 left-1/2 -translate-x-1/2 z-50 bg-white rounded-xl md:rounded-4xl flex flex-col border-1 border-zinc-200">
      <section class="relative w-full bg-white flex items-center justify-between px-5 md:px-10 py-3 rounded-xl md:rounded-t-4xl">
        <div class="flex md:hidden">
          <div onclick="Hamberger('open',this)">
              <svg class="fill-(--primary-purple)" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#000000" viewBox="0 0 256 256">
                  <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z">
                  </path>
              </svg>
          </div>
          <div class="fixed w-full -top-6.5 -right-5 sm:-right-8 z-20 transition-all ease-in duration-300 translate-x-200">
              <div class="absolute z-30 w-[80%] h-[100vh] bg-zinc-100 rounded-lg">
                  <div class="w-full h-1/12 flex items-center justify-between px-2 pt-3">
                    <div class="w-3/12 flex items-satrt justify-start">
                    </div>
                    <a href="" class="w-5/12 flex flex-col items-center justify-center">
                        <img class="max-w-29 w-29" src="./assets/img/pinalogo.png" alt=""/>
                    </a>
                    <div class="w-3/12 flex items-end justify-end">
                    </div>
                  </div>
                  <div class="w-full h-7/12 p-2 overflow-y-auto py-5">
                      <ul class="w-full flex flex-col gap-5">
                          <li class="w-full bg-(--primary-purple)/40 rounded-lg">
                              <a href="" class="w-full flex items-center justify-between p-1 text-(--primary-purple) fill-(--primary-purple)">
                                  <div class="flex items-center justify-center gap-3">
                                      <svg class="size-6 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                          <path d="M298.6 4c-6-5.3-15.1-5.3-21.2 0L5.4 244c-6.6 5.8-7.3 16-1.4 22.6s16 7.3 22.6 1.4L64 235V432c0 44.2 35.8 80 80 80H432c44.2 0 80-35.8 80-80V235l37.4 33c6.6 5.8 16.7 5.2 22.6-1.4s5.2-16.7-1.4-22.6L298.6 4zM96 432V206.7L288 37.3 480 206.7V432c0 26.5-21.5 48-48 48H368V320c0-17.7-14.3-32-32-32H240c-17.7 0-32 14.3-32 32V480H144c-26.5 0-48-21.5-48-48zm144 48V320h96V480H240z"/>
                                      </svg>
                                      <span class="text-sm text-white">خانه</span>
                                  </div>
                                  <svg class="size-3 transition-all duration-300 fill-white" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                                  </svg>
                              </a>
                          </li>
                          <li class="w-full hover:bg-(--primary-purple) rounded-lg group">
                              <a href="a" class="w-full flex items-center justify-between p-1 text-(--primary-purple) fill-(--primary-purple)">
                                  <div class="flex items-center justify-center gap-3">
                                     <svg class="size-5 fill-w(--primary-purple)group-hover:fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                         <path d="M156 32C100.6 32 48.8 46.6 27.1 53.6C10.3 59 0 74.5 0 91.1V403.5c0 26.1 24 44.2 48 40.2c19.8-3.3 54.8-7.7 100-7.7c54 0 97.5 25.5 112.5 35.6c7.5 5 16.8 8.4 27 8.4c11.5 0 21.6-4.2 29.3-9.9C330.2 460.3 369.1 436 428 436c47.7 0 80.5 4 99 7.2c23.9 4.1 49-13.8 49-40.6V91.1c0-16.5-10.3-32.1-27.1-37.5C527.2 46.6 475.4 32 420 32c-36.8 0-71.8 6.4-97.4 12.7c-12.8 3.2-23.5 6.3-30.9 8.7c-1.3 .4-2.6 .8-3.7 1.2c-1.1-.4-2.4-.8-3.7-1.2c-7.5-2.4-18.1-5.5-30.9-8.7C227.8 38.4 192.8 32 156 32zM264 97.3V417.9C238 404.2 196.8 388 148 388c-42.9 0-77.4 3.7-100 7.1V97.3C70.3 90.6 112.4 80 156 80c31.6 0 62.6 5.6 85.9 11.3c8.6 2.1 16.1 4.2 22.1 6zm48 319.2V97.3c6-1.8 13.5-3.9 22.1-6C357.4 85.6 388.4 80 420 80c43.6 0 85.7 10.6 108 17.3V394.7c-21.7-3.3-54.9-6.7-100-6.7c-51.4 0-90.8 15-116 28.6z"/>
                                     </svg>
                                     <span class="text-sm text-(--primary-purple)">خدمات</span>
                                  </div>
                                  <svg class="size-3 transition-all duration-300 fill-(--primary-purple) group-hover:fill-white rotate-90 group-hover:rotate-0" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                                  </svg>
                              </a>
                          </li>
                          <li class="w-full hover:bg-(--primary-purple) rounded-lg group">
                              <a href="" class="w-full flex items-center justify-between p-1 text-(--primary-purple) fill-(--primary-purple)">
                                  <div class="flex items-center justify-center gap-3">
                                      <svg class="size-5 fill-(--primary-purple) group-hover:fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                          <path d="M298.6 4c-6-5.3-15.1-5.3-21.2 0L5.4 244c-6.6 5.8-7.3 16-1.4 22.6s16 7.3 22.6 1.4L64 235V432c0 44.2 35.8 80 80 80H432c44.2 0 80-35.8 80-80V235l37.4 33c6.6 5.8 16.7 5.2 22.6-1.4s5.2-16.7-1.4-22.6L298.6 4zM96 432V206.7L288 37.3 480 206.7V432c0 26.5-21.5 48-48 48H368V320c0-17.7-14.3-32-32-32H240c-17.7 0-32 14.3-32 32V480H144c-26.5 0-48-21.5-48-48zm144 48V320h96V480H240z"/>
                                      </svg>
                                      <span class="text-sm text-(--primary-purple)">نمونه‌کار</span>
                                  </div>
                                  <svg class="size-3 transition-all duration-300 fill-(--primary-purple) group-hover:fill-white rotate-90 group-hover:rotate-0" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                                  </svg>
                              </a>
                          </li>
                          <li class="w-full hover:bg-(--primary-purple) rounded-lg group">
                              <a href="" class="w-full flex items-center justify-between p-1 text-(--primary-purple) fill-(--primary-purple)">
                                  <div class="flex items-center justify-center gap-3">
                                      <svg class="size-5 fill-(--primary-purple) group-hover:fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                          <path d="M298.6 4c-6-5.3-15.1-5.3-21.2 0L5.4 244c-6.6 5.8-7.3 16-1.4 22.6s16 7.3 22.6 1.4L64 235V432c0 44.2 35.8 80 80 80H432c44.2 0 80-35.8 80-80V235l37.4 33c6.6 5.8 16.7 5.2 22.6-1.4s5.2-16.7-1.4-22.6L298.6 4zM96 432V206.7L288 37.3 480 206.7V432c0 26.5-21.5 48-48 48H368V320c0-17.7-14.3-32-32-32H240c-17.7 0-32 14.3-32 32V480H144c-26.5 0-48-21.5-48-48zm144 48V320h96V480H240z"/>
                                      </svg>
                                      <span class="text-sm text-(--primary-purple)">طراحی سایت</span>
                                  </div>
                                  <svg class="size-3 transition-all duration-300 fill-(--primary-purple) group-hover:fill-white rotate-90 group-hover:rotate-0" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                                  </svg>
                              </a>
                          </li>
                          <li class="w-full hover:bg-(--primary-purple) rounded-lg group">
                              <a href="{{route('document_about')}}" class="w-full flex items-center justify-between p-1 text-(--primary-purple) fill-(--primary-purple)">
                                  <div class="flex items-center justify-center gap-3">
                                      <svg class="size-5 fill-(--primary-purple) group-hover:fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                          <path d="M365.1 32c-17.6 0-33.9 9-43.2 23.9l-45 72.1H288h80c26.5 0 48-21.5 48-48s-21.5-48-48-48h-2.9zm-130 96l-45-72.1C180.8 41 164.5 32 146.9 32H144c-26.5 0-48 21.5-48 48s21.5 48 48 48h80 11.1zM256 101l38.8-62c15.2-24.2 41.7-39 70.3-39H368c44.2 0 80 35.8 80 80c0 18-6 34.6-16 48h32c26.5 0 48 21.5 48 48v64c0 20.9-13.4 38.7-32 45.3V288 448c0 35.3-28.7 64-64 64H96c-35.3 0-64-28.7-64-64V288v-2.7C13.4 278.7 0 260.9 0 240V176c0-26.5 21.5-48 48-48H80C70 114.6 64 98 64 80C64 35.8 99.8 0 144 0h2.9c28.6 0 55.2 14.7 70.3 39L256 101zM144 160H48c-8.8 0-16 7.2-16 16v64c0 8.8 7.2 16 16 16H64 240V160H224 144zm128 0v96H448h16c8.8 0 16-7.2 16-16V176c0-8.8-7.2-16-16-16H368 288 272zM240 288H64V448c0 17.7 14.3 32 32 32H240V288zm32 192H416c17.7 0 32-14.3 32-32V288H272V480z"/>
                                      </svg>
                                      <span class="text-sm text-(--primary-purple)">درباره ما</span>
                                  </div>
                                  <svg class="size-3 transition-all duration-300 fill-(--primary-purple) group-hover:fill-white rotate-90 group-hover:rotate-0" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                                  </svg>
                              </a>
                          </li>
                          <li class="w-full hover:bg-(--primary-purple) rounded-lg group">
                              <a href="{{route('document_phone')}}" class="w-full flex items-center justify-between p-1 text-(--primary-purple) fill-(--primary-purple)">
                                  <div class="flex items-center justify-center gap-3">
                                      <svg class="size-5 fill-(--primary-purple) group-hover:fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                          <path d="M160 96v32H288V96c0-35.3-28.7-64-64-64s-64 28.7-64 64zm-32 64H48c-8.8 0-16 7.2-16 16V416c0 35.3 28.7 64 64 64H352c35.3 0 64-28.7 64-64V176c0-8.8-7.2-16-16-16H320v80c0 8.8-7.2 16-16 16s-16-7.2-16-16V160H160v80c0 8.8-7.2 16-16 16s-16-7.2-16-16V160zm0-32V96c0-53 43-96 96-96s96 43 96 96v32h80c26.5 0 48 21.5 48 48V416c0 53-43 96-96 96H96c-53 0-96-43-96-96V176c0-26.5 21.5-48 48-48h80z"></path>
                                      </svg>
                                      <span class="text-sm text-(--primary-purple)">تماس با ما</span>
                                  </div>
                                  <svg class="size-3 transition-all duration-300 fill-(--primary-purple) group-hover:fill-white rotate-90 group-hover:rotate-0" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                                  </svg>
                              </a>
                          </li>
                          <li class="w-full hover:bg-(--primary-purple) rounded-lg group">
                              <a href="" class="w-full flex items-center justify-between p-1 text-(--primary-purple) fill-(--primary-purple)">
                                  <div class="flex items-center justify-center gap-3">
                                      <svg class="size-5 fill-(--primary-purple) group-hover:fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                          <path d="M160 96v32H288V96c0-35.3-28.7-64-64-64s-64 28.7-64 64zm-32 64H48c-8.8 0-16 7.2-16 16V416c0 35.3 28.7 64 64 64H352c35.3 0 64-28.7 64-64V176c0-8.8-7.2-16-16-16H320v80c0 8.8-7.2 16-16 16s-16-7.2-16-16V160H160v80c0 8.8-7.2 16-16 16s-16-7.2-16-16V160zm0-32V96c0-53 43-96 96-96s96 43 96 96v32h80c26.5 0 48 21.5 48 48V416c0 53-43 96-96 96H96c-53 0-96-43-96-96V176c0-26.5 21.5-48 48-48h80z"></path>
                                      </svg>
                                      <span class="text-sm text-(--primary-purple)">ادرس ما</span>
                                  </div>
                                  <svg class="size-3 transition-all duration-300 fill-(--primary-purple) group-hover:fill-white rotate-90 group-hover:rotate-0" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#000000" viewBox="0 0 256 256">
                                      <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                                  </svg>
                              </a>
                          </li>
                      </ul>
                  </div>
                  <div class="w-full h-3/12 p-2">
                      <div class="w-full h-15 rounded-lg bg-(--primary-purple) flex items-center justify-center text-white gap-3 mb-5">
                          <span class="text-lg">شروع یک پروژه</span>
                      </div>
                      <div class="flex flex-row items-center justify-around text-white text-[8px] sm:text-sm">
                          <div class="w-15 sm:w-22 h-15 sm:h-22 bg-(--border-color) rounded-full flex flex-col items-center justify-center">
                              <svg class="size-8" xmlns="http://www.w3.org/2000/svg" fill="#6D58E2" stroke="#6D58E2" viewBox="0 0 448 512">
                                <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path>
                              </svg>
                          </div>
                          <div class="w-15 sm:w-22 h-15 sm:h-22 bg-(--border-color) rounded-full flex flex-col items-center justify-center">
                              <svg class="size-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#6D58E2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                              </svg>
                          </div>
                          <div class="w-15 sm:w-22 h-15 sm:h-22 bg-(--border-color) rounded-full flex flex-col items-center justify-center">
                              <svg class="size-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#6D58E2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" data-lucide="send" aria-hidden="true">
                                <path path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path>
                                <path d="m21.854 2.147-10.94 10.939"></path>
                              </svg>
                          </div>
                      </div>
                  </div>
              </div>
              <div id="closs_Hamberger" onclick="Hamberger('close',this)" class="w-[115%] h-[100vh] bg-black/10 z-20 flex justify-end">
                  <span class="m-5">
                      <svg class="size-6 fill-(--primary-purple)" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                          <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                      </svg>
                  </span>
              </div>
          </div>
        </div>
        <div class="hidden md:flex items-center justify-center gap-5">
          <div class="flex items-center justify-center gap-3">
            <span class="">
              <svg
                class="size-5"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 512 512"
              >
                <path
                  d="M375.8 275.2c-16.4-7-35.4-2.4-46.7 11.4l-33.2 40.6c-46-26.7-84.4-65.1-111.1-111.1L225.3 183c13.8-11.3 18.5-30.3 11.4-46.7l-48-112C181.2 6.7 162.3-3.1 143.6 .9l-112 24C13.2 28.8 0 45.1 0 64v0C0 300.7 183.5 494.5 416 510.9c4.5 .3 9.1 .6 13.7 .8c0 0 0 0 0 0c0 0 0 0 .1 0c6.1 .2 12.1 .4 18.3 .4l0 0c18.9 0 35.2-13.2 39.1-31.6l24-112c4-18.7-5.8-37.6-23.4-45.1l-112-48zM447.7 480C218.1 479.8 32 293.7 32 64v0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0c0-3.8 2.6-7 6.3-7.8l112-24c3.7-.8 7.5 1.2 9 4.7l48 112c1.4 3.3 .5 7.1-2.3 9.3l-40.6 33.2c-12.1 9.9-15.3 27.2-7.4 40.8c29.5 50.9 71.9 93.3 122.7 122.7c13.6 7.9 30.9 4.7 40.8-7.4l33.2-40.6c2.3-2.8 6.1-3.7 9.3-2.3l112 48c3.5 1.5 5.5 5.3 4.7 9l-24 112c-.8 3.7-4.1 6.3-7.8 6.3c-.1 0-.2 0-.3 0z"
                />
              </svg>
            </span>
            <span class=""> 09123456789 </span>
          </div>
          <span class="w-[3px] h-5 bg-zinc-200"></span>
          <div class="flex items-center justify-center gap-3 cursor-default">
            <span class="">
              <svg
                class="size-5"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 512 512"
              >
                <path
                  d="M256 0c-8.8 0-16 7.2-16 16v96c0 8.8 7.2 16 16 16s16-7.2 16-16V32.6C388.2 40.8 480 137.7 480 256c0 123.7-100.3 224-224 224S32 379.7 32 256c0-61.9 25.1-117.8 65.6-158.4c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0C28.7 121.3 0 185.3 0 256C0 397.4 114.6 512 256 512s256-114.6 256-256S397.4 0 256 0zM171.3 148.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l96 96c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6l-96-96z"
                />
              </svg>
            </span>
            <span class="text-[]">
              پاسگویی: <span class="text-gray-400">24</span> ساعته
            </span>
          </div>
        </div>
        <div class="md:absolute md:left-1/2 md:-translate-x-1/2 md:top-11 lg:top-10">
          <img
            class="max-w-32 w-32 lg:w-45 lg:max-w-45 md:left-1/2 md:-translate-x-1/2 md:-top-3 md:absolute"
            src="./assets/img/pinalogo.png"
            alt=""
          />
          <svg
            class="w-full h-10 lg:h-17 hidden md:flex"
            viewBox="0 0 1440 236"
            preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="   M 0 30   H 250   C 350 30, 380 230, 570 230   H 870   C 1060 230, 1090 30, 1190 30   H 1440 "
              fill="white"
              stroke="#6D58E2"
              stroke-width="7"
              stroke-linecap="round"
              filter="url(#wave-shadow)"
            />
          </svg>
        </div>
        <div class="">
          <div class="flex items-center justify-center cursor-pointer">
            <span class="hidden md:flex"> حساب کاربری </span>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="20"
              height="20"
              viewBox="0 0 448 512"
            >
              <path
                d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"
                fill="black"
              ></path>
            </svg>
          </div>
        </div>
      </section>
      <section class="hidden md:flex items-center justify-between">
        <div
          class="w-[37%] lg:w-[34%] xl:w-[39%] h-[1.5px] lg:h-[2px] bg-gradient-to-r from-(--primary-purple) to-zinc-100"
        ></div>
        <div
          class="w-[37%] lg:w-[34%] xl:w-[39%] h-[1.5px] lg:h-[2px] bg-gradient-to-r from-zinc-100 to-(--primary-purple)"
        ></div>
      </section>
      <section class="w-full py-3 bg-gradient-to-r from-white via-[#f2f0fc] to-white hidden md:flex items-center justify-between px-10 rounded-b-4xl">
        <ul class="flex items-center justify-between w-[40%]">
          <li
            class="text-lg btn-ripple hover:text-(--primary-purple) text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0"
          >
            <a href="">خانه</a>
          </li>
          <li
            class="labal_1 relative text-lg btn-ripple hover:text-(--primary-purple) text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0 group"
          >
            <a href="" class="flex items-center justify-center gap-2">
              خدمات
              <span>
                <svg
                  class="transition-all duration-300 fill-zinc-600 group-hover:fill-(--primary-purple) group-hover:rotate-180 group-hover:fill-(--color-primary-500)"
                  xmlns="http://www.w3.org/2000/svg"
                  width="12"
                  height="12"
                  fill="#000000"
                  viewBox="0 0 256 256"
                >
                  <path
                    d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"
                  ></path>
                </svg>
              </span>
            </a>
            <div class="labal_1-1 absolute w-50 max-h-0 bg-zinc-100 border-1 border-zinc-200 rounded-xl top-10 -left-22 invisible transition-all ease-in-out duration-500 overflow-hidden shadow-xl">
              <ul class="p-2">
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
              </ul>
            </div>
          </li>
          <li
            class="labal_2 relative text-lg btn-ripple hover:text-(--primary-purple) text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0 group"
          >
            <a href="" class="flex items-center justify-center gap-2">
              نمونه‌کار ها
              <span>
                <svg
                  class="transition-all duration-300 fill-zinc-600 group-hover:fill-(--primary-purple) group-hover:rotate-180 group-hover:fill-(--color-primary-500)"
                  xmlns="http://www.w3.org/2000/svg"
                  width="12"
                  height="12"
                  fill="#000000"
                  viewBox="0 0 256 256"
                >
                  <path
                    d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"
                  ></path>
                </svg>
              </span>
            </a>
            <div class="labal_1-2 absolute w-50 max-h-0 bg-zinc-100 border-1 border-zinc-200 rounded-xl top-10 -left-22 invisible transition-all ease-in-out duration-500 overflow-hidden shadow-xl">
              <ul class="p-2">
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
                <li class="bg-gradient-to-l hover:from-zinc-300 text-zinc-700 hover:text-(--primary-purple) text-sm opacity-75 py-2 px-1 hover:opacity-100 transition-all ease-in-out duration-200 rounded-lg"><a href=""> طراحی سات </a></li>
              </ul>
            </div>
          </li>
          <li
            class="text-lg btn-ripple hover:text-(--primary-purple) text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0"
          >
            <a href="">طراحی سایت</a>
          </li>
        </ul>
        <ul class="flex items-center justify-between w-[40%]">
          <li
            class="text-lg btn-ripple hover:text-(--primary-purple) text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0"
          >
            <a href="">وبلاگ</a>
          </li>
          <li
            class="text-lg btn-ripple hover:text-(--primary-purple) text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0"
          >
            <a href="{{route('document_about')}}">درباره ما</a>
          </li>
          <li
            class="text-lg btn-ripple hover:text-(--primary-purple) text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0"
          >
            <a href="{{route('document_phone')}}">تماس با ما</a>
          </li>
          <li
            class="bg-(--primary-purple) text-lg text-white hover:bg-white hover:text-(--primary-purple) border-1 border-(--primary-purple) rounded-full text-sm lg:text-base transition-all duration-500 xl:py-2 xl:px-5 py-1 lg:px-3 px-0"
          >
            <a href="">مشاوره رایگان</a>
          </li>
        </ul>
      </section>
    </header>
@yield('content')

    <script>
        const closs_Hamberger = document.getElementById('closs_Hamberger')
function Hamberger(state,element){
    if(state == "open"){
        element.nextElementSibling.classList.remove('translate-x-200')
        element.nextElementSibling.classList.add('translate-x-0')
    }
    if(state == "close"){
        element.parentElement.classList.remove('translate-x-0')
        element.parentElement.classList.add('translate-x-200')
    }
}
    </script>