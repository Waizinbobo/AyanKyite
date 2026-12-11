<template>
  <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
            <div class="row g-0">
              <!-- Left Image -->
              <div class="col-lg-6 d-none d-lg-block">
                <img
                  src="/resources/js/assets/img/about.jpg"
                  alt="Delicious food"
                  class="img-fluid h-100 object-fit-cover"
                />
              </div>

              <!-- Right Form -->
              <div class="col-lg-6">
                <div class="p-4 p-lg-5">
                  <h2 class="text-center mb-4 fw-bold">
                    Login to <span class="text-warning">AyanKyite</span>
                  </h2>

                  <!-- Error Message -->
                  <div v-if="errorMessage" class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ errorMessage }}
                  </div>

                  <form @submit.prevent="onSubmit">
                    <!-- Email -->
                    <div class="mb-3 position-relative">
                      <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                          <i class="bi bi-envelope text-muted"></i>
                        </span>
                        <input
                          v-model="form.email"
                          type="email"
                          class="form-control border-start-0"
                          placeholder="Email"
                          required
                          :disabled="loading"
                        />
                      </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3 position-relative">
                      <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                          <i class="bi bi-lock text-muted"></i>
                        </span>
                        <input
                          v-model="form.password"
                          type="password"
                          class="form-control border-start-0"
                          placeholder="Password"
                          required
                          :disabled="loading"
                        />
                      </div>
                    </div>

                    <!-- Remember Me & Forgot -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                      <div class="form-check">
                        <input
                          type="checkbox"
                          v-model="form.remember"
                          class="form-check-input"
                          id="rememberMe"
                          :disabled="loading"
                        />
                        <label class="form-check-label text-muted" for="rememberMe">
                          Remember Me
                        </label>
                      </div>
                      <a href="#" class="text-decoration-none text-warning fw-semibold">
                        Forgot Password?
                      </a>
                    </div>

                    <!-- Submit Button -->
                    <button
                      type="submit"
                      class="btn btn-warning text-white w-100 fw-bold py-2 mb-3"
                      :disabled="loading"
                    >
                      <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status"></span>
                      {{ loading ? 'Logging in...' : 'Login' }}
                    </button>
                  </form>

                  <!-- Register Link -->
                  <p class="text-center text-muted mb-0">
                    Don't have an account?
                    <router-link
                      to="/register"
                      class="text-decoration-none fw-bold text-dark"
                    >
                      Register
                    </router-link>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { showSuccess, showError } from '../utils/toast.js'
import axios from 'axios'

const router = useRouter()
const loading = ref(false)
const errorMessage = ref('')

const form = ref({
  email: '',
  password: '',
  remember: false,
})

// Load saved email from localStorage if exists
const loadSavedEmail = () => {
  const savedEmail = localStorage.getItem('savedEmail')
  if (savedEmail) {
    form.value.email = savedEmail
  }
}

async function onSubmit() {
  loading.value = true
  errorMessage.value = ''

  try {
    // Check if user exists in database
    const formData = new FormData()
    formData.append('email', form.value.email)
    formData.append('password', form.value.password)
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'))

    const response = await fetch('/check-user-login', {
      method: 'POST',
      body: formData
    })

    if (response.ok) {
      const result = await response.json()

      if (result.success) {
        // Store user session
        const session = {
          user: result.user,
          loggedIn: true,
          loginTime: new Date().toISOString()
        }

        localStorage.setItem('userSession', JSON.stringify(session))

        // Save email for future logins if remember me is checked
        if (form.value.remember) {
          localStorage.setItem('savedEmail', form.value.email)
        } else {
          localStorage.removeItem('savedEmail')
        }

        // Show success message
        showSuccess('Login successful! Welcome back, ' + result.user.name)

        // Redirect to home page
        router.push('/')
      } else {
        errorMessage.value = result.message || 'Invalid email or password. Please try again.'
        showError(result.message || 'Invalid email or password. Please try again.')
      }
    } else {
      errorMessage.value = 'User not found. Please register first.'
      showError('User not found. Please register first.')
    }
  } catch (error) {
    errorMessage.value = 'An error occurred. Please try again.'
    showError('An error occurred. Please try again.')
    console.error('Login error:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadSavedEmail()
})
</script>

<style scoped>
.card {
  border-radius: 1rem !important;
}

.input-group-text {
  border-color: #dee2e6;
}

.form-control:focus {
  border-color: #ffc107;
  box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
}

.btn-warning {
  background-color: #ffc107;
  border-color: #ffc107;
}

.btn-warning:hover {
  background-color: #e0a800;
  border-color: #e0a800;
}

.btn-warning:disabled {
  background-color: #ffc107;
  border-color: #ffc107;
  opacity: 0.6;
}

.object-fit-cover {
  object-fit: cover;
}
</style>
