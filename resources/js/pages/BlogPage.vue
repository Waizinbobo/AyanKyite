<template>
    <div class="blog-page">
        <Navbar />
        <HeroSection />
        <BlogDisplay />
        <Footerbar />
    </div>
</template>

<script setup>
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import HeroSection from '../components/H.vue'
import BlogDisplay from '../components/BlogDisplay.vue'
</script>

<style scoped>
.blog-page {
    min-height: 100vh;
}
</style>
