<template>
    <div class="menu-page">
        <Navbar />
        <MenuHero />
        <MenuCards />
        <MenuHightLight />
        <Footerbar />
      </div>
</template>

<script setup>
import Navbar from '../layout/Navbar.vue'
import Footerbar from '../layout/Footerbar.vue'
import MenuHero from '../components/MenuHero.vue'
import MenuCards from '../components/MenuCards.vue'
import MenuHightLight from '../components/MenuHightLight.vue'
</script>
