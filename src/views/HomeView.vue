<template>

     <div dir="rtl" class="py-20 text-2xl">
      <h1>لیست محصولات آموزشی</h1>
     </div>
     <div class="p-4 ">
    <!-- اگر داده‌ای هنوز لود نشده -->
    <div v-if="loading" class="text-center py-10 text-gray-500">
      در حال بارگذاری...
    </div>

    <!-- اگر خطایی رخ داد -->
    <div v-else-if="error" class="text-center py-10 text-red-500">
      {{ error }}
    </div>



    <!-- لیست پست‌ها (گرید و اسکرول‌پذیر) -->
    <div dir="rtl" v-else-if="posts.length > 0" class="max-h-[calc(100vh-160px)] overflow-y-auto pr-2 ">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="post in posts"
          :key="post.id"
          @click="goToPost(post.id)"
          class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden flex flex-col cursor-pointer transition-transform hover:scale-[1.02]"
          style="height: 450px"
        >
          <!-- تصویر پست -->
          <div class="w-full h-1/2 overflow-hidden">
            <img
              :src="imageSrc(post.post_image)"
              class="w-full h-full object-cover"
              alt="Post Image"
            />
          </div>

          <div class="p-4 flex flex-col justify-between grow">
            <!-- عنوان و توضیح کوتاه -->
            <div>
              <h2 class="text-right text-black text-xl font-bold mb-2">{{ post.title }}</h2>
              <p class="text-right text-gray-600 text-sm line-clamp-3">{{ post.description }}</p>
            </div>

            <!-- اطلاعات کاربر و قیمت -->
            <div class="flex items-center justify-between mt-4">
              <div class="flex items-center gap-3">
                <img
                  :src="imageSrc(post.profile_img)"
                  class="h-10 w-10 rounded-full object-cover border border-gray-200"
                  alt="Profile"
                />
                <p class="text-right text-gray-700 font-medium">{{ post.username }}</p>
              </div>

              <div class="text-right">
                <p class="text-gray-600 font-bold">{{ formatPrice(post.price) }} تومان</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- پیام وقتی پستی وجود ندارد -->
    <div v-else class="text-center py-10 text-gray-500">
      هنوز پستی ثبت نشده است.
    </div>
  </div>
   <!-- تا اینجا -->

</template>

<script setup lang="ts" >
//از اینجا
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

// تعریف تایپ برای ساختار پست
interface PostData {
  id: number
  title: string
  category: string
  price: string | number
  description: string
  post_image: string
  username: string
  profile_img: string
}

//روتر پست ها
const router = useRouter()

const goToPost = (id: number) => {
  router.push(`/post/${id}`)
}

// وضعیت‌های کامپوننت
const posts = ref<PostData[]>([])
const loading = ref<boolean>(true)
const error = ref<string | null>(null)

// دریافت داده‌ها هنگام لود شدن صفحه
const fetchPosts = async () => {
  try {
    loading.value = true
    // ف API شما در مسیر /api/get-posts.php قرار دارد
    const res = await axios.get('/api/get-posts.php')

    if (res.data && res.data.posts) {
      posts.value = res.data.posts
    } else {
      posts.value = []
    }
  } catch (err) {
    error.value = 'خطا در دریافت اطلاعات پست‌ها'
    console.error(err)
  } finally {
    loading.value = false
  }
}

// اجرای تابع هنگام монтиاژ شدن کامپوننت
onMounted(() => {
  fetchPosts()
})

// helper: اگر مسیر تصویر کامل نبود، یک / جلوی آن می‌گذارد
const imageSrc = (path: string | undefined | null) => {
  if (!path) return '/src/assets/images/placeholder.png'
  if (path.startsWith('http') || path.startsWith('/')) return path
  return '/' + path
}

const formatPrice = (price: string | number) => {
  try {
    const n = Number(price) || 0
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',')
  } catch {
    return String(price)
  }
}

// تا اینجا
</script>
