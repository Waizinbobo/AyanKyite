<template>
  <div class="wishlist-page">
    <Navbar />

    <main class="container mx-auto px-6 py-12 pt-4">
      <!-- Page Header -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="d-flex align-items-center mb-4">
            <i class="bi bi-heart-fill text-danger fs-1 me-3"></i>
            <div>
              <h1 class="mb-1">My Wishlist</h1>
              <p class="text-muted mb-0">
                <i class="bi bi-heart me-1"></i>{{ wishlistItems.length }} items in your wishlist
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-warning" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3">Loading your wishlist...</p>
      </div>

      <!-- Empty Wishlist -->
      <div v-else-if="wishlistItems.length === 0" class="text-center py-5">
        <div class="empty-wishlist">
          <i class="bi bi-heart text-muted fs-1 mb-4"></i>
          <h3 class="text-muted mb-3">Your wishlist is empty</h3>
          <p class="text-muted mb-4">Start adding your favorite menu items to your wishlist!</p>
          <router-link to="/menu" class="btn btn-warning">
            <i class="bi bi-arrow-left me-2"></i>Browse Menu
          </router-link>
        </div>
      </div>

      <!-- Wishlist Items -->
      <div v-else class="row">
        <div v-for="item in wishlistItems" :key="item.id" class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 shadow-sm border-0">
            <!-- Item Image -->
            <div class="card-img-top position-relative" style="height: 200px; overflow: hidden;">
              <img
                :src="getImageUrl(item.image)"
                :alt="item.name"
                class="w-100 h-100 object-fit-cover"
              >
              <!-- Remove from Wishlist Button -->
              <button
                @click="removeFromWishlist(item.id)"
                class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                title="Remove from wishlist"
              >
                <i class="bi bi-x"></i>
              </button>
            </div>

            <!-- Item Details -->
            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-bold">{{ item.name }}</h5>
              <p class="card-text text-muted mb-2">{{ item.description || 'Delicious and fresh' }}</p>

              <!-- Category Badge -->
              <div class="mb-3">
                <span class="badge bg-warning text-dark">
                  <i class="bi bi-tag me-1"></i>{{ item.category_name }}
                </span>
              </div>

              <!-- Price -->
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fs-5 fw-bold text-warning">{{ formatPrice(item.price) }} mmk</span>
              </div>

              <!-- Action Buttons -->
              <div class="mt-auto">
                <div class="d-grid gap-2">
                  <button
                    @click="addToCart(item)"
                    class="btn btn-warning"
                    :disabled="addingToCart === item.id"
                  >
                    <span v-if="addingToCart === item.id">
                      <i class="bi bi-hourglass-split me-2"></i>Adding...
                    </span>
                    <span v-else>
                      <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Wishlist Actions -->
      <div v-if="wishlistItems.length > 0" class="row mt-4 pb-3">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h5 class="mb-1">Wishlist Summary</h5>
                  <p class="text-muted mb-0">{{ wishlistItems.length }} items • Total: {{ formatPrice(totalValue) }} mmk</p>
                </div>
                <div class="d-flex gap-2">
                  <button
                    @click="addAllToCart"
                    class="btn btn-warning"
                    :disabled="addingAllToCart"
                  >
                    <span v-if="addingAllToCart">
                      <i class="bi bi-hourglass-split me-2"></i>Adding All...
                    </span>
                    <span v-else>
                      <i class="bi bi-cart-plus me-2"></i>Add All to Cart
                    </span>
                  </button>
                  <button
                    @click="clearWishlist"
                    class="btn btn-outline-danger"
                    :disabled="clearingWishlist"
                  >
                    <span v-if="clearingWishlist">
                      <i class="bi bi-hourglass-split me-2"></i>Clearing...
                    </span>
                    <span v-else>
                      <i class="bi bi-trash me-2"></i>Clear Wishlist
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <Footerbar />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { showSuccess, showError } from '../utils/toast.js'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'

const router = useRouter()

// Reactive data
const wishlistItems = ref([])
const loading = ref(true)
const addingToCart = ref(null)
const addingAllToCart = ref(false)
const clearingWishlist = ref(false)

// Computed properties
const totalValue = computed(() => {
  return wishlistItems.value.reduce((total, item) => total + parseFloat(item.price), 0)
})

// Load wishlist items
const loadWishlistItems = async () => {
  loading.value = true
  try {
    // Get wishlist IDs from localStorage
    const wishlistIds = JSON.parse(localStorage.getItem('wishlist') || '[]')

    if (wishlistIds.length === 0) {
      wishlistItems.value = []
      loading.value = false
      return
    }

    // Fetch menu data to get full item details
    const response = await fetch('/menu-data')
    const data = await response.json()

    if (data.success) {
      // Filter menu items that are in wishlist
      const items = data.menuItems.filter(item => wishlistIds.includes(item.id))
      wishlistItems.value = items.map(item => ({
        ...item,
        category_name: item.category ? item.category.name : 'Unknown'
      }))
    } else {
      showError('Failed to load wishlist items')
    }
  } catch (error) {
    console.error('Error loading wishlist:', error)
    showError('Error loading wishlist items')
  } finally {
    loading.value = false
  }
}

// Remove item from wishlist
const removeFromWishlist = (itemId) => {
  const wishlistIds = JSON.parse(localStorage.getItem('wishlist') || '[]')
  const index = wishlistIds.indexOf(itemId)

  if (index > -1) {
    wishlistIds.splice(index, 1)
    localStorage.setItem('wishlist', JSON.stringify(wishlistIds))

    // Remove from display
    const itemIndex = wishlistItems.value.findIndex(item => item.id === itemId)
    if (itemIndex > -1) {
      wishlistItems.value.splice(itemIndex, 1)
    }

    // Dispatch event to update navbar wishlist count
    window.dispatchEvent(new Event('wishlistUpdated'))
    showSuccess('Item removed from wishlist')
  }
}

// Add item to cart
const addToCart = async (item) => {
  // Check if user is logged in
  const session = localStorage.getItem('userSession')
  if (!session) {
    showError('Please login first to add items to your cart!')
    router.push('/login')
    return
  }

  try {
    const userSession = JSON.parse(session)
    if (!userSession.loggedIn) {
      showError('Please login first to add items to your cart!')
      router.push('/login')
      return
    }
  } catch (error) {
    showError('Please login first to add items to your cart!')
    router.push('/login')
    return
  }

  addingToCart.value = item.id

  try {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]')
    const existingItem = cart.find(cartItem => cartItem.id === item.id)

    if (existingItem) {
      existingItem.quantity += 1
    } else {
      cart.push({
        id: item.id,
        name: item.name,
        price: item.price,
        image: item.image,
        description: item.description,
        quantity: 1
      })
    }

    localStorage.setItem('cart', JSON.stringify(cart))
    window.dispatchEvent(new Event('cartUpdated'))
    showSuccess(`${item.name} added to cart!`)
  } catch (error) {
    showError('Failed to add item to cart')
  } finally {
    addingToCart.value = null
  }
}

// Add all items to cart
const addAllToCart = async () => {
  // Check if user is logged in
  const session = localStorage.getItem('userSession')
  if (!session) {
    showError('Please login first to add items to your cart!')
    router.push('/login')
    return
  }

  try {
    const userSession = JSON.parse(session)
    if (!userSession.loggedIn) {
      showError('Please login first to add items to your cart!')
      router.push('/login')
      return
    }
  } catch (error) {
    showError('Please login first to add items to your cart!')
    router.push('/login')
    return
  }

  addingAllToCart.value = true

  try {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]')
    let addedCount = 0

    wishlistItems.value.forEach(item => {
      const existingItem = cart.find(cartItem => cartItem.id === item.id)
      if (existingItem) {
        existingItem.quantity += 1
      } else {
        cart.push({
          id: item.id,
          name: item.name,
          price: item.price,
          image: item.image,
          description: item.description,
          quantity: 1
        })
      }
      addedCount++
    })

    localStorage.setItem('cart', JSON.stringify(cart))
    window.dispatchEvent(new Event('cartUpdated'))
    showSuccess(`${addedCount} items added to cart!`)
  } catch (error) {
    showError('Failed to add items to cart')
  } finally {
    addingAllToCart.value = false
  }
}

// Clear wishlist
const clearWishlist = () => {
  if (confirm('Are you sure you want to clear your wishlist? This action cannot be undone.')) {
    clearingWishlist.value = true

    try {
      localStorage.removeItem('wishlist')
      wishlistItems.value = []

      // Dispatch event to update navbar wishlist count
      window.dispatchEvent(new Event('wishlistUpdated'))
      showSuccess('Wishlist cleared successfully')
    } catch (error) {
      showError('Failed to clear wishlist')
    } finally {
      clearingWishlist.value = false
    }
  }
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

// Load wishlist on mount
onMounted(() => {
  // Check if user is logged in
  const session = localStorage.getItem('userSession')
  if (!session) {
    showError('Please login first to view your wishlist!')
    router.push('/login')
    return
  }

  try {
    const userSession = JSON.parse(session)
    if (!userSession.loggedIn) {
      showError('Please login first to view your wishlist!')
      router.push('/login')
      return
    }
  } catch (error) {
    showError('Please login first to view your wishlist!')
    router.push('/login')
    return
  }

  loadWishlistItems()
})
</script>

<style scoped>
.wishlist-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.empty-wishlist {
  padding: 3rem 1rem;
}

.card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.btn-warning {
  background-color: #EF9B3B;
  border-color: #EF9B3B;
}

.btn-warning:hover {
  background-color: #e08a2a;
  border-color: #e08a2a;
}

.spinner-border {
  width: 3rem;
  height: 3rem;
}

.badge {
  font-size: 0.8rem;
}
</style>
