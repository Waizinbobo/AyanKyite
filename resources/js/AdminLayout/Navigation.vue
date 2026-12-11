<template>
  <header class="bg-white border-bottom shadow-sm p-3 position-fixed" style="top: 0; right: 0; left: 250px; z-index: 1020;">
    <div class="d-flex justify-content-between align-items-center">
      <h2 class="h3 mb-0 fw-bold text-dark">Dashboard</h2>

      <div class="d-flex align-items-center gap-3">
        <!-- Search Bar -->
        <div class="input-group" style="width: 300px;">
          <input type="text" class="form-control" placeholder="Search..." />
          <button class="btn btn-outline-secondary" type="button">
            <i class="bi bi-search"></i>
          </button>
        </div>

        <!-- Notifications -->
        <div class="position-relative">
          <button class="btn btn-link text-muted position-relative">
            <i class="bi bi-bell fs-5"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              3
            </span>
          </button>
        </div>

        <!-- User Profile -->
        <div class="dropdown">
          <button class="btn btn-link text-decoration-none dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIm4LoKfn0ZCjtMweQB5c6e5mT1fwZAQOeCQL-C9uxFaJnvz6cjBFCFEBRnYnFMCj5FgapQz46KfiUKW1Fd7D3N6rO2w9sQx2ekMbBbQxkmfh68EfeChRNNQK95kU_HPP5gVGlSufSae31rziXJhu0lX2zdiEQ9M96pwvJWuEgwM1TQChHLwpMdbO_4mLXRkNhr4-V3XhCJs6NFt9l9tRq74FiKZLH8zpiTKeNYoPKVzdFRUNRGFIHXenzMjzb2dGJo541dbdIKM7S"
                 alt="User avatar"
                 class="rounded-circle border"
                 style="width: 40px; height: 40px; object-fit: cover;">
            <span class="fw-medium text-dark">{{ adminUser ? adminUser.name : 'Admin' }}</span>
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#" @click.prevent="handleLogout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </div>
      </div>
    </div>
  </header>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

export default {
  name: 'AdminHeader',
  setup() {
    const router = useRouter()
    const adminUser = ref(null)

    onMounted(() => {
      const userData = localStorage.getItem('adminUser')
      if (userData) {
        adminUser.value = JSON.parse(userData)
      }
    })

    const handleLogout = async () => {
      try {
        await axios.post('/api/admin/logout', {}, {
          withCredentials: true
        })
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        // Clear local storage and redirect
        localStorage.removeItem('adminUser')
        router.push('/admin/login')
      }
    }

    return {
      adminUser,
      handleLogout
    }
  }
}
</script>

<style scoped>
.input-group {
  max-width: 300px;
}

.btn-link {
  color: #6c757d;
}

.btn-link:hover {
  color: #495057;
}
</style>
