<template>
  <div class="-mx-6 md:-mx-28 bg-gradient-to-b from-[#F7F7F7] to-[#FFFFFF]">
    <section class="grid grid-cols-1 isolate">
      <div
        class="col-start-1 row-start-1 w-full aspect-[16/9] md:aspect-[3/1] bg-cover bg-center -z-10"
        :style="`background-image: url('/storage/${data.image_path}')`"
      ></div>
      <div class="col-start-1 row-start-1 w-full flex flex-col items-center pointer-events-none px-6 md:px-28">
        <div class="w-full shrink-0 aspect-[4/1]"></div>

        <div class="pointer-events-auto w-full bg-white py-7 px-5 md:py-8 md:px-12 mx-6 md:mx-0 max-w-xl xl:max-w-5xl">
          <div class="flex flex-col md:flex-row items-center justify-center md:gap-12">
            <img
              :src="`/storage/${data.logo_path}`"
              :alt="data.logo_path"
              class="hidden xl:block w-70 h-70 aspect-sqaure object-contain"
            />
            <div class="flex flex-col text-center xl:text-left items-center xl:items-start justify-center xl:justify-start gap-4">
              <div class="space-y-2">
                <div
                  v-if="data.solution"
                  class="text-primary font-medium text-xs md:text-base hover:underline cursor-pointer"
                  @click="goToProductSolution(data.solution.slug)"
                >
                  {{ data.solution.name }}
                </div>
                <img
                  :src="`/storage/${data.logo_path}`"
                  :alt="data.logo_path"
                  class="xl:hidden w-42 aspect-[16/9] object-contain pt-2 mx-auto"
                />
                <h1 class="md:text-2xl font-extrabold uppercase">
                  {{ data.name }}
                </h1>
              </div>
              <p class="text-sm md:text-base">
                {{ data.description }}
              </p>
              <div class="flex flex-col md:flex-row items-center gap-3 md:gap-4 pt-2.5 md:pt-1.5">
                <Button
                  class="w-full md:w-fit md:!px-5"
                  @click="goToContact"
                >
                  Contact Us
                </Button>
                <Button
                  v-if="data?.brochure_link"
                  outline
                  class="flex items-center justify-center gap-2 w-full md:w-fit md:!px-5 !text-gray-2 !border-gray-3 hover:!bg-gray-1 hover:!border-gray-1 hover:!text-white"
                  :class="downloadingBrochure ? 'pointer-events-none' : ''"
                  @click="downloadBrochure(data.brochure_link)"
                >
                  <div>
                    <Download
                      v-if="!downloadingBrochure"
                      class="size-5"
                    />

                    <Spinner
                      v-else
                      class="w-5 h-5"
                    />
                  </div>
                  <p>Brochure</p>
                </Button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="h-full px-6 md:px-28 py-8 md:py-14 flex flex-col gap-8 md:gap-12 xl:gap-14">
      <div
        class="flex gap-4 lg:gap-10 xl:gap-20"
        :class="data?.tagline || hasTaglineDesc ? 'flex-col xl:flex-row items-center' : 'flex-col'"
      >
        <div
          v-if="data?.tagline || hasTaglineDesc"
          class="w-full flex flex-col gap-2.5 md:gap-4 text-left md:text-center"
          :class="{
            'xl:text-left xl:order-1 xl:w-2/5 order-2': data?.medias?.length
          }"
        >
          <h1 v-if="data.tagline" class="font-semibold md:font-extrabold text-xl md:text-[32px]">
            {{ data.tagline }}
          </h1>
          <div v-if="hasTaglineDesc" v-html="data.tagline_desc" class="text-sm prose prose-sm mx-auto" />
        </div>
        <div
          v-if="data.medias?.length"
          class="w-full order-1 xl:order-2"
          :class="{ 'xl:w-3/5': data?.tagline || hasTaglineDesc }"
        >
          <Swiper
            class="overflow-hidden"
            :modules="[Navigation]"
            :loop="true"
            :navigation="{
              nextEl: '.swiper-button-next-media',
              prevEl: '.swiper-button-prev-media'
            }"
          >
            <SwiperSlide
              v-for="(media, index) in data.medias"
              :key="index"
              class="aspect-[16/9]"
            >
              <template v-if="media.type === 'image'">
                <img
                  :src="`/storage/${media.path}`"
                  class="w-full object-cover object-center"
                />
              </template>
              <template v-else-if="media.type === 'video'">
                <video
                  autoplay
                  muted
                  loop
                  playsinline
                  class="w-full h-full object-cover object-center"
                >
                  <source :src="`/storage/${media.path}`" type="video/mp4" />
                </video>
              </template>
              <template v-else-if="media.type === 'link'">
                <iframe
                  v-if="isYoutube(media.url)"
                  class="w-full h-full object-cover object-center pointer-events-none"
                  :src="getYouTubeEmbed(media.url)"
                  frameborder="0"
                  allow="autoplay; fullscreen; encrypted-media"
                  allowfullscreen
                ></iframe>

                <video
                  v-else
                  autoplay
                  muted
                  loop
                  playsinline
                  class="w-full h-full object-cover object-center"
                >
                  <source :src="media.url" type="video/mp4" />
                </video>
              </template>
            </SwiperSlide>
            <div class="text-white">
              <div
                class="swiper-button-prev-media nav-media absolute top-1/2 left-5 -translate-y-1/2 hover:text-secondary"
                :class="data?.tagline || hasTaglineDesc ? 'xl:top-auto xl:left-auto xl:bottom-6 xl:right-30' : 'md:left-8'"
              >
                <ChevronLeft />
              </div>

              <div
                class="swiper-button-next-media nav-media absolute top-1/2 right-5 -translate-y-1/2 hover:text-secondary"
                :class="data?.tagline || hasTaglineDesc ? 'xl:top-auto xl:bottom-6 xl:right-8' : 'md:right-8'"
              >
                <ChevronRight />
              </div>
            </div>
          </Swiper>
        </div>
      </div>
      <div v-if="data.advantages?.length" class="grid md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-6 lg:gap-y-9">
        <div
          v-for="advantage in data.advantages"
          :key="advantage.id"
          class="space-y-1.5 md:space-y-2"
        >
          <p class="text-sm font-semibold">
            {{ advantage.title }}
          </p>
          <div class="h-0.5 bg-secondary w-1/3" />
          <p class="text-xs md:text-sm text-gray-2">{{ advantage.description }}</p>
        </div>
      </div>
    </section>
    <ProductLineSection :data="data.lines" :logo="data.logo_path" />
    <ProductCustomSection :data="data.sections" />
    <ProductList :data="data" />
  </div>
</template>
<script setup>
import { useRoute, useRouter } from "vue-router";
import { getBrandDetails } from "@/services/product";
import { computed, ref, watch } from "vue";
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import { ChevronLeft, ChevronRight, Download } from "lucide-vue-next";
import Button from "@/components/ui/Button.vue";
import ProductLineSection from "@/components/ProductLineSection.vue";
import { isYoutube, getYoutubeId, getUrl } from "@/utils/formatter";
import ProductList from "@/components/ProductList.vue";
import ProductCustomSection from "@/components/ProductCustomSection.vue";
import Spinner from "@/components/ui/Spinner.vue";
import axios from "axios";

const route = useRoute();
const router = useRouter();

const loading = ref(false);
const data = ref([]);
const downloadingBrochure = ref(false);
const hasTaglineDesc = computed(() => {
  const html = data.value?.tagline_desc || ''
  const clean = html.replace(/<[^>]*>/g, '').trim()
  return clean.length > 0
});

async function fetchBrandDetails() {
  loading.value = true;
	try {
    data.value = await getBrandDetails(route.params.slug);
  } catch (err) {
    if (err.response && err.response.status === 404) {
      router.push({ name: 'NotFound' });
    }
  } finally {
    loading.value = false;
  }
}

watch(
  () => route.params.slug,
  () => fetchBrandDetails(),
  { immediate: true }
);

function goToProductSolution(slug) {
	router.push({ name: "ProductSolution", params: { slug } });
}

function goToContact() {
  router.push({ name: "Contact" });
}

async function downloadBrochure(link) {
  downloadingBrochure.value = true;

  try {
    const response = await axios.get(
      `${getUrl}/product/download-file?link=${encodeURIComponent(link)}`,
      { responseType: "blob" }
    );

    let filename = "download";

    const disposition = response.headers["content-disposition"];
    if (disposition) {
      const match = disposition.match(/filename="?([^"]+)"?/);
      if (match) filename = match[1];
    }

    const url = window.URL.createObjectURL(new Blob([response.data]));
    const a = document.createElement("a");
    a.href = url;
    a.download = filename;
    a.click();
    window.URL.revokeObjectURL(url);
  } catch (error) {
    window.open(link, "_blank");
  } finally {
    downloadingBrochure.value = false;
  }
}

const getYouTubeEmbed = (url) => {
  const id = getYoutubeId(url);
  return `https://www.youtube.com/embed/${id}?autoplay=1&mute=1&loop=1&playlist=${id}&controls=0&modestbranding=1`;
};
</script>
<style scoped>
.nav-media {
  @apply z-10 cursor-pointer bg-[#0D0D0D] rounded-full p-[4px];
}
</style>
