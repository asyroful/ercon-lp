<template>
  <div>
    <section v-if="data" class="py-10 md:pt-12 md:pb-18 flex flex-col md:flex-row items-center justify-center md:justify-normal gap-6 md:gap-10 lg:gap-17.5">
      <div class="flex flex-col gap-4 w-full md:w-1/2 order-2 md:order-1 text-center md:text-left">
        <h1 class="font-extrabold text-xl md:text-3xl lg:text-[32px] uppercase">
          {{ data.name }}
        </h1>
        <div v-html="data.description" class="text-sm lg:text-base" />
      </div>
      <img
        :src="data.image"
        alt="Product Image"
        class="w-full md:w-1/2 md:max-h-110 aspect-[3/2] object-cover object-center order-1 md:order-2"
      />
    </section>
    <section
      v-if="featuredProjects.length"
      class="-mx-6 md:-mx-28 px-6 md:px-28 py-10 xl:py-21.5 space-y-1 md:space-y-2 xl:space-y-0 text-white bg-primary xl:bg-white"
    >
      <h1 class="xl:hidden uppercase font-medium text-xs md:text-sm">
        Projects That Define Our Standard
      </h1>
      <Swiper
        :modules="[Navigation, Pagination]"
        :loop="true"
        :pagination="{
          el: '.project-solution-progressbar',
          type: 'progressbar'
        }"
        :navigation="{
          nextEl: '.swiper-button-next-project-solution',
          prevEl: '.swiper-button-prev-project-solution'
        }"
        :spaceBetween="60"
        class="!hidden xl:!block"
        :class="featuredProjects.length > 1 ? 'space-y-15.5' : ''"
      >
        <SwiperSlide
          v-for="(project, index) in featuredProjects"
          :key="index"
          class="relative flex justify-start"
        >
          <div class="w-[65%]"> 
            <img
              :src="project.image || '/assets/images/no-image.svg'"
              :alt="project.name"
              class="w-full aspect-[3/2] max-h-113 object-cover object-center"
            />
          </div>
          <div class="absolute top-1/2 right-0 -translate-y-1/2 bg-primary w-1/2 px-10 py-13.5 space-y-2 flex flex-col justify-center">
          <!-- <div class="absolute top-1/2 right-0 -translate-y-1/2 bg-primary w-120 h-80 px-10 py-13.5 space-y-2 flex flex-col justify-center"> -->
            <h1 class="uppercase font-medium text-xs">
              Projects That Define Our Standard
            </h1>
            <p class="font-bold text-[40px] line-clamp-3">{{ project.name }}</p>
            <div class="space-y-8">
              <p class="line-clamp-4">{{ project.summary }}</p>
              <Button
                transparent
                title="View Details"
                @click="goToProjectDetail(project.id)"
              />
            </div>
          </div>
        </SwiperSlide>
        <div class="flex items-center justify-center w-5/6 mx-auto">
          <div class="w-fit swiper-button-prev-project-solution cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
            <ChevronLeft />
          </div>
          <div class="mx-auto project-solution-progressbar swiper-pagination !w-1/3" />
          <div class="w-fit swiper-button-next-project-solution cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
            <ChevronRight />
          </div>
        </div>
      </Swiper>
      <Swiper
        :modules="[Pagination, Navigation]"
        :loop="true"
        :spaceBetween="30"
        :pagination="{
          el: '.project-solution-progressbar-md',
          type: 'progressbar'
        }"
        :navigation="{
          nextEl: '.swiper-button-next-project-solution-md',
          prevEl: '.swiper-button-prev-project-solution-md'
        }"
        class="xl:!hidden"
        :class="featuredProjects.length > 1 ? 'space-y-8' : ''"
      >
        <SwiperSlide
          v-for="(project, idx) in featuredProjects"
          :key="idx"
        >
          <div class="flex flex-col w-full gap-8">
            <p class="font-semibold text-xl lg:text-[40px]">
              {{ project.name }}
            </p>
            <div class="space-y-3">
              <img
                :src="project.image || '/assets/images/no-image.svg'"
                class="w-full aspect-[3/2] md:aspect-[2/1] max-h-110 object-cover object-center"
                :alt="project.name"
              />
              <div class="space-y-6">
                <p class="text-sm lg:text-base line-clamp-6">
                  {{ project.summary }}
                </p>
                <Button
                  transparent
                  class="!text-sm"
                  title="View Details"
                  @click="goToProjectDetail(project.id)"
                />
              </div>
            </div>
          </div>
        </SwiperSlide>
        <div class="flex items-center justify-center text-white w-full">
          <div class="w-fit swiper-button-prev-project-solution-md cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
            <ChevronLeft />
          </div>
          <div class="mx-auto project-solution-progressbar-md swiper-pagination !w-1/2" />
          <div class="w-fit swiper-button-next-project-solution-md cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
            <ChevronRight />
          </div>
        </div>
      </Swiper>
    </section>
    <section
      v-if="brands?.length"
      class="relative -mx-6 md:-mx-28 px-6 md:px-28 py-10 md:py-15 xl:py-20 space-y-9 md:space-y-12"
    >
      <img
        src="/public/assets/images/patterns/pattern-03.svg"
        class="hidden xl:block absolute right-10 top-8 pointer-events-none"
      />
      <img
        src="/public/assets/images/patterns/pattern-04.svg"
        class="hidden md:block absolute left-0 top-12 w-1/4 xl:w-1/6 pointer-events-none"
      />
      <div class="flex flex-col items-start md:items-center justify-start md:justify-center text-primary space-y-3">
        <SectionTitle :text="(data.name).toUpperCase()" position="center" />
        <h1 class="font-extrabold text-2xl md:text-[32px] max-w-md md:text-center">
          Brands We Represent
        </h1>
      </div>
      <div>
        <div v-if="brands.length >= 2">
          <div class="hidden md:block">
            <div
              class="grid gap-10 lg:gap-y-14"
              :class="brands.length === 2 ? 'grid-cols-2' : 'grid-cols-2 lg:grid-cols-3'"
            >
              <div
                v-for="brand in brands"
                :key="brand.id"
                class="relative flex flex-col space-y-4.5 text-center"
              >
                <div class="absolute top-0 left-5 lg:left-8 bg-white py-1 px-3 rounded-b-lg">
                  <img
                    :src="brand.logo"
                    class="w-10 h-5 lg:w-14 lg:h-8 xl:w-20 xl:h-10 object-contain object-center"
                    :alt="brand.name"
                  />
                </div>
                <img
                  :src="brand.image"
                  class="aspect-[3/2] w-full object-cover object-center"
                  :alt="brand.name"
                />
                <div class="space-y-6 flex flex-col items-center h-full">
                  <div class="space-y-2">
                    <p class="font-bold text-xl">{{ brand.name }}</p>
                    <p class="text-sm text-gray-2">
                      {{ brand.short_desc }}
                    </p>
                  </div>
                  <Button
                    transparent
                    class="!text-xs md:!text-primary mt-auto"
                    title="Discover"
                    @click="goToProductBrand(brand.slug)"
                  />
                </div>
              </div>
            </div>
          </div>
          <Swiper
            :modules="[Pagination, Navigation]"
            :spaceBetween="48"
            :loop="true"
            :pagination="{
              el: '.product-progressbar',
              type: 'progressbar'
            }"
            :navigation="{
              nextEl: '.swiper-button-next-product',
              prevEl: '.swiper-button-prev-product'
            }"
            class="space-y-8 md:!hidden"
          >
            <SwiperSlide
              v-for="brand in brands"
              :key="brand.id"
              class="relative space-y-4 text-left"
            >
              <div class="absolute top-0 left-6 bg-white py-1.5 px-3 rounded-b-lg">
                <img
                  :src="brand.logo"
                  class="w-20 h-10 object-contain object-center"
                  :alt="brand.name"
                />
              </div>
              <img
                :src="brand.image"
                class="aspect-[3/2] w-full object-cover object-center"
                :alt="brand.name"
              />
              <div class="space-y-5">
                <div class="space-y-2">
                  <p class="font-bold text-base">{{ brand.name }}</p>
                  <p class="text-sm text-gray-2">
                    {{ brand.short_desc }}
                  </p>
                </div>
                <Button
                  transparent
                  class="!text-xs"
                  title="Discover"
                  @click="goToProductBrand(brand.slug)"
                />
              </div>
            </SwiperSlide>
            <div class="flex items-center justify-center text-white w-full">
              <div class="w-fit swiper-button-prev-product cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
                <ChevronLeft />
              </div>
              <div class="mx-auto product-progressbar swiper-pagination !w-1/2" />
              <div class="w-fit swiper-button-next-product cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
                <ChevronRight />
              </div>
            </div>
          </Swiper>
        </div>
        <div v-else>
          <div
            v-for="brand in brands"
            :key="brand.id"
            class="relative flex flex-col md:flex-row items-start md:items-center md:justify-center md:gap-4 space-y-4 md:space-y-4.5 text-left md:text-center"
          >
            <div class="absolute top-0 left-6 md:left-5 lg:left-8 bg-white py-1.5 md:py-1 px-3 rounded-b-lg">
              <img
                :src="brand.logo"
                class="w-20 h-10 md:w-10 md:h-5 lg:w-20 lg:h-10 object-contain object-center"
                :alt="brand.name"
              />
            </div>
            <img
              :src="brand.image"
              class="aspect-[3/2] w-full md:w-1/2 object-cover object-center"
              :alt="brand.name"
            />
            <div class="md:w-1/2 space-y-5 md:space-y-6">
              <div class="space-y-2">
                <p class="font-bold text-base md:text-xl">{{ brand.name }}</p>
                <p class="text-sm text-gray-2">
                  {{ brand.short_desc }}
                </p>
              </div>
              <Button
                transparent
                class="!text-xs md:!text-primary"
                title="Discover"
                @click="goToProductBrand(brand.slug)"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
<script setup>
import { useRoute, useRouter } from "vue-router";
import { getSolutionDetails } from "@/services/product";
import { ref, watch } from "vue";
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { ChevronLeft, ChevronRight } from "lucide-vue-next";
import Button from "@/components/ui/Button.vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";

const route = useRoute();
const router = useRouter();

const loading = ref(false);
const data = ref(null);
const featuredProjects = ref([]);
const brands = ref([]);

async function fetchSolutionDetails() {
  loading.value = true;
	try {
    const response = await getSolutionDetails(route.params.slug);

    data.value = response.data;
    brands.value = response.data.brands;
    featuredProjects.value = response.featured_projects;
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

function goToProjectDetail(id) {
	router.push({ name: "ProjectDetail", params: { id } });
}

function goToProductBrand(slug) {
	router.push({ name: "ProductBrand", params: { slug } });
}

watch(
  () => route.params.slug,
  () => fetchSolutionDetails(),
  { immediate: true }
);
</script>
<style>
.project-solution-progressbar, .project-solution-progressbar-md {
  position: relative !important;
  height: 4px !important;
  background: #EAEAEA !important;
  border-radius: 8px;
  overflow: hidden !important;
}

.project-solution-progressbar .swiper-pagination-progressbar-fill {
  background: #0A419B !important;
  border-radius: 8px;
}

.project-solution-progressbar-md .swiper-pagination-progressbar-fill {
  background: #FF7F00 !important;
  border-radius: 8px;
}
</style>
