<template>
  <div class="dashboard">
    <!-- Loading State -->
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="mt-3 text-muted">Loading dashboard data...</p>
    </div>

    <!-- Dashboard Content -->
    <div v-else>
      <!-- Stats Cards -->
      <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-cash-coin text-pink-500 fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Total Revenue</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.total_revenue }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-graph-up text-black fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Today's Revenue</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.today_revenue }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-bag text-black fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Total Orders</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.total_orders }} orders</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-people text-black fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Total Users</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.total_users }} users</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Additional Stats Row -->
      <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-calendar-check text-black fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Today's Orders</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.today_orders }} orders</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-grid-3x3-gap text-black fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Total Tables</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.total_tables }} tables</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-bookmark-star text-black fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Reservations</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.total_reservations }} bookings</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle p-3 me-3">
                <i class="bi bi-chat-dots text-black fs-3"></i>
              </div>
              <div>
                <p class="text-muted small mb-1">Messages</p>
                <p class="text-muted small mb-1">{{ today }}</p>
                <h4 class="fw-bold mb-0">{{ stats.total_messages }} messages</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tables Section -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">
            <i class="bi bi-grid-3x3-gap-fill me-2 text-warning"></i>
            Restaurant Tables Overview
          </h3>
          <div class="d-flex gap-2">
            <span class="badge bg-success">{{ tableStatus.available }} Available</span>
            <span class="badge bg-warning">{{ tableStatus.reserved }} Reserved</span>
            <span class="badge bg-danger">{{ tableStatus.occupied }} Occupied</span>
          </div>
        </div>
        <div class="card-body">
          <div class="row g-2 mb-4">
            <div class="col-lg-2 col-md-3 col-sm-4 col-6" v-for="i in stats.total_tables" :key="i">
              <button
                :class="getTableStatusClass(i)"
                class="btn w-100 mb-2"
                @click="selectTable(i)"
              >
                Table {{ i }}
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity Row -->
      <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-8 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0">
                <i class="bi bi-clock-history me-2 text-warning"></i>
                Recent Orders
              </h3>
              <router-link to="/admin/order" class="btn btn-sm btn-outline-primary">
                View All
              </router-link>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead class="table-light">
                    <tr>
                      <th>#</th>
                      <th>Customer</th>
                      <th>Items</th>
                      <th>Total</th>
                      <th>Status</th>
                      <th>Date</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="order in recentOrders" :key="order.id">
                      <td>{{ order.id }}</td>
                      <td>
                        <div class="d-flex align-items-center">
                          <img :src="order.customer_avatar" :alt="order.customer_name" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                          {{ order.customer_name }}
                        </div>
                      </td>
                      <td>{{ order.items }} items</td>
                      <td>{{ order.total }}</td>
                      <td>
                        <span :class="getStatusBadgeClass(order.status)">
                          {{ order.status }}
                        </span>
                      </td>
                      <td>{{ order.date }}</td>
                      <td>
                        <router-link :to="`/admin/order/${order.id}`" class="btn btn-sm btn-outline-primary">
                          <i class="bi bi-eye"></i>
                        </router-link>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Reservations & Messages -->
        <div class="col-lg-4 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0">
                <i class="bi bi-calendar-event me-2 text-info"></i>
                Recent Reservations
              </h3>
              <router-link to="/admin/reservation-management" class="btn btn-sm btn-outline-info">
                View All
              </router-link>
            </div>
            <div class="card-body">
              <div v-for="reservation in recentReservations" :key="reservation.id" class="border-bottom pb-2 mb-2">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h6 class="mb-1">{{ reservation.customer_name }}</h6>
                    <p class="text-muted small mb-1">{{ reservation.table_name }} - {{ reservation.guests }} guests</p>
                    <p class="text-muted small mb-0">{{ reservation.date }} at {{ reservation.time }}</p>
                  </div>
                  <span :class="getReservationStatusBadgeClass(reservation.status)">
                    {{ reservation.status }}
                  </span>
                </div>
              </div>
              <div v-if="recentReservations.length === 0" class="text-center text-muted py-3">
                <i class="bi bi-calendar-x fs-1"></i>
                <p class="mt-2">No recent reservations</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Messages -->
      <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">
            <i class="bi bi-chat-dots me-2 text-success"></i>
            Recent Messages
          </h3>
          <router-link to="/admin/message" class="btn btn-sm btn-outline-success">
            View All
          </router-link>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Subject</th>
                  <th>Status</th>
                  <th>Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="message in recentMessages" :key="message.id">
                  <td>{{ message.name }}</td>
                  <td>{{ message.email }}</td>
                  <td>{{ message.subject }}</td>
                  <td>
                    <span :class="message.status === 'Read' ? 'badge bg-success' : 'badge bg-warning'">
                      {{ message.status }}
                    </span>
                  </td>
                  <td>{{ message.date }}</td>
                  <td>
                    <router-link :to="`/admin/message/${message.id}`" class="btn btn-sm btn-outline-success">
                      <i class="bi bi-eye"></i>
                    </router-link>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Dashboard',
  data() {
    return {
      loading: true,
      stats: {
        total_users: 0,
        total_orders: 0,
        total_tables: 0,
        total_reservations: 0,
        total_messages: 0,
        total_revenue: '0 mmk',
        today_revenue: '0 mmk',
        today_orders: 0
      },
      tableStatus: {
        total: 0,
        available: 0,
        occupied: 0,
        reserved: 0
      },
      recentOrders: [],
      recentReservations: [],
      recentMessages: [],
      today: new Date().toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    }
  },
  async mounted() {
    await this.fetchDashboardData();
  },
  methods: {
    async fetchDashboardData() {
      try {
        this.loading = true;
        const response = await fetch('/api/dashboard/stats');
        const data = await response.json();

        if (data.success) {
          this.stats = data.data.stats;
          this.tableStatus = data.data.table_status;
          this.recentOrders = data.data.recent_orders;
          this.recentReservations = data.data.recent_reservations;
          this.recentMessages = data.data.recent_messages;
        }
      } catch (error) {
        console.error('Error fetching dashboard data:', error);
      } finally {
        this.loading = false;
      }
    },
    getTableStatusClass(tableNumber) {
      // Simulate table status based on table number for now
      // In a real app, this would come from the API
      if ([1, 2, 4, 6, 7, 10, 12, 13, 18, 19, 21, 24, 27, 28, 30].includes(tableNumber)) {
        return 'btn-danger';
      } else if ([8, 14, 20, 26, 29].includes(tableNumber)) {
        return 'btn-warning';
      } else {
        return 'btn-success';
      }
    },
    getStatusBadgeClass(status) {
      switch (status) {
        case 'completed':
          return 'badge bg-success';
        case 'pending':
          return 'badge bg-warning';
        case 'processing':
        case 'shipped':
          return 'badge bg-info';
        case 'cancelled':
          return 'badge bg-danger';
        default:
          return 'badge bg-secondary';
      }
    },
    getReservationStatusBadgeClass(status) {
      switch (status) {
        case 'confirmed':
          return 'badge bg-success';
        case 'pending':
          return 'badge bg-warning';
        case 'cancelled':
          return 'badge bg-danger';
        case 'completed':
          return 'badge bg-info';
        default:
          return 'badge bg-secondary';
      }
    },
    selectTable(tableNumber) {
      this.$router.push(`/admin/table-management?table=${tableNumber}`);
    }
  }
}
</script>

<style scoped>
.dashboard {
  padding: 20px;
}

.bg-pink-100 {
  background-color: #fce7f3;
}

.text-pink-500 {
  color: #ec4899;
}

.bg-purple {
  background-color: #6f42c1;
}

.text-purple {
  color: #6f42c1;
}

.bg-teal {
  background-color: #20c997;
}

.text-teal {
  color: #20c997;
}

.bg-opacity-10 {
  opacity: 0.1;
}

.card {
  transition: transform 0.2s ease-in-out;
}

.card:hover {
  transform: translateY(-2px);
}

.table-responsive {
  max-height: 400px;
  overflow-y: auto;
}
</style>
