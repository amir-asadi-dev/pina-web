<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>pinaweb</title>
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
    <script src="{{asset('assets/js/jquery.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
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
<main class="">
    <!-- ورود ثبت نام -->
    <section
            class="fixed mx-auto inset-0 z-50 bg-[rgba(27,22,64,0.9)] backdrop-blur-[10px] hidden"
    >
        <div
                class="w-[30%] absolute top-13 right-110 flex flex-col items-center justify-center bg-[#ffffff] shadow-[0_4px_6px_rgba(0,0,0,0.5)] rounded-[15px] py-[30px] px-[30px]"
        >
            <div class="flex flex-col text-center mb-[10px]">
                <div class="text-[#053262] text-[24px] font-bold">
                    ایجاد حساب کاربری
                </div>
                <!-- <p class="text-[#053262] text-[12px] pt-3">لطفااطلاعات خود را وارد کنید.</p> -->
            </div>
            <div class="w-[100%]">
                <form action="" method="POST">
                    <div class="mb-[18px] flex flex-col gap-3">
                        <label class="text-[#212529] text-[18px]" for="">نام:</label>
                        <input
                                class="block w-[100%] border py-[10px] px-[18px] rounded-[5px] text-[#212529] bg-[#fff] focus:border-[#38b6ff] focus:outline-none"
                                id="name"
                                name="name"
                                type="text"
                                placeholder="مثال:تامای "
                                required
                        />
                    </div>

                    <div class="mb-[18px] flex flex-col gap-3">
                        <label class="text-[#212529] text-[18px]" for=""
                        >نام خانوادگی:</label
                        >
                        <input
                                class="block w-[100%] border py-[10px] px-[18px] rounded-[5px] text-[#212529] bg-[#fff] focus:border-[#38b6ff] focus:outline-none"
                                id="name"
                                name="name"
                                type="text"
                                placeholder="مثال:علی اصغری "
                                required
                        />
                    </div>

                    <div class="mb-[18px] flex flex-col gap-3">
                        <label class="text-[#212529] text-[18px]" for=""
                        >شماره موبایل</label
                        >
                        <input
                                class="block w-[100%] border py-[10px] px-[18px] rounded-[5px] text-[#212529] bg-[#fff] focus:border-[#38b6ff] focus:outline-none"
                                id="phone_number"
                                name="phone_number"
                                type="text"
                                placeholder=""
                                required
                        />
                    </div>

                    <button
                            class="w-[100%] bg-[#11113C] px-5 py-3 font-bold transition-all duration-300 hover:-translate-y-1 hover:shadow-xl rounded-[5px] text-[#ffffff] z-[1] gap-2 flex justify-center items-center"
                    >
                        ایجاد حساب
                    </button>

              <div class="mt-[10px]">
                <p class="text-center">
                  قبلا ثبت نام کرده اید؟
                  <a class="text-[#38b6ff]" href="#"> ورود </a>
                </p>
              </div>
            </form>
          </div>
        </div>
    </section>
    <!-- اسلایدر -->
    <section
            class="container max-w-[1700px] mx-auto w-11/12 flex justify-center bg-[#F9FAFC] py-8 mt-40"
    >
        <div
                class="w-[100%] flex flex-row max-lg:flex-col max-lg:flex-col-reverse gap-10"
        >
            <div
                    class="w-[40%] max-lg:w-full flex flex-col items-center gap-5 pt-3"
            >
                <h1 class="text-5xl flex flex-col font-bold leading-18">
                    ما کسب‌و‌کارها را
                    <span>
                <span class="text-[#6200EA]">هوشمندانه رشد</span>
                می‌دهیم
              </span>
                </h1>
                <p class="text-[#757f95] leading-[35px]">
                    پیناوب همراه شماست تا با طراحی حرفه‌ای ، استراتژی دقیق و اجرای
                    هدفمند فروشی و درآمد کسب‌وکارتان را به سطحی بالاتر برسانید.
                </p>

                <div class="w-full flex flex-row items-center mt-[30px] gap-2 sm:gap-5">
                    <a
                            class="w-6/12 bg-[#11113C] text-xs sm:text-base font-bold py-2 px-2 sm:px-6 rounded-[25px] text-[#ffffff] flex items-center gap-2 line-clamp-1"
                            href=""
                    >
                        <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                viewBox="0 0 512 512"
                        >
                            <path
                                    d="M256 80C149.9 80 62.4 159.4 49.6 262c9.4-3.8 19.6-6 30.4-6c26.5 0 48 21.5 48 48V432c0 26.5-21.5 48-48 48c-44.2 0-80-35.8-80-80V384 336 288C0 146.6 114.6 32 256 32s256 114.6 256 256v48 48 16c0 44.2-35.8 80-80 80c-26.5 0-48-21.5-48-48V304c0-26.5 21.5-48 48-48c10.8 0 21 2.1 30.4 6C449.6 159.4 362.1 80 256 80z"
                                    fill="#ffffff"
                            ></path>
                        </svg>
                        مشاوره رایگان بگیرید
                    </a>

                    <a
                            class="w-6/12 bg-[#ffffff] text-sm sm:text-base font-bold py-2 px-2 sm:px-6 rounded-[25px] flex items-center justify-around text-center gap-2 sm:gap-3 border-1 border-[#A093F5] line-clamp-1"
                            href=""
                    >
                        مشاهده خدمات
                        <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="14"
                                height="14"
                                viewBox="0 0 384 512"
                        >
                            <path
                                    d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"
                            />
                        </svg>
                    </a>
                </div>

                <p class="text-[#757f95]">
                    به بیش از 250 برند و کسب و کار در مسیر رشد کمک کرده ایم
                </p>

                <div class="flex gap-1">
                    <div
                            class="size-8 rounded-full flex items-center justify-center border-1"
                    >
                        <p>
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="15"
                                    height="15"
                                    viewBox="0 0 448 512"
                            >
                                <path
                                        d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"
                                />
                            </svg>
                        </p>
                    </div>
                    <div class="size-8 rounded-full">
                        <img
                                class="rounded-full"
                                src="./assets/img/person1.jpg"
                                alt=""
                        />
                    </div>
                    <div class="size-8 rounded-full">
                        <img
                                class="rounded-full"
                                src="./assets/img/person3.jpg"
                                alt=""
                        />
                    </div>
                    <div class="size-8 rounded-full">
                        <img
                                class="rounded-full"
                                src="./assets/img/person2.jpg"
                                alt=""
                        />
                    </div>
                    <div class="size-8 rounded-full">
                        <img
                                class="rounded-full"
                                src="./assets/img/person1.jpg"
                                alt=""
                        />
                    </div>
                    <div class="size-8 rounded-full">
                        <img
                                class="rounded-full"
                                src="./assets/img/person1.jpg"
                                alt=""
                        />
                    </div>
                </div>
            </div>
            <div class="w-[60%] max-lg:w-full">
                <img src="./assets/img/picture.png" alt="" />
            </div>
        </div>
    </section>
    <!--  category , طراحی سایت یک میلیونی -->
    <section dir="rtl" class="container max-w-[1700px] mx-auto w-11/12 py-[clamp(18px,2vw,26px)]">
        <div
                class="w-full max-[640px]:w-[calc(100%-28px)] mx-auto"
        >
            <div
                    class="w-full grid items-center grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)] gap-x-[clamp(21px,2.8vw,49px)] [direction:ltr] min-[1200px]:grid-cols-[58%_42%] max-[900px]:grid-cols-[58%_42%] max-[900px]:gap-x-[16px] max-[640px]:grid-cols-1 max-[640px]:gap-y-4 max-[640px]:[direction:rtl]"
            >
                <div
                        class="grid grid-cols-3 [direction:ltr] gap-[clamp(13px,1.2vw,20px)] min-[1200px]:gap-[14px] max-[640px]:order-2 max-[640px]:grid-cols-2 max-[640px]:gap-3"
                >
                    <div
                            class="w-full flex flex-col items-center justify-center text-center min-h-[clamp(165px,12.5vw,200px)] py-[clamp(17px,1.4vw,25px)] px-[clamp(14px,1.4vw,24px)] rounded-[clamp(20px,1.7vw,27px)] bg-white shadow-[0_3px_18px_rgba(30,20,70,0.065)] transition-all duration-300 hover:-translate-y-[3px] hover:shadow-[0_9px_25px_rgba(30,20,70,0.10)] min-[1200px]:min-h-[195px] max-[900px]:min-h-[148px] max-[900px]:p-[13px] max-[640px]:min-h-[148px]"
                    >
                        <svg
                                class="text-[#9a8df2] w-8 h-8 mb-[clamp(10px,0.85vw,14px)] max-[900px]:w-[32px] max-[900px]:h-[32px] max-[900px]:mb-[7px]"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                        >
                            <rect x="3" y="4" width="18" height="16" rx="2.5" />
                            <path d="M3 9h18" />
                            <circle
                                    cx="6.5"
                                    cy="6.5"
                                    r="0.6"
                                    fill="currentColor"
                                    stroke="none"
                            />
                            <circle
                                    cx="9"
                                    cy="6.5"
                                    r="0.6"
                                    fill="currentColor"
                                    stroke="none"
                            />
                            <path d="M7 13h6M7 16.5h4" />
                        </svg>

                        <h3
                                class="text-[#1d1a3d] font-bold leading-[1.7] mb-[3px] text-[clamp(17px,1.3vw,21px)] max-[900px]:text-[15px] max-[640px]:text-[15px]"
                        >
                            طراحی سایت
                        </h3>

                        <p
                                class="text-[#77758a] leading-[1.9] max-w-[280px] text-[clamp(12px,1vw,16px)] max-[900px]:text-[12px] max-[900px]:leading-[1.75] max-[640px]:text-[12px] max-[640px]:max-w-[195px]"
                        >
                            طراحی سایت‌های سفارشی و سیستم‌های مدیریت محتوا
                        </p>
                    </div>
                    <div
                            class="w-full flex flex-col items-center justify-center text-center min-h-[clamp(165px,12.5vw,200px)] py-[clamp(17px,1.4vw,25px)] px-[clamp(14px,1.4vw,24px)] rounded-[clamp(20px,1.7vw,27px)] bg-white shadow-[0_3px_18px_rgba(30,20,70,0.065)] transition-all duration-300 hover:-translate-y-[3px] hover:shadow-[0_9px_25px_rgba(30,20,70,0.10)] min-[1200px]:min-h-[195px] max-[900px]:min-h-[148px] max-[900px]:p-[13px] max-[640px]:min-h-[148px]"
                    >
                        <svg
                                class="text-[#9a8df2] w-8 h-8 mb-[clamp(10px,0.85vw,14px)] max-[900px]:w-[32px] max-[900px]:h-[32px] max-[900px]:mb-[7px]"
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-shopping-cart"
                        >
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path
                                    d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"
                            ></path>
                        </svg>
                        <h3
                                class="text-[#1d1a3d] font-bold leading-[1.7] mb-[3px] text-[clamp(17px,1.3vw,21px)] max-[900px]:text-[15px] max-[640px]:text-[15px]"
                        >
                            افزایش فروش
                        </h3>

                        <p
                                class="text-[#77758a] leading-[1.9] max-w-[280px] text-[clamp(12px,1vw,16px)] max-[900px]:text-[12px] max-[900px]:leading-[1.75] max-[640px]:text-[12px] max-[640px]:max-w-[195px]"
                        >
                            راه‌اندازی فروشگاه اینترنتی حرفه‌ای با تجربه کاربری عالی
                        </p>
                    </div>
                    <div
                            class="w-full flex flex-col items-center justify-center text-center min-h-[clamp(165px,12.5vw,200px)] py-[clamp(17px,1.4vw,25px)] px-[clamp(14px,1.4vw,24px)] rounded-[clamp(20px,1.7vw,27px)] bg-white shadow-[0_3px_18px_rgba(30,20,70,0.065)] transition-all duration-300 hover:-translate-y-[3px] hover:shadow-[0_9px_25px_rgba(30,20,70,0.10)] min-[1200px]:min-h-[195px] max-[900px]:min-h-[148px] max-[900px]:p-[13px] max-[640px]:min-h-[148px]"
                    >
                        <svg
                                class="text-[#9a8df2] w-8 h-8 mb-[clamp(10px,0.85vw,14px)] max-[900px]:w-[32px] max-[900px]:h-[32px] max-[900px]:mb-[7px]"
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-trending-up"
                        >
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>
                        <h3
                                class="text-[#1d1a3d] font-bold leading-[1.7] mb-[3px] text-[clamp(17px,1.3vw,21px)] max-[900px]:text-[15px] max-[640px]:text-[15px]"
                        >
                            مشاوره رشد
                        </h3>

                        <p
                                class="text-[#77758a] leading-[1.9] max-w-[280px] text-[clamp(12px,1vw,16px)] max-[900px]:text-[12px] max-[900px]:leading-[1.75] max-[640px]:text-[12px] max-[640px]:max-w-[195px]"
                        >
                            تحلیل استراتژی و ارائه راهکارهای متناسب برای رشد پایدار
                        </p>
                    </div>
                    <div
                            class="w-full flex flex-col items-center justify-center text-center min-h-[clamp(165px,12.5vw,200px)] py-[clamp(17px,1.4vw,25px)] px-[clamp(14px,1.4vw,24px)] rounded-[clamp(20px,1.7vw,27px)] bg-white shadow-[0_3px_18px_rgba(30,20,70,0.065)] transition-all duration-300 hover:-translate-y-[3px] hover:shadow-[0_9px_25px_rgba(30,20,70,0.10)] min-[1200px]:min-h-[195px] max-[900px]:min-h-[148px] max-[900px]:p-[13px] max-[640px]:min-h-[148px]"
                    >
                        <svg
                                class="text-[#9a8df2] w-8 h-8 mb-[clamp(10px,0.85vw,14px)] max-[900px]:w-[32px] max-[900px]:h-[32px] max-[900px]:mb-[7px]"
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-sun"
                        >
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <h3
                                class="text-[#1d1a3d] font-bold leading-[1.7] mb-[3px] text-[clamp(17px,1.3vw,21px)] max-[900px]:text-[15px] max-[640px]:text-[15px]"
                        >
                            برندینگ و هویت بصری
                        </h3>

                        <p
                                class="text-[#77758a] leading-[1.9] max-w-[280px] text-[clamp(12px,1vw,16px)] max-[900px]:text-[12px] max-[900px]:leading-[1.75] max-[640px]:text-[12px] max-[640px]:max-w-[195px]"
                        >
                            ساخت هویت منسجم و جذاب برای برند شما
                        </p>
                    </div>

                    <div
                            class="w-full flex flex-col items-center justify-center text-center min-h-[clamp(165px,12.5vw,200px)] py-[clamp(17px,1.4vw,25px)] px-[clamp(14px,1.4vw,24px)] rounded-[clamp(20px,1.7vw,27px)] bg-white shadow-[0_3px_18px_rgba(30,20,70,0.065)] transition-all duration-300 hover:-translate-y-[3px] hover:shadow-[0_9px_25px_rgba(30,20,70,0.10)] min-[1200px]:min-h-[195px] max-[900px]:min-h-[148px] max-[900px]:p-[13px] max-[640px]:min-h-[148px]"
                    >
                        <svg
                                class="text-[#9a8df2] w-8 h-8 mb-[clamp(10px,0.85vw,14px)] max-[900px]:w-[32px] max-[900px]:h-[32px] max-[900px]:mb-[7px]"
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-film"
                        >
                            <rect
                                    x="2"
                                    y="2"
                                    width="20"
                                    height="20"
                                    rx="2.18"
                                    ry="2.18"
                            ></rect>
                            <line x1="7" y1="2" x2="7" y2="22"></line>
                            <line x1="17" y1="2" x2="17" y2="22"></line>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <line x1="2" y1="7" x2="7" y2="7"></line>
                            <line x1="2" y1="17" x2="7" y2="17"></line>
                            <line x1="17" y1="17" x2="22" y2="17"></line>
                            <line x1="17" y1="7" x2="22" y2="7"></line>
                        </svg>
                        <h3
                                class="text-[#1d1a3d] font-bold leading-[1.7] mb-[3px] text-[clamp(17px,1.3vw,21px)] max-[900px]:text-[15px] max-[640px]:text-[15px]"
                        >
                            تولید محتوا
                        </h3>

                        <p
                                class="text-[#77758a] leading-[1.9] max-w-[280px] text-[clamp(12px,1vw,16px)] max-[900px]:text-[12px] max-[900px]:leading-[1.75] max-[640px]:text-[12px] max-[640px]:max-w-[195px]"
                        >
                            بهبود رتبه در گوگل با محتوای هدفمند و سئو حرفه‌ای
                        </p>
                    </div>

                    <div
                            class="w-full flex flex-col items-center justify-center text-center min-h-[clamp(165px,12.5vw,200px)] py-[clamp(17px,1.4vw,25px)] px-[clamp(14px,1.4vw,24px)] rounded-[clamp(20px,1.7vw,27px)] bg-white shadow-[0_3px_18px_rgba(30,20,70,0.065)] transition-all duration-300 hover:-translate-y-[3px] hover:shadow-[0_9px_25px_rgba(30,20,70,0.10)] min-[1200px]:min-h-[195px] max-[900px]:min-h-[148px] max-[900px]:p-[13px] max-[640px]:min-h-[148px]"
                    >
                        <svg
                                class="text-[#9a8df2] w-8 h-8 mb-[clamp(10px,0.85vw,14px)] max-[900px]:w-[32px] max-[900px]:h-[32px] max-[900px]:mb-[7px]"
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-radio"
                        >
                            <circle cx="12" cy="12" r="2"></circle>
                            <path
                                    d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"
                            ></path>
                        </svg>
                        <h3
                                class="text-[#1d1a3d] font-bold leading-[1.7] mb-[3px] text-[clamp(17px,1.3vw,21px)] max-[900px]:text-[15px] max-[640px]:text-[15px]"
                        >
                            توسعه کسب و کار
                        </h3>

                        <p
                                class="text-[#77758a] leading-[1.9] max-w-[280px] text-[clamp(12px,1vw,16px)] max-[900px]:text-[12px] max-[900px]:leading-[1.75] max-[640px]:text-[12px] max-[640px]:max-w-[195px]"
                        >
                            مدیریت کمپین‌های تبلیغاتی گوگل و شبکه‌های اجتماعی
                        </p>
                    </div>
                </div>

                <div
                        class="w-full flex items-center justify-center [direction:rtl] h-[clamp(315px,24vw,395px)] min-[1200px]:h-[390px] max-[900px]:h-[295px] max-[640px]:order-1 max-[640px]:h-[290px]"
                >
                    <img
                            class="w-full h-full object-contain"
                            src="assets/img/file_00000000689c81f9a7de871d562a25ba.png"
                            alt="فضای کاری تیم"
                    />
                </div>
            </div>

            <div class="h-[clamp(40px,4vw,60px)]"></div>

            <div
                    class="relative w-full overflow-hidden bg-[#17143d] h-[clamp(235px,16vw,290px)] rounded-[clamp(20px,1.7vw,27px)] shadow-[0_7px_24px_rgba(25,20,70,0.15)] min-[1200px]:h-[285px] max-[900px]:h-[235px] max-[640px]:h-auto max-[640px]:min-h-[470px]"
            >
                <div
                        class="w-full h-full grid grid-cols-[48%_52%] grid-rows-[100%] [direction:ltr] max-[640px]:grid-cols-1 max-[640px]:grid-rows-none max-[640px]:h-auto max-[640px]:min-h-[470px] max-[640px]:py-7 "
                >
                    <div
                            class="relative w-full h-full flex items-center justify-center [direction:rtl] max-[640px]:order-2 max-[640px]:h-[230px] max-[640px]:mt-[5px]"
                    >
                        <img
                                src="assets/img/file_000000003fe081f48869e4a33a92b781.png"
                                alt="طراحی سایت با لپ‌تاپ"
                                class="w-full h-full object-contain max-w-[clamp(410px,42vw,670px)] animate-floatIllustration max-[640px]:h-[225px] relative top-3 lg:top-0"
                        />
                    </div>

                    <div
                            class="w-full h-full flex flex-col justify-center items-start text-right [direction:rtl] gap-3 lg:gap-4 pr-[clamp(28px,4vw,61px)] pl-[clamp(21px,2.7vw,41px)] max-[640px]:order-1 max-[640px]:h-auto max-[640px]:items-center max-[640px]:text-center max-[640px]:p-0"
                    >
                        <h2
                                class="text-white font-extrabold leading-[2] mb-[5px] pt-2 text-2xl lg:text-4xl max-[900px]:text-[20px] max-[640px]:text-[20px]"
                        >
                  <span
                          class="block leading-[1.7] text-[clamp(24px,3.2vw,48px)] max-[900px]:text-[28px] max-[640px]:text-[24px]"
                  >
                    طرح سایت یک میلیون تومانی
                  </span>
                            برای استارتاپ‌های تازه تأسیس
                        </h2>

                        <div
                                class="flex flex-col items-start gap-4 w-full sm:flex-row sm:items-center sm:gap-5 max-[640px]:items-center max-[640px]:justify-center"
                        >
                            <p
                                    class="text-[#c9c7d6] leading-[1.9] max-w-[500px] text-[clamp(12px,1.05vw,16px)] max-[640px]:text-[13px] max-[640px]:max-w-[400px]"
                            >
                                در طرح حمایتی پیناوب، استارتاپ‌های نوپا می‌توانند وب‌سایت
                                حرفه‌ای خود را فقط با یک میلیون تومان راه‌اندازی کنند.
                            </p>

                            <button
                                    type="button"
                                    class="inline-flex shrink-0 items-center justify-center gap-1.5 h-[clamp(37px,2.7vw,48px)] px-[clamp(22px,2vw,33px)] rounded-full border-none bg-[#dfff00] text-[#17143d] font-bold cursor-pointer text-[clamp(12px,1vw,16px)] whitespace-nowrap w-full sm:w-auto transition-all duration-[250ms] hover:scale-[1.03] hover:bg-[#d5f500]"
                            >
                                اطلاعات بیشتر

                                <svg
                                        class="w-[clamp(12px,1vw,16px)] h-[clamp(12px,1vw,16px)]"
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                >
                                    <polyline points="15 18 9 12 15 6"></polyline>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- مسیر همکاری با پیناوب -->
    <section
            class="container max-w-[1700px] mx-auto w-11/12 flex justify-center py-8"
    >
        <div
                class="w-full flex flex-col items-center justify-center py-6 gap-12"
        >
            <div class="flex flex-col items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[var(--light-lime)]"></span>
                    <h2 class="font-bold text-[var(--dark-navy)] text-3xl">
                        مسیر همکاری با
                        <span class="text-[#6200EA]">پیناوب</span>
                    </h2>
                </div>
                <span class="text-[16px] text-[#757f95]"
                >فرآیندی شفاف،منظم و نتیجه محور</span
                >
            </div>
            <div class="w-full grid grid-cols-5 max-sm:grid-cols-2 max-sm:gap-10">
                <div class="relative w-full">
                    <div class="flex flex-col gap-3 text-center items-center">
                        <div
                                class="relative bg-[#ffffff] shadow-[0_3px_18px_rgba(30,20,70,0.065)] size-[80px] max-md:size-[50px] flex items-center justify-center rounded-full"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="#053262"
                                    class="size-[40px] max-md:size-[25px]"
                                    viewBox="0 0 512 512"
                            >
                                <path
                                        d="M368 208A160 160 0 1 0 48 208a160 160 0 1 0 320 0zM337.1 371.1C301.7 399.2 256.8 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 48.8-16.8 93.7-44.9 129.1L505 471c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L337.1 371.1z"
                                ></path>
                            </svg>
                            <div
                                    class="absolute size-[20px] bg-[#dfff00] rounded-full bottom-[-15px] hidden max-lg:block"
                            >
                                1
                            </div>
                        </div>

                        <div
                                class="text-[20px] max-md:text-[15px] text-[#053262] font-bold"
                        >
                            ارزیابی و تحلیل
                        </div>
                        <div
                                class="text-[16px] max-md:text-[10px] text-[#757f95] text-wrap"
                        >
                            شناخت کسب‌و‌کار،بررسی نیازها و تحلیل بازار
                        </div>
                    </div>

                    <span
                            class="absolute top-[15%] -left-16 text-[#757f95] font-bold max-lg:hidden -z-6"
                    >
                - - - - - -
                        <!-- <div class=""></div>  -->
                <span class="bg-[#dfff00] text-[12px] px-2 p-1 rounded-full"
                >1</span
                >
                - - - - - -
              </span>
                </div>

                <div class="relative w-full">
                    <div class="flex flex-col gap-3 text-center items-center">
                        <div
                                class="relative bg-[#ffffff] shadow-[0_3px_18px_rgba(30,20,70,0.065)] size-[80px] max-md:size-[50px] flex items-center justify-center rounded-full"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="size-[40px] max-md:size-[25px]"
                                    viewBox="0 0 512 512"
                            >
                                <path
                                        d="M160 48V96H352V48c0-8.8-7.2-16-16-16H176c-8.8 0-16 7.2-16 16zM128 96V48c0-26.5 21.5-48 48-48H336c26.5 0 48 21.5 48 48V96h64c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64h64zm240 32H144 64c-17.7 0-32 14.3-32 32v96H176h32 96 32H480V160c0-17.7-14.3-32-32-32H368zM480 288H336v48c0 17.7-14.3 32-32 32H208c-17.7 0-32-14.3-32-32V288H32V416c0 17.7 14.3 32 32 32H448c17.7 0 32-14.3 32-32V288zm-272 0v48h96V288H208z"
                                        fill="#053262"
                                ></path>
                            </svg>
                            <div
                                    class="absolute size-[20px] bg-[#dfff00] rounded-full bottom-[-15px] hidden max-lg:block"
                            >
                                2
                            </div>
                        </div>

                        <div
                                class="text-[20px] max-md:text-[15px] text-[#053262] font-bold"
                        >
                            مشاوره و برنامه ریزی
                        </div>
                        <div class="text-[16px] max-md:text-[11px] text-[#757f95]">
                            طراحی مسیر رشد و برنامه اجرایی دقیق
                        </div>
                    </div>
                    <span
                            class="absolute top-[15%] -left-16 text-[#757f95] font-bold max-lg:hidden -z-6"
                    >
                - - - - - -
                <span class="bg-[#dfff00] text-[12px] px-2 p-1 rounded-full"
                >2</span
                >
                - - - - - -
              </span>
                </div>

                <div class="relative w-full">
                    <div class="flex flex-col gap-3 text-center items-center">
                        <div
                                class="relative bg-[#ffffff] shadow-[0_3px_18px_rgba(30,20,70,0.065)] size-[80px] max-md:size-[50px] flex items-center justify-center rounded-full"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="size-[40px] max-md:size-[25px]"
                                    viewBox="0 0 576 512"
                            >
                                <path
                                        d="M320 480c17.7 0 32-14.3 32-32V437.6l32-8V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64C0 28.7 28.7 0 64 0H220.1c12.7 0 24.9 5.1 33.9 14.1L369.9 129.9c9 9 14.1 21.2 14.1 33.9v24.3l-32 32V192H240c-26.5 0-48-21.5-48-48V32H64C46.3 32 32 46.3 32 64V448c0 17.7 14.3 32 32 32H320zM240 160H351.5c-.7-2.8-2.1-5.4-4.2-7.4L231.4 36.7c-2.1-2.1-4.6-3.5-7.4-4.2V144c0 8.8 7.2 16 16 16zM144 349l-9.8 32.8c-6.1 20.3-24.8 34.2-46 34.2H80c-8.8 0-16-7.2-16-16s7.2-16 16-16h8.2c7.1 0 13.3-4.6 15.3-11.4l14.9-49.5c3.4-11.3 13.8-19.1 25.6-19.1s22.2 7.7 25.6 19.1l12.6 42.1c7.1-8.3 17.5-13.1 28.5-13.1c14.2 0 27.2 8 33.5 20.7l5.6 11.3h41.7l15.7-62.6c2.1-8.4 6.5-16.1 12.6-22.3L473.5 145.4c18.7-18.7 49.1-18.7 67.9 0l17.4 17.4c18.7 18.7 18.7 49.1 0 67.9L405.1 384.3c-6.2 6.2-13.9 10.5-22.3 12.6l-74.9 18.7c-2 .5-4.1 .6-6.1 .3H240c-6.1 0-11.6-3.4-14.3-8.8L215.6 387c-.9-1.8-2.8-3-4.9-3c-1.7 0-3.3 .8-4.4 2.2l-17.6 23.4c-3.6 4.8-9.7 7.2-15.6 6.2s-10.8-5.4-12.5-11.2L144 349zM518.8 168c-6.2-6.2-16.4-6.2-22.6 0l-24.8 24.8 40 40L536.2 208c6.2-6.2 6.2-16.4 0-22.6L518.8 168zM342.5 321.7c-2.1 2.1-3.5 4.6-4.2 7.4l-12.3 49 49-12.3c2.8-.7 5.4-2.2 7.4-4.2L488.7 255.4l-40-40L342.5 321.7z"
                                        fill="#053262"
                                ></path>
                            </svg>
                            <div
                                    class="absolute size-[20px] bg-[#dfff00] rounded-full bottom-[-15px] hidden max-lg:block"
                            >
                                3
                            </div>
                        </div>

                        <div
                                class="text-[20px] max-md:text-[15px] text-[#053262] font-bold"
                        >
                            اجرا و رشد
                        </div>
                        <div class="text-[16px] max-md:text-[11px] text-[#757f95]">
                            طراحی حرفه‌ای و اجرای راهکار‌های متناسب
                        </div>
                    </div>
                    <span
                            class="absolute top-[15%] -left-16 text-[#757f95] font-bold max-lg:hidden -z-6"
                    >
                - - - - - -
                <span class="bg-[#dfff00] text-[12px] px-2 p-1 rounded-full"
                >3</span
                >
                - - - - - -
              </span>
                </div>

                <div class="relative w-full">
                    <div class="flex flex-col gap-3 text-center items-center">
                        <div
                                class="relative bg-[#ffffff] shadow-[0_3px_18px_rgba(30,20,70,0.065)] size-[80px] max-md:size-[50px] flex items-center justify-center rounded-full"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="size-[40px] max-md:size-[25px]"
                                    viewBox="0 0 448 512"
                            >
                                <path
                                        d="M224 224a96 96 0 1 0 0-192 96 96 0 1 0 0 192zm128-96A128 128 0 1 1 96 128a128 128 0 1 1 256 0zM185.6 418.1l-57.2-76.3C72.6 358.8 32 410.7 32 472l0 8H416v-8c0-61.3-40.6-113.2-96.4-130.1l-57.2 76.3c-19.2 25.6-57.6 25.6-76.8 0zM132.1 307.8c5.8-1.3 11.7 1.2 15.3 5.9l63.9 85.2c6.4 8.5 19.2 8.5 25.6 0l63.9-85.2c3.6-4.7 9.5-7.2 15.3-5.9C391.4 324.3 448 391.5 448 472v8c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32v-8c0-80.5 56.6-147.7 132.1-164.1z"
                                        fill="#053262"
                                ></path>
                            </svg>
                            <div
                                    class="absolute size-[20px] bg-[#dfff00] rounded-full bottom-[-15px] hidden max-lg:block"
                            >
                                4
                            </div>
                        </div>

                        <div
                                class="text-[20px] max-md:text-[15px] text-[#053262] font-bold"
                        >
                            پشتبانی و همراهی
                        </div>
                        <div class="text-[16px] max-md:text-[11px] text-[#757f95]">
                            تحلیل عملکرد و بهبود مستمر برای رشد بیشتر
                        </div>
                    </div>
                    <span
                            class="absolute top-[15%] -left-16 text-[#757f95] font-bold max-lg:hidden -z-6"
                    >
                - - - - - -
                <span class="bg-[#dfff00] text-[12px] px-2 p-1 rounded-full"
                >4</span
                >

                - - - - - -
              </span>
                </div>

                <div class="relative w-full">
                    <div class="flex flex-col gap-3 text-center items-center">
                        <div
                                class="relative bg-[#ffffff] shadow-[0_3px_18px_rgba(30,20,70,0.065)] size-[80px] max-md:size-[50px] flex items-center justify-center rounded-full"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="size-[40px] max-md:size-[25px]"
                                    viewBox="0 0 448 512"
                            >
                                <path
                                        d="M176 60.8c-28.7 16.6-48 47.6-48 83.2H320c0-35.5-19.3-66.6-48-83.2V80c0 8.8-7.2 16-16 16s-16-7.2-16-16V32H208V80c0 8.8-7.2 16-16 16s-16-7.2-16-16V60.8zM271.2 25C318.5 43.8 352 90 352 144l16 0c8.8 0 16 7.2 16 16s-7.2 16-16 16H80c-8.8 0-16-7.2-16-16s7.2-16 16-16l16 0c0-54 33.5-100.2 80.8-119C180 10.7 192.7 0 208 0h32c15.3 0 28 10.7 31.2 25zM224 320c-65.3 0-119.1-48.9-127-112h32.3c7.6 45.4 47.1 80 94.7 80s87.1-34.6 94.7-80H351c-7.9 63.1-61.7 112-127 112zM415.8 480c-3.3-53.6-47.8-96-102.2-96H134.4C80 384 35.5 426.4 32.2 480H415.8zM0 486.4C0 412.2 60.2 352 134.4 352H224h89.6C387.8 352 448 412.2 448 486.4c0 14.1-11.5 25.6-25.6 25.6H25.6C11.5 512 0 500.5 0 486.4z"
                                        fill="#053262"
                                ></path>
                            </svg>
                            <div
                                    class="absolute size-[20px] bg-[#dfff00] rounded-full bottom-[-15px] hidden max-lg:block"
                            >
                                5
                            </div>
                        </div>

                        <div
                                class="text-[18px] max-md:text-[15px] text-[#053262] font-bold"
                        >
                            پشتیبانی و همراهی
                        </div>
                        <div class="text-[13px] max-md:text-[11px] text-[#757f95]">
                            پشتیبانی دائمی و ارائه راهکارهای جدید برای توسعه
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- اشنایی با پینا وب -->
    <section class="container max-w-[1700px] mx-auto w-11/12 py-6">
        <div dir="rtl">
            <div
                    class="grid grid-cols-2 gap-10 [direction:ltr] max-[900px]:grid-cols-1 max-[900px]:gap-6"
            >
                <div
                        class="w-full [direction:rtl] rounded-[clamp(16px,1.4vw,22px)] p-8"
                        style="box-shadow: 0 8px 40px -6px rgba(150, 135, 240, 0.25)"
                >
                    <div
                            class="relative w-full overflow-hidden bg-black/25 rounded-[clamp(16px,1.4vw,22px)] aspect-[16/8] ring-1 ring-white/10 shadow shadow-xl"
                    >
                        <video
                                class="w-full h-full object-cover"
                                poster="assets/img/video-poster-plan.jpg"
                                controls
                                preload="metadata"
                        >
                            <source
                                    src="assets/video/plan-yek-milioni.mp4"
                                    type="video/mp4"
                            />
                        </video>
                    </div>
                    <div class="mt-[clamp(10px,0.9vw,16px)]">
                        <h3
                                class="text-[#1b1640] font-extrabold leading-[1.6] text-[clamp(16px,1.3vw,20px)] mt-6"
                        >
                            آشنایی با طرح یک میلیونی
                        </h3>
                        <p
                                class="text-gray-400 leading-[1.7] mt-1 text-[clamp(12px,1vw,15px)] max-w-[420px]"
                        >
                            در سه دقیقه ببینید طرح یک میلیونی پیناوب چطور کار می‌کند و چه
                            چیزی برای استارتاپ شما در بر دارد.
                        </p>
                    </div>
                </div>
                <div
                        class="w-full [direction:rtl] flex flex-col justify-center backdrop-blur-sm border border-white/10 bg-[#1b1640] rounded-[clamp(16px,1.4vw,22px)] p-[clamp(20px,3.5vw,60px)] gap-6"
                >
                    <div class="mb-4">
                        <h3
                                class="text-white font-extrabold leading-[1.5] text-[clamp(18px,1.5vw,24px)] mb-1"
                        >
                            درخواست مشاوره رایگان
                        </h3>
                        <p
                                class="text-[#c9c7d6] leading-[1.6] mb-[clamp(10px,0.9vw,14px)] text-[clamp(12px,1vw,15px)]"
                        >
                            اطلاعاتتان را بگذارید، کارشناسان پیناوب در کمتر از یک روز کاری
                            با شما تماس می‌گیرند.
                        </p>
                    </div>
                    <form class="flex flex-col gap-3">
                        <input
                                type="text"
                                placeholder="نام و نام خانوادگی"
                                class="w-full h-[42px] px-4 rounded-full bg-white/10 text-white placeholder-white/50 border border-white/15 outline-none text-[14px] focus:border-[#9a8df2] focus:ring-2 focus:ring-[#9a8df2]/30 transition-colors"
                        />
                        <input
                                type="tel"
                                dir="rtl"
                                placeholder="شماره تماس"
                                class="w-full h-[42px] px-4 rounded-full bg-white/10 text-white placeholder-white/50 border border-white/15 outline-none text-[14px] focus:border-[#9a8df2] focus:ring-2 focus:ring-[#9a8df2]/30 transition-colors"
                        />
                        <button
                                type="submit"
                                class="mt-1 w-full h-[42px] rounded-full bg-[#dfff00] text-[#17143d] font-bold text-[14px] transition-all duration-[250ms] hover:scale-[1.02] hover:bg-[#d5f500]"
                        >
                            درخواست مشاوره
                        </button>
                    </form>
                    <p class="text-[#8f8da8] text-[13px] mt-2">
                        اطلاعات شما فقط برای تماس مشاوره استفاده می‌شود.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- دسته بندی مشاغل -->
    <section class="container max-w-[1700px] mx-auto w-11/12 my-10 flex flex-col">
        <div class="w-full flex flex-col items-center justify-center">
            <h2 class="font-bold text-(--dark-navy) text-3xl">کسب و کار های ما</h2>
            <span class="flex flex-col items-center justify-center">
            <span class="text-gray-400 leading-[1.7] text-[clamp(12px,1vw,15px)]">برای هر نوع کسب و کاری ،راهکار های اختصاصی و موثر داریم;</span>
            <span class="text-gray-400 leading-[1.7] text-[clamp(12px,1vw,15px)]">از طلا فروشی گرفته تاانلاین شاپوکافه رستوران.</span>
          </span>
        </div>
        <div class="w-full flex flex-col items-center justify-center my-10">
            <div class="w-full grid grid-cols-2 lg:grid-cols-3 gap-x-2 md:gap-x-7 lg:gap-x-12 gap-y-2 md:gap-y-5 lg:gap-y-8">
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        فروش انلاین
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/shap.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        کافه رستوران
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/caffe.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        فروشگاهی
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/shaping.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        پزشکی
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/doctr.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        خدماتی
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/seting.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        اموزشی
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/techer.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        استارتاپ ها
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/rocet.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        برندهای شخصی
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/contet.png" alt="logo">
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white rounded-xl shadow-xl px-2 md:px-5 py-1 md:py-2 cursor-pointer col-span-2 lg:col-span-1">
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                        <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                        </svg>
                    </div>
                    <div class="font-bold text-xs sm:text-sm md:text-lg lg:text-xl xl:text-2xl text-[#171641]">
                        سیار خدمات و کارها
                    </div>
                    <div class="">
                        <img class="size-8 sm:size-10 md:size-16" src="./assets/img/ooo.png" alt="logo">
                    </div>
                </div>
            </div>
            <div class="w-35 md:w-45 bg-(--primary-purple)/30 flex items-center justify-center mt-8 md:mt-18 gap-3 py-2 rounded-full">
                <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                    <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                    </svg>
                </div>
                <div class="font-bold text-[#171641] text-xs md:text-base"> وخیلی بیشتر‌...</div>
            </div>
        </div>
    </section>
    <!-- کامبنیوتی -->
    <section class="w-full bg-[#303385] flex flex-col justify-center items-center py-5">
        <div class="container max-w-[1700px] mx-auto w-11/12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 p-3 gap-5 justify-center items-center">
            <div class="w-full bg-[#303385] flex justify-center items-start py-3 flex-col gap-7">
                <div class="flex flex-col gap-3">
                    <h2 class="font-bold text-3xl xl:text-4xl text-white">کامیونیتی های ما</h2>
                    <h2 class="font-bold text-xl xl:text-3xl text-blue-200 text-nowrap">برای رشد کسب و کار شما</h2>
                    <span class="text-white text-sm">با پیوستن به هر کدام از این کامیونیتی ها،از ابزارها،تخفیف ها و فرصت ها بهره مند شوید.</span>
                </div>
                <div class="flex flex-col gap-5">
                    <div class="flex flex-col gap-4">
                        <div class="flex justify-center items-center gap-3 ">
                            <div class="size-10 bg-[#6053C0] rounded-full flex justify-center items-center">
                                <svg width="500" height="500" viewBox="0 0 500 500"xmlns="http://www.w3.org/2000/svg"><rect x="145" y="285" width="38" height="85"rx="8" fill="#FFFFFF"/>
                                    <rect x="210" y="250" width="38" height="120" rx="8" fill="#FFFFFF"/><rect x="275" y="210" width="38" height="160" rx="8" fill="#FFFFFF"/>
                                    <path d="M145 265L190 220L225 245 L300 170" fill="none" stroke="#FFFFFF" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M270 170H300V200" fill="none" stroke="#FFFFFF" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="w-full flex flex-col">
                                <span class="text-white font-medium">افزایش اعتبار و دیده شدن</span>
                                <span class="text-sm text-white font-normal">با حضور در جامعه هدف بیشتر دیده شوید.</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex justify-center items-center gap-3 ">
                            <div class="size-10 bg-[#6053C0] rounded-full flex justify-center items-center">
                                <svg width="500" height="500" viewBox="0 0 500 500"xmlns="http://www.w3.org/2000/svg"><rect x="145" y="285" width="38" height="85"rx="8" fill="#FFFFFF"/>
                                    <rect x="210" y="250" width="38" height="120" rx="8" fill="#FFFFFF"/><rect x="275" y="210" width="38" height="160" rx="8" fill="#FFFFFF"/>
                                    <path d="M145 265L190 220L225 245 L300 170" fill="none" stroke="#FFFFFF" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M270 170H300V200" fill="none" stroke="#FFFFFF" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="w-full flex flex-col">
                                <span class="text-white font-medium">فروش بیشتر</span>
                                <span class="text-sm text-white font-normal">از تخفیفات و پیشنهادات ویژه استفاده کنید.</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="flex justify-center items-center gap-3 ">
                            <div class="size-10 bg-[#6053C0] rounded-full flex justify-center items-center">
                                <svg width="500" height="500" viewBox="0 0 500 500"xmlns="http://www.w3.org/2000/svg"><rect x="145" y="285" width="38" height="85"rx="8" fill="#FFFFFF"/>
                                    <rect x="210" y="250" width="38" height="120" rx="8" fill="#FFFFFF"/><rect x="275" y="210" width="38" height="160" rx="8" fill="#FFFFFF"/>
                                    <path d="M145 265L190 220L225 245 L300 170" fill="none" stroke="#FFFFFF" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M270 170H300V200" fill="none" stroke="#FFFFFF" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="w-full flex flex-col">
                                <span  class="text-white font-medium">پشتیبانی و تعامل مستقیم</span>
                                <span class="text-sm text-white font-normal">در کنار شما در تمام مراحل رشد کسب و کار</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full h-100 bg-[#ffffff] flex flex-col justify-center items-center gap-4 rounded-2xl">
                <div class="h-[35%] flex items-center justify-center">
                    <img class="max-h-40" src="./assets/img/file_00000000e31c8210aacfba37765ae775.png" alt="">
                </div>
                <div class="flex flex-col gap-5 justify-center items-center">
                    <span class="text-3xl text-[#303385] font-bold">انلاین شاپ ها</span>
                    <span class="w-30 bg-blue-500 h-1"></span>
                    <p class="w-11/12 text-sm line-clamp-2">محصولات خود را به مخاطبن بیشتر معرفی کنید و فروش خود را به سطح بعدی ببرید.</p>
                </div>
                <div class="size-12 rounded-full bg-[#303385] flex justify-center items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </div>
            </div>
            <div class="w-full h-100 bg-[#ffffff] flex flex-col justify-center items-center gap-4 rounded-2xl">
                <div class="h-[35%] flex items-center justify-center">
                    <img class="max-h-40" src="./assets/img/file_000000000c34821091bb502e1105d9bc.png" alt="">
                </div>
                <div class="flex flex-col gap-5 justify-center items-center">
                    <span class="text-3xl text-[#303385] font-bold">طلا فروش ها</span>
                    <span class="w-30 bg-yellow-400 h-1"></span>
                    <p class="w-11/12 text-sm line-clamp-2">محصولات خود را به هزاران مشتری علاقه مند معرفی کنیدوفروش خود را گسترش دهید.</p>
                </div>
                <div class="size-12 rounded-full bg-[#303385] flex justify-center items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </div>
            </div>
            <div class="w-full h-100 bg-[#ffffff] flex flex-col justify-center items-center gap-4 rounded-2xl">
                <div class="h-[35%] flex items-center justify-center">
                    <img class="max-h-40" src="./assets/img/file_00000000ab4081f4b54177d78e73c88d.png" alt="">
                </div>
                <div class="flex flex-col gap-5 justify-center items-center">
                    <span class="text-3xl text-[#303385] font-bold">کافه و رستوران ها</span>
                    <span class="w-30 bg-[#dfff00]  h-1"></span>
                    <p class="w-11/12 text-sm line-clamp-2">منوی خود را معرفی کنید،مشتریان جدید جذب کنیدوفروش خود را افزایش دهید.</p>
                </div>
                <div class="size-12 rounded-full bg-[#303385] flex justify-center items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </section>
    <!-- چرا پیناوب -->
    <section
            id="whyPinaweb"
            class="container max-w-[1700px] mx-auto w-11/12 mx-auto flex flex-col items-center justify-center gap-10 py-8"
    >
        <div class="w-full flex flex-col justify-center items-center gap-8">
            <div class="flex items-center gap-2 relative">
                <!-- <span class="size-2 rounded-full bg-[var(--light-lime)]"></span> -->
                <h2 class="font-bold text-[var(--dark-navy)] text-3xl">
                    چرا پیناوب؟
                </h2>
                <div
                        class="absolute bg-[var(--light-lime)] w-[80%] h-[2.5px] bottom-[-10px] right-[6%] z-[-1]"
                ></div>
            </div>

            <div
                    class="w-full grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 max-md:gap-5"
            >
                <div class="w-full flex flex-col items-center gap-5">
                    <div
                            class="w-11/12 flex max-md:flex-row-reverse items-center justify-end border-1 border-dotted border-zinc-200 gap-4 px-10 py-2 rounded-xl shadow-md"
                    >
                        <div class="text-right md:text-left space-y-2">
                            <h3 class="font-bold text-[var(--dark-navy)]">
                                طراحی اختصاصی
                            </h3>
                            <p class="text-[var(--secondary-text-color)]">
                                طراحی سایت متناسب با نیاز کسب و کار شما
                            </p>
                        </div>
                        <div class="">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 100 100"
                                    class="size-8 fill-none stroke-[var(--light-lime)]"
                            >
                                <circle cx="50" cy="50" r="40" stroke-width="6" />
                                <path
                                        d="M 32 52 L 46 66 L 70 35"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                />
                            </svg>
                        </div>
                    </div>

                    <div
                            class="w-11/12 flex max-md:flex-row-reverse items-center justify-end border-1 border-dotted border-zinc-200 gap-4 px-10 py-2 rounded-xl shadow-md"
                    >
                        <div class="text-right md:text-left space-y-2">
                            <h3 class="font-bold text-[var(--dark-navy)]">
                                تعهد به کیفیت
                            </h3>
                            <p class="text-[var(--secondary-text-color)]">
                                ارائه بهترین کیفیت در کوتاه ترین زمان
                            </p>
                        </div>
                        <div class="">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 100 100"
                                    class="size-8 fill-none stroke-[var(--light-lime)]"
                            >
                                <circle cx="50" cy="50" r="40" stroke-width="6" />
                                <path
                                        d="M 32 52 L 46 66 L 70 35"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                />
                            </svg>
                        </div>
                    </div>

                    <div
                            class="w-11/12 flex max-md:flex-row-reverse items-center justify-end border-1 border-dotted border-zinc-200 gap-4 px-10 py-2 rounded-xl shadow-md"
                    >
                        <div class="text-right md:text-left space-y-2">
                            <h3 class="font-bold text-[var(--dark-navy)]">
                                رضایت مشتریان
                            </h3>
                            <p class="text-[var(--secondary-text-color)]">
                                مهم ترین سرمایه ما رضایت شماست
                            </p>
                        </div>
                        <div class="">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 100 100"
                                    class="size-8 fill-none stroke-[var(--light-lime)]"
                            >
                                <circle cx="50" cy="50" r="40" stroke-width="6" />
                                <path
                                        d="M 32 52 L 46 66 L 70 35"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="block max-lg:hidden">
                    <img
                            src="./assets/img/file_00000000b54c821094bd39b1451668f8.png"
                            alt=""
                    />
                </div>
                <div class="w-full flex flex-col items-center gap-5">
                    <div
                            class="w-11/12 flex items-center justify-start gap-4 border-1 border-dotted border-zinc-200 px-10 py-2 rounded-xl shadow-md"
                    >
                        <div class="">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 100 100"
                                    class="size-8 fill-none stroke-[var(--light-lime)]"
                            >
                                <circle cx="50" cy="50" r="40" stroke-width="6" />
                                <path
                                        d="M 32 52 L 46 66 L 70 35"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                />
                            </svg>
                        </div>
                        <div class="text-right space-y-2">
                            <h3 class="font-bold text-[var(--dark-navy)]">
                                تجربه و تخصص
                            </h3>
                            <p class="text-[var(--secondary-text-color)]">
                                تیم حرفه ای با سال تجربه طراحی و توسعه
                            </p>
                        </div>
                    </div>
                    <div
                            class="w-11/12 flex items-center justify-start gap-4 border-1 border-dotted border-zinc-200 px-10 py-2 rounded-xl shadow-md"
                    >
                        <div class="">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 100 100"
                                    class="size-8 fill-none stroke-[var(--light-lime)]"
                            >
                                <circle cx="50" cy="50" r="40" stroke-width="6" />
                                <path
                                        d="M 32 52 L 46 66 L 70 35"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                />
                            </svg>
                        </div>
                        <div class="text-right space-y-2">
                            <h3 class="font-bold text-[var(--dark-navy)]">
                                پشتیبانی همه ساعته
                            </h3>
                            <p class="text-[var(--secondary-text-color)]">
                                در تمام مراحل پروژه همراه شما هستیم
                            </p>
                        </div>
                    </div>
                    <div
                            class="w-11/12 flex items-center justify-start gap-4 border-1 border-dotted border-zinc-200 px-10 py-2 rounded-xl shadow-md"
                    >
                        <div class="">
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 100 100"
                                    class="size-8 fill-none stroke-[var(--light-lime)]"
                            >
                                <circle cx="50" cy="50" r="40" stroke-width="6" />
                                <path
                                        d="M 32 52 L 46 66 L 70 35"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                />
                            </svg>
                        </div>
                        <div class="text-right space-y-2">
                            <h3 class="font-bold text-[var(--dark-navy)]">
                                قیمت گذاری شفاف
                            </h3>
                            <p class="text-[var(--secondary-text-color)]">
                                بدون هزینه پنهان و با منصفانه ترین قیمت
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- نمونه کار ها -->
    <section id="portfolio" class="container max-w-[1700px] mx-auto w-11/12 py-8">
        <div class="w-full flex flex-col items-center gap-10 mx-auto">
            <div class="flex items-center gap-2">
                <span class="size-2 rounded-full bg-(--light-lime)"></span>
                <h2 class="font-bold text-3xl">
                    <span class="text-(--dark-navy)">نمونه کارهای </span>
                    <span class="text-(--medium-purple)">پیناوب</span>
                </h2>
            </div>
            <div class="relative w-full min-w-0 px-0">
                <!-- دکمه سمت راست: برگشت به عقب -->
                <button
                        type="button"
                        onclick="document.getElementById('portfolioSlider').scrollBy({left: 200, behavior: 'smooth'})"
                        class="absolute -right-0 max-md:-right-0 top-[140px] z-10 size-10 max-md:size-9 max-sm:size-8 rounded-full flex items-center justify-center bg-[var(--medium-purple)] text-white transition-all duration-300 shadow-lg cursor-pointer"
                >
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="size-4 max-sm:size-3"
                            viewBox="0 0 320 512"
                            fill="currentColor"
                    >
                        <path
                                d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"
                        />
                    </svg>
                </button>
                <!-- دکمه سمت چپ: رفتن به جلو -->
                <button
                        type="button"
                        onclick="document.getElementById('portfolioSlider').scrollBy({left: -200, behavior: 'smooth'})"
                        class="absolute -left-0 max-md:-left-0 top-[140px] z-10 size-10 max-md:size-9 max-sm:size-8 rounded-full flex items-center justify-center bg-[var(--medium-purple)] text-white transition-all duration-300 shadow-lg cursor-pointer"
                >
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="size-4 max-sm:size-3"
                            viewBox="0 0 320 512"
                            fill="currentColor"
                    >
                        <path
                                d="M9.4 278.6c-12.5-12.5-12.5-32.8 0-45.3l192-192c12.5-12.5 32.8-12.5 45.3 0s12.5 32.8 0 45.3L77.3 256l169.4 169.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0l-192-192z"
                        />
                    </svg>
                </button>
                <div id="portfolioSlider" dir="ltr" class="flex items-center gap-5 lg:[direction:rtl] overflow-x-auto scroll-smooth [-ms-overflow-style:'none'] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden py-5">
                    <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                        <div class="w-full">
                            <img class="w-80 h-50" src="./assets/img/arya.jpeg" alt="">
                        </div>
                        <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                            <div class="text-(--medium-purple) text-lg font-bold">کافه رستوران آریا</div>
                            <div class="flex flex-col">
                                <span class="text-sm text-zinc-500">طراحی سایت کافه رستوران با تمرکز بر</span>
                                <span class="text-sm text-zinc-500">نمایش منوی آنلاین و تجربه کاربری جذاب.</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="w-2"></span>
                                <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                                    <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                کافه رستوران
                            </div>
                        </div>
                    </a>
                    <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                        <div class="w-full">
                            <img class="w-80 h-50" src="./assets/img/notrino.jpeg" alt="">
                        </div>
                        <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                            <div class="text-(--medium-purple) text-lg font-bold">فروشگاه لوازم جانبی </div>
                            <div class="flex flex-col">
                                <span class="text-sm text-zinc-500">تجربه فروشگاه اینترنتی با تجربه کابر</span>
                                <span class="text-sm text-zinc-500">ساده و فرایند خرید سریع</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="w-2"></span>
                                <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                                    <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                فروشگاه اینترنتی
                            </div>
                        </div>
                    </a>
                    <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                        <div class="w-full">
                            <img class="w-80 h-50" src="./assets/img/arya.jpeg" alt="">
                        </div>
                        <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                            <div class="text-(--medium-purple) text-lg font-bold">کافه رستوران آریا</div>
                            <div class="flex flex-col">
                                <span class="text-sm text-zinc-500">طراحی سایت کافه رستوران با تمرکز بر</span>
                                <span class="text-sm text-zinc-500">نمایش منوی آنلاین و تجربه کاربری جذاب.</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="w-2"></span>
                                <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                                    <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                کافه رستوران
                            </div>
                        </div>
                    </a>
                    <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                        <div class="w-full">
                            <img class="w-80 h-50" src="./assets/img/shahkar.jpeg" alt="">
                        </div>
                        <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                            <div class="text-(--medium-purple) text-lg font-bold">فروشگاه چاپ بنر</div>
                            <div class="flex flex-col">
                                <span class="text-sm text-zinc-500">تجربه فروشگاه اینترنتی با تجربه کابر</span>
                                <span class="text-sm text-zinc-500">ساده و فرایند خرید سریع</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="w-2"></span>
                                <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                                    <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                فروشگاه اینترنتی
                            </div>
                        </div>
                    </a>
                    <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                        <div class="w-full">
                            <img class="w-80 h-50" src="./assets/img/shahkar.jpeg" alt="">
                        </div>
                        <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                            <div class="text-(--medium-purple) text-lg font-bold">فروشگاه چاپ بنر</div>
                            <div class="flex flex-col">
                                <span class="text-sm text-zinc-500">تجربه فروشگاه اینترنتی با تجربه کابر</span>
                                <span class="text-sm text-zinc-500">ساده و فرایند خرید سریع</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="w-2"></span>
                                <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                                    <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                فروشگاه اینترنتی
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- منابع -->
    <section
            class="container max-w-[1700px] mx-auto w-11/12 flex justify-center items-center"
    >
        <div
                class="w-full grid grid-cols-4 max-[850px]:grid-cols-2 max-[550px]:grid-cols-1 gap-5"
        >
            <div class="flex flex-col gap-4 justify-center items-start">
                <span class="font-bold text-3xl">منابع آموزشی</span>
                <span class="font-medium text-2xl text-(--dark-purple)"
                >مقالات</span
                >
                <span class="text-(--medium-purple) font-normal text-[14px]"
                >دانش،تجربه و راهکارهای عملی برای رشد کسب و کار شما</span
                >
                <button class="flex justify-center gap-1">
                    <a class="text-(--dark-purple) font-semibold text-nowrap" href="#"
                    >مشاهده همه مقالات</a
                    >
                    <svg
                            class=""
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    >
                        <path d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>
            <div
                    class="h-65 max-[1072px]:h-55 max-[850px]:h-70 max-[640px]:h-55 max-[550px]:h-70 mx-auto w-full bg-[#F5F5F5] shadow relative rounded-2xl"
            >
                <img
                        class="rounded-t-2xl w-full max-[850px]:h-50 max-[640px]:h-40 max-[550px]:h-50"
                        src="./assets/img/resorse-1.png"
                        alt=""
                />

                <div
                        class="absolute w-fit py-1 px-2 bg-[#dfff00] rounded-3xl top-5 right-3 flex justify-center items-center"
                >
              <span class="text-nowrap font-semibold text-[14px]"
              >دیجیتال مارکتینگ</span
              >
                </div>
                <div
                        class="w-10/12 h-35 max-[1072px]:h-30 bg-(--white) shadow absolute bottom-5 rounded-2xl flex flex-col justify-center items-start gap-5 p-3"
                >
              <span
                      class="text-(--dark-purple) font-medium line-clamp-2 max-[1072px]:text-[14px]"
              >چگونه با تبلیغات هدفمند رول خود را افزایش دهیم؟</span
              >
                    <span
                            class="text-(--medium-purple) font-medium max-[1072px]:text-[14px]"
                    >6دقیقه مطالعه</span
                    >
                </div>
                <div class="absolute left-3 bottom-6">
                    <svg
                            class="mt-1"
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    >
                        <path d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </div>
            </div>

            <div
                    class="h-65 max-[1072px]:h-55 max-[850px]:h-70 max-[640px]:h-55 max-[550px]:h-70 mx-auto w-full bg-[#F5F5F5] shadow relative rounded-2xl"
            >
                <img
                        class="rounded-t-2xl w-full max-[850px]:h-50 max-[640px]:h-40 max-[550px]:h-50"
                        src="./assets/img/resorse-2.png"
                        alt=""
                />

                <div
                        class="absolute w-fit py-1 px-2 bg-[#dfff00] rounded-2xl top-5 right-3 flex justify-center items-center"
                >
              <span class="text-nowrap font-semibold text-[14px]"
              >دیجیتال مارکتینگ</span
              >
                <path
                  d="M9.4 278.6c-12.5-12.5-12.5-32.8 0-45.3l192-192c12.5-12.5 32.8-12.5 45.3 0s12.5 32.8 0 45.3L77.3 256l169.4 169.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0l-192-192z"
                />
              </svg>
            </button>
            <div id="portfolioSlider" dir="ltr" class="flex items-center gap-5 lg:[direction:rtl] overflow-x-auto scroll-smooth [-ms-overflow-style:'none'] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden py-5">
              <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                <div class="w-full">
                  <img class="w-80 h-50" src="./assets/img/arya.jpeg" alt="">
                </div>
                <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                  <div class="text-(--medium-purple) text-lg font-bold">کافه رستوران آریا</div>
                  <div class="flex flex-col">
                    <span class="text-sm text-zinc-500">طراحی سایت کافه رستوران با تمرکز بر</span>
                    <span class="text-sm text-zinc-500">نمایش منوی آنلاین و تجربه کاربری جذاب.</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="w-2"></span>
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                      <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                      </svg>
                    </div>
                  </div>
                  <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                    <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="21" r="1"></circle>
                      <circle cx="20" cy="21" r="1"></circle>
                      <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                     کافه رستوران
                  </div>
                </div>
              </a>
              <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                <div class="w-full">
                  <img class="w-80 h-50" src="./assets/img/notrino.jpeg" alt="">
                </div>
                <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                  <div class="text-(--medium-purple) text-lg font-bold">فروشگاه لوازم جانبی </div>
                  <div class="flex flex-col">
                    <span class="text-sm text-zinc-500">تجربه فروشگاه اینترنتی با تجربه کابر</span>
                    <span class="text-sm text-zinc-500">ساده و فرایند خرید سریع</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="w-2"></span>
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                      <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                      </svg>
                    </div>
                  </div>
                  <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                    <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="21" r="1"></circle>
                      <circle cx="20" cy="21" r="1"></circle>
                      <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    فروشگاه اینترنتی
                  </div>
                </div>
              </a>
              <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                <div class="w-full">
                  <img class="w-80 h-50" src="./assets/img/arya.jpeg" alt="">
                </div>
                <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                  <div class="text-(--medium-purple) text-lg font-bold">کافه رستوران آریا</div>
                  <div class="flex flex-col">
                    <span class="text-sm text-zinc-500">طراحی سایت کافه رستوران با تمرکز بر</span>
                    <span class="text-sm text-zinc-500">نمایش منوی آنلاین و تجربه کاربری جذاب.</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="w-2"></span>
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                      <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                      </svg>
                    </div>
                  </div>
                  <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                    <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="21" r="1"></circle>
                      <circle cx="20" cy="21" r="1"></circle>
                      <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                     کافه رستوران
                  </div>
                </div>
              </a>
              <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                <div class="w-full">
                  <img class="w-80 h-50" src="./assets/img/shahkar.jpeg" alt="">
                </div>
                <div class="absolute bottom-0 w-full h-30 bg-white px-5 py-3 rounded-lg">
                  <div class="text-(--medium-purple) text-lg font-bold">فروشگاه چاپ بنر</div>
                  <div class="flex flex-col">
                    <span class="text-sm text-zinc-500">تجربه فروشگاه اینترنتی با تجربه کابر</span>
                    <span class="text-sm text-zinc-500">ساده و فرایند خرید سریع</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="w-2"></span>
                    <div class="w-4 md:w-6 h-4 md:h-6 bg-(--light-lime) rounded-full flex items-center justify-center">
                      <svg class="fill-[#171641] size-3 md:size-4 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/>
                      </svg>
                    </div>
                  </div>
                  <div class="absolute -top-5 bg-(--light-lime) rounded-full px-3 py-1 w-fit text-xs flex items-center justify-center gap-2">
                    <svg class="size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="21" r="1"></circle>
                      <circle cx="20" cy="21" r="1"></circle>
                      <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    فروشگاه اینترنتی
                  </div>
                </div>
              </a>
              <a href="#" class="relative min-w-75 h-78  overflow-hidden rounded-xl border-2 border-zinc-300 shadow-lg">
                <div class="w-full">
                  <img class="w-80 h-50" src="./assets/img/shahkar.jpeg" alt="">
                </div>
                <div class="absolute left-3 bottom-6">
                    <svg
                            class="mt-1"
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    >
                        <path d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </div>
            </div>

            <div
                    class="h-65 max-[1072px]:h-55 max-[850px]:h-70 max-[640px]:h-55 max-[550px]:h-70 mx-auto w-full bg-[#F5F5F5] shadow relative rounded-2xl"
            >
                <img
                        class="rounded-t-2xl w-full max-[850px]:h-50 max-[640px]:h-40 max-[550px]:h-50"
                        src="./assets/img/resorse-3.png"
                        alt=""
                />

                <div
                        class="absolute w-fit py-1 px-2 bg-[#dfff00] rounded-2xl top-5 right-3 flex justify-center items-center"
                >
              <span class="text-nowrap font-semibold text-[14px]"
              >دیجیتال مارکتینگ</span
              >
                </div>
                <div
                        class="w-10/12 h-35 max-[1072px]:h-30 bg-(--white) shadow absolute bottom-5 rounded-2xl flex flex-col justify-center items-start gap-5 p-3"
                >
              <span
                      class="text-(--dark-purple) font-medium line-clamp-2 max-[1072px]:text-[14px]"
              >چگونه با تبلیغات هدفمند رول خود را افزایش دهیم؟</span
              >
                    <span
                            class="text-(--medium-purple) font-medium max-[1072px]:text-[14px]"
                    >6دقیقه مطالعه</span
                    >
                </div>
                <div class="absolute left-3 bottom-6">
                    <svg
                            class="mt-1"
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    >
                        <path d="M19 12H5M12 19l-7-7 7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </section>
    <!-- نظرات -->
    <section dir="rtl" class="w-full pt-[26px] pb-[26px]">
        <div
                class="w-full mx-auto relative bg-[#f7f6ff] lg:bg-transparent rounded-none"
        >
            <img
                    src="assets/img/file_00000000f45881f4b3620288ace935c1.png"
                    alt="background"
                    class="hidden lg:block w-full h-auto object-cover"
            />
            <div
                    class="relative lg:absolute lg:inset-0 flex flex-col items-center justify-start pt-8 px-4"
            >
                <h2
                        class="text-2xl sm:text-3xl font-bold text-[#303385] text-center"
                >
                    نظرات مشتریان
                </h2>
                <p class="mt-2 text-sm sm:text-md text-[#9a8df2] text-center">
                    نظرات مشتریان ما، انگیزه‌ای برای ادامه مسیر است.
                </p>
            </div>

            <div
                    class="container max-w-[1700px] mx-auto w-11/12 relative lg:absolute lg:inset-0 flex flex-row lg:flex-row gap-6 lg:gap-8 items-center justify-start lg:justify-center pb-4 mt-6 lg:mt-10 overflow-x-auto lg:overflow-visible no-scrollbar"
            >
                <div
                        class="w-[350px] sm:w-[370px] lg:w-[27%] lg:max-w-none flex-shrink-0 bg-white rounded-[35px] p-4 shadow shadow-lg"
                >
                    <div
                            class="flex flex-row items-center justify-between px-4 sm:px-6 py-3"
                    >
                        <div class="flex flex-col gap-2">
                            <h5 class="text-sm font-bold text-[#303385]">رضا کریمی</h5>
                            <h6 class="text-xs text-[#303385]">مشتری فروشگاهی</h6>
                        </div>
                        <img
                                src="assets/img/images (4).jpg"
                                class="w-14 h-14 lg:w-15 lg:h-15 border border-gray-300 object-cover rounded-full"
                        />
                    </div>
                    <div class="flex items-center gap-2 lg:gap-0 px-3 sm:px-5">
                        <div
                                class="w-12 h-12 bg-[#9a8df2] rounded-full flex items-center justify-center shrink-0 cursor-pointer"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 384 512"
                            >
                                <path
                                        d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"
                                        fill="#fff"
                                />
                            </svg>
                        </div>
                        <div
                                class="flex items-center gap-3 px-4 py-3 bg-white/5 border border-white/10 rounded-2xl w-full sm:w-[260px]"
                        >
                            <div
                                    class="flex items-center gap-[2px] h-8 flex-1 overflow-hidden"
                            >
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                            </div>
                            <span class="text-[11px] text-gray-400 whitespace-nowrap">
                    02:48
                  </span>
                        </div>
                    </div>
                    <p class="text-[#303385] text-md w-full py-3 px-2 line-clamp-3">
                        ما از کیفیت کار و تعهد تیم پیناوب خیلی راضی هستیم. تجربه متفاوت
                        و حرفه ای داشتیم .
                    </p>
                    <div class="flex flex-row gap-0.5 px-2">
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                    </div>
                </div>

                <div
                        class="w-[350px] sm:w-[320px] lg:w-[27%] lg:max-w-none flex-shrink-0 bg-white rounded-[35px] p-4 shadow shadow-lg"
                >
                    <div
                            class="flex flex-row items-center justify-between px-4 sm:px-6 py-3"
                    >
                        <div class="flex flex-col gap-2">
                            <h5 class="text-sm font-bold text-[#303385]">سارا احمدی</h5>
                            <h6 class="text-xs text-[#303385]">مشتری سایت</h6>
                        </div>
                        <img
                                src="assets/img/3d-illustration-of-smiling-people-close-up-portraits-Top-3.jpg"
                                class="w-14 h-14 lg:w-15 lg:h-15 border border-gray-300 object-cover rounded-full"
                        />
                    </div>
                    <div class="flex items-center gap-2 lg:gap-0 px-3 sm:px-5">
                        <div
                                class="w-12 h-12 bg-[#9a8df2] rounded-full flex items-center justify-center shrink-0 cursor-pointer"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 384 512"
                            >
                                <path
                                        d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"
                                        fill="#fff"
                                />
                            </svg>
                        </div>
                        <div
                                class="flex items-center gap-3 px-4 py-3 bg-white/5 border border-white/10 rounded-2xl w-full sm:w-[260px]"
                        >
                            <div
                                    class="flex items-center gap-[2px] h-8 flex-1 overflow-hidden"
                            >
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                            </div>
                            <span class="text-[11px] text-gray-400 whitespace-nowrap">
                    02:48
                  </span>
                        </div>
                    </div>
                    <p class="text-[#303385] text-md w-full py-3 px-2 line-clamp-3">
                        طراحی سایت ما فوق العاده بود، و دقیقا طبق خواسته هامون انجام شد
                        و پشتیبانی همیشه در دسترس بود .
                    </p>
                    <div class="flex flex-row gap-0.5 px-2">
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                    </div>
                </div>

                <div
                        class="w-[350px] sm:w-[320px] lg:w-[27%] lg:max-w-none flex-shrink-0 bg-white rounded-[35px] p-4 shadow shadow-lg"
                >
                    <div
                            class="flex flex-row items-center justify-between px-4 sm:px-6 py-3"
                    >
                        <div class="flex flex-col gap-2">
                            <h5 class="text-sm font-bold text-[#303385]">محمد یوسفی</h5>
                            <h6 class="text-xs text-[#303385]">مدیر فروشگاه آنلاین</h6>
                        </div>
                        <img
                                src="assets/img/3d-illustration-of-smiling-people-close-up-portraits-Top-2.jpg"
                                class="w-14 h-14 lg:w-15 lg:h-15 border border-gray-300 object-cover rounded-full"
                        />
                    </div>
                    <div class="flex items-center gap-2 lg:gap-0 px-3 sm:px-5">
                        <div
                                class="w-12 h-12 bg-[#9a8df2] rounded-full flex items-center justify-center shrink-0 cursor-pointer"
                        >
                            <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="18"
                                    height="18"
                                    viewBox="0 0 384 512"
                            >
                                <path
                                        d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"
                                        fill="#fff"
                                />
                            </svg>
                        </div>
                        <div
                                class="flex items-center gap-3 px-4 py-3 bg-white/5 border border-white/10 rounded-2xl w-full sm:w-[260px]"
                        >
                            <div
                                    class="flex items-center gap-[2px] h-8 flex-1 overflow-hidden"
                            >
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-8 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-4 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-6 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-3 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-7 bg-[#9a8df2] rounded-full"></span>
                                <span class="w-[2px] h-5 bg-[#9a8df2] rounded-full"></span>
                            </div>
                            <span class="text-[11px] text-gray-400 whitespace-nowrap">
                    02:48
                  </span>
                        </div>
                    </div>
                    <p class="text-[#303385] text-md w-full py-3 px-2 line-clamp-3">
                        همکاری با پیناوب واقعا عالی بود، پشتبانی سریع و حرفه ای شون مارو
                        خیلی راضی کرد پیشنهاد میکنم باهشون همکاری کنید.
                    </p>
                    <div class="flex flex-row gap-0.5 px-2">
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                        <svg
                                class="h-5 w-5 text-yellow-300"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                        >
                            <path
                                    d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.8L10 14.9l-5.2 2.73.99-5.8-4.21-4.1 5.82-.85L10 1.5z"
                            ></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div
                    class="relative lg:absolute lg:inset-0 custom-dots-container flex items-center justify-center lg:top-100 gap-3 mt-4 lg:mt-8 pb-4 lg:pb-0"
            >
                <button
                        class="dot-btn w-3.5 h-3.5 rounded-full bg-[#9a8df2] shadow-sm transition-all duration-300 hover:bg-[#9a8df2]/80"
                        data-index="0"
                        aria-label="اسلاید ۱"
                ></button>
                <button
                        class="dot-btn w-3 h-3 rounded-full bg-gray-300 transition-all duration-300 hover:bg-[#9a8df2]/60"
                        data-index="1"
                        aria-label="اسلاید ۲"
                ></button>
                <button
                        class="dot-btn w-3 h-3 rounded-full bg-gray-300 transition-all duration-300 hover:bg-[#9a8df2]/60"
                        data-index="2"
                        aria-label="اسلاید ۳"
                ></button>
            </div>

            <button
                    class="carousel-next-btn hidden lg:flex absolute top-1/2 -translate-y-1/2 z-10 w-11 h-11 md:w-12 md:h-12 rounded-full bg-white/90 shadow-md border border-gray-200 items-center justify-center cursor-pointer hover:bg-white hover:shadow-lg transition-all duration-200 text-[#303385] left-[5%]"
                    aria-label="بعدی"
            >
                <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2.5"
                        stroke="currentColor"
                        class="w-5 h-5 md:w-6 md:h-6"
                >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.5 19l-7-7 7-7"
                    />
                </svg>
            </button>

            <button
                    class="carousel-prev-btn hidden lg:flex absolute top-1/2 -translate-y-1/2 z-10 w-11 h-11 md:w-12 md:h-12 rounded-full bg-white/90 shadow-md border border-gray-200 items-center justify-center cursor-pointer hover:bg-white hover:shadow-lg transition-all duration-200 text-[#303385] right-[5%]"
                    aria-label="قبلی"
            >
                <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2.5"
                        stroke="currentColor"
                        class="w-5 h-5 md:w-6 md:h-6"
                >
                    <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8.5 5l7 7-7 7"
                    />
                </svg>
            </button>
        </div>
    </section>
    <!-- تحول در کسب و کار -->
    <section
            class="container max-w-[1700px] mx-auto w-11/12 flex justify-center items-center py-8"
    >
        <div
                class="w-full p-4 bg-[#1b1640] flex flex-col lg:flex-row justify-between items-center shadow rounded-2xl"
        >
            <div class="flex flex-col w-[90%] lg:w-6/12 gap-3 lg:mr-20">
            <span class="font-bold text-3xl text-(--white)"
            >آماده اید کسب و کار خود را متحول کنید؟</span
            >
                <span class="text-xl text-(--white)"
                >همین حالا اولین قدم را بردارید،ما در کنار شما هستیم</span
                >
                <div class="relative flex justify-end bottom-2">
                    <button class="flex gap-2 w-30 bg-[#dfff00] rounded-2xl p-2">
                        <span class="font-bold text-lg text-nowrap">شروع کنید</span>
                        <svg
                                class="mt-1"
                                xmlns="http://www.w3.org/2000/svg"
                                width="22"
                                height="22"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="black"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                        >
                            <path d="M19 12H5M12 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <img
                    class="w-80"
                    src="./assets/img/file_0000000076008243aa3a21d985bc965d.png"
                    alt=""
            />
        </div>
    </section>
</main>
<!-- max-lg:flex-col-reverse -->
<footer class="container max-w-[1700px] mx-auto w-11/12 flex justify-center items-center">
    <div
            class="w-full flex max-lg:justify-between max-md:justify-around max-sm:flex-col gap-3"
    >
        <div
                class="w-3/12 max-md:w-[50%] max-sm:w-full py-5 flex flex-col items-center gap-5"
        >
            <div class="flex w-full justify-start">
                <div class="flex">
                    <span class="">pinaweb</span>
                    <img
                            class="size-7"
                            src="./assets/img/file_0000000083fc81f4bf1b3a959cc9426e.png"
                            alt=""
                    />
                </div>
            </div>

            <p class="text-(--medium-purple)">
                پیناوب،همراه همیشگی شما در کسب و کارها که نمیدونم برای بقیش چی
                بنویسم این متن صرفا
            </p>

            <div
                    class="w-full flex gap-4 justify-start max-sm:justify-center items-center"
            >
                <a
                        href=""
                        class="w-9 h-9 rounded-full border bg-[#f5f5f5] border-[#303385] flex justify-center items-center"
                >
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="size-5 feather feather-mail"
                    >
                        <path
                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
                        ></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </a>
                <a
                        href="#"
                        class="w-9 h-9 rounded-full border bg-[#f5f5f5] border-[#303385] flex justify-center items-center"
                >
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            data-lucide="send"
                            aria-hidden="true"
                            class="size-5 lucide lucide-send"
                    >
                        <path
                                d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"
                        ></path>
                        <path d="m21.854 2.147-10.94 10.939"></path>
                    </svg>
                </a>
                <a
                        href="#"
                        class="w-9 h-9 rounded-full border bg-[#f5f5f5] border-[#303385] flex justify-center items-center"
                >
                    <svg
                            class="size-5"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    >
                        <path
                                d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"
                        ></path>
                    </svg>
                </a>
                <a
                        href="#"
                        class="w-9 h-9 rounded-full border bg-[#f5f5f5] border-[#303385] flex justify-center items-center"
                >
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="#303385"
                            stroke="#303385"
                            viewBox="0 0 448 512"
                            class="size-5 group-hover:fill-[#e9b35f] transition-all duration-300"
                    >
                        <path
                                d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"
                        ></path>
                    </svg>
                </a>
            </div>
        </div>
        <div
                class="w-2/12 max-md:w-[50%] max-sm:w-full p-5 px-1 flex max-md:justify-center"
        >
            <div class="flex items-start flex-col gap-5">
            <span class="font-bold text-(--dark-purple) text-nowrap text-xl"
            >اطلاعات تماس</span
            >
                <div class="flex items-center gap-2">
                    <svg
                            class="size-[18px] rotate-250"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    >
                        <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"
                        ></path>
                    </svg>
                    <span class="text-sm text-(--medium-purple)">021-123456</span>
                </div>
                <div class="flex items-center gap-1">
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="size-[18px] feather feather-mail"
                    >
                        <path
                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
                        ></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span class="text-sm text-(--medium-purple)"
                    >najafimasoumeh29@</span
                    >
                </div>
                <div class="flex items-center gap-2">
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="size-[18px] feather feather-map-pin"
                    >
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span class="text-sm text-nowrap text-(--medium-purple)"
                    >تهران،خیابان آزادی</span
                    >
                </div>
            </div>
        </div>
        <div class="w-2/12 p-5 flex flex-col gap-5 max-md:hidden">
          <span class="font-bold text-(--dark-purple) text-nowrap text-xl"
          >دسترسی سریع</span
          >
            <div class="flex flex-col gap-3">
            <span class="text-sm text-(--medium-purple) font-medium"
            >نمونه کارها</span
            >
                <span class="text-sm text-(--medium-purple) font-medium"
                >آموزش و منابع</span
                >
                <span class="text-sm text-(--medium-purple) font-medium"
                >درباره ما</span
                >
                <span class="text-sm text-(--medium-purple) font-medium"
                >وبلاگ</span
                >
                <span class="text-sm text-(--medium-purple) font-medium"
                >تماس با ما</span
                >
            </div>
        </div>
        <div class="w-2/12 p-5 flex flex-col gap-3 max-md:hidden">
          <span class="font-bold text-(--dark-purple) text-nowrap text-xl"
          >خدمات</span
          >
            <span class="text-sm text-(--medium-purple) text-nowrap font-medium"
            >طراحی سایت</span
            >
            <span class="text-sm text-(--medium-purple) text-nowrap font-medium"
            >فروشگاه اینترنتی</span
            >
            <span class="text-sm text-(--medium-purple) text-nowrap font-medium"
            >رشد کسب و کار</span
            >
            <span class="text-sm text-(--medium-purple) text-nowrap font-medium"
            >تبلیغات و مارکتینگ</span
            >
            <span class="text-sm text-(--medium-purple) text-nowrap font-medium"
            >سئو و تولید محتوا</span
            >
        </div>
        <div class="w-3/12 p-5 flex flex-col gap-6 max-lg:hidden">
          <span class="font-bold text-(--dark-purple) text-xl"
          >خبرنامه پیناوب</span
          >
            <span class="text-(--medium-purple)"
            >جدیدترین مطالب و آموزش هارا دریافت کنید</span
            >
            <div class="relative">
                <input
                        class="w-60 p-2 border rounded-3xl placeholder:text-(--medium-purple) border-(--medium-purple)"
                        type="text"
                        placeholder="ایمیل خود را وارد کنید"
                />
                <div class="absolute top-2 left-2">
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#303385"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="feather feather-mail"
                    >
                        <path
                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
                        ></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="./assets/js/hamberger.js"></script>
</body>
</html>
