<template>
    <div class="contact-page">
        <Navbar />
        <HeroSection />
        <ContactUs />
        <Footerbar />
    </div>
</template>

<script setup>
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import HeroSection from '../components/H.vue'
import ContactUs from '../components/ContactUs.vue'
</script>

<style scoped>
.contact-page {
    min-height: 100vh;
}
</style>
