<template>
    <div class="check-card-page">
        <Navbar />

        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Cart Items -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h3 class="mb-0">Shopping Cart</h3>
                        </div>
                        <div class="card-body">
                            <!-- Empty Cart Message -->
                            <div v-if="cartItems.length === 0" class="text-center py-5">
                                <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
                                <h4 class="text-muted">Your cart is empty</h4>
                                <p class="text-muted mb-4">Add some delicious items to your cart or book a table for dining in!</p>

                                <div class="row justify-content-center">
                                    <div class="col-md-6">
                                        <div class="d-grid gap-3">
                                            <router-link to="/menu" class="btn btn-warning">
                                                <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                                            </router-link>
                                            <router-link to="/table-booking" class="btn btn-outline-warning">
                                                <i class="bi bi-calendar-event me-2"></i>Book a Table
                                            </router-link>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 p-3 bg-light rounded">
                                    <h6 class="text-warning mb-2">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Why not dine with us?
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        Experience our delicious food in our cozy restaurant atmosphere.
                                        Book a table and enjoy fresh, hot meals served right to your table!
                                    </p>
                                </div>
                            </div>

                            <!-- Cart Items -->
                            <div v-else>
                                <!-- Cart Header -->
                                <div class="row mb-3 pb-3 border-bottom">
                                    <div class="col-2 fw-bold text-muted">Image</div>
                                    <div class="col-3 fw-bold text-muted">Name</div>
                                    <div class="col-2 fw-bold text-muted">Price</div>
                                    <div class="col-2 fw-bold text-muted text-center">Quantity</div>
                                    <div class="col-2 fw-bold text-muted">Total</div>
                                    <div class="col-1 fw-bold text-muted text-center"><i class="bi bi-trash"></i></div>
                                </div>

                                <!-- Cart Items -->
                                <div v-for="item in cartItems" :key="item.id" class="row align-items-center py-3 border-bottom">
                                    <div class="col-2">
                                        <img :src="getImageUrl(item.image)" :alt="item.name" class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    </div>
                                    <div class="col-3">
                                        <h6 class="mb-0 fw-bold">{{ item.name }}</h6>
                                        <small class="text-muted">{{ item.description || 'Delicious item' }}</small>
                                    </div>
                                    <div class="col-2">
                                        <span class="fw-bold text-warning">{{ formatPrice(item.price) }} MMK</span>
                                    </div>
                                    <div class="col-2 text-center">
                                        <div class="input-group input-group-sm" style="width: 120px; margin: 0 auto;">
                                            <button
                                                @click="decreaseQuantity(item.id)"
                                                class="btn btn-outline-secondary"
                                                type="button"
                                                :disabled="item.quantity <= 1 || updatingItems.has(item.id)"
                                            >
                                                <i v-if="updatingItems.has(item.id)" class="bi bi-arrow-clockwise spin"></i>
                                                <span v-else>-</span>
                                            </button>
                                            <input type="text" class="form-control text-center" :value="item.quantity" readonly>
                                            <button
                                                @click="increaseQuantity(item.id)"
                                                class="btn btn-outline-secondary"
                                                type="button"
                                                :disabled="updatingItems.has(item.id)"
                                            >
                                                <i v-if="updatingItems.has(item.id)" class="bi bi-arrow-clockwise spin"></i>
                                                <span v-else>+</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <span class="fw-bold text-warning">{{ formatPrice(item.price * item.quantity) }} MMK</span>
                                    </div>
                                    <div class="col-1 text-center">
                                                                                <button
                                            @click="confirmRemove(item.id)"
                                            class="btn btn-link text-danger p-0"
                                            :disabled="updatingItems.has(item.id)"
                                        >
                                            <i v-if="updatingItems.has(item.id)" class="bi bi-arrow-clockwise spin"></i>
                                            <i v-else class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Continue Shopping Button -->
                                <div class="mt-4">
                                    <router-link to="/menu" class="btn btn-outline-warning">
                                        <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                                    </router-link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h4 class="mb-0">Cart Totals</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-bold">{{ formatPrice(subtotal) }} MMK</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Tax (5%)</span>
                                <span class="fw-bold">{{ formatPrice(tax) }} MMK</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Delivery Fee</span>
                                <span class="fw-bold">{{ formatPrice(deliveryFee) }} MMK</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold fs-5">Total</span>
                                <span class="fw-bold fs-5 text-warning">{{ formatPrice(total) }} MMK</span>
                            </div>

                            <!-- Action Buttons -->
                            <div v-if="cartItems.length > 0">
                                <button @click="proceedToCheckout" class="btn btn-warning w-100 mb-3">
                                    <i class="bi bi-credit-card me-2"></i>Proceed To Checkout
                                </button>
                                <router-link to="/table-booking" class="btn btn-outline-warning w-100">
                                    <i class="bi bi-calendar-event me-2"></i>Book A Table
                                </router-link>
                            </div>
                            <div v-else class="text-center">
                                <div class="mb-3">
                                    <i class="bi bi-calendar-check fs-1 text-warning mb-3"></i>
                                    <h6 class="text-muted">No items in cart</h6>
                                </div>
                                <router-link to="/table-booking" class="btn btn-warning w-100 mb-2">
                                    <i class="bi bi-calendar-event me-2"></i>Book a Table
                                </router-link>
                                <router-link to="/menu" class="btn btn-outline-warning w-100">
                                    <i class="bi bi-arrow-left me-2"></i>Browse Menu
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Footerbar />
    </div>

    <!-- Remove Confirmation Modal -->
    <div class="modal fade" :class="{ show: showRemoveConfirm }" :style="{ display: showRemoveConfirm ? 'block' : 'none' }" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Remove Item
                    </h5>
                    <button @click="showRemoveConfirm = false" type="button" class="btn-close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove this item from your cart?</p>
                </div>
                <div class="modal-footer">
                    <button @click="showRemoveConfirm = false" type="button" class="btn btn-secondary">Cancel</button>
                    <button @click="removeFromCart(itemToRemove)" type="button" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Remove
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Backdrop -->
    <div v-if="showRemoveConfirm" class="modal-backdrop fade show"></div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'

const router = useRouter()
const cartItems = ref([])
const updatingItems = ref(new Set()) // Track which items are being updated
const showRemoveConfirm = ref(false)
const itemToRemove = ref(null)

// Computed properties for cart calculations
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

// Save cart to localStorage
const saveCart = () => {
    localStorage.setItem('cart', JSON.stringify(cartItems.value))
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

// Increase quantity
const increaseQuantity = async (itemId) => {
    if (updatingItems.value.has(itemId)) return

    try {
        updatingItems.value.add(itemId)

        const item = cartItems.value.find(item => item.id === itemId)
        if (item) {
            item.quantity += 1
            saveCart()
            // Dispatch event to update navbar cart count
            window.dispatchEvent(new Event('cartUpdated'))

            // Small delay for visual feedback
            await new Promise(resolve => setTimeout(resolve, 200))
        }
    } finally {
        updatingItems.value.delete(itemId)
    }
}

// Decrease quantity
const decreaseQuantity = async (itemId) => {
    if (updatingItems.value.has(itemId)) return

    try {
        updatingItems.value.add(itemId)

        const item = cartItems.value.find(item => item.id === itemId)
        if (item && item.quantity > 1) {
            item.quantity -= 1
            saveCart()
            // Dispatch event to update navbar cart count
            window.dispatchEvent(new Event('cartUpdated'))

            // Small delay for visual feedback
            await new Promise(resolve => setTimeout(resolve, 200))
        } else if (item && item.quantity === 1) {
            // If quantity is 1 and user tries to decrease, remove the item
            await removeFromCart(itemId)
        }
    } finally {
        updatingItems.value.delete(itemId)
    }
}

// Show remove confirmation
const confirmRemove = (itemId) => {
    itemToRemove.value = itemId
    showRemoveConfirm.value = true
}

// Remove item from cart
const removeFromCart = async (itemId) => {
    if (updatingItems.value.has(itemId)) return

    try {
        updatingItems.value.add(itemId)

        cartItems.value = cartItems.value.filter(item => item.id !== itemId)
        saveCart()
        // Dispatch event to update navbar cart count
        window.dispatchEvent(new Event('cartUpdated'))

        // Small delay for visual feedback
        await new Promise(resolve => setTimeout(resolve, 300))
    } finally {
        updatingItems.value.delete(itemId)
        showRemoveConfirm.value = false
        itemToRemove.value = null
    }
}

// Proceed to checkout
const proceedToCheckout = () => {
    if (cartItems.value.length > 0) {
        router.push('/checkout')
    }
}

// Load cart on component mount
onMounted(() => {
    loadCart()

    // Listen for cart updates (when cart is cleared on logout)
    window.addEventListener('cartUpdated', loadCart)
})

onUnmounted(() => {
    window.removeEventListener('cartUpdated', loadCart)
})
</script>

<style scoped>
.check-card-page {
    min-height: 100vh;
    background-color: #f8f9fa;
}

.spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.card {
    border: none;
    border-radius: 15px;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    border-radius: 15px 15px 0 0 !important;
}

.btn-outline-secondary:hover {
    background-color: #ffb03b;
    border-color: #ffb03b;
    color: white;
}

.btn-outline-secondary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.input-group .form-control {
    border-left: none;
    border-right: none;
}

.input-group .btn {
    border-color: #dee2e6;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
