<template>
  <div class="my-orders-page">
    <Navbar />

    <main class="container mx-auto px-6 py-5">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <!-- Page Header -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
              <i class="bi bi-clock-history me-2 text-warning"></i>
              My Orders
            </h2>
            <div class="d-flex gap-2">
              <button @click="loadUserOrders" class="btn btn-outline-warning" :disabled="loading">
                <i class="bi bi-arrow-clockwise me-2"></i>
                {{ loading ? 'Refreshing...' : 'Refresh' }}
              </button>
              <router-link to="/menu" class="btn btn-warning">
                <i class="bi bi-plus-circle me-2"></i>New Order
              </router-link>
            </div>
          </div>

          <!-- Orders List -->
          <div v-if="userOrders.length === 0" class="text-center py-5">
            <i class="bi bi-bag-x fs-1 text-muted mb-3"></i>
            <h4 class="text-muted">No orders yet</h4>
            <p class="text-muted mb-4">Start ordering delicious food from our menu!</p>
            <router-link to="/menu" class="btn btn-warning">
              <i class="bi bi-arrow-right me-2"></i>Browse Menu
            </router-link>
          </div>

          <div v-else>
            <div v-for="order in userOrders" :key="order.id" class="card shadow-sm mb-4">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-md-8">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                      <h5 class="mb-1">Order #{{ order.order_id }}</h5>
                      <span :class="getStatusBadgeClass(order.status)" class="badge">
                        <i :class="getStatusIcon(order.status)" class="me-1"></i>
                        {{ getStatusText(order.status) }}
                      </span>
                    </div>
                    <p class="text-muted mb-2">
                      <i class="bi bi-calendar me-1"></i>
                      {{ new Date(order.date).toLocaleDateString() }}
                    </p>
                    <div class="mb-2">
                      <small class="text-muted">
                        <i class="bi bi-bag me-1"></i>
                        {{ order.order_details.length }} item{{ order.order_details.length > 1 ? 's' : '' }}
                      </small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                      <span v-for="item in order.order_details.slice(0, 3)" :key="item.orderDetail_id" class="badge bg-light text-dark">
                        {{ item.menu.name }} ({{ item.quantity }})
                      </span>
                      <span v-if="order.order_details.length > 3" class="badge bg-light text-dark">
                        +{{ order.order_details.length - 3 }} more
                      </span>
                    </div>

                    <!-- Order Status Progress -->
                    <div class="order-status-progress">
                      <div class="progress" style="height: 8px;">
                        <div :class="getProgressBarClass(order.status)" :style="getProgressBarWidth(order.status)" class="progress-bar"></div>
                      </div>
                      <div class="d-flex justify-content-between mt-2">
                        <small class="text-muted">Order Placed</small>
                        <small class="text-muted">Confirmed</small>
                        <small class="text-muted">Shipped</small>
                        <small class="text-muted">Delivered</small>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4 text-end">
                    <div class="mb-2">
                      <strong class="fs-5 text-warning">{{ formatPrice(order.total) }} MMK</strong>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                      <router-link :to="`/order-details/${order.order_id}`" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-eye me-1"></i>View Details
                      </router-link>
                      <button @click="reorder(order)" class="btn btn-sm btn-warning">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reorder
                      </button>
                    </div>
                  </div>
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
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import { showSuccess } from '../utils/toast.js'

const router = useRouter()
const userOrders = ref([])
const loading = ref(false)

const formatPrice = (price) => {
  return parseFloat(price).toLocaleString()
}

const getStatusBadgeClass = (status) => {
  const statusClass = status || 'pending'
  switch (statusClass) {
    case 'pending':
      return 'badge bg-warning'
    case 'confirmed':
      return 'badge bg-primary'
    case 'shipped':
      return 'badge bg-info'
    case 'delivered':
      return 'badge bg-success'
    case 'cancelled':
      return 'badge bg-danger'
    default:
      return 'badge bg-warning'
  }
}

const getStatusText = (status) => {
  const statusText = status || 'pending'
  switch (statusText) {
    case 'pending':
      return 'Pending'
    case 'confirmed':
      return 'Confirmed'
    case 'shipped':
      return 'Shipped'
    case 'delivered':
      return 'Delivered'
    case 'cancelled':
      return 'Cancelled'
    default:
      return 'Pending'
  }
}

const getStatusIcon = (status) => {
  const statusIcon = status || 'pending'
  switch (statusIcon) {
    case 'pending':
      return 'bi bi-clock'
    case 'confirmed':
      return 'bi bi-check-circle'
    case 'shipped':
      return 'bi bi-truck'
    case 'delivered':
      return 'bi bi-check-circle-fill'
    case 'cancelled':
      return 'bi bi-x-circle'
    default:
      return 'bi bi-clock'
  }
}

const getProgressBarClass = (status) => {
  const statusClass = status || 'pending'
  switch (statusClass) {
    case 'pending':
      return 'bg-warning'
    case 'confirmed':
      return 'bg-primary'
    case 'shipped':
      return 'bg-info'
    case 'delivered':
      return 'bg-success'
    case 'cancelled':
      return 'bg-danger'
    default:
      return 'bg-warning'
  }
}

const getProgressBarWidth = (status) => {
  const statusWidth = status || 'pending'
  switch (statusWidth) {
    case 'pending':
      return 'width: 25%'
    case 'confirmed':
      return 'width: 50%'
    case 'shipped':
      return 'width: 75%'
    case 'delivered':
      return 'width: 100%'
    case 'cancelled':
      return 'width: 0%'
    default:
      return 'width: 25%'
  }
}

const loadUserOrders = async () => {
  loading.value = true
  const session = localStorage.getItem('userSession')
  if (session) {
    try {
      const userSession = JSON.parse(session)
      if (userSession.loggedIn && userSession.user) {
        // Fetch orders from API
        const response = await fetch(`/api/users/${userSession.user.id}/orders`)
        const result = await response.json()

        if (result.success) {
          userOrders.value = result.orders
        } else {
          console.error('Error loading orders:', result.message)
        }
      }
    } catch (error) {
      console.error('Error loading user orders:', error)
    }
  }
  loading.value = false
}

const reorder = (order) => {
  // Add all items from the order to cart
  let cart = JSON.parse(localStorage.getItem('cart') || '[]')

  order.order_details.forEach(item => {
    const existingItem = cart.find(cartItem => cartItem.id === item.menu_id)
    if (existingItem) {
      existingItem.quantity += item.quantity
    } else {
      cart.push({
        id: item.menu_id,
        name: item.menu.name,
        price: item.price,
        image: item.menu.image || '',
        description: item.menu.description || '',
        quantity: item.quantity
      })
    }
  })

  localStorage.setItem('cart', JSON.stringify(cart))
  window.dispatchEvent(new Event('cartUpdated'))

  showSuccess('Items added to cart! You can now checkout.')
  router.push('/checkout')
}

onMounted(() => {
  loadUserOrders()
  // Refresh orders every 30 seconds to show status updates
  setInterval(() => {
    loadUserOrders()
  }, 30000)
})
</script>

<style scoped>
.my-orders-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.card {
  border: none;
  border-radius: 15px;
  transition: transform 0.2s;
}

.card:hover {
  transform: translateY(-2px);
}

.btn-warning {
  background-color: #EF9B3B;
  border-color: #EF9B3B;
}

.btn-warning:hover {
  background-color: #e08a2a;
  border-color: #e08a2a;
}
</style>
