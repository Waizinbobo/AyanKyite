<template>
    <!-- Menu Section -->
    <section id="menu" class="menu section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2 style="display: inline-block; position: relative;" class="fs-2 text-black fw-bolder">Choose &amp; Enjoy
          <span style="display: block; width: 250px; height: 3px; background: #ffb03b; margin: 8px auto 0 auto; border-radius: 2px;"></span>
        </h2>
        <p class="fs-5 text-black">Curated for your perfect dining experience. Choose your desired <br> items from each category and savor the journey.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <!-- Loading Spinner -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-warning" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>

        <!-- Category Cards -->
        <div v-else class="row mb-5 mt-5">
          <div v-for="category in categories" :key="category.id" class="col-lg-6 mb-4">
            <div class="card flex-row align-items-center h-100 shadow-sm border-0">
              <div v-if="getCategoryImage(category)" class="col-md-5 p-0">
                <img
                  :src="getCategoryImage(category)"
                  class="img-fluid rounded-start w-100 h-100 object-fit-cover"
                  :alt="category.name"
                  @error="handleImageError"
                >
              </div>
              <div :class="getCategoryImage(category) ? 'col-md-7' : 'col-md-12'" class="p-4 d-flex flex-column justify-content-center">
                <h3 class="fw-bold mb-2">{{ category.name }}</h3>
                <p class="mb-3">{{ category.description || 'Delicious items from this category.' }}</p>
                <router-link :to="{ path: '/menu', query: { category: category.slug } }" class="btn btn-outline-warning align-self-start">
                  Order Now
                </router-link>
              </div>
            </div>
          </div>
        </div>

        <!-- No Categories Found -->
        <div v-if="!loading && categories.length === 0" class="text-center py-5">
          <i class="bi bi-inbox text-muted fs-1 mb-3"></i>
          <p class="text-muted">No categories available at the moment.</p>
        </div>

      </div>

    </section><!-- /Menu Section -->
</template>

<script setup>
import { ref, onMounted } from 'vue'

// Reactive data
const categories = ref([])
const loading = ref(false)

// Fetch categories from API
const fetchCategories = async () => {
  loading.value = true
  try {
    const response = await fetch('/api/categories', {
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const data = await response.json()
      categories.value = data.data || []
    } else {
      console.error('Failed to fetch categories')
    }
  } catch (error) {
    console.error('Network error while fetching categories:', error)
  } finally {
    loading.value = false
  }
}

// Get proper image URL for category
const getCategoryImage = (category) => {
  if (category.image) {
    // If image path starts with 'images/', it's already relative to public
    if (category.image.startsWith('images/')) {
      return `/${category.image}`
    }
    // If it's a full path, use as is
    return category.image
  }
  // If no image, return empty string or a placeholder
  return ''
}

// Handle image loading error
const handleImageError = (event) => {
  console.log('Image failed to load:', event.target.src)
  // You can set a placeholder image here if needed
  event.target.style.display = 'none'
}

// Load categories on component mount
onMounted(() => {
  fetchCategories()
})
</script>

<style scoped>
.spinner-border {
  width: 3rem;
  height: 3rem;
}

.card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.btn-outline-warning {
  transition: all 0.3s ease;
}

.btn-outline-warning:hover {
  background-color: #ffb03b;
  border-color: #ffb03b;
  color: white;
  transform: scale(1.05);
}
</style>
