<template>
  <div class="profile-page">
    <Navbar />

    <main class="container mx-auto px-6 py-4">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <!-- Profile Header -->
          <div class="card shadow-sm mb-4">
            <div class="card-body text-center p-4">
              <div class="mb-3">
                <i class="bi bi-person-circle text-warning" style="font-size: 4rem;"></i>
              </div>
              <h3 class="mb-2">{{ user?.name || 'User Profile' }}</h3>
              <p class="text-muted mb-0">{{ user?.email }}</p>
            </div>
          </div>

          <!-- Profile Information -->
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
              <h4 class="mb-0">
                <i class="bi bi-person-gear me-2 text-warning"></i>
                Profile Information
              </h4>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <input v-model="profileForm.name" type="text" class="form-control" />
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input v-model="profileForm.email" type="email" class="form-control" disabled />
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Phone</label>
                    <input v-model="profileForm.phone" type="tel" class="form-control" />
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Member Since</label>
                    <input :value="memberSince" type="text" class="form-control" disabled />
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold">Address</label>
                <textarea v-model="profileForm.address" class="form-control" rows="3"></textarea>
              </div>

              <button @click="updateProfile" class="btn btn-warning text-white me-2" :disabled="isUpdatingProfile">
                <i v-if="isUpdatingProfile" class="bi bi-arrow-clockwise me-2 spin"></i>
                <i v-else class="bi bi-check-circle me-2"></i>
                {{ isUpdatingProfile ? 'Updating...' : 'Update Profile' }}
              </button>
              <button @click="showPasswordModal = true" class="btn btn-outline-warning">
                <i class="bi bi-key me-2"></i>Change Password
              </button>
            </div>
          </div>

          <!-- Quick Actions -->
          <div class="card shadow-sm">
            <div class="card-header bg-white">
              <h4 class="mb-0">
                <i class="bi bi-lightning me-2 text-warning"></i>
                Quick Actions
              </h4>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <router-link to="/my-orders" class="btn btn-outline-warning w-100">
                    <i class="bi bi-clock-history me-2"></i>
                    View My Orders
                  </router-link>
                </div>
                <div class="col-md-6 mb-3">
                  <router-link to="/menu" class="btn btn-warning w-100">
                    <i class="bi bi-plus-circle me-2"></i>
                    Place New Order
                  </router-link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Password Change Modal -->
    <div class="modal fade" :class="{ show: showPasswordModal }" :style="{ display: showPasswordModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="bi bi-key me-2"></i>
              Change Password
            </h5>
            <button @click="showPasswordModal = false" type="button" class="btn-close"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="changePassword">
              <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input v-model="passwordForm.currentPassword" type="password" class="form-control" required />
              </div>
              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input v-model="passwordForm.newPassword" type="password" class="form-control" required />
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input v-model="passwordForm.confirmPassword" type="password" class="form-control" required />
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button @click="showPasswordModal = false" type="button" class="btn btn-secondary">Cancel</button>
            <button @click="changePassword" type="button" class="btn btn-warning text-white" :disabled="isChangingPassword">
              <i v-if="isChangingPassword" class="bi bi-arrow-clockwise me-2 spin"></i>
              <i v-else class="bi bi-check-circle me-2"></i>
              {{ isChangingPassword ? 'Changing...' : 'Change Password' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Backdrop -->
    <div v-if="showPasswordModal" class="modal-backdrop fade show"></div>

    <Footerbar />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import { showSuccess, showError } from '../utils/toast.js'

const router = useRouter()
const user = ref(null)
const showPasswordModal = ref(false)
const isUpdatingProfile = ref(false)
const isChangingPassword = ref(false)

const profileForm = ref({
  name: '',
  email: '',
  phone: '',
  address: ''
})

const passwordForm = ref({
  currentPassword: '',
  newPassword: '',
  confirmPassword: ''
})

const memberSince = computed(() => {
  if (user.value?.created_at) {
    return new Date(user.value.created_at).toLocaleDateString()
  }
  return 'N/A'
})

// Load user data
const loadUserData = async () => {
  const session = localStorage.getItem('userSession')
  if (session) {
    try {
      const userSession = JSON.parse(session)
      if (userSession.loggedIn && userSession.user) {
        user.value = userSession.user
        profileForm.value = {
          name: userSession.user.name || '',
          email: userSession.user.email || '',
          phone: userSession.user.phone || '',
          address: userSession.user.address || ''
        }

        // Fetch fresh user data from database
        await fetchUserData()
      }
    } catch (error) {
      console.error('Error parsing user session:', error)
    }
  }


}

// Fetch fresh user data from database
const fetchUserData = async () => {
  try {
    const response = await fetch(`/api/user-profile/${user.value.id}`)
    if (response.ok) {
      const data = await response.json()
      if (data.success) {
        user.value = data.user
        profileForm.value = {
          name: data.user.name || '',
          email: data.user.email || '',
          phone: data.user.phone || '',
          address: data.user.address || ''
        }
      }
    }
  } catch (error) {
    console.error('Error fetching user data:', error)
  }
}

// Update profile
const updateProfile = async () => {
  if (isUpdatingProfile.value) return

  try {
    isUpdatingProfile.value = true

    // Validate required fields
    if (!profileForm.value.name.trim()) {
      showError('Name is required!')
      return
    }



    console.log('Sending profile update request:', {
      userId: user.value.id,
      name: profileForm.value.name,
      phone: profileForm.value.phone,
      address: profileForm.value.address
    })

    const response = await fetch(`/api/update-user-profile/${user.value.id}`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        name: profileForm.value.name.trim(),
        phone: profileForm.value.phone || '',
        address: profileForm.value.address || ''
      })
    })

    if (response.ok) {
      const result = await response.json()

      if (result.success) {
        // Update session with new data
        const session = JSON.parse(localStorage.getItem('userSession'))
        session.user = {
          ...session.user,
          name: profileForm.value.name,
          phone: profileForm.value.phone,
          address: profileForm.value.address
        }
        localStorage.setItem('userSession', JSON.stringify(session))

        // Update local user data
        user.value = {
          ...user.value,
          name: profileForm.value.name,
          phone: profileForm.value.phone,
          address: profileForm.value.address
        }

        showSuccess('Profile updated successfully! 🎉')
      } else {
        showError(result.message || 'Failed to update profile')
      }
    } else {
      let errorMessage = `Failed to update profile. Status: ${response.status}`
      try {
        const errorResult = await response.json()
        if (errorResult.message) {
          errorMessage = errorResult.message
        }
      } catch (e) {
        // If response is not JSON, use default message
      }
      console.error('Profile update failed:', {
        status: response.status,
        statusText: response.statusText,
        errorMessage: errorMessage
      })
      showError(errorMessage)
    }
  } catch (error) {
    console.error('Error updating profile:', error)
    showError('Network error. Please check your connection and try again.')
  } finally {
    isUpdatingProfile.value = false
  }
}



// Change password
const changePassword = async () => {
  if (isChangingPassword.value) return

  try {
    isChangingPassword.value = true

    // Validate current password
    if (!passwordForm.value.currentPassword.trim()) {
      showError('Current password is required!')
      return
    }

    // Validate new password
    if (!passwordForm.value.newPassword.trim()) {
      showError('New password is required!')
      return
    }

    // Validate passwords match
    if (passwordForm.value.newPassword !== passwordForm.value.confirmPassword) {
      showError('New passwords do not match! 🔒')
      return
    }

    // Validate password length
    if (passwordForm.value.newPassword.length < 6) {
      showError('New password must be at least 6 characters long! 🔒')
      return
    }





    const response = await fetch(`/api/change-user-password/${user.value.id}`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        currentPassword: passwordForm.value.currentPassword,
        newPassword: passwordForm.value.newPassword
      })
    })

    if (response.ok) {
      const result = await response.json()

      if (result.success) {
        showSuccess('Password changed successfully! 🔐')
        showPasswordModal.value = false
        // Clear password form
        passwordForm.value = {
          currentPassword: '',
          newPassword: '',
          confirmPassword: ''
        }
      } else {
        showError(result.message || 'Failed to change password')
      }
    } else {
      let errorMessage = 'Failed to change password. Please try again.'
      try {
        const errorResult = await response.json()
        if (errorResult.message) {
          errorMessage = errorResult.message
        }
      } catch (e) {
        // If response is not JSON, use default message
      }
      console.error('Password change failed:', {
        status: response.status,
        statusText: response.statusText,
        errorMessage: errorMessage
      })
      showError(errorMessage)
    }
  } catch (error) {
    console.error('Error changing password:', error)
    showError('Network error. Please check your connection and try again.')
  } finally {
    isChangingPassword.value = false
  }
}

onMounted(() => {
  loadUserData()
})
</script>

<style scoped>
.profile-page {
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
</style>
