<template>
  <div class="chapter-accordion" dir="rtl">
    <div
      v-for="chapter in chapters"
      :key="chapter.id"
      class="mb-4 border border-gray-200 rounded-lg overflow-hidden"
    >
      <!-- سربرگ فصل (قابل کلیک) -->
      <div
        @click="toggleChapter(chapter.id)"
        class="flex justify-between items-center p-4 bg-gray-50 cursor-pointer hover:bg-gray-100 transition-colors duration-200"
      >
        <div class="flex items-center gap-3">
          <span
            class="text-xl transition-transform duration-300"
            :class="{ 'rotate-180': isOpen(chapter.id) }"
          >
            ▼
          </span>
          <h3 class="text-lg font-bold text-gray-800">{{ chapter.title }}</h3>
        </div>
        <span class="text-sm text-gray-500">
          {{ chapter.details?.length || 0 }} زیرفصل
        </span>
      </div>

      <!-- زیرفصل‌ها (با transition) -->
      <transition name="accordion">
        <div
          v-if="isOpen(chapter.id)"
          class="border-t border-gray-200 bg-white"
        >
          <div
            v-for="(detail, index) in chapter.details"
            :key="detail.id || index"
            class="p-3 pr-8 border-b border-gray-100 last:border-b-0 hover:bg-gray-50"
          >
            <div class="flex items-center gap-2">
              <span class="text-gray-400">•</span>
              <span class="text-gray-700">{{ detail.title }}</span>
            </div>
          </div>
          <div
            v-if="!chapter.details?.length"
            class="p-3 pr-8 text-gray-400 text-sm"
          >
            زیرفصلی وجود ندارد
          </div>
        </div>
      </transition>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

// تعریف نوع داده برای زیرفصل
interface ChapterDetail {
  id?: number
  title: string
}

// تعریف نوع داده برای فصل
interface Chapter {
  id: number
  title: string
  description?: string |null
  details: ChapterDetail[]
}

// Props
defineProps<{
  chapters: Chapter[]
}>()

// وضعیت باز/بسته بودن هر فصل (key: chapterId, value: boolean)
const openChapters = ref<Record<number, boolean>>({})

// تابع برای تغییر وضعیت یک فصل
const toggleChapter = (chapterId: number) => {
  openChapters.value[chapterId] = !openChapters.value[chapterId]
}

// بررسی اینکه آیا یک فصل باز است
const isOpen = (chapterId: number): boolean => {
  return openChapters.value[chapterId] || false
}
</script>

<style scoped>
/* انیمیشن باز و بسته شدن */
.accordion-enter-active,
.accordion-leave-active {
  transition: all 0.3s ease;
  overflow: hidden;
}

.accordion-enter-from,
.accordion-leave-to {
  max-height: 0;
  opacity: 0;
}

.accordion-enter-to,
.accordion-leave-from {
  max-height: 500px;
  opacity: 1;
}

/* چرخش فلش */
.rotate-180 {
  transform: rotate(180deg);
  display: inline-block;
}
</style>
