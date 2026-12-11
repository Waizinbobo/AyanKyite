import { createRouter, createWebHistory } from 'vue-router'

// Main UI Pages
import HomePage from '../pages/HomePage.vue'
import MenuPage from '../pages/MenuPage.vue'
import AboutPage from '../pages/AboutPage.vue'
import ContactPage from '../pages/ContactPage.vue'
import BlogPage from '../pages/BlogPage.vue'
import BookingTable from '../components/BookingTable.vue'
import CheckCard from '../components/CheckCard.vue'
import Checkout from '../components/Checkout.vue'
import Confirm from '../components/Confirm.vue'
import Profile from '../components/Profile.vue'
import UserOrderDetails from '../components/UserOrderDetails.vue'
import MyOrders from '../components/MyOrders.vue'
import TableBooking from '../components/TableBooking.vue'
import Wishlist from '../components/Wishlist.vue'

import Login from '../components/Login.vue'
import Register from '../components/Register.vue'
import AdminLogin from '../components/AdminLogin.vue'
import H from '../components/H.vue'
import MenuHero from '../components/MenuHero.vue'
import MenuCards from '../components/MenuCards.vue'
import MenuHighlight from '../components/MenuHightLight.vue'
import Space from '../components/Space.vue'

import AboutUs from '../components/AboutUs.vue'
import ContactUs from '../components/ContactUs.vue'
import Blog from '../components/Blog.vue'

// Admin Layout and Pages
import AdminLayout from '../AdminLayout/AdminLayout.vue'
import Dashboard from '../AdminPages/Dashboard.vue'
import Category from '../AdminPages/Category.vue'
import Menu from '../AdminPages/Menu.vue'
import User from '../AdminPages/User.vue'
import Order from '../AdminPages/Order.vue'
import OrderDetails from '../AdminPages/OrderDetails.vue'
import Message from '../AdminPages/Message.vue'
import AdminBlog from '../AdminPages/AdminBLog.vue'
import ManageTable from '../AdminPages/ManageTable.vue'
import TableManagement from '../AdminPages/TableManagement.vue'
import ReservationManagement from '../AdminPages/ReservationManagement.vue'

const routes = [
  // Main UI
  { path: '/', name: 'home', component: HomePage },
  { path: '/menu', name: 'menu', component: MenuPage },
  { path: '/aboutpage', name: 'aboutPage', component: AboutPage },
  { path: '/contactpage', name: 'contactPage', component: ContactPage },
  { path: '/blogpage', name: 'blogPage', component: BlogPage },
  { path: '/booking-table', name: 'bookingTable', component: BookingTable },
  { path: '/check-card', name: 'checkCard', component: CheckCard },
  { path: '/checkout', name: 'checkout', component: Checkout },
  { path: '/confirm/:orderId?', name: 'confirm', component: Confirm },
  { path: '/profile', name: 'profile', component: Profile },
  { path: '/order-details/:orderId', name: 'userOrderDetails', component: UserOrderDetails },
  { path: '/my-orders', name: 'myOrders', component: MyOrders },
  { path: '/table-booking', name: 'tableBooking', component: TableBooking },
  { path: '/wishlist', name: 'wishlist', component: Wishlist },

  // Auth Pages
  { path: '/login', name: 'login', component: Login },
  { path: '/register', name: 'register', component: Register },
  { path: '/admin/login', name: 'adminLogin', component: AdminLogin },

  // Components
  { path: '/about-us', name: 'aboutUs', component: AboutUs },
  { path: '/contact-us', name: 'contactUs', component: ContactUs },
  { path: '/blog', name: 'blog', component: Blog },

  // Extra
  { path: '/hero', name: 'hero', component: H },
  { path: '/menuhero', name: 'menuHero', component: MenuHero },
  { path: '/menucards', name: 'menuCards', component: MenuCards },
  { path: '/menuhighlight', name: 'menuHighlight', component: MenuHighlight },
  { path: '/space', name: 'space', component: Space },

  // Admin Pages
  {
    path: '/admin',
    component: AdminLayout,
    children: [
      { path: '', name: 'adminDashboard', component: Dashboard },
      { path: 'category', name: 'adminCategory', component: Category },
      { path: 'menu', name: 'adminMenu', component: Menu },
      { path: 'user', name: 'adminUser', component: User },
      { path: 'order', name: 'adminOrder', component: Order },
      { path: 'order-details', name: 'adminOrderDetails', component: OrderDetails },
      { path: 'message', name: 'adminMessage', component: Message },
      { path: 'blog', name: 'adminBlog', component: AdminBlog },
      { path: 'manage-table', name: 'adminManageTable', component: ManageTable },
      { path: 'table-management', name: 'adminTableManagement', component: TableManagement },
      { path: 'reservation-management', name: 'adminReservationManagement', component: ReservationManagement },
    ],
    beforeEnter: (to, from, next) => {
      const adminUser = localStorage.getItem('adminUser')
      if (!adminUser) {
        next('/admin/login')
      } else {
        next()
      }
    }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
