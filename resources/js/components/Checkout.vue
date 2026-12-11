<template>
    <div class="checkout-page">
        <Navbar />

        <main class="container mx-auto px-6 py-12 pt-4">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Billing Details -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h3 class="mb-0">
                                <i class="bi bi-person-circle me-2 text-warning"></i>
                                Billing Details
                            </h3>
                        </div>
                        <div class="card-body">
                            <form @submit.prevent="placeOrder">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Full Name</label>
                                            <input
                                                v-model="billingForm.name"
                                                type="text"
                                                class="form-control"
                                                required
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Email</label>
                                            <input
                                                v-model="billingForm.email"
                                                type="email"
                                                class="form-control"
                                                required
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Phone</label>
                                            <input
                                                v-model="billingForm.phone"
                                                type="tel"
                                                class="form-control"
                                                required
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Postal Code</label>
                                            <input
                                                v-model="billingForm.postalCode"
                                                type="text"
                                                class="form-control"
                                                value="MCVT9"
                                                required
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Delivery Address</label>
                                    <textarea
                                        v-model="billingForm.address"
                                        class="form-control"
                                        rows="3"
                                        required
                                    ></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Special Instructions</label>
                                    <textarea
                                        v-model="billingForm.instructions"
                                        class="form-control"
                                        rows="2"
                                        placeholder="Any special delivery instructions..."
                                    ></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Payment Method</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model="billingForm.paymentMethod" value="cash" id="cashPayment" checked>
                                        <label class="form-check-label" for="cashPayment">
                                            <i class="bi bi-cash-coin me-2"></i>Cash on Delivery
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model="billingForm.paymentMethod" value="card" id="cardPayment">
                                        <label class="form-check-label" for="cardPayment">
                                            <i class="bi bi-credit-card me-2"></i>Credit/Debit Card
                                        </label>
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-warning text-white w-100 fw-bold py-3"
                                    :disabled="cartItems.length === 0"
                                >
                                    <i class="bi bi-check-circle me-2"></i>
                                    Place Order
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Order Summary -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h4 class="mb-0">
                                <i class="bi bi-receipt me-2 text-warning"></i>
                                Order Summary
                            </h4>
                        </div>
                        <div class="card-body">
                            <!-- Empty Cart Message -->
                            <div v-if="cartItems.length === 0" class="text-center py-4">
                                <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
                                <h5 class="text-muted">Your cart is empty</h5>
                                <router-link to="/menu" class="btn btn-outline-warning">
                                    <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                                </router-link>
                            </div>

                            <!-- Order Items -->
                            <div v-else>
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold text-muted">Items</span>
                                        <span class="fw-bold text-muted">Total</span>
                                    </div>

                                    <div v-for="item in cartItems" :key="item.id" class="d-flex justify-content-between align-items-center py-2">
                                        <div>
                                            <span class="fw-bold">{{ item.name }}</span>
                                            <br>
                                            <small class="text-muted">Qty: {{ item.quantity }}</small>
                                        </div>
                                        <span class="fw-bold">{{ formatPrice(item.price * item.quantity) }} MMK</span>
                                    </div>
                                </div>

                                <!-- Order Totals -->
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Subtotal</span>
                                        <span class="fw-bold">{{ formatPrice(subtotal) }} MMK</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Tax (5%)</span>
                                        <span class="fw-bold">{{ formatPrice(tax) }} MMK</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Delivery Fee</span>
                                        <span class="fw-bold">{{ formatPrice(deliveryFee) }} MMK</span>
                                    </div>
                                </div>

                                <!-- Total -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold fs-5">Total</span>
                                    <span class="fw-bold fs-5 text-warning">{{ formatPrice(total) }} MMK</span>
                                </div>

                                <!-- Estimated Delivery -->
                                <div class="alert alert-info">
                                    <i class="bi bi-clock me-2"></i>
                                    <strong>Estimated Delivery:</strong> 30-45 minutes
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
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import { showError, showSuccess } from '../utils/toast.js'

const router = useRouter()
const cartItems = ref([])

// Billing form
const billingForm = ref({
    name: '',
    email: '',
    phone: '',
    address: '',
    postalCode: 'MCVT9',
    instructions: '',
    paymentMethod: 'cash'
})

// Computed properties for order calculations
const subtotal = computed(() => {
    return cartItems.value.reduce((sum, item) => sum + (item.price * item.quantity), 0)
})

const tax = computed(() => {
    return subtotal.value * 0.05 // 5% tax
})

const deliveryFee = computed(() => {
    return subtotal.value > 0 ? 1000 : 0 // 1000 MMK delivery fee
})

const total = computed(() => {
    return subtotal.value + tax.value + deliveryFee.value
})

// Load cart from localStorage
const loadCart = () => {
    const savedCart = localStorage.getItem('cart')
    if (savedCart) {
        cartItems.value = JSON.parse(savedCart)
    }
}

// Format price
const formatPrice = (price) => {
    return parseFloat(price).toLocaleString()
}

// Place order
const placeOrder = async () => {
    if (cartItems.value.length === 0) {
        showError('Your cart is empty!')
        return
    }

    try {
        // Get user session to get user_id
        const session = localStorage.getItem('userSession')
        let userId = null

        if (session) {
            try {
                const userSession = JSON.parse(session)
                if (userSession.loggedIn && userSession.user) {
                    userId = userSession.user.id
                }
            } catch (error) {
                console.error('Error parsing user session:', error)
            }
        }

        // If no user is logged in, create a guest user or show error
        if (!userId) {
            showError('Please log in to place an order!')
            return
        }

        // Prepare order data for API
        const orderData = {
            user_id: userId,
            items: cartItems.value.map(item => ({
                menu_id: item.id,
                quantity: item.quantity,
                price: item.price,
                notes: billingForm.value.instructions || null
            })),
            notes: `Delivery Address: ${billingForm.value.address}, Phone: ${billingForm.value.phone}, Payment Method: ${billingForm.value.paymentMethod}`
        }

        // Send order to backend API
        const response = await fetch('/api/orders', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(orderData)
        })

        const result = await response.json()

        if (result.success) {
            // Store order details for confirmation page
            const orderDetails = {
                orderId: result.order.order_id,
                address: billingForm.value.address,
                phone: billingForm.value.phone,
                total: total.value,
                items: cartItems.value
            }
            localStorage.setItem('lastOrderDetails', JSON.stringify(orderDetails))

            // Clear cart
            localStorage.removeItem('cart')
            cartItems.value = []

            // Dispatch event to update navbar
            window.dispatchEvent(new Event('cartUpdated'))

            // Show success message
            showSuccess(`Order placed successfully! Order ID: ${result.order.order_id}`)

            // Redirect to confirmation page
            router.push(`/confirm/${result.order.order_id}`)
        } else {
            showError(result.message || 'Failed to place order')
        }
    } catch (error) {
        console.error('Error placing order:', error)
        showError('Failed to place order. Please try again.')
    }
}

// Load cart on component mount
onMounted(() => {
    loadCart()
    prefillUserInfo()

    // Listen for cart updates (when cart is cleared on logout)
    window.addEventListener('cartUpdated', loadCart)
})

onUnmounted(() => {
    window.removeEventListener('cartUpdated', loadCart)
})

// Pre-fill user information if logged in
const prefillUserInfo = () => {
    const session = localStorage.getItem('userSession')
    if (session) {
        try {
            const userSession = JSON.parse(session)
            if (userSession.loggedIn && userSession.user) {
                billingForm.value.name = userSession.user.name || ''
                billingForm.value.email = userSession.user.email || ''
                billingForm.value.phone = userSession.user.phone || ''
                billingForm.value.address = userSession.user.address || ''
            }
        } catch (error) {
            console.error('Error parsing user session:', error)
        }
    }
}
</script>

<style scoped>
.checkout-page {
    min-height: 100vh;
    background-color: #f8f9fa;
}

.card {
    border: none;
    border-radius: 15px;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    border-radius: 15px 15px 0 0 !important;
}

.form-control:focus {
    border-color: #EF9B3B;
    box-shadow: 0 0 0 0.2rem rgba(239, 155, 59, 0.25);
}

.btn-warning {
    background-color: #EF9B3B;
    border-color: #EF9B3B;
}

.btn-warning:hover {
    background-color: #e08a2a;
    border-color: #e08a2a;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
