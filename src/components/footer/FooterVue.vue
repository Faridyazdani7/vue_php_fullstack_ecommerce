<template>


  <!-- <footer class="bg-gray-100 text-gray-600  flex flex-col"> -->
  <footer class="bg-gray-100 text-gray-600 bottom-0 left-0 right-0 z-10 shrink-0 pb-0">

    <div class=" pt-10  px-15">

      <Container>

        <!-- <div class="flex flex-row-reverse justify-between"> -->
        <div dir="rtl" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
          <!-- دسترسی‌ها -->
          <div dir="rtl" class="order-1 md:order-1">
            <h6 class="mb-2 font-black text-yellow-400">دسترسی‌ها</h6>
            <span class="block text-sm text-gray-500 py-1 cursor-pointer">درباره ما</span>
            <span class="block text-sm text-gray-500 py-1 cursor-pointer">تماس با ما</span>
          </div>


          <!-- <div class="hidden lg:block w-10"></div> -->

          <!-- با کالا ساخت -->
          <div dir="rtl" class="order-2 md:order-1">
            <p class="mb-2 font-extrabold text-yellow-400">با کالا ساخت</p>
            <span class="block text-sm text-gray-500 py-1 cursor-pointer">وبلاگ</span>
            <span class="block text-sm text-gray-500 py-1 cursor-pointer">ویدئو</span>
          </div>


          <div dir="rtl" class="pt-6 order-4 md:order-2 md:pt-0">
            <span class="block text-sm text-gray-500 py-1 cursor-pointer">پادکست</span>
            <span class="block text-sm text-gray-500 py-1 cursor-pointer">محاسبه کرایه حمل</span>
          </div>

          <!-- اطلاعات تماس -->
          <div dir="rtl" class="order-5 md:order-4 w-full lg:w-auto  lg:border-none pt-6 md:pt-0">
            <p class="font-black mb-4 text-center lg:text-right">اطلاعات تماس</p>


            <div class="flex items-center justify-center lg:justify-start py-2">
              <svg class="w-4 " fill="currentColor" viewBox="0 0 512 512">
                <path d="M493.4 24.6l-104-24c-11.3-2.6-22.9 3.3-27.5 13.9l-48 112c-4.2 9.8-1.4 21.3
              6.9 28l60.6 49.6c-36 76.7-98.9 140.5-177.2 177.2l-49.6-60.6c-6.8-8.3-18.2-11.1-28-6.9l-112
              48C3.9 366.5-2 378.1.6 389.4l24 104C27.1 504.2 36.7 512 48 512c256.1 0
              464-207.5 464-464 0-11.2-7.7-20.9-18.6-23.4z" />
              </svg>
              <span dir="ltr" class="pr-3">031 - 91011404 - 0912 930 3014</span>
            </div>


            <div class="flex items-center justify-center lg:justify-start">
              <svg class="w-5 ml-3" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0
              00-1.997 1.884z" />
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0
              002-2V8.118z" />
              </svg>
              <span class="text-sm pr-3">example@email.com</span>
            </div>
          </div>

          <!-- نماد ها -->
          <div class="order-6 md:order-5 col-span-1 md:col-span-2 lg:col-span-1 flex gap-3 justify-center ">
            <div>
              <img src="/src/assets/images/logo.png" class="w-28 h-32 bg-gray-100 rounded" alt="badge" />
            </div>
            <div>
              <img src="/src/assets/images/logo_(1).png" class="w-32 h-32 bg-gray-100 rounded" alt="badge" />
            </div>
          </div>

        </div>

        <!-- هشدار حقوق مادی -->

          <div
            class="mt-10 p-4 bg-white rounded-md shadow flex flex-wrap items-center justify-between gap-4 flex-row-reverse ">

            <p dir="rtl" class="font-bold text-center lg:text-right ">
              حقوق مادی و معنوی این سایت متعلق به
              <span class="text-yellow-400 font-bold text-sm">کالاساخت</span>
              می‌باشد.
            </p>


            <div class="flex gap-2">
              <div class="w-7 h-7 rounded-2xl border bg-gray-300 flex items-center justify-center">
                <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="facebook-f" class="w-2.5 "
                  role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                  <path fill="currentColor"
                    d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z">
                  </path>
                </svg>
              </div>

              <div class="w-7 h-7 rounded-2xl border bg-gray-300 flex items-center justify-center">
                <svg width="20px" height="20px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd"
                    d="M8,2 L16,2 C19.3137085,2 22,4.6862915 22,8 L22,16 C22,19.3137085 19.3137085,22 16,22 L8,22 C4.6862915,22 2,19.3137085 2,16 L2,8 C2,4.6862915 4.6862915,2 8,2 Z M8,4 C5.790861,4 4,5.790861 4,8 L4,16 C4,18.209139 5.790861,20 8,20 L16,20 C18.209139,20 20,18.209139 20,16 L20,8 C20,5.790861 18.209139,4 16,4 L8,4 Z M12,17 C9.23857625,17 7,14.7614237 7,12 C7,9.23857625 9.23857625,7 12,7 C14.7614237,7 17,9.23857625 17,12 C17,14.7614237 14.7614237,17 12,17 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z M17,8 C16.4477153,8 16,7.55228475 16,7 C16,6.44771525 16.4477153,6 17,6 C17.5522847,6 18,6.44771525 18,7 C18,7.55228475 17.5522847,8 17,8 Z" />
                </svg>
              </div>

              <div class="w-7 h-7 rounded-2xl border bg-gray-300 flex items-center justify-center">
                <svg width="20px" height="20px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 68.33 68.33">
                  <path class="cls-1"
                    d="M29.49,2,23.2.36A10.58,10.58,0,0,0,10.25,7.87L8.68,13.8A32.4,32.4,0,0,1,29.49,2Z" />
                  <path class="cls-1"
                    d="M1.9,39.33.36,45.14A10.58,10.58,0,0,0,7.87,58.08l6,1.6A32.41,32.41,0,0,1,1.9,39.33Z" />
                  <path class="cls-1"
                    d="M60.46,10.25,53.73,8.46a32.4,32.4,0,0,1,12.4,21.7l1.85-7A10.58,10.58,0,0,0,60.46,10.25Z" />
                  <path class="cls-1"
                    d="M38.69,66.26,45.14,68a10.58,10.58,0,0,0,12.94-7.51l1.82-6.84A32.42,32.42,0,0,1,38.69,66.26Z" />
                  <path class="cls-1"
                    d="M34.17,4.54A29.63,29.63,0,1,0,63.79,34.17,29.63,29.63,0,0,0,34.17,4.54ZM17.39,19.32a8.46,8.46,0,1,1,6.71,9.91A8.46,8.46,0,0,1,17.39,19.32ZM29.7,44.92A8.46,8.46,0,1,1,23,35,8.46,8.46,0,0,1,29.7,44.92Zm3.59-6.85a3.76,3.76,0,1,1,4.41-3A3.76,3.76,0,0,1,33.29,38.07ZM50.94,49a8.46,8.46,0,1,1-6.71-9.91A8.46,8.46,0,0,1,50.94,49Zm-5.6-15.68a8.46,8.46,0,1,1,9.91-6.71A8.46,8.46,0,0,1,45.34,33.33Z" />
                </svg>
              </div>

              <div class="w-7 h-7 rounded-2xl border bg-gray-300 flex items-center justify-center">
                <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M21 5L2 12.5L9 13.5M21 5L18.5 20L9 13.5M21 5L9 13.5M9 13.5V19L12.2488 15.7229"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </div>
            </div>


        </div>
      </Container>
    </div>

  </footer>


</template>

<script setup lang="ts">
import Container from '../container/ContainerVue.vue'
</script>
