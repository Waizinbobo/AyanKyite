<template>
  <div class="confirm-page">
    <Navbar />

    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
          <div class="confirmation-card">
            <!-- Success Animation -->
            <div class="success-animation">
              <div class="checkmark">
                <i class="bi bi-check-circle-fill"></i>
              </div>
            </div>

            <!-- Main Content -->
            <div class="confirmation-content">
              <h1 class="confirmation-title">Order Confirmed!</h1>
              <p class="confirmation-subtitle">Thank you for choosing AyanKyite</p>

              <!-- Order Details -->
              <div class="order-details">
                <div class="order-id-section">
                  <h3>Order ID</h3>
                  <div class="order-id">#{{ orderId }}</div>
                </div>

                <div class="order-info">
                  <div class="info-item">
                    <i class="bi bi-clock text-warning"></i>
                    <div>
                      <strong>Estimated Delivery</strong>
                      <p>30-45 minutes</p>
                    </div>
                  </div>

                  <div class="info-item">
                    <i class="bi bi-geo-alt text-warning"></i>
                    <div>
                      <strong>Delivery Address</strong>
                      <p>{{ deliveryAddress || 'Your provided address' }}</p>
                    </div>
                  </div>

                  <div class="info-item">
                    <i class="bi bi-phone text-warning"></i>
                    <div>
                      <strong>Contact Number</strong>
                      <p>{{ contactPhone || 'Your provided phone' }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- What's Next -->
              <div class="next-steps">
                <h4>What's Next?</h4>
                <div class="steps">
                  <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                      <h5>Order Received</h5>
                      <p>We've received your order and are preparing it</p>
                    </div>
                  </div>

                  <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                      <h5>Kitchen Prep</h5>
                      <p>Our chefs are cooking your delicious meal</p>
                    </div>
                  </div>

                  <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                      <h5>On the Way</h5>
                      <p>Your order is being delivered to you</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="action-buttons">
                <router-link to="/" class="btn btn-primary btn-lg">
                  <i class="bi bi-house me-2"></i>
                  Back to Home
                </router-link>

                <router-link to="/menu" class="btn btn-outline-warning btn-lg">
                  <i class="bi bi-cart me-2"></i>
                  Order More
                </router-link>
              </div>

              <!-- Contact Support -->
              <div class="support-section">
                <p class="text-muted">
                  Need help? Contact us at
                  <a href="tel:+959123456789" class="text-warning">+95 912 345 6789</a>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <Footerbar />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'

const route = useRoute()
const orderId = ref(route.params.orderId || Math.floor(Math.random() * 1000000))
const deliveryAddress = ref('')
const contactPhone = ref('')

onMounted(() => {
  // Get order details from localStorage or route params
  const orderDetails = localStorage.getItem('lastOrderDetails')
  if (orderDetails) {
    try {
      const details = JSON.parse(orderDetails)
      deliveryAddress.value = details.address || ''
      contactPhone.value = details.phone || ''
    } catch (error) {
      console.error('Error parsing order details:', error)
    }
  }
})
</script>

<style scoped>
.confirm-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  padding: 80px 0 40px;
}

.confirmation-card {
  background: white;
  border-radius: 20px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.success-animation {
  background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
  padding: 60px 20px;
  text-align: center;
}

.checkmark {
  display: inline-block;
  animation: bounceIn 0.8s ease-out;
}

.checkmark i {
  font-size: 5rem;
  color: white;
  animation: pulse 2s infinite;
}

@keyframes bounceIn {
  0% {
    transform: scale(0);
  }
  50% {
    transform: scale(1.2);
  }
  100% {
    transform: scale(1);
  }
}

@keyframes pulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.05);
  }
}

.confirmation-content {
  padding: 40px;
}

.confirmation-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #2c3e50;
  text-align: center;
  margin-bottom: 10px;
}

.confirmation-subtitle {
  font-size: 1.2rem;
  color: #6c757d;
  text-align: center;
  margin-bottom: 40px;
}

.order-details {
  background: #f8f9fa;
  border-radius: 15px;
  padding: 30px;
  margin-bottom: 40px;
}

.order-id-section {
  text-align: center;
  margin-bottom: 30px;
}

.order-id-section h3 {
  color: #6c757d;
  font-size: 1rem;
  margin-bottom: 10px;
}

.order-id {
  font-size: 2rem;
  font-weight: 700;
  color: #EF9B3B;
  background: white;
  padding: 15px 30px;
  border-radius: 10px;
  display: inline-block;
  box-shadow: 0 4px 15px rgba(239, 155, 59, 0.2);
}

.order-info {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}

.info-item {
  display: flex;
  align-items: flex-start;
  gap: 15px;
  padding: 20px;
  background: white;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.info-item i {
  font-size: 1.5rem;
  margin-top: 5px;
}

.info-item strong {
  color: #2c3e50;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.info-item p {
  color: #6c757d;
  margin: 5px 0 0 0;
  font-size: 1rem;
}

.next-steps {
  margin-bottom: 40px;
}

.next-steps h4 {
  color: #2c3e50;
  font-weight: 600;
  margin-bottom: 25px;
  text-align: center;
}

.steps {
  display: grid;
  gap: 20px;
}

.step {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 15px;
  transition: transform 0.2s ease;
}

.step:hover {
  transform: translateX(5px);
}

.step-number {
  width: 40px;
  height: 40px;
  background: #EF9B3B;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.1rem;
}

.step-content h5 {
  color: #2c3e50;
  margin-bottom: 5px;
  font-weight: 600;
}

.step-content p {
  color: #6c757d;
  margin: 0;
}

.action-buttons {
  display: flex;
  gap: 15px;
  justify-content: center;
  margin-bottom: 30px;
  flex-wrap: wrap;
}

.btn {
  padding: 12px 30px;
  border-radius: 10px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-primary {
  background: #EF9B3B;
  border-color: #EF9B3B;
}

.btn-primary:hover {
  background: #e08a2a;
  border-color: #e08a2a;
  transform: translateY(-2px);
}

.btn-outline-warning {
  color: #EF9B3B;
  border-color: #EF9B3B;
}

.btn-outline-warning:hover {
  background: #EF9B3B;
  border-color: #EF9B3B;
  transform: translateY(-2px);
}

.support-section {
  text-align: center;
  padding-top: 20px;
  border-top: 1px solid #e9ecef;
}

.support-section a {
  text-decoration: none;
  font-weight: 600;
}

.support-section a:hover {
  text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 768px) {
  .confirmation-content {
    padding: 30px 20px;
  }

  .confirmation-title {
    font-size: 2rem;
  }

  .order-info {
    grid-template-columns: 1fr;
  }

  .action-buttons {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }
}
</style>
