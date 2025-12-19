<template>
  <div v-if="content?.sections" class="-mx-6 md:-mx-28 xl:mx-0">
    <Swiper
      :modules="[Pagination, Navigation]"
      :slidesPerView="1"
      :spaceBetween="30"
      :breakpoints="{
        1280: {
          slidesPerView: 2,
          spaceBetween: 0
        },
      }"
      :loop="true"
      :allowTouchMove="false"
      :pagination="{
        el: '.section-progressbar',
        type: 'progressbar'
      }"
      :navigation="{
        nextEl: '.swiper-button-next-section',
        prevEl: '.swiper-button-prev-section'
      }"
      :autoHeight="true"
      class="!flex !flex-col !gap-10"
    >
      <SwiperSlide
        v-for="(section, index) in content.sections"
        :key="index"
        class="!flex !flex-col !gap-5 md:!gap-6"
      >
        <div class="relative overflow-hidden aspect-[16/9]">
          <img
            v-if="section.image"
            :src="`/storage/${section.image}`"
            :alt="section.title"
            class="w-full h-full object-cover object-center"
          />
        </div>

        <div class="md:max-w-2xl xl:max-w-md mx-auto flex flex-col gap-2 xl:gap-4 text-center px-6">
          <p v-if="section.subtitle" class="font-semibold text-base md:text-xl">
            {{ section.subtitle }}
          </p>
          <h2 v-if="section.title" class="text-xl md:text-[32px] font-bold">
            {{ section.title }}
          </h2>

          <div
            v-if="hasText(section.description)"
            class="text-sm md:text-base prose prose-sm max-w-none pt-1 xl:pt-0"
            v-html="section.description"
          ></div>

          <div v-if="section.content?.button?.type" class="pt-6 xl:pt-4">
            <Button
              v-if="section.content.button.type === 'internal'"
              class="w-fit md:!px-5 mx-auto xl:mx-0"
              @click="handleClickButton(section.content.button.target)"
            >
              {{ section.content.button.title ? section.content.button.title : 'Read More' }}
            </Button>
            <a
              v-else-if="section.content.button.type === 'external'"
              :href="section.content.button.url"
              target="_blank"
              rel="noopener noreferrer"
              class="mx-auto xl:mx-0 block w-fit"
            >
              <Button class="w-fit md:!px-5">
                {{ section.content.button.title ? section.content.button.title : 'Read More' }}
              </Button>
            </a>
          </div>
        </div>
      </SwiperSlide>
      <div class="flex items-center justify-center text-white w-full mx-auto px-6 md:px-28">
        <div class="w-fit swiper-button-prev-section cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
          <ChevronLeft />
        </div>
        <div class="mx-auto section-progressbar swiper-pagination !w-1/2" />
        <div class="w-fit swiper-button-next-section cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
          <ChevronRight />
        </div>
      </div>
    </Swiper>
  </div>
</template>
<script setup>
import Button from '../Button.vue';
import { useRouter } from 'vue-router';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { ChevronLeft, ChevronRight } from "lucide-vue-next";

const router = useRouter();
const props = defineProps({
  content: Object,
});

function hasText(html) {
  const clean = (html || '').replace(/<[^>]*>/g, '').trim();
  return clean.length > 0;
}

function handleClickButton(route) {
  router.push(route);
}
</script>
<style>
.section-progressbar {
  position: relative !important;
  height: 4px !important;
  background: #EAEAEA !important;
  border-radius: 8px;
  overflow: hidden !important;
}

.section-progressbar .swiper-pagination-progressbar-fill {
  background: #FF7F00 !important;
  border-radius: 8px;
}
</style>
