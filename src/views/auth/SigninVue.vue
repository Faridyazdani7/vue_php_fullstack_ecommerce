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
          ورود به حساب کاربری
        </h2>

        <form dir="rtl" class="space-y-4" @submit.prevent="handleSubmit">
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

          <!-- دکمه ورود -->
          <div class="pb-2 pt-2">
            <button
              type="submit"
              :disabled="isSubmitting"
              class="w-full bg-[#BA9011] text-white font-bold py-2 rounded-lg hover:opacity-90 transition-all duration-300"
            >
              {{ isSubmitting ? 'در حال ارسال...' : 'ورود' }}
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
          <a href="/signup" class="hover:text-[#BA9011] transition">
            هنوز ثبت‌نام نکرده‌اید؟ ایجاد حساب
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts" setup>
import { reactive, ref } from 'vue'
import axios from 'axios'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

interface SigninForm {
  email: string
  password: string
}

const formData = reactive<SigninForm>({
  email: '',
  password: '',
})

const message = ref<string>('')
const status = ref<'success' | 'error' | ''>('')
const isSubmitting = ref<boolean>(false)

const handleSubmit = async (): Promise<void> => {
  isSubmitting.value = true
  message.value = ''

  try {
    const data = new FormData()
    data.append('email', formData.email)
    data.append('password', formData.password)

    const res = await axios.post('/api/signin.php', data, { withCredentials: true })
    status.value = res.data.status
    message.value = res.data.message

    if (res.data.status === 'success') {
      await auth.fetchUser()
      const redirect = (route.query.redirect as string) || '/'
      router.push(redirect)
    }
  } catch {
    status.value = 'error'
    message.value = 'خطا در ارتباط با سرور'
  } finally {
    isSubmitting.value = false
  }
}
</script>

