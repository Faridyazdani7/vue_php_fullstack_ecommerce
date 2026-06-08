<template>
  <div dir="rtl" class="pt-15">
    <div class="p-10 bg-white min-h-screen">
      <div class="bg-white shadow-xl rounded-xl p-8 max-w-3xl mx-auto">
        <h2 class="text-2xl py-5 font-bold text-center mb-6 text-gray-700">ایجاد پست جدید</h2>

        <!-- STEP 1 -->
        <div v-if="step === 1">
          <form @submit.prevent="goToStepTwo" class="space-y-4">
            <div class="py-4">
              <input v-model="post.title" placeholder="عنوان" class="input" required />
            </div>

            <div class="py-4">
              <input v-model="post.category" placeholder="دسته بندی" class="input" required />
            </div>

            <div class="py-4">
              <input v-model="post.price" type="number" placeholder="قیمت" class="input" />
            </div>

            <div class="py-4">
              <textarea v-model="post.description" placeholder="توضیحات" class="input"></textarea>
            </div>

            <div class="py-4">
              <input type="file" @change="handleFileChange" class="input" required />
            </div>

            <button class="btn">مرحله بعد</button>
          </form>
        </div>

        <!-- STEP 2 -->
        <div v-if="step === 2">
          <div v-for="(chapter, cIndex) in chapters" :key="cIndex" class="border p-4 mb-4 rounded">
            <input v-model="chapter.title" placeholder="عنوان فصل" class="input" />

            <textarea
              v-model="chapter.description"
              placeholder="توضیح فصل"
              class="input"
            ></textarea>

            <!-- Details -->
            <div v-for="(detail, dIndex) in chapter.details" :key="dIndex" class="ml-4">
              <input v-model="detail.title" placeholder="عنوان زیر فصل" class="input" />
            </div>

            <button @click="addDetail(cIndex)" class="text-blue-500 text-sm">
              ➕ افزودن زیر فصل
            </button>
          </div>

          <button @click="addChapter" class="text-green-600 mb-4">➕ افزودن فصل</button>

          <button @click="submitPost" class="btn" :disabled="isSubmitting">{{ isSubmitting ? 'در حال ثبت...' : 'ثبت نهایی' }}</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'


const router = useRouter()

interface ChapterDetail {
  title: string
}

interface Chapter {
  title: string
  description: string
  details: ChapterDetail[]
}

const step = ref(1)

const post = reactive({
  title: '',
  category: '',
  price: 0,
  description: '',
})

const file = ref<File | null>(null)

const chapters = ref<Chapter[]>([])

const isSubmitting = ref(false)

const handleFileChange = (e: Event) => {
  const target = e.target as HTMLInputElement
  if (target.files?.length) {
    file.value = target.files[0] ?? null
  }
}

const goToStepTwo = () => {
  step.value = 2
}

const addChapter = () => {
  chapters.value.push({
    title: '',
    description: '',
    details: [],
  })
}

const addDetail = (index: number): void => {
  const chapter = chapters.value[index]

  if (!chapter) return

  chapter.details.push({ title: '' })
}

const submitPost = async () => {

// جلوگیری از ارسال چندباره
  if (isSubmitting.value) return
  isSubmitting.value = true


  const data = new FormData()

  data.append('title', post.title)
  data.append('category', post.category)
  data.append('price', post.price.toString())
  data.append('description', post.description)
  data.append('post_image', file.value as Blob)
  data.append('chapters', JSON.stringify(chapters.value))

  await axios.post('/api/create-post.php', data, {
    withCredentials: true,
  })
      // انتقال به صفحه اصلی
    router.push('/')
}


</script>

<style>
.input {
  width: 100%;
  border: 1px solid #ddd;
  padding: 8px;
  border-radius: 6px;
}
.btn {
  background: #ba9011;
  color: white;
  padding: 10px;
  width: 100%;
  border-radius: 6px;
}
</style>
