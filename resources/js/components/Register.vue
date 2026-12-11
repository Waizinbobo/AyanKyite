<template>
  <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light py-3">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
            <div class="row g-0">
              <!-- Left Form -->
              <div class="col-lg-6">
                <div class="p-4 p-lg-5">
                  <h2 class="text-center mb-4 fw-bold">
                    Register to <span class="text-warning">AyanKyite</span>
                  </h2>

                  <!-- Error Message -->
                  <div v-if="errorMessage" class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ errorMessage }}
                  </div>

                  <!-- Success Message -->
                  <div v-if="successMessage" class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ successMessage }}
                  </div>

                  <!-- Email Verification Modal -->
                  <div v-if="showEmailVerification" class="modal-overlay">
                    <div class="modal-content">
                      <EmailVerification
                        :userEmail="form.email"
                        @email-verified="onEmailVerified"
                        @close="showEmailVerification = false"
                      />
                    </div>
                  </div>

                  <form @submit.prevent="register">
                    <!-- Name -->
                    <div class="mb-3">
                      <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                          <i class="bi bi-person text-muted"></i>
                        </span>
                        <input
                          v-model="form.name"
                          type="text"
                          class="form-control border-start-0"
                          placeholder="Full Name"
                          required
                          :disabled="loading"
                        />
                      </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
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

                    <!-- Phone -->
                    <div class="mb-3">
                      <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                          <i class="bi bi-telephone text-muted"></i>
                        </span>
                        <input
                          v-model="form.phone"
                          type="tel"
                          class="form-control border-start-0"
                          placeholder="Phone Number"
                          required
                          :disabled="loading"
                        />
                      </div>
                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                      <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                          <i class="bi bi-house text-muted"></i>
                        </span>
                        <input
                          v-model="form.address"
                          type="text"
                          class="form-control border-start-0"
                          placeholder="Address"
                          required
                          :disabled="loading"
                        />
                      </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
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

                    <!-- Confirm Password -->
                    <div class="mb-4">
                      <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                          <i class="bi bi-lock-fill text-muted"></i>
                        </span>
                        <input
                          v-model="form.confirmPassword"
                          type="password"
                          class="form-control border-start-0"
                          placeholder="Confirm Password"
                          required
                          :disabled="loading"
                        />
                      </div>
                    </div>

                    <!-- Register Button -->
                    <button
                      type="submit"
                      class="btn btn-warning text-white w-100 fw-bold py-2 mb-3"
                      :disabled="loading"
                    >
                      <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status"></span>
                      {{ loading ? 'Creating Account...' : 'Register' }}
                    </button>
                  </form>

                  <!-- Login Link -->
                  <p class="text-center text-muted mb-0">
                    Already have an account?
                    <router-link
                      to="/login"
                      class="text-decoration-none fw-bold text-dark"
                    >
                      Login
                    </router-link>
                  </p>
                </div>
              </div>

              <!-- Right Image -->
              <div class="col-lg-6 d-none d-lg-block">
                <img
                  src="/resources/js/assets/img/about-2.jpg"
                  alt="Food image"
                  class="img-fluid h-100 object-fit-cover"
                />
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
import EmailVerification from './EmailVerification.vue'

const router = useRouter()
const loading = ref(false)
const errorMessage = ref('')
const successMessage = ref('')
const showEmailVerification = ref(false)

const form = ref({
  name: '',
  email: '',
  phone: '',
  address: '',
  password: '',
  confirmPassword: ''
})

// Load saved form data from localStorage if exists
const loadSavedFormData = () => {
  const savedFormData = localStorage.getItem('savedFormData')
  if (savedFormData) {
    try {
      const data = JSON.parse(savedFormData)
      form.value.name = data.name || ''
      form.value.email = data.email || ''
      form.value.phone = data.phone || ''
      form.value.address = data.address || ''
    } catch (error) {
      console.error('Error loading saved form data:', error)
    }
  }
}

async function register() {
  loading.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    // Validate passwords match
    if (form.value.password !== form.value.confirmPassword) {
      errorMessage.value = 'Passwords do not match!'
      showError('Passwords do not match!')
      return
    }

    // Validate password length
    if (form.value.password.length < 6) {
      errorMessage.value = 'Password must be at least 6 characters long!'
      showError('Password must be at least 6 characters long!')
      return
    }

    // Create form data for database submission
    const formData = new FormData()
    formData.append('name', form.value.name)
    formData.append('email', form.value.email)
    formData.append('phone', form.value.phone)
    formData.append('address', form.value.address)
    formData.append('password', form.value.password)
    formData.append('role', 'user')
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'))

    // Submit to database using traditional form submission
    const response = await fetch('/register-user', {
      method: 'POST',
      body: formData
    })

    if (response.ok) {
      const result = await response.json()

      // Auto-login the user
      const session = {
        user: result.user,
        loggedIn: true,
        loginTime: new Date().toISOString()
      }

      localStorage.setItem('userSession', JSON.stringify(session))

      // Clear saved form data on successful registration
      localStorage.removeItem('savedFormData')

      successMessage.value = 'Account created successfully! Please verify your email.'
      showSuccess('Account created successfully! Please verify your email.')

      // Show email verification modal
      showEmailVerification.value = true
    } else {
      const errorData = await response.json()
      errorMessage.value = errorData.message || 'Registration failed. Please try again.'
      showError(errorData.message || 'Registration failed. Please try again.')
    }

  } catch (error) {
    errorMessage.value = 'An error occurred. Please try again.'
    showError('An error occurred. Please try again.')
    console.error('Registration error:', error)
  } finally {
    loading.value = false
  }
}

// Handle email verification success
const onEmailVerified = () => {
  showEmailVerification.value = false
  showSuccess('Email verified successfully! Welcome to AyanKyite!')

  // Redirect to home page after email verification
  setTimeout(() => {
    router.push('/')
  }, 2000)
}

onMounted(() => {
  loadSavedFormData()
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

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 8px;
  max-width: 90%;
  max-height: 90%;
  overflow: auto;
}
</style>
