<template>
  <div
    class="text-xs md:text-base pt-6 md:pt-10 xl:pt-15.5"
    :class="data?.related_projects?.length ? '' : 'pb-6 md:pb-10 xl:pb-15.5'">
    <div v-if="loading" class="flex justify-center items-center py-20">
      <Spinner class="w-8 h-8" />
    </div>
    <div v-else-if="!loading && data" class="space-y-14">
      <div class="space-y-8 lg:space-y-10 bg-white">
        <div class="flex flex-col justify-center items-center text-center space-y-2 md:space-y-4">
          <h1 class="font-bold text-2xl md:text-[40px]">
            {{ data.name }}
          </h1>
          <div class="flex flex-col md:flex-row gap-2 items-center font-medium">
            <p>Project by</p>
            <div class="flex gap-2 items-center">
              <div
                v-for="company in data.companies" :key="company.slug"
                class="flex gap-2 text-primary"
              >
                <p class="underline cursor-pointer" @click="goToCompany(company.slug)">
                  {{ company.name }}
                </p><span v-if="company !== data.companies[data.companies.length - 1]">/</span>
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-4.5 lg:space-y-7.5 lg:pt-5">
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-y-4.5 gap-x-10 lg:gap-17 text-[11px] md:text-lg">
            <div class="space-y-1.5 lg:space-y-1 border-t border-gray-4 pt-2 md:pt-3">
              <p class="title text-[10px] md:text-base">Client</p>
              <p>{{ data.client }}</p>
            </div>
            <div class="space-y-1.5 lg:space-y-1 border-t border-gray-4 pt-2 md:pt-3">
              <p class="title text-[10px] md:text-base">Project Scale</p>
              <p>{{ data.scale }}</p>
            </div>
            <div class="space-y-1.5 lg:space-y-1 border-t border-gray-4 pt-2 md:pt-3">
              <p class="title text-[10px] md:text-base">Location</p>
              <p>{{ data.location }}</p>
            </div>
            <div class="space-y-1.5 lg:space-y-1 border-t border-gray-4 pt-2 md:pt-3">
              <p class="title text-[10px] md:text-base">
                {{ data.status === 'ongoing' ? 'Year' : 'Year Completed' }}
              </p>
              <p>{{ data.year }}</p>
            </div>
          </div>
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-y-4.5 gap-x-10 lg:gap-17 text-[11px] md:text-lg lg:border-t lg:border-gray-4">
            <div class="space-y-1.5 lg:space-y-1 border-t border-gray-4 pt-2 md:pt-3 lg:border-t-0">
              <p class="title text-[10px] md:text-base">Building Type</p>
              <p>{{ data.building_type }}</p>
            </div>
            <div
              class="space-y-1.5 lg:space-y-1 border-t border-gray-4 pt-2 md:pt-3 lg:border-t-0"
              :class="data.scope_of_works ? '' : 'lg:col-span-3'"
            >
              <p class="title text-[10px] md:text-base">Solution</p>
              <p>{{ data.product_solutions?.length ? data.product_solutions.map(s => s.name).join(', ') : '-' }}</p>
            </div>
            <div v-if="data.scope_of_works" class="border-t border-gray-4 lg:hidden"></div>
            <div
              v-if="data.scope_of_works"
              class="space-y-1.5 lg:space-y-1 col-span-2 md:pt-3 -mt-2.5 md:-mt-4 lg:-mt-0"
            >
              <p class="title text-[10px] md:text-base">Scope of Works</p>
              <p>{{ data.scope_of_works }}</p>
            </div>
          </div>
        </div>

        <div v-if="data.images?.length" class="w-full md:pt-4">
          <Swiper
            class="overflow-hidden"
            :modules="[Navigation]"
            :loop="true"
            :navigation="{
              nextEl: '.swiper-button-next-image',
              prevEl: '.swiper-button-prev-image'
            }"
          >
            <SwiperSlide
              v-for="(image, index) in data.images"
              :key="index"
              class="aspect-[16/9]"
            >
              <img
                :src="image"
                class="w-full max-h-[684px] object-cover object-center"
              />
            </SwiperSlide>
            <div class="text-white">
              <div class="swiper-button-prev-image nav-image absolute top-1/2 left-5 md:left-8 -translate-y-1/2 hover:text-secondary">
                <ChevronLeft />
              </div>

              <div class="swiper-button-next-image nav-image absolute top-1/2 right-5 md:right-8 -translate-y-1/2 hover:text-secondary">
                <ChevronRight />
              </div>
            </div>
          </Swiper>
        </div>

        <div v-if="data.summary" class="space-y-4">
          <h1 class="font-bold text-sm md:text-2xl text-primary md:text-gray-1">SUMMARY</h1>
          <div class="text-xs md:text-sm prose prose-sm text-gray-2 max-w-none">
            <p>{{ data.summary }}</p>
          </div>
        </div>

        <div v-if="hasDetails" class="space-y-4 pt-2 md:pt-0">
          <h1 class="font-bold text-sm md:text-2xl text-primary md:text-gray-1">PROJECT DETAILS</h1>
          <div v-html="data.details" class="text-xs md:text-sm prose prose-sm text-gray-2 max-w-none [&_img]:w-full [&_img]:aspect-[3/1] [&_img]:object-cover [&_img]:object-center" />
        </div>
      </div>

      <div v-if="data?.related_projects?.length" class="bg-gray-5 py-8 md:py-16 -mx-6 md:-mx-28 px-6 md:px-28 space-y-6 md:space-y-14">
        <h1 class="font-extrabold text-xl md:text-[32px] text-primary uppercase">
          Related Projects
        </h1>
        <Swiper
          :modules="[Pagination, Navigation]"
          :slidesPerView="1"
          :spaceBetween="30"
          :breakpoints="{
            768: {
              slidesPerView: 2,
            },
            1280: {
              slidesPerView: 3,
            },
          }"
          :loop="true"
          :pagination="{
            el: '.ongoing-project-progressbar',
            type: 'progressbar'
          }"
          :navigation="{
            nextEl: '.swiper-button-next-related-project',
            prevEl: '.swiper-button-prev-related-project'
          }"
          class="space-y-12 md:space-y-16"
        >
          <SwiperSlide
            v-for="(project, index) in data.related_projects"
            :key="index"
          >
            <ProjectCard :data="project" hide-summary />
          </SwiperSlide>
          <div v-if="showSliderControl" class="flex items-center justify-center text-white w-full lg:w-5/6 mx-auto">
            <div class="w-fit swiper-button-prev-related-project cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
              <ChevronLeft />
            </div>
            <div class="mx-auto ongoing-project-progressbar swiper-pagination !w-1/2 xl:!w-1/3 is-blue"/>
            <div class="w-fit swiper-button-next-related-project cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
              <ChevronRight />
            </div>
          </div>
        </Swiper>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRoute, useRouter } from "vue-router";
import { getProjectDetail } from "@/services/project";
import { computed, ref, watch } from "vue";
import Spinner from "@/components/ui/Spinner.vue";
import ProjectCard from "@/components/ProjectCard.vue";
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { ChevronLeft, ChevronRight } from "lucide-vue-next";

const route = useRoute();
const router = useRouter();

const loading = ref(false);
const data = ref(null);

const hasDetails = computed(() => {
  const html = data.value?.details || ''
  const clean = html.replace(/<[^>]*>/g, '').trim()
  return clean.length > 0
});

const totalSlides = computed(() => data.value?.related_projects?.length || 0)

const showSliderControl = computed(() => {
  if (window.innerWidth >= 1280) {
    return totalSlides.value > 3
  };

  if (window.innerWidth >= 768) {
    return totalSlides.value > 2
  };

  return totalSlides.value > 1
});

async function fetchDetails() {
  loading.value = true;
  try {
    data.value = await getProjectDetail(route.params.id);
  } catch (err) {
  } finally {
    loading.value = false;
  }
}

watch(
  () => route.params.id,
  () => fetchDetails(),
  { immediate: true }
);

function goToCompany(slug) {
  router.push({ name: "Company", params: { slug } });
}
</script>
<style scoped>
.title {
  color: #0a419b;
  font-weight: 600;
}

.nav-image {
  @apply z-10 cursor-pointer bg-[#353535] rounded-full p-[4px];
}
</style>
