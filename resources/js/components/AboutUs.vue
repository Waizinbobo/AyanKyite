<template>
    <!-- Testimonials Section -->
    <section id="AboutUs" class="testimonials section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>TESTIMONIALS</h2>
        <p class="fs-3">What Are They <span class="description-title">Saying About Us</span></p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-warning" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-3 text-muted">Loading testimonials...</p>
        </div>

        <!-- No Messages State -->
        <div v-else-if="testimonials.length === 0" class="text-center py-5">
          <i class="bi bi-chat-quote fs-1 text-muted mb-3"></i>
          <h4 class="text-muted">No testimonials yet</h4>
          <p class="text-muted">Be the first to share your experience with us!</p>
        </div>

        <!-- Testimonials Swiper -->
        <div v-else class="swiper testimonials-swiper" ref="swiperRef">
          <div class="swiper-wrapper">

            <div v-for="(testimonial, index) in testimonials" :key="testimonial.id" class="swiper-slide">
              <div class="testimonial-item">
                <div class="row gy-4 justify-content-center">
                  <div class="col-lg-6">
                    <div class="testimonial-content">
                      <p>
                        <i class="bi bi-quote quote-icon-left"></i>
                        <span>{{ testimonial.message }}</span>
                        <i class="bi bi-quote quote-icon-right"></i>
                      </p>
                      <h3>{{ testimonial.name }}</h3>
                      <h4>{{ testimonial.subject || 'Customer' }}</h4>
                      <div class="stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                      </div>
                    </div>
                  </div>
                  <!-- <div class="col-lg-2 text-center">
                    <img :src="getTestimonialImage(index)" class="img-fluid testimonial-img" :alt="testimonial.name">
                  </div> -->
                </div>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->
</template>

<script setup>
import { ref, onMounted } from 'vue'
import Swiper from 'swiper'
import { Autoplay, Pagination } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/pagination'

const swiperRef = ref(null)
const testimonials = ref([])
const loading = ref(true)

// Fetch testimonials from API
const fetchTestimonials = async () => {
  try {
    loading.value = true
    const response = await fetch('/api/testimonials')
    const result = await response.json()

    if (result.success) {
      testimonials.value = result.data
    } else {
      console.error('Failed to fetch testimonials:', result.message)
    }
  } catch (error) {
    console.error('Error fetching testimonials:', error)
  } finally {
    loading.value = false
  }
}

// Get testimonial image based on index
const getTestimonialImage = (index) => {
  const images = [
    '/resources/js/assets/img/testimonials/testimonials-1.jpg',
    '/resources/js/assets/img/testimonials/testimonials-2.jpg',
    '/resources/js/assets/img/testimonials/testimonials-3.jpg',
    '/resources/js/assets/img/testimonials/testimonials-4.jpg'
  ]
  return images[index % images.length]
}

// Initialize swiper after testimonials are loaded
const initSwiper = () => {
  if (swiperRef.value && testimonials.value.length > 0) {
    new Swiper(swiperRef.value, {
      modules: [Autoplay, Pagination],
      loop: true,
      speed: 600,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      slidesPerView: 'auto',
      pagination: {
        el: '.swiper-pagination',
        type: 'bullets',
        clickable: true,
      },
    })
  }
}

onMounted(async () => {
  await fetchTestimonials()
  // Initialize swiper after a short delay to ensure DOM is ready
  setTimeout(initSwiper, 100)
})
</script>
