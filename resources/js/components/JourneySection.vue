<template>
  <section class="py-8 md:py-14 space-y-6 lg:space-y-14">
    <div class="text-primary space-y-2 md:space-y-3">
      <SectionTitle text="OUR JOURNEY" class="md:-ml-10"/>
      <h1 class="font-extrabold text-2xl md:text-[32px]">
        Building Progress Through The Years
      </h1>
    </div>
    <div class="py-4 md:py-2">
      <Swiper
        :breakpoints="{
          0: {
            slidesPerView: Math.min(totalItems, 1.5),
          },
          768: {
            slidesPerView: Math.min(totalItems, 2.5),
          },
          1024: {
            slidesPerView: Math.min(totalItems, 3.5),
          },
          1280: {
            slidesPerView: Math.min(totalItems, 5.5),
          },
        }"
      >
        <SwiperSlide
          v-for="(item, index) in data"
          :key="index"
          :class="totalItems < 5 ? 'py-100 xl:py-105' : 'py-90 md:py-100'"
        >
          <div class="relative flex items-center justify-center w-full">
            <div
              :class="[
                'absolute w-60 bg-white mx-auto',
                index % 2 === 0 ? 'bottom-16' : 'top-16',
                totalItems < 5 ? 'xl:w-72' : ''
              ]"
            >
              <img
                :src="item.image"
                class="aspect-[3/2] object-cover object-center"
                alt="Journey Image"
              />
              <div class="text-center p-2 space-y-1">
                <p class="text-base md:text-xl font-bold text-secondary">{{ item.year }}</p>
                <div class="max-h-30 overflow-y-auto thin-scroll">
                  <p class="text-sm md:text-base font-bold">{{ item.title }}</p>
                  <p v-if="item.description" class="text-xs md:text-sm">
                    {{ item.description }}
                  </p>
                </div>
              </div>
            </div>

            <div class="absolute z-5 -bottom-3 5 w-4.5 h-4.5 bg-white rounded-full border-4 border-secondary"></div>
            <div
              class="absolute z-0 w-1 h-16"
              :class="index % 2 === 0 ? 'bottom-0 bg-gradient-to-t from-[#FFC800] to-white' : 'top-0 bg-gradient-to-b from-[#FFC800] to-white'"
            />
          </div>
          <div
            class="h-1.5 bg-[#FFC800]"
            :class="{
              'absolute left-1/2 right-0': index === 0,
              'absolute left-0 right-1/2': index === data.length - 1,
            }"
          />
        </SwiperSlide>
      </Swiper>
    </div>
  </section>
</template>
<script setup>
import { Swiper, SwiperSlide } from 'swiper/vue';
import 'swiper/css';
import SectionTitle from "@/components/ui/SectionTitle.vue";

const props = defineProps({
  data: {
    type: Object,
    required: true,
  },
});

const totalItems = props.data.length;
</script>
