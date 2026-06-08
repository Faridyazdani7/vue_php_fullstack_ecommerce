import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import Layout from '@/components/layout/LayoutVue.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      component: Layout, // ✅ اضافه کردم: Layout برای همه صفحات
      children: [
        {
          path: '',
          name: 'home',
          component: () => import('@/views/HomeView.vue'),
        },
        {
          path: '/about',
          name: 'about',
          component: () => import('@/views/AboutView.vue'),
        },
        {
          path: '/signup',
          name: 'signup',
          component: () => import('@/views/auth/SignupVue.vue'),
        },
        {
          path: '/signin',
          name: 'signin',
          component: () => import('@/views/auth/SigninVue.vue'),
        },
        {
          path: '/create-post',
          name: 'create-post',
          component: () => import('@/views/createpost/CreatePost.vue'),
          meta: { requiresAuth: true },
        },
        {
          path: '/post/:id',
          name: 'post-detail',
          component: () => import('@/views/PostDetail.vue'),
        },
      ],
    },
  ],
})

// navigation guard: redirect to signin if route requires auth
router.beforeEach(async (to, from, next) => {
  if (to.meta && to.meta.requiresAuth) {
    const auth = useAuthStore()
    if (!auth.isLoggedIn) {
      await auth.fetchUser()
    }
    if (!auth.isLoggedIn) {
      return next({ name: 'signin', query: { redirect: to.fullPath } })
    }
  }
  return next()
})

export default router
