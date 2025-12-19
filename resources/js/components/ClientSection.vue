<template>
  <section
    v-if="clients?.length"
    class="pb-8 md:py-12 xl:py-19.5 space-y-6 lg:space-y-14"
    :class="clients.length <= 14 ? 'md:!pb-6' : ''"
  >
    <div
      :class="[
        'text-primary space-y-2 md:space-y-3',
        position === 'center' ? 'flex flex-col items-start md:items-center justify-start md:justify-center' : ''
      ]"
    >
      <SectionTitle
        text="OUR CLIENTS"
        :position="position === 'center' ? 'center' : 'left'"
        :class="{ 'md:-ml-10': position !== 'center' }"
      />
      <h1 class="font-extrabold text-2xl md:text-[32px]">
        Trusted By Industry Leaders
      </h1>
    </div>
    <Swiper
      :modules="[Autoplay, Pagination, Navigation, Grid]"
      :pagination="{
        el: '.client-progressbar',
        type: 'progressbar'
      }"
      :autoplay="{
        delay: 2500,
        disableOnInteraction: false,
      }"
      :breakpoints="{
        0: {
          slidesPerView: 3,
          spaceBetween: 24,
          grid: { rows: 2, fill: 'row' },
        },
        768: {
          slidesPerView: 7,
          spaceBetween: 35,
          grid: { rows: 3, fill: 'row' },
        },
      }"
      :navigation="{
        nextEl: '.swiper-button-next-client',
        prevEl: '.swiper-button-prev-client'
      }"
      class="space-y-12 md:space-y-16"
    >
      <SwiperSlide
        v-for="(client, index) in clients"
        :key="index"
        class="flex items-center justify-center"
      >
        <img
          :src="client"
          class="w-26 md:w-40.5 aspect-[3/2] object-contain"
          alt="Client Logo"
        />
      </SwiperSlide>
      <div class="flex items-center justify-center text-white w-full md:w-5/6 mx-auto">
        <div class="w-fit swiper-button-prev-client cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
          <ChevronLeft />
        </div>
        <div class="mx-auto client-progressbar swiper-pagination !w-1/2 lg:!w-1/3" />
        <div class="w-fit swiper-button-next-client cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
          <ChevronRight />
        </div>
      </div>
    </Swiper>
  </section>
</template>
<script setup>
import { ref, watch } from "vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Pagination, Navigation, Grid } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/navigation';
import 'swiper/css/grid';
import { getClients } from "@/services/aboutUs";
import { ChevronLeft, ChevronRight } from "lucide-vue-next";
import { useRoute } from 'vue-router';

defineProps({
  position: {
    type: String,
    required: false,
    default: 'center'
  },
});

const route = useRoute();

const loading = ref(false);
const clients = ref([]);

async function fetchClients() {
  loading.value = true;
	try {
    clients.value = await getClients(route.params.slug);
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

watch(
  () => route.params.slug,
  () => fetchClients(),
  { immediate: true }
);
</script>
<style>
.client-progressbar {
  position: relative !important;
  height: 4px !important;
  background: #EAEAEA !important;
  border-radius: 8px;
  overflow: hidden !important;
}

.client-progressbar .swiper-pagination-progressbar-fill {
  background: #0A419B !important;
  border-radius: 8px;
}
</style>
