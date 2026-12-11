<template>
    <div class="home-page">
        <Navbar />
        <HeroSession />
        <MenuSession />
        <AboutUs />
        <ContactUs />
        <Footerbar />
    </div>
</template>

<script setup>
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import HeroSession from '../components/H.vue'
import MenuSession from '../components/Menusession.vue'
import AboutUs from '../components/AboutUs.vue'
import ContactUs from '../components/ContactUs.vue'
</script>
