import { createApp } from 'vue'
import MasterFile from './MasterFile.vue'
import router from './routers/index.js'
import { toast } from 'vue3-toastify'
import 'vue3-toastify/dist/index.css'
import axios from 'axios'

// Configure axios CSRF token
// axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content')

// Add axios interceptors for authentication
axios.interceptors.request.use(
  (config) => {
    // Add authentication headers for admin routes
    if (config.url && config.url.startsWith('/admin')) {
      const adminUser = localStorage.getItem('adminUser')
      if (adminUser) {
        // For admin routes, we'll use session-based auth
        config.withCredentials = true
      }
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Add response interceptor to handle authentication errors
axios.interceptors.response.use(
  (response) => {
    return response
  },
  (error) => {
    if (error.response) {
      // Handle 401 Unauthorized errors
      if (error.response.status === 401) {
        // Clear admin user data and redirect to login
        localStorage.removeItem('adminUser')
        if (window.location.pathname.startsWith('/admin') && window.location.pathname !== '/admin/login') {
          window.location.href = '/admin/login'
        }
      }
      // Handle 403 Forbidden errors
      if (error.response.status === 403) {
        localStorage.removeItem('adminUser')
        if (window.location.pathname.startsWith('/admin') && window.location.pathname !== '/admin/login') {
          window.location.href = '/admin/login'
        }
      }
    }
    return Promise.reject(error)
  }
)

// ✅ CSS imports
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap-icons/font/bootstrap-icons.css'
import 'aos/dist/aos.css'
import 'glightbox/dist/css/glightbox.min.css'
import 'swiper/css'
import '@fortawesome/fontawesome-free/css/all.min.css'
import './assets/css/main.css'

// ✅ JS vendor libs via npm only
import AOS from 'aos'
import GLightbox from 'glightbox'
import Swiper from 'swiper'

// ✅ optional: remove if you now init these inside Vue
AOS.init()
GLightbox()
new Swiper('.swiper', {
  loop: true,
  pagination: { el: '.swiper-pagination' }
})

// Laravel & Vue app mount
const app = createApp(MasterFile)
app.use(router)
app.mount('#app')
