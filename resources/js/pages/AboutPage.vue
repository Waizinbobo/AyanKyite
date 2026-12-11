<template>
    <div class="about-page">
        <Navbar />
        <HeroSection />
        <AboutUs />
        <MenuHightLight />
        <Space />
        <Footerbar />
    </div>
</template>

<script setup>
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import HeroSection from '../components/H.vue'
import AboutUs from '../components/AboutUs.vue'
import MenuHightLight from '../components/MenuHightLight.vue'
import Space from '../components/Space.vue'
</script>

<style scoped>
.about-page {
    min-height: 100vh;
}
</style>
