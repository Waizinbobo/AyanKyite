<template>
  <div id="app">
    <router-view />
  </div>
</template>

<script setup>
import NavBar from './layout/Navbar.vue'
import Footer from './layout/Footerbar.vue'
import { onMounted } from 'vue'

// ✅ Correct imports
import AOS from 'aos'
import GLightbox from 'glightbox'
import PureCounter from '@srexi/purecounterjs'
import Swiper from 'swiper'

onMounted(() => {
  AOS.init()
  GLightbox()
  new PureCounter()

  const swiperEl = document.querySelector('.swiper')
  if (swiperEl) {
    new Swiper(swiperEl, {
      loop: true,
      pagination: {
        el: '.swiper-pagination',
        clickable: true
      }
    })
  }
})
</script>
