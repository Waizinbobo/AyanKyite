<template>
    <!-- Menu Card Section -->
    <section id="menu" class="menu section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2 style="display: inline-block; position: relative;" class="fs-3 text-black fw-bolder">Our Menu
          <span style="display: block; width: 150px; height: 3px; background: #ffb03b; margin: 8px auto 0 auto; border-radius: 2px;"></span>
        </h2>
        <p class="fs-4 text-black">Check Our <span class="description-title">Yummy Menu</span></p>
      </div>

      <div class="container">


        <!-- Category Filter Tabs -->
        <ul class="nav nav-tabs d-flex justify-content-center" data-aos="fade-up" data-aos-delay="100">
          <li class="nav-item">
            <a href="#" class="nav-link d-flex flex-column align-items-center" :class="{ active: selectedCategory === 'all' }" @click.prevent="selectCategory('all')">
              <i class="fa-solid fa-utensils fs-4 mb-1"></i>
              <span class="small">All</span>
            </a>
          </li>
          <li class="nav-item" v-for="category in categories" :key="category.id">
            <a href="#" class="nav-link d-flex flex-column align-items-center" :class="{ active: selectedCategory === category.id }" @click.prevent="selectCategory(category.id)">
              <i :class="getCategoryIcon(category.name)" class="fa-solid fs-4 mb-1"></i>
              <span class="small">{{ category.name }}</span>
            </a>
          </li>
        </ul>

        <!-- Selected Category Display -->
        <div v-if="selectedCategory !== 'all'" class="text-center mt-3 mb-4">
          <div class="alert alert-warning d-inline-block" role="alert">
            <i class="fa-solid fa-filter me-2"></i>
            Showing items from: <strong>{{ getSelectedCategoryName() }}</strong>
            <button @click="selectCategory('all')" class="btn btn-sm btn-outline-warning ms-3">
              <i class="fa-solid fa-times me-1"></i>Clear Filter
            </button>
          </div>
        </div>

        <!-- Search Results Display -->
        <div v-if="route.query.search" class="text-center mt-3 mb-4">
          <div class="alert alert-info d-inline-block" role="alert">
            <i class="fa-solid fa-search me-2"></i>
            Search results for: <strong>"{{ route.query.search }}"</strong>
            <span class="ms-2">({{ filteredMenuItems.length }} items found)</span>
            <button @click="clearSearch" class="btn btn-sm btn-outline-info ms-3">
              <i class="fa-solid fa-times me-1"></i>Clear Search
            </button>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-warning" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-3">Loading menu items...</p>
        </div>

        <!-- Menu Cards -->
        <div v-else class="row mb-5 mt-5">
          <div v-for="menuItem in filteredMenuItems" :key="menuItem.id" class="col-lg-4 mb-4">
            <div
              class="card h-100 shadow-lg border-0 d-flex flex-column align-items-center position-relative"
              :class="{ 'highlighted-item': highlightedItemId === menuItem.id }"
              :ref="el => { if (el) menuItemRefs[menuItem.id] = el }"
            >
              <!-- Best Seller Badge -->
              <span v-if="menuItem.is_best_seller" class="position-absolute" style="top: 12px; left: 12px; background: red; color: #fff; font-size: 0.85rem; font-weight: 600; padding: 4px 12px; border-radius: 12px; z-index: 2; box-shadow: 0 2px 8px rgba(0,0,0,0.08); letter-spacing: 1px;">Best Seller</span>

              <!-- Wishlist Heart Icon -->
              <button class="btn btn-light rounded-circle position-absolute d-flex align-items-center justify-content-center text-center" style="top: 12px; right: 12px; width: 36px; height: 36px; z-index: 2; box-shadow: 0 2px 8px rgba(0,0,0,0.08);" @click="toggleWishlist(menuItem.id)">
                <i class="fa-solid fa-heart" :class="isInWishlist(menuItem.id) ? 'text-danger' : 'text-muted'" style="font-size: 1.1rem; padding: 0;"></i>
              </button>

              <!-- Menu Item Image -->
              <img :src="getImageUrl(menuItem.image)" :alt="menuItem.name" class="img-fluid w-75" style="object-fit: cover; height: 100%;">

              <div class="p-4 d-flex flex-column justify-content-center align-items-start w-100">
                <p class="fs-4 fw-bolder">{{ menuItem.name }}</p>
                <p class="fs-5">{{ menuItem.description || 'Delicious and fresh' }}</p>
                <div class="price-row">
                  <p class="mb-0"><span class="text-warning pt-3 fs-4">{{ formatPrice(menuItem.price) }}</span> mmk</p>
                  <button class="btn btn-outline-warning add-to-cart-btn position-relative" @click="addToCart(menuItem)">
                    <i class="fa-solid fa-plus"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success" style="font-size: 0.6rem; transform: translate(-50%, -50%); display: none;" ref="successBadge">
                      ✓
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- No Items Found -->
        <div v-if="!loading && filteredMenuItems.length === 0" class="text-center py-5">
          <div class="alert alert-info" role="alert">
            <i class="fa-solid fa-info-circle me-2"></i>
            No menu items found for this category.
          </div>
        </div>
      </div>
    </section>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { showError, showSuccess } from '../utils/toast.js'

const router = useRouter()
const route = useRoute()

// Reactive data
const menuItems = ref([])
const categories = ref([])
const selectedCategory = ref('all')
const loading = ref(true)
const wishlist = ref([])

// Highlighting functionality
const menuItemRefs = ref({})
const highlightedItemId = ref(null)

// Fetch menu data from database
const fetchMenuData = async () => {
  try {
    loading.value = true
    const response = await fetch('/menu-data')
    const data = await response.json()

    if (data.success) {
      categories.value = data.categories
      menuItems.value = data.menuItems

      // Check for category parameter in URL
      const categoryParam = route.query.category
      if (categoryParam) {
        // Find category by slug
        const category = categories.value.find(cat => cat.slug === categoryParam)
        if (category) {
          selectedCategory.value = category.id
        }
      }
    } else {
      console.error('Failed to load menu data:', data.message)
    }
  } catch (err) {
    console.error('Error loading menu data:', err)
  } finally {
    loading.value = false
  }
}

// Watch for route changes to update selected category
watch(() => route.query.category, (newCategory) => {
  if (newCategory && categories.value.length > 0) {
    const category = categories.value.find(cat => cat.slug === newCategory)
    if (category) {
      selectedCategory.value = category.id
    }
  } else {
    selectedCategory.value = 'all'
  }
})

// Filter menu items by selected category
const filteredMenuItems = computed(() => {
  let items = menuItems.value

  // Filter by search query if present
  const searchQuery = route.query.search
  if (searchQuery) {
    const query = searchQuery.toLowerCase()
    items = items.filter(item =>
      item.name.toLowerCase().includes(query) ||
      (item.description && item.description.toLowerCase().includes(query)) ||
      (item.category && item.category.name.toLowerCase().includes(query))
    )
  }

  // Filter by selected category
  if (selectedCategory.value === 'all') {
    return items
  }
  return items.filter(item => item.category_id == selectedCategory.value)
})

// Select category filter
const selectCategory = (categoryId) => {
  selectedCategory.value = categoryId

  // Update URL with category parameter
  if (categoryId === 'all') {
    router.push({ path: '/menu', query: {} })
  } else {
    const category = categories.value.find(cat => cat.id == categoryId)
    if (category) {
      router.push({ path: '/menu', query: { category: category.slug } })
    }
  }
}

// Get category icon based on category name
const getCategoryIcon = (categoryName) => {
  const iconMap = {
    'Appetizer': 'fa-solid fa-utensils',
    'Main Dish': 'fa-solid fa-drumstick-bite',
    'Dessert': 'fa-solid fa-ice-cream',
    'Drink': 'fa-solid fa-mug-saucer',
    'Starter': 'fa-solid fa-utensils',
    'Main Course': 'fa-solid fa-drumstick-bite'
  }

  return iconMap[categoryName] || 'fa-solid fa-utensils'
}

// Get selected category name
const getSelectedCategoryName = () => {
  if (selectedCategory.value === 'all') {
    return 'All Categories'
  }
  const category = categories.value.find(cat => cat.id == selectedCategory.value)
  return category ? category.name : 'Unknown Category'
}

// Get image URL
const getImageUrl = (imagePath) => {
  if (!imagePath) {
    return '/resources/js/assets/Restaurant_Img/friedrice.jpg'
  }

  if (imagePath.startsWith('http')) {
    return imagePath
  }

  return `/storage/${imagePath}`
}

// Format price
const formatPrice = (price) => {
  return parseFloat(price).toLocaleString()
}

// Wishlist functionality
const toggleWishlist = (menuId) => {
  // Check if user is logged in
  const session = localStorage.getItem('userSession')
  if (!session) {
    showError('Please login first to add items to your wishlist!')
    router.push('/login')
    return
  }

  try {
    const userSession = JSON.parse(session)
    if (!userSession.loggedIn) {
      showError('Please login first to add items to your wishlist!')
      router.push('/login')
      return
    }
  } catch (error) {
    showError('Please login first to add items to your wishlist!')
    router.push('/login')
    return
  }

  const index = wishlist.value.indexOf(menuId)
  if (index > -1) {
    wishlist.value.splice(index, 1)
    showSuccess('Removed from wishlist')
  } else {
    wishlist.value.push(menuId)
    showSuccess('Added to wishlist')
  }
  localStorage.setItem('wishlist', JSON.stringify(wishlist.value))

  // Dispatch event to update navbar wishlist count
  window.dispatchEvent(new Event('wishlistUpdated'))
}

const isInWishlist = (menuId) => {
  return wishlist.value.includes(menuId)
}

// Cart functionality
const addToCart = (menuItem, event) => {
  // Check if user is logged in
  const session = localStorage.getItem('userSession')
  if (!session) {
    showError('Please login first to add items to your cart!')
    // Clear any existing cart data
    localStorage.removeItem('cart')
    window.dispatchEvent(new Event('cartUpdated'))
    router.push('/login')
    return
  }

  try {
    const userSession = JSON.parse(session)
    if (!userSession.loggedIn) {
      showError('Please login first to add items to your cart!')
      // Clear any existing cart data
      localStorage.removeItem('cart')
      window.dispatchEvent(new Event('cartUpdated'))
      router.push('/login')
      return
    }
  } catch (error) {
    showError('Please login first to add items to your cart!')
    // Clear any existing cart data
    localStorage.removeItem('cart')
    window.dispatchEvent(new Event('cartUpdated'))
    router.push('/login')
    return
  }

  let cart = JSON.parse(localStorage.getItem('cart') || '[]')
  const existingItem = cart.find(item => item.id === menuItem.id)

  if (existingItem) {
    existingItem.quantity += 1
  } else {
    cart.push({
      id: menuItem.id,
      name: menuItem.name,
      price: menuItem.price,
      image: menuItem.image,
      description: menuItem.description,
      quantity: 1
    })
  }

  localStorage.setItem('cart', JSON.stringify(cart))

  // Dispatch custom event to update navbar cart count
  window.dispatchEvent(new Event('cartUpdated'))

  // Show success message
  showSuccess(`${menuItem.name} has been added to your cart!`)

  // Show success message with animation
  const button = event.target.closest('.add-to-cart-btn')
  if (button) {
    const originalHTML = button.innerHTML
    const successBadge = button.querySelector('.badge')

    // Show success badge
    if (successBadge) {
      successBadge.style.display = 'flex'
    }

    // Change button appearance
    button.innerHTML = '<i class="fa-solid fa-check"></i>'
    button.classList.add('btn-success')
    button.classList.remove('btn-outline-warning')
    button.disabled = true

    // Reset after animation
    setTimeout(() => {
      button.innerHTML = originalHTML
      button.classList.remove('btn-success')
      button.classList.add('btn-outline-warning')
      button.disabled = false

      // Hide success badge
      if (successBadge) {
        successBadge.style.display = 'none'
      }
    }, 1500)
  }
}

// Clear search query from URL
const clearSearch = () => {
  router.push({ path: '/menu', query: {} })
}





// Load wishlist from localStorage on mount
onMounted(() => {
  const savedWishlist = localStorage.getItem('wishlist')
  if (savedWishlist) {
    wishlist.value = JSON.parse(savedWishlist)
  }

  // Check if user is logged in, if not clear cart
  const session = localStorage.getItem('userSession')
  if (!session) {
    localStorage.removeItem('cart')
    window.dispatchEvent(new Event('cartUpdated'))
  } else {
    try {
      const userSession = JSON.parse(session)
      if (!userSession.loggedIn) {
        localStorage.removeItem('cart')
        window.dispatchEvent(new Event('cartUpdated'))
      }
    } catch (error) {
      localStorage.removeItem('cart')
      window.dispatchEvent(new Event('cartUpdated'))
    }
  }



  fetchMenuData()
})
</script>

<style scoped>
.nav-link {
  transition: all 0.3s ease;
  border: none;
  color: #7f7f90;
}

.nav-link:hover {
  color: #EF9B3B;
  background-color: transparent;
}

.nav-link.active {
  color: #EF9B3B;
  background-color: transparent;
  border-bottom: 2px solid #EF9B3B;
}

.card {
  transition: all 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.add-to-cart-btn {
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.add-to-cart-btn:hover {
  background-color: #EF9B3B;
  border-color: #EF9B3B;
  color: white;
  transform: scale(1.05);
}

.add-to-cart-btn:disabled {
  opacity: 0.8;
  cursor: not-allowed;
  transform: none;
}

.add-to-cart-btn .badge {
  transition: all 0.3s ease;
  z-index: 5;
}

.price-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  margin-top: 1rem;
}

.spinner-border {
  width: 3rem;
  height: 3rem;
}

.highlighted-item {
  border: 3px solid #ffb03b !important;
  box-shadow: 0 0 20px rgba(255, 176, 59, 0.3) !important;
  animation: highlightPulse 2s ease-in-out;
}

@keyframes highlightPulse {
  0%, 100% {
    box-shadow: 0 0 20px rgba(255, 176, 59, 0.3);
  }
  50% {
    box-shadow: 0 0 30px rgba(255, 176, 59, 0.6);
  }
}


</style>
