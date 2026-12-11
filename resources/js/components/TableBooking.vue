<template>
  <div class="table-booking-page">
    <Navbar />

    <main class="container mx-auto px-6 py-5">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <!-- Page Header -->
          <div class="text-center mb-5">
            <h2 class="mb-3">
              <i class="bi bi-calendar-check me-2 text-warning"></i>
              Table Reservation
            </h2>
            <p class="text-muted">Book your table for a memorable dining experience</p>
          </div>

          <!-- Booking Form -->
          <div class="card shadow-sm">
            <div class="card-header bg-white">
              <h4 class="mb-0">
                <i class="bi bi-pencil-square me-2 text-warning"></i>
                Make a Reservation
              </h4>
            </div>
            <div class="card-body">
              <form @submit.prevent="submitBooking">
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label fw-bold">Full Name</label>
                      <input
                        v-model="bookingForm.name"
                        type="text"
                        class="form-control"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label fw-bold">Phone Number</label>
                      <input
                        v-model="bookingForm.phone"
                        type="tel"
                        class="form-control"
                        required
                      />
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label fw-bold">Email</label>
                      <input
                        v-model="bookingForm.email"
                        type="email"
                        class="form-control"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label fw-bold">Number of Guests</label>
                      <select v-model="bookingForm.guests" class="form-control" required>
                        <option value="">Select guests</option>
                        <option value="1">1 Person</option>
                        <option value="2">2 People</option>
                        <option value="3">3 People</option>
                        <option value="4">4 People</option>
                        <option value="5">5 People</option>
                        <option value="6">6 People</option>
                        <option value="7">7 People</option>
                        <option value="8">8 People</option>
                        <option value="9">9 People</option>
                        <option value="10">10+ People</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label fw-bold">Date</label>
                      <input
                        v-model="bookingForm.date"
                        type="date"
                        class="form-control"
                        :min="today"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label fw-bold">Time</label>
                      <select v-model="bookingForm.time" class="form-control" required>
                        <option value="">Select time</option>
                        <option value="11:00">11:00 AM</option>
                        <option value="11:30">11:30 AM</option>
                        <option value="12:00">12:00 PM</option>
                        <option value="12:30">12:30 PM</option>
                        <option value="13:00">1:00 PM</option>
                        <option value="13:30">1:30 PM</option>
                        <option value="14:00">2:00 PM</option>
                        <option value="14:30">2:30 PM</option>
                        <option value="17:00">5:00 PM</option>
                        <option value="17:30">5:30 PM</option>
                        <option value="18:00">6:00 PM</option>
                        <option value="18:30">6:30 PM</option>
                        <option value="19:00">7:00 PM</option>
                        <option value="19:30">7:30 PM</option>
                        <option value="20:00">8:00 PM</option>
                        <option value="20:30">8:30 PM</option>
                        <option value="21:00">9:00 PM</option>
                        <option value="21:30">9:30 PM</option>
                        <option value="22:00">10:00 PM</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Special Requests</label>
                  <textarea
                    v-model="bookingForm.requests"
                    class="form-control"
                    rows="3"
                    placeholder="Any special requests or dietary requirements..."
                  ></textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Table Preference</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" v-model="bookingForm.tableType" value="indoor" id="indoorTable" checked>
                    <label class="form-check-label" for="indoorTable">
                      <i class="bi bi-house me-2"></i>Indoor Table
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" v-model="bookingForm.tableType" value="outdoor" id="outdoorTable">
                    <label class="form-check-label" for="outdoorTable">
                      <i class="bi bi-tree me-2"></i>Outdoor Table
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" v-model="bookingForm.tableType" value="window" id="windowTable">
                    <label class="form-check-label" for="windowTable">
                      <i class="bi bi-window me-2"></i>Window Table
                    </label>
                  </div>
                </div>

                <button
                  type="submit"
                  class="btn btn-warning text-white w-100 fw-bold py-3"
                  :disabled="loading"
                >
                  <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status"></span>
                  {{ loading ? 'Booking...' : 'Book Table' }}
                </button>
              </form>
            </div>
          </div>

          <!-- My Bookings Section -->
          <div class="card shadow-sm mt-5">
            <div class="card-header bg-white">
              <h4 class="mb-0">
                <i class="bi bi-calendar-event me-2 text-warning"></i>
                My Bookings
              </h4>
            </div>
            <div class="card-body">
              <div v-if="userBookings.length === 0" class="text-center py-4">
                <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">No bookings yet</h5>
                <p class="text-muted">Make your first reservation above!</p>
              </div>

              <div v-else>
                <div v-for="booking in userBookings" :key="booking.id" class="border-bottom pb-3 mb-3">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <h6 class="mb-1">Booking #{{ booking.id }}</h6>
                      <p class="text-muted mb-1">
                        <i class="bi bi-calendar me-1"></i>
                        {{ new Date(booking.reservation_date).toLocaleDateString() }} at {{ booking.reservation_time }}
                      </p>
                      <p class="text-muted mb-1">
                        <i class="bi bi-people me-1"></i>
                        {{ booking.guests }} guest{{ booking.guests > 1 ? 's' : '' }}
                      </p>
                      <p class="text-muted mb-1">
                        <i class="bi bi-geo-alt me-1"></i>
                        {{ booking.table_type }} table
                      </p>
                      <span :class="`badge bg-${getStatusColor(booking.status)}`">{{ booking.status }}</span>
                    </div>
                    <button @click="cancelBooking(booking.id)" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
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
import { ref, computed, onMounted } from 'vue'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import { showSuccess, showError } from '../utils/toast.js'

// Helper function to get CSRF token
const getCsrfToken = () => {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content')
}

const loading = ref(false)
const userBookings = ref([])

const bookingForm = ref({
  name: '',
  phone: '',
  email: '',
  guests: '',
  date: '',
  time: '',
  requests: '',
  tableType: 'indoor'
})

// Get today's date for minimum date
const today = computed(() => {
  const today = new Date()
  return today.toISOString().split('T')[0]
})

// Load user data if logged in
const loadUserData = () => {
  const session = localStorage.getItem('userSession')
  if (session) {
    try {
      const userSession = JSON.parse(session)
      if (userSession.loggedIn && userSession.user) {
        bookingForm.value.name = userSession.user.name || ''
        bookingForm.value.email = userSession.user.email || ''
        bookingForm.value.phone = userSession.user.phone || ''
      }
    } catch (error) {
      console.error('Error loading user data:', error)
    }
  }
}

// Load user bookings
const loadUserBookings = async () => {
  const session = localStorage.getItem('userSession')
  if (session) {
    try {
      const userSession = JSON.parse(session)
      if (userSession.loggedIn && userSession.user) {
        const response = await fetch(`/api/reservations/user/${userSession.user.id}`, {
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        const result = await response.json()

        if (result.success) {
          userBookings.value = result.data
        }
      }
    } catch (error) {
      console.error('Error loading user bookings:', error)
    }
  }
}

// Submit booking
const submitBooking = async () => {
  loading.value = true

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

    // Prepare reservation data
    const reservationData = {
      name: bookingForm.value.name,
      email: bookingForm.value.email,
      phone: bookingForm.value.phone,
      guests: parseInt(bookingForm.value.guests),
      reservation_date: bookingForm.value.date,
      reservation_time: bookingForm.value.time,
      special_requests: bookingForm.value.requests,
      table_type: bookingForm.value.tableType,
      user_id: userId
    }

    // Send reservation to backend API
    const response = await fetch('/api/reservations', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken()
      },
      body: JSON.stringify(reservationData)
    })

    const result = await response.json()

    if (result.success) {
      // Reset form
      bookingForm.value = {
        name: '',
        phone: '',
        email: '',
        guests: '',
        date: '',
        time: '',
        requests: '',
        tableType: 'indoor'
      }

      // Reload user data
      loadUserData()
      loadUserBookings()

      showSuccess('Table booked successfully! We look forward to serving you.')
    } else {
      showError(result.message || 'Failed to book table')
    }

  } catch (error) {
    showError('An error occurred. Please try again.')
    console.error('Booking error:', error)
  } finally {
    loading.value = false
  }
}

// Cancel booking
// Get status color
const getStatusColor = (status) => {
  const colors = {
    pending: 'warning',
    confirmed: 'success',
    cancelled: 'danger',
    completed: 'info'
  }
  return colors[status] || 'secondary'
}

// Cancel booking
const cancelBooking = async (bookingId) => {
  if (confirm('Are you sure you want to cancel this booking?')) {
    try {
      const response = await fetch(`/api/reservations/${bookingId}/cancel`, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      })

      const result = await response.json()

      if (result.success) {
        await loadUserBookings()
        showSuccess('Booking cancelled successfully.')
      } else {
        showError(result.message || 'Failed to cancel booking')
      }
    } catch (error) {
      showError('An error occurred while cancelling the booking.')
      console.error('Cancel booking error:', error)
    }
  }
}

onMounted(async () => {
  loadUserData()
  await loadUserBookings()
})
</script>

<style scoped>
.table-booking-page {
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

.btn-warning:disabled {
  background-color: #EF9B3B;
  border-color: #EF9B3B;
  opacity: 0.6;
}
</style>
