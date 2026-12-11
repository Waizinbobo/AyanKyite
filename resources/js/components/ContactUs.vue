<template>
    <!-- Contact Section -->
    <section id="ContactUs" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p class="fs-3"><span>Need Help?</span> <span class="description-title">Contact Us</span></p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="mb-5">
          <iframe style="width: 100%; height: 400px;" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12097.433213460943!2d-74.0062269!3d40.7101282!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb89d1fe6bc499443!2sDowntown+Conference+Center!5e0!3m2!1smk!2sbg!4v1539943755621" frameborder="0" allowfullscreen=""></iframe>
        </div><!-- End Google Maps -->

        <div class="row gy-4">

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="200">
              <i class="icon bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>10H/9 Pagoda Street, Yangon</p>
              </div>
            </div>
          </div><!-- End Info Item -->

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="300">
              <i class="icon bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>+1 9598 2513 773</p>
              </div>
            </div>
          </div><!-- End Info Item -->

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="400">
              <i class="icon bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>AyanKyite@gmail.com</p>
              </div>
            </div>
          </div><!-- End Info Item -->

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center" data-aos="fade-up" data-aos-delay="500">
              <i class="icon bi bi-clock flex-shrink-0"></i>
              <div>
                <h3>Opening Hours<br></h3>
                <p><strong>24/7</strong> Service</p>
              </div>
            </div>
          </div><!-- End Info Item -->

        </div>

        <form @submit.prevent="submitForm" class="php-email-form" data-aos="fade-up" data-aos-delay="600">
          <div class="row gy-4">

            <div class="col-md-6">
              <input
                v-model="form.name"
                type="text"
                name="name"
                class="form-control"
                placeholder="Your Name"
                required
                :disabled="loading"
              >
            </div>

            <div class="col-md-6">
              <input
                v-model="form.email"
                type="email"
                class="form-control"
                name="email"
                placeholder="Your Email"
                required
                :disabled="loading"
              >
            </div>

            <div class="col-md-12">
              <input
                v-model="form.subject"
                type="text"
                class="form-control"
                name="subject"
                placeholder="Subject"
                required
                :disabled="loading"
              >
            </div>

            <div class="col-md-12">
              <textarea
                v-model="form.message"
                class="form-control"
                name="message"
                rows="6"
                placeholder="Message"
                required
                :disabled="loading"
              ></textarea>
            </div>

            <div class="col-md-12 text-center">
              <div v-if="loading" class="loading">Loading</div>
              <div v-if="error" class="error-message">{{ error }}</div>
              <div v-if="success" class="sent-message">{{ success }}</div>

              <button type="submit" :disabled="loading">
                <span v-if="loading">Sending...</span>
                <span v-else>Send Message</span>
              </button>
            </div>

          </div>
        </form><!-- End Contact Form -->

      </div>

    </section><!-- /Contact Section -->
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { showSuccess, showError } from '../utils/toast.js'

// Reactive form data
const form = ref({
  name: '',
  email: '',
  subject: '',
  message: ''
})

// Reactive state
const loading = ref(false)
const error = ref('')
const success = ref('')

// Load user data if logged in
const loadUserData = () => {
  try {
    const session = localStorage.getItem('userSession')
    if (session) {
      const userSession = JSON.parse(session)
      if (userSession.loggedIn && userSession.user) {
        // Auto-fill name and email from user session
        form.value.name = userSession.user.name || ''
        form.value.email = userSession.user.email || ''
      }
    }
  } catch (error) {
    console.error('Error loading user data:', error)
  }
}

// Submit form function
const submitForm = async () => {
  loading.value = true
  error.value = ''
  success.value = ''

  try {
    const response = await fetch('/api/contact', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(form.value)
    })

    const data = await response.json()

    if (response.ok) {
      success.value = data.message
      showSuccess(data.message)

      // Reset form but keep user data if logged in
      const currentName = form.value.name
      const currentEmail = form.value.email
      form.value = {
        name: currentName,
        email: currentEmail,
        subject: '',
        message: ''
      }
    } else {
      error.value = data.message || 'Something went wrong. Please try again.'
      showError(error.value)
    }
  } catch (err) {
    error.value = 'Network error. Please check your connection and try again.'
    showError(error.value)
  } finally {
    loading.value = false
  }
}

// Load user data on component mount
onMounted(() => {
  loadUserData()
})
</script>

<style scoped>
.loading {
  display: none;
}

.loading:not(:empty) {
  display: block;
  margin-bottom: 10px;
  color: #EF9B3B;
  font-weight: 500;
}

.error-message {
  display: none;
  color: #dc3545;
  margin-bottom: 10px;
  font-weight: 500;
}

.error-message:not(:empty) {
  display: block;
}

.sent-message {
  display: none;
  color: #28a745;
  margin-bottom: 10px;
  font-weight: 500;
}

.sent-message:not(:empty) {
  display: block;
}

button:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}
</style>
