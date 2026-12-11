<template>
    <!-- Hero Section with Swiper Slider (matching index.html design) -->
    <section id="hero" class="hero section">
      <div class="container position-relative">
        <div class="swiper hero-swiper" ref="swiperRef">
          <div class="swiper-wrapper">
            <!-- Slide 1: Main Dish -->
            <div class="swiper-slide">
              <div class="row gy-4 justify-content-center justify-content-lg-between align-items-center">
                <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" style="margin-left: 7rem;">
                  <h2 data-aos="fade-up" class="fw-bolder fs-2">"Crispy Fried Chicken"</h2>
                  <p data-aos="fade-up" data-aos-delay="100">Crispy on the outside, tender and juicy on the inside. Our fried chicken is seasoned to perfection and fried fresh daily.</p>
                  <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="200">
                    <a href="#book-a-table" class="btn-get-started">Order Now</a>
                  </div>
                </div>
                <div class="col-lg-4 order-1 order-lg-2 hero-img d-flex align-items-center justify-content-center" data-aos="zoom-out">
                  <img src="/resources/js/assets/Restaurant_Img/main_dish_2-removebg-preview.png" class="img-fluid animated" alt="Main Dish" style="max-height: 350px; object-fit: contain;">
                </div>
              </div>
            </div>
            <!-- Slide 2: Dessert -->
            <div class="swiper-slide">
              <div class="row gy-4 justify-content-center justify-content-lg-between align-items-center">
                <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" style="margin-left: 7rem;">
                  <h2 data-aos="fade-up" class="fw-bolder fs-2">"Delicious Desserts"</h2>
                  <p data-aos="fade-up" data-aos-delay="100">Indulge in our sweet treats, perfect for every sweet tooth craving a delightful finish.</p>
                  <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="200">
                    <a href="#book-a-table" class="btn-get-started">Order Now</a>
                  </div>
                </div>
                <div class="col-lg-4 order-1 order-lg-2 hero-img d-flex align-items-center justify-content-center" data-aos="zoom-out">
                  <img src="/resources/js/assets/Restaurant_Img/dessert_1-removebg-preview.png" class="img-fluid animated" alt="Dessert" style="max-height: 350px; object-fit: contain;">
                </div>
              </div>
            </div>
            <!-- Slide 3: Drink -->
            <div class="swiper-slide">
              <div class="row gy-4 justify-content-center justify-content-lg-between align-items-center">
                <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center pt-5" style="margin-left: 7rem; margin-bottom: 4rem;">
                  <h2 data-aos="fade-up" class="fw-bolder fs-2">"Refreshing Drinks"</h2>
                  <p data-aos="fade-up" data-aos-delay="100">Quench your thirst with our selection of refreshing beverages, crafted to complement your meal.</p>
                  <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="200">
                    <a href="#book-a-table" class="btn-get-started">Order Now</a>
                  </div>
                </div>
                <div class="col-lg-4 order-1 order-lg-2 hero-img d-flex align-items-center justify-content-center" data-aos="zoom-out">
                  <img src="/resources/js/assets/Restaurant_Img/drink_1-removebg-preview.png" class="img-fluid animated" alt="Drink" style="max-height: 400px; object-fit: contain; padding-bottom: 5rem;">
                </div>
              </div>
            </div>
          </div>
          <!-- Swiper Pagination -->
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section>
    <!-- /Hero Section with Swiper Slider -->
</template>

<script setup>
import { ref, onMounted } from 'vue'
import Swiper from 'swiper'
import { Autoplay, Pagination } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/pagination'

const swiperRef = ref(null)

onMounted(() => {
  setTimeout(() => {
    if (swiperRef.value) {
      new Swiper(swiperRef.value, {
        modules: [Autoplay, Pagination],
        loop: true,
        speed: 1000,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        pagination: {
          el: '.swiper-pagination',
          type: 'bullets',
          clickable: true,
        },
        effect: 'slide',
        slidesPerView: 1,
        spaceBetween: 0,
      })
    }
  }, 100)
})
</script>

<style scoped>
.hero-swiper {
  width: 100%;
  height: 100%;
  overflow: hidden;
}

.swiper-slide {
  text-align: center;
  font-size: 18px;
  background: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  height: auto;
}

.swiper-pagination {
  position: relative;
  margin-top: 20px;
}

.swiper-pagination-bullet {
  background: #ffb03b;
  opacity: 0.5;
  width: 12px;
  height: 12px;
}

.swiper-pagination-bullet-active {
  opacity: 1;
  background: #ffb03b;
}
</style>
