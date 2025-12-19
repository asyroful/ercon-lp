<script setup>
import { ref } from "vue";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/thumbs";

import { Navigation, Thumbs } from "swiper/modules";
import { ChevronLeft, ChevronRight } from "lucide-vue-next";

const props = defineProps({
  images: {
    type: Array,
    required: true,
  },
});

const thumbsSwiper = ref(null);
</script>

<template>
  <div v-if="images?.length" class="w-full flex flex-col gap-4 md:gap-5">
    <!-- Main Image -->
    <Swiper
      :modules="[Thumbs]"
      :thumbs="{ swiper: thumbsSwiper }"
      class="w-full"
    >
      <SwiperSlide v-for="(img, i) in images" :key="i">
        <img :src="`/storage/${img}`" class="w-full aspect-square object-cover object-center" alt="Image" />
      </SwiperSlide>
    </Swiper>

    <!-- Thumbnails -->
    <div v-if="images.length > 1" class="flex items-center gap-9">
      <div class="swiper-button-prev-gallery cursor-pointer hover:text-secondary">
        <ChevronLeft />
      </div>
      <Swiper
        :modules="[Navigation, Thumbs]"
        @swiper="(s) => (thumbsSwiper = s)"
        :slidesPerView="5"
        :spaceBetween="15"
        :navigation="{
          nextEl: '.swiper-button-next-gallery',
          prevEl: '.swiper-button-prev-gallery'
        }"
        class="w-full"
      >
        <SwiperSlide
          v-for="(img, i) in images"
          :key="'thumb-' + i"
          class="cursor-pointer"
        >
          <img
            :src="`/storage/${img}`"
            class="w-full aspect-square object-cover object-center hover:opacity-80"
            alt="Image"
          />
        </SwiperSlide>
      </Swiper>
      <div class="swiper-button-next-gallery cursor-pointer hover:text-secondary">
        <ChevronRight />
      </div>
    </div>
  </div>
  <div v-else>
    <img :src="`/assets/images/no-image.svg`" class="w-full aspect-square object-cover object-center" alt="Image" />
  </div>
</template>
