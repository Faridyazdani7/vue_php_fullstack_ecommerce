<template>
  <div class="p-15">
    <div class="flex items-center justify-center min-h-screen bg-white">
      <div
        class="bg-gray-100 shadow-lg rounded-xl p-6 sm:p-8 w-[90%] sm:w-[] md:w-[] lg:w-[] transition-all duration-300"
      >
        <!-- لوگو -->
        <div class="flex justify-center mb-4">
          <svg
            class="w-16 h-16 text-[#BA9011]"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 4a8 8 0 018 8 8 8 0 01-8 8 8 8 0 01-8-8 8 8 0 018-8zM12 14l-3 3m3-3l3 3"
            />
          </svg>
        </div>

        <h2 class="text-center text-xl sm:text-2xl font-extrabold text-gray-700 mb-6">
          ایجاد حساب کاربری جدید
        </h2>

        <form dir="rtl" class="space-y-4" @submit.prevent="handleSubmit">
          <!-- نام کاربری -->
          <div>
            <label class="block text-gray-600 font-semibold mb-1" for="username">نام کاربری:</label>
            <input
              id="username"
              v-model="formData.username"
              type="text"
              placeholder="نام کاربری خود را وارد کنید"
              required
              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#BA9011] transition"
            />
          </div>

          <!-- ایمیل -->
          <div>
            <label class="block text-gray-600 font-semibold mb-1" for="email">ایمیل:</label>
            <input
              id="email"
              v-model="formData.email"
              type="email"
              placeholder="example@gmail.com"
              required
              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#BA9011] transition"
            />
          </div>

          <!-- رمز عبور -->
          <div>
            <label class="block text-gray-600 font-semibold mb-1" for="password">رمز عبور:</label>
            <input
              id="password"
              v-model="formData.password"
              type="password"
              placeholder="********"
              required
              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#BA9011] transition"
            />
          </div>

          <!-- آپلود عکس -->
          <div>
            <label class="block text-gray-600 font-semibold mb-1" for="profile_pic">
              عکس پروفایل:
            </label>
            <input
              id="profile_pic"
              type="file"
              accept="image/*"
              @change="handleFileChange"
              class="block w-full text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#BA9011] transition"
            />
            <p class="text-xs text-gray-500 mt-1">فرمت مجاز: JPG, PNG. حداکثر ۵ مگابایت.</p>
          </div>

          <!-- دکمه ثبت‌نام -->
          <div class="pb-2 pt-2">
            <button
              type="submit"
              :disabled="isSubmitting"
              class="w-full bg-[#BA9011] text-white font-bold py-2 rounded-lg hover:opacity-90 transition-all duration-300"
            >
              {{ isSubmitting ? 'در حال ارسال...' : 'ثبت نام' }}
            </button>
          </div>

          <!-- پیام پاسخ -->
          <p
            v-if="message"
            :class="{
              'text-green-600': status === 'success',
              'text-red-600': status === 'error',
            }"
            class="text-center font-medium"
          >
            {{ message }}
          </p>
        </form>

        <div class="flex justify-center text-sm text-gray-500 mt-4 font-medium">
          <a href="/signin" class="hover:text-[#BA9011] transition">
            قبلاً ثبت‌نام کرده‌اید؟ ورود
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts" setup>
import { reactive, ref } from 'vue'
import axios from 'axios'

interface SignupForm {
  username: string
  email: string
  password: string
}

const formData = reactive<SignupForm>({
  username: '',
  email: '',
  password: '',
})

const file = ref<File | null>(null)
const message = ref<string>('')
const status = ref<'success' | 'error' | ''>('')
const isSubmitting = ref<boolean>(false)

const handleFileChange = (e: Event): void => {
  const target = e.target as HTMLInputElement
  if (target.files?.length) {
    file.value = target.files[0] ?? null
  }
}

const handleSubmit = async (): Promise<void> => {
  if (!file.value) {
    status.value = 'error'
    message.value = 'لطفاً عکس پروفایل انتخاب کنید'
    return
  }

  isSubmitting.value = true
  message.value = ''

  try {
    const data = new FormData()
    data.append('username', formData.username)
    data.append('email', formData.email)
    data.append('password', formData.password)
    data.append('profile_pic', file.value)

    const res = await axios.post('/api/signup.php', data, {
      withCredentials: true,
    })

    status.value = res.data.status
    message.value = res.data.message
  } catch {
    status.value = 'error'
    message.value = 'خطا در ارتباط با سرور'
  } finally {
    isSubmitting.value = false
  }
}
</script>

<style scoped>
input[type='file']::-webkit-file-upload-button {
  background: #ba9011;
  color: white;
  border: none;
  border-radius: 4px;
  padding: 6px 12px;
  cursor: pointer;
}
input[type='file']::-webkit-file-upload-button:hover {
  opacity: 0.9;
}
</style>
