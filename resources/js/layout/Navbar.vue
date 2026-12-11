<template>
  <header id="header" class="header d-flex align-items-center sticky-top" :class="{ 'mobile-nav-active': isMobileMenuOpen }">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <!-- Logo -->
      <router-link to="/" class="logo d-flex align-items-center me-auto me-xl-0">
        <h1 class="sitename">AyanKyite</h1>
        <span>.</span>
      </router-link>

      <!-- Navigation Menu -->
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><router-link to="/" @click="closeMenu">Home</router-link></li>
          <li><router-link to="/menu" @click="closeMenu">Menu</router-link></li>
          <li><router-link to="/aboutpage" @click="closeMenu">AboutUs</router-link></li>
          <li><router-link to="/contactpage" @click="closeMenu">ContactUs</router-link></li>
          <li><router-link to="/blogpage" @click="closeMenu">Blog</router-link></li>

          <!-- Search and Icons -->
          <li class="d-flex align-items-center search position-relative me-2 fromsearch" style="gap: 0.5rem;">
            <div class="input-group search-container">
              <input
                v-model="searchQuery"
                @input="handleSearch"
                @focus="showSearchResults = true"
                @blur="handleSearchBlur"
                class="form-control search-input"
                type="search"
                placeholder="Search menu items..."
                aria-label="Search"
                style="padding-right: 2.5rem; border-radius: 2rem; border: 1px solid gray;"
              />
              <span class="input-group-text bg-transparent border-0 position-absolute end-0 top-50 translate-middle-y pe-3 search-icon" style="z-index: 2;">
                <i class="fa-solid fa-magnifying-glass text-black"></i>
              </span>

              <!-- Search Results Dropdown -->
              <div v-if="showSearchResults && searchResults.length > 0" class="search-results-dropdown">
                <div class="search-results-header">
                  <small class="text-muted">Search Results ({{ searchResults.length }})</small>
                </div>
                <div class="search-results-list">
                  <div
                    v-for="result in searchResults"
                    :key="result.id"
                    class="search-result-item"
                    @click="selectSearchResult(result)"
                  >
                    <div class="result-image">
                      <img :src="getImageUrl(result.image)" :alt="result.name" class="img-fluid">
                    </div>
                    <div class="result-content">
                      <div class="result-name">{{ result.name }}</div>
                      <div class="result-category">{{ result.category_name }}</div>
                      <div class="result-price">{{ formatPrice(result.price) }} mmk</div>
                    </div>
                  </div>
                </div>
                <div class="search-results-footer">
                  <router-link :to="`/menu?search=${encodeURIComponent(searchQuery)}`" class="btn btn-sm btn-outline-warning">
                    View All Results
                  </router-link>
                </div>
              </div>
            </div>
            <span v-if="wishlistCount > 0" class="position-absolute badge rounded-pill bg-danger border border-white" style="font-size: 0.6rem; top: 10px; right: 45px; min-width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; z-index: 10; font-weight: bold;">
                {{ wishlistCount > 99 ? '99+' : wishlistCount }}
            </span>
            <router-link v-if="isLoggedIn" to="/wishlist" class="d-flex align-items-center justify-content-center rounded-circle bg-gray shadow-lg text-center icon_1 position-relative" style="width: 51px; height: 38px;">
              <i class="fa-solid fa-heart" style="font-size: 1.2rem; padding-right: 5px; padding-top: 2px;"></i>
            </router-link>
            <span v-if="cartCount > 0" class="position-absolute badge rounded-pill bg-danger border border-white" style="font-size: 0.6rem; top: 10px; right: -8px; min-width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; z-index: 10; font-weight: bold;">
                {{ cartCount > 99 ? '99+' : cartCount }}
            </span>
            <router-link to="/check-card" class="d-flex align-items-center justify-content-center rounded-circle bg-gray shadow-lg text-center icon_2 position-relative" style="width: 51px; height: 38px;">
              <i class="fa-solid fa-shopping-cart" style="font-size: 1.2rem; padding-right: 5px; padding-top: 2px;"></i>
            </router-link>
          </li>
        </ul>
      </nav>

      <!-- Mobile Toggle Button -->
      <i class="mobile-nav-toggle d-xl-none bi bi-list" @click="toggleMobileMenu"></i>

      <!-- Login Button -->
      <router-link v-if="!isLoggedIn" class="btn-getstarted" to="/login">Login</router-link>

      <!-- User Menu -->
      <div v-else class="dropdown">
        <button class="btn btn-outline-warning dropdown-toggle" type="button" @click="toggleUserDropdown">
          <i class="bi bi-person-circle me-2"></i>
          {{ userSession?.user?.name || 'User' }}
        </button>
        <ul class="dropdown-menu" :class="{ 'show': showUserDropdown }" aria-labelledby="userDropdown">
          <li><router-link class="dropdown-item" to="/profile" @click="closeUserDropdown"><i class="bi bi-person me-2"></i>Profile</router-link></li>
          <li><router-link class="dropdown-item" to="/my-orders" @click="closeUserDropdown"><i class="bi bi-bag me-2"></i>My Orders</router-link></li>
          <li><router-link class="dropdown-item" to="/table-booking" @click="closeUserDropdown"><i class="bi bi-calendar-check me-2"></i>Book Table</router-link></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="#" @click="logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </div>

    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { showSuccess } from '../utils/toast.js'

const router = useRouter()
const isMobileMenuOpen = ref(false)
const cartCount = ref(0)
const wishlistCount = ref(0)
const isLoggedIn = ref(false)
const userSession = ref(null)
const showUserDropdown = ref(false)

// Search functionality
const searchQuery = ref('')
const searchResults = ref([])
const showSearchResults = ref(false)
const searchTimeout = ref(null)

// Handle search input
const handleSearch = () => {
  // Clear previous timeout
  if (searchTimeout.value) {
    clearTimeout(searchTimeout.value)
  }

  // If search query is empty, clear results
  if (!searchQuery.value.trim()) {
    searchResults.value = []
    showSearchResults.value = false
    return
  }

  // Debounce search to avoid too many API calls
  searchTimeout.value = setTimeout(() => {
    performSearch()
  }, 300)
}

// Perform search
const performSearch = async () => {
  try {
    const response = await fetch(`/api/search?q=${encodeURIComponent(searchQuery.value)}`, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const data = await response.json()
      searchResults.value = data.results || []
      showSearchResults.value = true
    } else {
      console.error('Search failed')
      searchResults.value = []
    }
  } catch (error) {
    console.error('Search error:', error)
    searchResults.value = []
  }
}

// Handle search blur
const handleSearchBlur = () => {
  // Delay hiding results to allow clicking on them
  setTimeout(() => {
    showSearchResults.value = false
  }, 200)
}

// Select search result
const selectSearchResult = (result) => {
  // Navigate to menu page with search parameter
  router.push(`/menu?search=${encodeURIComponent(result.name)}`)
  searchQuery.value = ''
  searchResults.value = []
  showSearchResults.value = false
  closeMenu()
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

function toggleMobileMenu() {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}

function closeMenu() {
  isMobileMenuOpen.value = false
}

function toggleUserDropdown() {
  showUserDropdown.value = !showUserDropdown.value
}

function closeUserDropdown() {
  showUserDropdown.value = false
}

// Update cart count
function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem('cart') || '[]')
  cartCount.value = cart.reduce((total, item) => total + item.quantity, 0)
}

// Update wishlist count
function updateWishlistCount() {
  const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]')
  wishlistCount.value = wishlist.length
}

// Listen for storage changes
function handleStorageChange(e) {
  if (e.key === 'cart') {
    updateCartCount()
  } else if (e.key === 'wishlist') {
    updateWishlistCount()
  }
}

// Check user authentication status
const checkAuthStatus = () => {
  const session = localStorage.getItem('userSession')
  if (session) {
    try {
      userSession.value = JSON.parse(session)
      isLoggedIn.value = userSession.value.loggedIn

      // If user is not logged in, clear cart and wishlist
      if (!userSession.value.loggedIn) {
        localStorage.removeItem('cart')
        localStorage.removeItem('wishlist')
        cartCount.value = 0
        wishlistCount.value = 0
      }
    } catch (error) {
      console.error('Error parsing user session:', error)
      localStorage.removeItem('userSession')
      localStorage.removeItem('cart')
      localStorage.removeItem('wishlist')
      isLoggedIn.value = false
      userSession.value = null
      cartCount.value = 0
      wishlistCount.value = 0
    }
  } else {
    isLoggedIn.value = false
    userSession.value = null
    // Clear cart and wishlist if no session exists
    localStorage.removeItem('cart')
    localStorage.removeItem('wishlist')
    cartCount.value = 0
    wishlistCount.value = 0
  }
}

// Logout function
const logout = () => {
  // Clear user session
  localStorage.removeItem('userSession')
  isLoggedIn.value = false
  userSession.value = null

  // Clear cart when user logs out
  localStorage.removeItem('cart')
  cartCount.value = 0

  // Clear wishlist when user logs out
  localStorage.removeItem('wishlist')
  wishlistCount.value = 0

  // Dispatch events to update counts in other components
  window.dispatchEvent(new Event('cartUpdated'))
  window.dispatchEvent(new Event('wishlistUpdated'))

  showSuccess('Logged out successfully!')
  router.push('/')
}

onMounted(() => {
  updateCartCount()
  updateWishlistCount() // Initialize wishlist count
  checkAuthStatus()

  // Initialize Bootstrap dropdowns
  if (typeof bootstrap !== 'undefined') {
    const dropdownElementList = document.querySelectorAll('.dropdown-toggle')
    dropdownElementList.forEach(dropdownToggleEl => {
      new bootstrap.Dropdown(dropdownToggleEl)
    })
  }

  // Listen for cart updates
  window.addEventListener('storage', handleStorageChange)
  window.addEventListener('cartUpdated', updateCartCount)
  window.addEventListener('wishlistUpdated', updateWishlistCount) // Listen for wishlist updates

  // Listen for authentication changes
  window.addEventListener('storage', (e) => {
    if (e.key === 'userSession') {
      checkAuthStatus()
    }
  })
})

onUnmounted(() => {
  window.removeEventListener('storage', handleStorageChange)
  window.removeEventListener('cartUpdated', updateCartCount)
  window.removeEventListener('wishlistUpdated', updateWishlistCount) // Remove wishlist listeners
})
</script>

<style scoped>
/* Override main.css mobile menu styles to work with our Vue component */
@media (max-width: 1199px) {
  .navmenu ul {
    display: none;
  }

  .mobile-nav-active .navmenu ul {
    display: block !important;
  }

  .mobile-nav-toggle {
    cursor: pointer;
    font-size: 28px;
    color: #7f7f90;
    transition: color 0.3s;
  }

  .mobile-nav-toggle:hover {
    color: #EF9B3B;
  }

  .mobile-nav-active .mobile-nav-toggle {
    color: #fff;
  }
}

/* Desktop styles */
@media (min-width: 1200px) {
  .navmenu ul {
    display: flex !important;
  }

  .mobile-nav-toggle {
    display: none !important;
  }
}

/* Enhanced hover styles for navbar elements */
.search-container {
  transition: all 0.3s ease;
}

.search-input {
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.search-input:focus {
  border-color: #EF9B3B;
  box-shadow: 0 0 0 0.2rem rgba(239, 155, 59, 0.25);
}

.search-input:hover {
  border-color: #EF9B3B;
}

.search-icon {
  transition: all 0.3s ease;
}

.search-input:focus + .search-icon i,
.search-input:hover + .search-icon i {
  color: #EF9B3B !important;
}

/* Icon hover effects */
.icon_1, .icon_2 {
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.icon_1:hover, .icon_2:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  background-color: #EF9B3B !important;
}

.icon_1:hover i, .icon_2:hover i {
  color: white !important;
  transform: scale(1.1);
}

.icon_1 i, .icon_2 i {
  transition: all 0.3s ease;
}

/* Cart count badge styling */
.icon_2 .badge {
  animation: pulse 2s infinite;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  position: absolute !important;
  top: -8px !important;
  right: -8px !important;
  min-width: 20px !important;
  height: 20px !important;
  font-size: 0.6rem !important;
  font-weight: bold !important;
  z-index: 1000 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  background-color: #dc3545 !important;
  color: white !important;
  border: 2px solid white !important;
}

/* Custom dropdown styling */
.dropdown {
  position: relative;
}

.dropdown-menu {
  position: absolute;
  top: 100%;
  right: 0;
  z-index: 1000;
  display: none;
  min-width: 10rem;
  padding: 0.5rem 0;
  margin: 0.125rem 0 0;
  font-size: 1rem;
  color: #212529;
  text-align: left;
  list-style: none;
  background-color: #fff;
  background-clip: padding-box;
  border: 1px solid rgba(0, 0, 0, 0.15);
  border-radius: 0.375rem;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
}

.dropdown-menu.show {
  display: block;
}

.dropdown-item {
  display: block;
  width: 100%;
  padding: 0.25rem 1rem;
  clear: both;
  font-weight: 400;
  color: #212529;
  text-align: inherit;
  text-decoration: none;
  white-space: nowrap;
  background-color: transparent;
  border: 0;
}

.dropdown-item:hover {
  color: #1e2125;
  background-color: #e9ecef;
}

.dropdown-divider {
  height: 0;
  margin: 0.5rem 0;
  overflow: hidden;
  border-top: 1px solid rgba(0, 0, 0, 0.15);
}

/* Responsive cart count badge */
@media (max-width: 768px) {
  .icon_2 .badge {
    top: 15px !important;
    right: 10px !important;
    min-width: 18px !important;
    height: 18px !important;
    font-size: 0.55rem !important;
  }
}

@media (max-width: 576px) {
  .icon_2 .badge {
    top: 12px !important;
    right: 8px !important;
    min-width: 16px !important;
    height: 16px !important;
    font-size: 0.5rem !important;
  }
}

@keyframes pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
  100% {
    transform: scale(1);
  }
}

/* Heart icon specific hover effect */
.icon_1:hover i {
  animation: heartbeat 0.6s ease-in-out;
}

@keyframes heartbeat {
  0% { transform: scale(1); }
  50% { transform: scale(1.2); }
  100% { transform: scale(1.1); }
}

/* Shopping cart icon specific hover effect */
.icon_2:hover i {
  animation: bounce 0.6s ease-in-out;
}

@keyframes bounce {
  0%, 20%, 50%, 80%, 100% { transform: translateY(0) scale(1.1); }
  40% { transform: translateY(-3px) scale(1.1); }
  60% { transform: translateY(-1px) scale(1.1); }
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .icon_1, .icon_2 {
    width: 45px !important;
    height: 35px !important;
  }

  .icon_1 i, .icon_2 i {
    font-size: 1rem !important;
  }

  .search-input {
    font-size: 14px;
  }
}

/* Search Results Dropdown */
.search-results-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  z-index: 1000;
  max-height: 400px;
  overflow-y: auto;
  margin-top: 5px;
}

.search-results-header {
  padding: 10px 15px;
  border-bottom: 1px solid #eee;
  background: #f8f9fa;
  border-radius: 8px 8px 0 0;
}

.search-results-list {
  max-height: 300px;
  overflow-y: auto;
}

.search-result-item {
  display: flex;
  align-items: center;
  padding: 12px 15px;
  border-bottom: 1px solid #f0f0f0;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.search-result-item:hover {
  background-color: #f8f9fa;
}

.search-result-item:last-child {
  border-bottom: none;
}

.result-image {
  width: 50px;
  height: 50px;
  margin-right: 12px;
  border-radius: 6px;
  overflow: hidden;
  flex-shrink: 0;
}

.result-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.result-content {
  flex: 1;
  min-width: 0;
}

.result-name {
  font-weight: 600;
  font-size: 14px;
  color: #333;
  margin-bottom: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.result-category {
  font-size: 12px;
  color: #666;
  margin-bottom: 2px;
}

.result-price {
  font-size: 13px;
  color: #EF9B3B;
  font-weight: 600;
}

.search-results-footer {
  padding: 10px 15px;
  border-top: 1px solid #eee;
  background: #f8f9fa;
  border-radius: 0 0 8px 8px;
  text-align: center;
}

/* Responsive search results */
@media (max-width: 768px) {
  .search-results-dropdown {
    position: fixed;
    top: 80px;
    left: 10px;
    right: 10px;
    max-height: 60vh;
  }

  .search-result-item {
    padding: 15px;
  }

  .result-image {
    width: 60px;
    height: 60px;
  }

  .result-name {
    font-size: 16px;
  }

  .result-category {
    font-size: 14px;
  }

  .result-price {
    font-size: 15px;
  }
}
</style>
