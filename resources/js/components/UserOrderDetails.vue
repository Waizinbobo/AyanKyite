<template>
  <div class="order-details-page">
    <Navbar />
    <main class="container mx-auto px-6 py-5">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="mb-4">
            <router-link to="/profile" class="btn btn-outline-warning">
              <i class="bi bi-arrow-left me-2"></i>Back to Profile
            </router-link>
          </div>

          <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
              <h3 class="mb-0">
                <i class="bi bi-receipt me-2 text-warning"></i>
                Order #{{ orderId }}
              </h3>
            </div>
            <div class="card-body">
              <div v-if="order">
                <div class="row mb-4">
                  <div class="col-md-6">
                    <p><strong>Order Date:</strong> {{ new Date(order.date).toLocaleDateString() }}</p>
                    <p><strong>Status:</strong>
                      <span :class="getStatusBadgeClass(order.status)" class="badge">
                        <i :class="getStatusIcon(order.status)" class="me-1"></i>
                        {{ getStatusText(order.status) }}
                      </span>
                    </p>
                    <p><strong>Order ID:</strong> #{{ order.order_id }}</p>
                  </div>
                  <div class="col-md-6">
                    <p><strong>Total:</strong> {{ formatPrice(order.total) }} MMK</p>
                    <p><strong>Items:</strong> {{ order.order_details.length }} item{{ order.order_details.length > 1 ? 's' : '' }}</p>
                  </div>
                </div>

                <!-- Order Status Timeline -->
                <div class="mb-4">
                  <h5>Order Progress:</h5>
                  <div class="order-timeline">
                    <div class="progress mb-3" style="height: 10px;">
                      <div :class="getProgressBarClass(order.status)" :style="getProgressBarWidth(order.status)" class="progress-bar"></div>
                    </div>
                    <div class="row text-center">
                      <div class="col-3">
                        <div :class="getTimelineStepClass(order.status, 'pending')" class="timeline-step">
                          <i class="bi bi-clock"></i>
                          <small class="d-block mt-1">Order Placed</small>
                        </div>
                      </div>
                      <div class="col-3">
                        <div :class="getTimelineStepClass(order.status, 'confirmed')" class="timeline-step">
                          <i class="bi bi-check-circle"></i>
                          <small class="d-block mt-1">Confirmed</small>
                        </div>
                      </div>
                      <div class="col-3">
                        <div :class="getTimelineStepClass(order.status, 'shipped')" class="timeline-step">
                          <i class="bi bi-truck"></i>
                          <small class="d-block mt-1">Shipped</small>
                        </div>
                      </div>
                      <div class="col-3">
                        <div :class="getTimelineStepClass(order.status, 'delivered')" class="timeline-step">
                          <i class="bi bi-check-circle-fill"></i>
                          <small class="d-block mt-1">Delivered</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <h5>Order Items:</h5>
                <div v-for="item in order.order_details" :key="item.orderDetail_id" class="border-bottom py-3">
                  <div class="d-flex justify-content-between">
                    <div>
                      <strong>{{ item.menu.name }}</strong>
                      <br>
                      <small class="text-muted">Qty: {{ item.quantity }}</small>
                      <br>
                      <small class="text-muted">Price: {{ formatPrice(item.price) }} MMK</small>
                    </div>
                    <span>{{ formatPrice(item.subtotal) }} MMK</span>
                  </div>
                </div>

                <div class="mt-4" v-if="order.notes">
                  <h5>Order Notes:</h5>
                  <p>{{ order.notes }}</p>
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
import { useRoute } from 'vue-router'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'

const route = useRoute()
const order = ref(null)
const orderId = ref('')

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

const getTimelineStepClass = (currentStatus, stepStatus) => {
  const current = currentStatus || 'pending'
  const step = stepStatus

  // Define the order of statuses
  const statusOrder = ['pending', 'confirmed', 'shipped', 'delivered']
  const currentIndex = statusOrder.indexOf(current)
  const stepIndex = statusOrder.indexOf(step)

  if (current === 'cancelled') {
    return 'timeline-step text-muted'
  }

  if (stepIndex <= currentIndex) {
    return 'timeline-step text-success'
  } else {
    return 'timeline-step text-muted'
  }
}

const loadOrderDetails = async () => {
  const orderIdParam = route.params.orderId
  if (orderIdParam) {
    orderId.value = orderIdParam
    try {
      const response = await fetch(`/api/orders/${orderIdParam}`)
      const result = await response.json()

      if (result.success) {
        order.value = result.order
      } else {
        console.error('Error loading order details:', result.message)
      }
    } catch (error) {
      console.error('Error loading order details:', error)
    }
  }
}

onMounted(() => {
  loadOrderDetails()
})
</script>

<style scoped>
.order-details-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.timeline-step {
  padding: 10px;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.timeline-step.text-success {
  background-color: rgba(25, 135, 84, 0.1);
}

.timeline-step.text-muted {
  background-color: rgba(108, 117, 125, 0.1);
}

.timeline-step i {
  font-size: 1.5rem;
}

.order-timeline {
  background: white;
  padding: 20px;
  border-radius: 10px;
  border: 1px solid #e9ecef;
}
</style>
