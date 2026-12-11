<template>
    <div class="max-w-6xl mx-auto p-6">
        <!-- Header -->
        <div class="mb-6">
            <button @click="goBack" class="flex items-center text-gray-700 font-semibold hover:text-blue-600 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i>
                Back To Order List
            </button>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-12">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-4 text-muted">Loading order details...</p>
        </div>

        <!-- Order Details -->
        <div v-else-if="order" class="space-y-6">
            <!-- Order Header Card -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex justify-between items-start">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="bi bi-receipt text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Order #{{ order.order_id }}</h1>
                            <p class="text-gray-500">
                                <i class="bi bi-calendar3 mr-1"></i>
                                {{ formatDate(order.date) }} at {{ formatTime(order.date) }}
                            </p>
                        </div>
                    </div>
                    <div :class="getStatusBadgeClass(order.status)" class="text-sm font-semibold px-4 py-2 rounded-full">
                        <i :class="getStatusIcon(order.status)" class="mr-1"></i>
                        {{ getStatusText(order.status) }}
                    </div>
                </div>
            </div>

            <!-- Customer Information Card -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="bi bi-person-circle text-blue-600 mr-2"></i>
                    Customer Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-600">Customer Name</label>
                        <p class="text-gray-800 font-medium">{{ order.user?.name || 'Unknown' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Email</label>
                        <p class="text-gray-800">{{ order.user?.email || 'No email' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Phone</label>
                        <p class="text-gray-800">{{ order.user?.phone || 'No phone' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Order ID</label>
                        <p class="text-gray-800 font-medium">#{{ order.order_id }}</p>
                    </div>
                    <div v-if="order.user?.address" class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-600">Address</label>
                        <p class="text-gray-800">{{ order.user.address }}</p>
                    </div>
                    <div v-if="order.notes" class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-600">Notes</label>
                        <div class="bg-gray-50 rounded-lg p-4 mt-1 border">
                            <p class="text-gray-800">{{ order.notes }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="bi bi-calculator text-green-600 mr-2"></i>
                        Order Summary
                    </div>
                    <div class="flex gap-2">
                        <button @click="showStatusModal = true" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-gear me-1"></i>
                            Update Status
                        </button>
                    </div>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <label class="text-sm font-medium text-gray-600">Total Amount</label>
                        <p class="text-2xl font-bold text-green-600">{{ formatPrice(order.total) }} MMK</p>
                    </div>
                    <div class="text-center">
                        <label class="text-sm font-medium text-gray-600">Items Count</label>
                        <p class="text-2xl font-bold text-blue-600">{{ order.order_details?.length || 0 }}</p>
                    </div>
                    <div class="text-center">
                        <label class="text-sm font-medium text-gray-600">Order Status</label>
                        <div :class="getStatusBadgeClass(order.status)" class="inline-block px-3 py-1 rounded-full text-sm font-medium mt-1">
                            <i :class="getStatusIcon(order.status)" class="mr-1"></i>
                            {{ getStatusText(order.status) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items Card -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="bi bi-list-ul text-orange-600 mr-2"></i>
                    Order Items
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">#</th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Product Name</th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Price (MMK)</th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Quantity</th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Empty State -->
                            <tr v-if="!order.order_details || order.order_details.length === 0">
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                    <i class="bi bi-inbox text-3xl mb-2 block"></i>
                                    No items found
                                </td>
                            </tr>

                            <!-- Dynamic Order Items -->
                            <tr v-else v-for="(item, index) in order.order_details" :key="item.orderDetail_id" class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-600">{{ index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-800">{{ item.menu?.name || 'Unknown Item' }}</div>
                                    <div v-if="item.notes" class="text-sm text-gray-500 mt-1">{{ item.notes }}</div>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ formatPrice(item.price) }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ item.quantity }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800">{{ formatPrice(item.subtotal) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Status Update Modal -->
        <div v-if="showStatusModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Update Order Status</h3>
                    <button @click="showStatusModal = false" class="text-gray-400 hover:text-gray-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Status</label>
                    <div :class="getStatusBadgeClass(order?.status)" class="inline-block px-3 py-1 rounded-full text-sm font-medium">
                        <i :class="getStatusIcon(order?.status)" class="mr-1"></i>
                        {{ getStatusText(order?.status) }}
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Select New Status</label>
                    <div class="space-y-2">
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" v-model="selectedStatus" value="pending" class="mr-3">
                            <div class="flex items-center">
                                <i class="bi bi-clock text-warning mr-2"></i>
                                <span>Pending</span>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" v-model="selectedStatus" value="confirmed" class="mr-3">
                            <div class="flex items-center">
                                <i class="bi bi-check-circle text-primary mr-2"></i>
                                <span>Confirmed</span>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" v-model="selectedStatus" value="shipped" class="mr-3">
                            <div class="flex items-center">
                                <i class="bi bi-truck text-info mr-2"></i>
                                <span>Shipped</span>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" v-model="selectedStatus" value="delivered" class="mr-3">
                            <div class="flex items-center">
                                <i class="bi bi-check-circle-fill text-success mr-2"></i>
                                <span>Delivered</span>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" v-model="selectedStatus" value="cancelled" class="mr-3">
                            <div class="flex items-center">
                                <i class="bi bi-x-circle text-danger mr-2"></i>
                                <span>Cancelled</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button @click="showStatusModal = false" class="btn btn-outline-secondary">
                        Cancel
                    </button>
                    <button @click="updateOrderStatus" class="btn btn-primary" :disabled="!selectedStatus || updatingStatus">
                        <span v-if="updatingStatus" class="spinner-border spinner-border-sm mr-2"></span>
                        Update Status
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import { toast } from 'vue3-toastify'

export default {
  name: 'OrderDetails',
  setup() {
    const route = useRoute()
    const router = useRouter()
    const order = ref(null)
    const loading = ref(false)
    const showStatusModal = ref(false)
    const selectedStatus = ref('')
    const updatingStatus = ref(false)

    const fetchOrderDetails = async () => {
      const orderId = route.query.order_id
      if (!orderId) {
        toast.error('Order ID not provided')
        return
      }

      loading.value = true
      try {
        const response = await axios.get(`/api/orders/${orderId}`)

        if (response.data.success) {
          order.value = response.data.order
        } else {
          toast.error('Error fetching order details: ' + response.data.message)
        }
      } catch (error) {
        console.error('Error fetching order details:', error)
        toast.error('Error fetching order details')
      } finally {
        loading.value = false
      }
    }

    const formatPrice = (price) => {
      return parseFloat(price).toLocaleString()
    }

    const formatDate = (dateString) => {
      const date = new Date(dateString)
      return date.toLocaleDateString('en-GB')
    }

    const formatTime = (dateString) => {
      const date = new Date(dateString)
      return date.toLocaleTimeString('en-GB', {
        hour: '2-digit',
        minute: '2-digit'
      })
    }

    const goBack = () => {
      router.push('/admin/order')
    }

    const updateOrderStatus = async () => {
      if (!selectedStatus.value) {
        toast.error('Please select a status')
        return
      }

      updatingStatus.value = true
      try {
        const response = await axios.patch(`/api/orders/${order.value.order_id}/status`, {
          status: selectedStatus.value
        })

        if (response.data.success) {
          toast.success(`Order status updated to ${selectedStatus.value}!`)
          order.value.status = selectedStatus.value
          showStatusModal.value = false
          selectedStatus.value = ''
        } else {
          toast.error('Error updating order status: ' + response.data.message)
        }
      } catch (error) {
        console.error('Error updating order status:', error)
        toast.error('Error updating order status')
      } finally {
        updatingStatus.value = false
      }
    }

    const getStatusBadgeClass = (status) => {
      const statusClass = status || 'pending'
      switch (statusClass) {
        case 'pending':
          return 'bg-yellow-200 text-yellow-800'
        case 'confirmed':
          return 'bg-blue-200 text-blue-800'
        case 'shipped':
          return 'bg-info-200 text-info-800'
        case 'delivered':
          return 'bg-green-200 text-green-800'
        case 'cancelled':
          return 'bg-red-200 text-red-800'
        default:
          return 'bg-yellow-200 text-yellow-800'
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

    onMounted(() => {
      fetchOrderDetails()
    })

    return {
      order,
      loading,
      showStatusModal,
      selectedStatus,
      updatingStatus,
      formatPrice,
      formatDate,
      formatTime,
      goBack,
      updateOrderStatus,
      getStatusBadgeClass,
      getStatusText,
      getStatusIcon
    }
  }
}
</script>
