<template>
  <div class="container mx-auto px-4 py-8" dir="rtl">
    <!-- لودینگ -->
    <div v-if="loading" class="text-center py-20 text-gray-500">
      در حال بارگذاری...
    </div>

    <!-- خطا -->
    <div v-else-if="error" class="text-center py-20 text-red-500">
      {{ error }}
    </div>

    <!-- جزئیات پست -->
    <div v-else-if="post" class="bg-white rounded-2xl shadow-lg overflow-hidden">
      <!-- تصویر -->
       <div class="grid place-items-center">
      <img
        :src="post.post_image"
        class=" object-cover aspect-auto block mx-auto"
        :alt="post.title"
      />
      </div>
      <div class="p-6">
        <!-- عنوان -->
        <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ post.title }}</h1>

        <!-- دسته‌بندی و قیمت -->
        <div class="flex flex-row-reverse justify-between items-center mb-6 pb-4 border-b">
          <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
            {{ post.category }}
          </span>
          <span class="text-2xl font-bold text-[#BA9011]">
            {{ formatPrice(post.price) }} تومان
          </span>
        </div>

        <!-- اطلاعات نویسنده -->
        <div class="flex  items-center mb-6 p-4 bg-gray-50 rounded-xl">
          <img
            :src="post.profile_img"
            class="h-12 w-12 rounded-full object-cover ml-3"
            :alt="post.username"
          />
          <div class="text-right">
            <p class="text-sm text-gray-500">نویسنده</p>
            <p class="font-bold text-gray-800">{{ post.username }}</p>

          </div>
        </div>

        <!-- توضیحات -->
        <div class="mb-6">
          <h3 class="text-xl font-bold text-gray-800 mb-3">توضیحات:</h3>
          <p class="text-gray-600 leading-relaxed">{{ post.description }}</p>
        </div>

        <!-- فصل ها -->
        <div v-if="chapters.length > 0" class="mt-8">
          <h3 class="text-xl font-bold text-gray-800 mb-4 py-4">سرفصل‌های دوره</h3>
          <ChapterAccordion :chapters="chapters" />
        </div>

        <div v-else class="mt-8 p-4 bg-gray-50 rounded-xl text-center text-gray-400">
           این دوره فاقد سرفصل است
        </div>

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'
import ChapterAccordion from '@/views/ChapterAccordion.vue'

// تعریف نوع داده برای زیرفصل
interface ChapterDetail {
  id: number
  title: string
}

// تعریف نوع داده برای فصل
interface Chapter {
  id: number
  title: string
  description: string | null
  details: ChapterDetail[]
}

interface PostDetail {
  id: number
  title: string
  category: string
  price: number
  description: string
  post_image: string
  username: string
  profile_img: string
}

const route = useRoute()
const post = ref<PostDetail | null>(null)
const chapters = ref<Chapter[]>([])
const loading = ref(true)
const error = ref<string | null>(null)

const formatPrice = (price: number): string => {
  return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")
}

const fetchPost = async () => {
  loading.value = true
  error.value = null

  try {
    const postId = route.params.id
    const res = await axios.get(`/api/get-post.php?id=${postId}`)

    if (res.data && res.data.post) {
      post.value = res.data.post
      chapters.value = res.data.chapters || []
    } else {
      error.value = 'پستی یافت نشد'
    }
  } catch (err) {
    error.value = 'خطا در دریافت اطلاعات پست'
    console.error(err)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchPost()
})

</script>
