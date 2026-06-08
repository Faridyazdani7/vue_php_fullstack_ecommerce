<template>
  <header class="shadow-2xl">
    <Container>
      <div v-show="isLargeScreen">
        <div class="flex items-center justify-around flex-row-reverse pr-9">
          <!-- لوگو -->
          <div class="flex items-center">
            <img src="/src/assets/images/logo.webp" class="h-13 mx-6" alt="logo" />
          </div>
          <!-- سرچ بار -->

          <div class="w-2/4 max-w-3xl pt-10">
            <form
              method="get"
              class="pl-5 flex flex-row-reverse items-center relative border border-primary border-amber-400 rounded-full bg-white"
            >
              <div class="flex w-full items-center flex-row-reverse">
                <!-- اینپوت جستجو -->
                <div class="ml-2 flex-1 border-l border-gray-300">
                  <input
                    name="key"
                    type="search"
                    value=""
                    placeholder=" ..جستجو در دوره های برنامه نویسی"
                    class="w-full px-4 py-3 border-0 focus:outline-none focus:ring-0 text-right"
                  />
                </div>

                <!-- Select dropdown -->
                <select
                  name="groh"
                  id=""
                  class="px-4 flex py-3 border-0 border-r border-gray-300 bg-transparent focus:outline-none focus:ring-0 text-gray-700 text-sm appearance-none"
                >
                  <option value="null">انتخاب(همه) دسته بندی</option>
                  <option value="فرانت اند">فرانت اند</option>
                  <option value="بک اند">بک اند</option>
                  <option value="بلاکچین">بلاکچین</option>
                  <option value="ماشین لرنینگ">ماشین لرنینگ</option>
                  <option value="">اندروید</option>
                  <option value="گیمینگ">گیمینگ</option>
                </select>
              </div>
            </form>
            <img
              src="/src/assets/images/search.webp"
              class="h-10 w-10 flex relative right-5 -top-6 -translate-y-1/2"
              alt="search icon"
            />
          </div>

          <div class="flex w-ful flex-row-reverse items-center">
            <svg
              class="w-5 h-5 ml-1 text-gray-700"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
              />
            </svg>
            <RouterLink to="signup">
              <h1
                class="flex text-black font-extrabold cursor-pointer hover:border-b transition border-amber-500"
              >
                /ثبت نام
              </h1>
            </RouterLink>
            <RouterLink to="signin">
              <h1
                class="flex text-black font-extrabold cursor-pointer hover:border-b transition border-amber-500 animate-bounce"
              >
                ورود
              </h1>
            </RouterLink>
          </div>
        </div>
        <!-- لایه پایینی هدر -->

        <div class="pb-2 flex flex-row-reverse items-center justify-between px-15">
          <div class="flex items-center flex-row-reverse space-x-8 space-x-reverse">
            <!-- دکمه ی کتگوری محصولات -->
            <div>
              <RouterLink
                to="/create-post"
                class="group flex items-center bg-white border border-gray-300 flex-row-reverse px-3 py-1 cursor-pointer rounded-full hover:bg-black transition-all"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="w-6 h-6 text-gray-500 group-hover:text-white transition-colors duration-300"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16"
                  />
                </svg>

                <span class="group-hover:text-white transition-all"> ساخت دوره جدید </span>
              </RouterLink>
            </div>

            <!-- لیست -->
            <div class="px-5 flex">
              <nav>
                <li class="flex">
                  <ul class="px-2 cursor-pointer hover:opacity-75 transition-all">
                    وبلاگ
                  </ul>
                  <ul class="px-2 cursor-pointer hover:opacity-75 transition-all">
                    ویدئو
                  </ul>
                  <ul class="px-2 cursor-pointer hover:opacity-75 transition-all">
                    پادکست
                  </ul>
                </li>
              </nav>
            </div>

            <div class="flex">
              <button
                v-if="auth.isLoggedIn"
                @click="handleLogout"
                class="flex flex-row-reverse py-1 px-5 bg-red-600 border-none rounded-full hover:opacity-85 cursor-pointer"
              >
                <span class="text-white">خروج</span>
              </button>
            </div>
          </div>

          <div class="flex pl-5">
            <button class="flex items-center bg-gray-200 p-2 rounded-full font-extrabold">
              <span class="font-extrabold flex px-2">0-319011404</span>
              <img src="/src/assets/images/headphones-svgrepo-com.svg" class="h-7" />
            </button>
          </div>
        </div>
      </div>
    </Container>

    <!-- نسخه ی موبایلی و .. -->
    <div v-show="!isLargeScreen">
      <!-- لایه بالایی موبایل -->
      <div class="bg-gray-200">
        <Container>
          <nav class="navbar p-2">
            <ul class="flex divide-gray-300 flex-row-reverse items-center justify-between">
              <li class="text-gray-700">صفحه اصلی</li>
              <p class="after:content-['•'] after:text-gray-400"></p>
              <li class="">وبلاگ</li>
              <p class="after:content-['•'] after:text-gray-400"></p>
              <li class="">ویدئو</li>
              <p class="after:content-['•'] after:text-gray-400"></p>
              <li class="">پادکست</li>
            </ul>
          </nav>
        </Container>
      </div>

      <!-- لایه پایینی موبایل -->
      <div class="bg-white">
        <Container>
          <div class="flex flex-row-reverse justify-between items-center">
            <div class="flex group justify-between items-center">
              <button
                class="flex flex-row-reverse items-center bg-[#BA9011] p-1 sm:p-2 rounded-full gap-1 sm:gap-2 group-hover:opacity-90 transition-colors duration-300"
              >
                <svg
                  class="w-5 h-5 ml-1 text-gray-950 group-hover:text-white transition-colors duration-300"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  />
                </svg>
                <!-- <h1 class="flex text-black font-extrabold cursor-pointer group-hover:text-white transition-colors duration-300">ورود/ثبت نام</h1> -->
                <RouterLink to="signup">
                  <h1
                    class="flex text-black font-extrabold cursor-pointer hover:border-b transition border-amber-500 group-hover:text-white duration-300"
                  >
                    ثبت نام
                  </h1>
                </RouterLink>
                <span class="group-hover:text-white duration-300">/</span>
                <RouterLink to="signin">
                  <h1
                    class="flex text-black font-extrabold cursor-pointer hover:border-b transition border-amber-500 animate-bounce group-hover:text-white duration-300"
                  >
                    ورود
                  </h1>
                </RouterLink>
              </button>
            </div>

            <div class="flex items-center">
              <img src="/src/assets/images/logo.webp" class="h-13 mx-6" alt="logo" />
            </div>

            <div class="flex">
              <button
                v-if="auth.isLoggedIn"
                @click="handleLogout"
                class="flex flex-row-reverse py-1 px-2 bg-red-600 border-none rounded-full hover:opacity-85 cursor-pointer p-1 sm:p-2 gap-1 sm:gap-2"
              >
                <span class="text-white  sm:text-sm px-5 text-rxl">خروج</span>
              </button>
            </div>
          </div>
        </Container>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import Container from '@/components/container/ContainerVue.vue'
import { ref, onMounted, onUnmounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'


const isLargeScreen = ref(window.matchMedia('(min-width: 1040px)').matches)

const mediaQuery = window.matchMedia('(min-width: 1040px)')

const checkScreenSize = () => {
  isLargeScreen.value = mediaQuery.matches
}

onMounted(() => {
  mediaQuery.addEventListener('change', checkScreenSize)
  const auth = useAuthStore()
  auth.fetchUser()
})

onUnmounted(() => {
  mediaQuery.removeEventListener('change', checkScreenSize)
})

const auth = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  await auth.logout()
  router.push({ name: 'signin' })
}
</script>
