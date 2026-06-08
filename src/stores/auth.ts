import { defineStore } from 'pinia'
import axios from 'axios'
import { ref } from 'vue'
import type { Ref } from 'vue'

export interface User {
  id: number
  username: string
  email: string
  profile_img?: string | null
}

export const useAuthStore = defineStore('auth', () => {
  const isLoggedIn: Ref<boolean> = ref(false)
  const user: Ref<User | null> = ref(null)
  const isFetching: Ref<boolean> = ref(false)
  const error: Ref<string | null> = ref(null)

  const setUser = (u: User | null) => {
    user.value = u
    isLoggedIn.value = !!u
  }

  const fetchUser = async (): Promise<User | null> => {
    isFetching.value = true
    error.value = null
    try {
      const res = await axios.get<{ user: User | null }>('/api/me.php', { withCredentials: true })
      const u = res.data?.user ?? null
      setUser(u)
      return u
    } catch (e: unknown) {
      if (e instanceof Error) {
        error.value = e.message
      } else {
        try {
          error.value = String(e)
        } catch {
          error.value = 'Unknown error'
        }
      }
      setUser(null)
      return null
    } finally {
      isFetching.value = false
    }
  }

  const logout = async (): Promise<boolean> => {
    try {
      await axios.post('/api/logout.php', {}, { withCredentials: true })
    } catch (e: unknown) {
      if (e instanceof Error) {
        error.value = e.message
      } else {
        try {
          error.value = String(e)
        } catch {
          error.value = 'Unknown error'
        }
      }
    }
    setUser(null)
    return true
  }

  return { isLoggedIn, user, isFetching, error, setUser, fetchUser, logout }
})
