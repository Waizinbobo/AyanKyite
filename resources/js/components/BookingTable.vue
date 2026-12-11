<template>
    <div class="booking-table-page">
        <Navbar />

        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 bg-warning text-white p-4" style="min-height: 90vh;">
                    <div class="position-relative">
                        <!-- Back Button -->
                        <router-link to="/check-card" class="btn btn-outline-light mb-4">
                            <i class="bi bi-arrow-left me-2"></i>Back To Cart
                        </router-link>

                        <!-- Title -->
                        <h2 class="text-center mb-4">
                            <i class="bi bi-table me-2"></i>
                            Available Seats
                        </h2>

                        <!-- Available Tables List -->
                        <div class="mb-4">
                            <div class="card bg-white bg-opacity-20 mb-3 p-3 rounded-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" checked>
                                    <label class="form-check-label fw-bold">Table 3 - 4 seats</label>
                                </div>
                            </div>
                            <div class="card bg-white bg-opacity-20 mb-3 p-3 rounded-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label fw-bold">Table 5 - 6 seats</label>
                                </div>
                            </div>
                            <div class="card bg-white bg-opacity-20 mb-3 p-3 rounded-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label fw-bold">Table 11 - 4 seats</label>
                                </div>
                            </div>
                            <div class="card bg-white bg-opacity-20 mb-3 p-3 rounded-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label fw-bold">Table 17 - 8 seats</label>
                                </div>
                            </div>
                            <div class="card bg-white bg-opacity-20 mb-3 p-3 rounded-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label fw-bold">Table 22 - 4 seats</label>
                                </div>
                            </div>
                        </div>

                        <!-- Restaurant Info -->
                        <div class="card bg-white bg-opacity-20 p-4 rounded-3">
                            <h4 class="mb-3">
                                <i class="bi bi-shop me-2"></i>
                                Restaurant Info
                            </h4>
                            <div class="small">
                                <p class="mb-2">
                                    <i class="bi bi-clock me-2"></i>
                                    Open: 24/7
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-telephone me-2"></i>
                                    +1 9598 2513 773
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    10H/9 Pagoda Street
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9 p-4">
                    <!-- Header -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body text-center">
                            <h1 class="display-5 fw-bold text-warning mb-2">Table Reservation</h1>
                            <p class="lead text-muted">Select your preferred table and time for an unforgettable dining experience</p>
                        </div>
                    </div>

                    <!-- Table Grid -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="mb-4">
                                <i class="bi bi-grid-3x3-gap me-2 text-warning"></i>
                                All Tables
                            </h3>
                            <div class="row g-3">
                                <!-- Table 1-6 -->
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 1</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 2</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 3</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 4</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 5</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 6</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <!-- Table 7-12 -->
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 7</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-warning text-dark text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 8</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 9</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 10</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 11</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <!-- Table 12-22 -->
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 12</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 13</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 14</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 15</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 16</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 17</div>
                                        <small>8 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 18</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 19</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 20</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 21</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 22</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 23</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 24</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-success text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 25</div>
                                        <small>2 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-warning text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 26</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 27</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 28</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-warning text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 29</div>
                                        <small>6 seats</small>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-3 col-4">
                                    <div class="card bg-danger text-white text-center py-3 rounded-3">
                                        <div class="fw-bold">Table 30</div>
                                        <small>4 seats</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reservation Form -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="mb-4">
                                <i class="bi bi-calendar-check me-2 text-warning"></i>
                                Reservation Details
                            </h3>
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="reservationDate" class="form-label">Date</label>
                                        <input type="date" class="form-control" id="reservationDate" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="reservationTime" class="form-label">Time</label>
                                        <input type="time" class="form-control" id="reservationTime" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="partySize" class="form-label">Party Size</label>
                                        <input type="number" class="form-control" id="partySize" min="1" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="selectedTable" class="form-label">Selected Table</label>
                                        <select class="form-select" id="selectedTable" required>
                                            <option value="" disabled selected>Select a table</option>
                                            <option value="3">Table 3 - 4 seats</option>
                                            <option value="5">Table 5 - 6 seats</option>
                                            <option value="11">Table 11 - 4 seats</option>
                                            <option value="17">Table 17 - 8 seats</option>
                                            <option value="22">Table 22 - 4 seats</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="specialRequests" class="form-label">Special Requests</label>
                                        <textarea class="form-control" id="specialRequests" rows="4"></textarea>
                                    </div>
                                    <div class="col-12 text-end">
                                        <button type="submit" class="btn btn-warning text-white fw-bold">
                                            Confirm Reservation
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'BookingTablePage',
    data() {
        return {
            selectedTable: null,
            tables: [
                { id: 1, seats: 4, available: false },
                { id: 2, seats: 4, available: false },
                { id: 3, seats: 4, available: true },
                { id: 4, seats: 6, available: false },
                { id: 5, seats: 6, available: true },
                { id: 6, seats: 4, available: false },
                { id: 7, seats: 4, available: false },
                { id: 8, seats: 6, available: false },
                { id: 9, seats: 4, available: true },
                { id: 10, seats: 4, available: false },
                { id: 11, seats: 4, available: true },
                { id: 12, seats: 4, available: false },
                { id: 13, seats: 6, available: false },
                { id: 14, seats: 4, available: false },
                { id: 15, seats: 4, available: false },
                { id: 16, seats: 6, available: false },
                { id: 17, seats: 8, available: true },
                { id: 18, seats: 4, available: false },
                { id: 19, seats: 4, available: false },
                { id: 20, seats: 6, available: false },
                { id: 21, seats: 4, available: false },
                { id: 22, seats: 4, available: true },
                { id: 23, seats: 4, available: true },
                { id: 24, seats: 4, available: true },
                { id: 25, seats: 4, available: true },
                { id: 26, seats: 4, available: true },
                { id: 27, seats: 4, available: true },
                { id: 28, seats: 4, available: true },
                { id: 29, seats: 4, available: true },
                { id: 30, seats: 4, available: true },
            ]
        }
    },
    methods: {
        selectTable(tableId) {
            this.selectedTable = tableId;
            const selectElement = document.getElementById('selectedTable');
            selectElement.value = tableId;
        }
    }
}
</script>

<style scoped>
.booking-table-page {
    background-color: #f8f9fa;
}

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.bg-success {
    background-color: #28a745 !important;
}

.bg-danger {
    background-color: #dc3545 !important;
}

.bg-warning {
    background-color: #ffc107 !important;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
}

.btn-warning:hover {
    background-color: #e0a800;
    border-color: #e0a800;
}
</style>
