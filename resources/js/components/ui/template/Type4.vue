<template>
  <div v-if="content?.carousel" class="md:-mx-28 flex flex-col gap-12 md:gap-14">
    <div v-if="content.subtitle || content.title || sectionHasDescription" class="md:max-w-2xl xl:max-w-4xl mx-auto flex flex-col gap-2 xl:gap-4 text-center">
      <p v-if="content.subtitle" class="font-semibold text-base md:text-xl">{{ content.subtitle }}</p>
      <h2 v-if="content.title" class="text-2xl md:text-[32px] font-bold">{{ content.title }}</h2>
      <div v-if="sectionHasDescription" class="text-sm md:text-base prose prose-sm max-w-none mx-auto" v-html="content.description"></div>
    </div>

    <div class="relative">
      <Swiper
        :modules="[Navigation, Pagination]"
        :slidesPerView="1"
        :centeredSlides="true"
        :centeredSlidesBounds="true"
        :spaceBetween="30"
        :breakpoints="{
          640: {
            slidesPerView: 1.5,
            spaceBetween: 50,
            autoHeight: false,
            loop: false
          },
          1028: {
            slidesPerView: 2.1,
            spaceBetween: 50,
            autoHeight: false,
            loop: false
          }
        }"
        :loop="true"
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
        <SwiperSlide v-for="(item, index) in content.carousel" :key="index" class="w-full md:!h-auto">
          <div class="hidden md:block relative w-full h-full overflow-hidden">
            <img
              v-if="item.image"
              :src="`/storage/${item.image}`"
              :alt="item.title"
              class="absolute inset-0 w-full h-full object-cover object-center !aspect-[16/9]"
            />

            <div class="relative w-full h-full p-6 md:p-14 flex flex-col justify-center gap-4">
              <p v-if="item.subtitle" class="font-semibold text-sm md:text-lg">{{ item.subtitle }}</p>
              <h3 v-if="item.title" class="text-xl md:text-[28px] font-bold">{{ item.title }}</h3>
              <div v-if="hasText(item.description)" class="text-xs md:text-sm prose prose-sm max-w-none" v-html="item.description"></div>
              
              <div v-if="item.content?.button?.type" class="pt-4">
                <Button v-if="item.content.button.type === 'internal'" class="w-fit !px-5" @click="handleClickButton(item.content.button.target)">
                  {{ item.content.button.title ? item.content.button.title : 'Read More' }}
                </Button>
                <a
                  v-else-if="item.content.button.type === 'external'"
                  :href="item.content.button.url"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <Button class="w-fit !px-5">
                    {{ item.content.button.title ? item.content.button.title : 'Read More' }}
                  </Button>
                </a>
              </div>
            </div>
          </div>

          <div class="md:hidden flex flex-col justify-center gap-4 text-center">
            <img
              v-if="item.image"
              :src="`/storage/${item.image}`"
              :alt="item.title"
              class="w-full h-full object-cover object-center aspect-[16/9]"
            />
            <div class="flex flex-col gap-2 xl:gap-4">
              <p v-if="item.subtitle" class="font-semibold text-base">{{ item.subtitle }}</p>
              <h3 v-if="item.title" class="text-xl font-bold">{{ item.title }}</h3>
              <div v-if="hasText(item.description)" class="text-sm prose prose-sm max-w-none pt-1 xl:pt-0" v-html="item.description"></div>
              
              <div v-if="item.content?.button?.type" class="pt-4">
                <Button v-if="item.content.button.type === 'internal'" class="w-fit" @click="handleClickButton(item.content.button.target)">
                  {{ item.content.button.title ? item.content.button.title : 'Read More' }}
                </Button>
                <a
                  v-else-if="item.content.button.type === 'external'"
                  :href="item.content.button.url"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <Button class="w-fit">
                    {{ item.content.button.title ? item.content.button.title : 'Read More' }}
                  </Button>
                </a>
              </div>
            </div>
          </div>
        </SwiperSlide>
        
        <div class="md:hidden flex items-center justify-center text-white w-full mx-auto">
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
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import Button from '../Button.vue';
import { useRouter } from 'vue-router';
import { ChevronLeft, ChevronRight } from "lucide-vue-next";

const router = useRouter();
const props = defineProps({
  content: Object,
});

const sectionHasDescription = computed(() => {
  return hasText(props.content.description);
});

function hasText(html) {
  const clean = (html || '').replace(/<[^>]*>/g, '').trim();
  return clean.length > 0;
}

function handleClickButton(route) {
  router.push(route);
}
</script>
