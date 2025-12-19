<template>
  <div>
    <section class="sticky top-0 z-5 flex items-center justify-center xl:justify-between py-3 md:py-6 -mx-6 md:-mx-28 xl:px-28 bg-gray-5">
      <p class="hidden xl:block font-medium">Sub Company EPCON</p>
      <div class="flex items-center gap-4 px-6 xl:px-0 overflow-x-auto no-scrollbar">
        <div
          v-for="(company, index) in subCompany" :key="index"
          :class="[
            'whitespace-nowrap text-center text-xs border rounded-full px-6 py-2 hover:border-gray-1 hover:bg-gray-1 hover:text-white cursor-pointer',
            isActiveSubCompany(company.slug)
              ? 'bg-gray-1 text-white border-gray-1 font-semibold'
                : 'bg-white border-gray-4 text-gray-3'
          ]"
          @click="goToSubCompany(company.slug)"
        >
          <p>{{ company.name }}</p>
        </div>
      </div>
    </section>
    <section
      class="-mx-6 md:-mx-28 px-6 md:px-28 h-full py-8 md:py-21 text-white bg-cover bg-center bg-primary"
      style="background-image: url('/assets/images/subcompany-bg.png')"
    >
      <div v-if="loading" class="flex flex-col xl:flex-row items-center gap-4 md:gap-10">
        <Skeleton class="w-full !h-40 md:!h-50 lg:!h-60 xl:!h-95" />
        <Skeleton class="xl:hidden w-full !h-40 md:!h-50 lg:!h-60" />
      </div>
      <div v-else-if="data?.data" class="flex items-center">
        <div class="hidden xl:flex items-start gap-10">
          <img
            :src="`/storage/${data.data.hero_images[0]}`"
            alt="Image 1"
            class="object-cover object-center w-[360px] aspect-[3/4]"
          />
          <div class="pt-6 space-y-3.5">
            <div class="relative w-fit">
              <div
                class="flex items-center gap-3 hover:text-secondary cursor-pointer"
                @click="showDropdownMenu = !showDropdownMenu"
              >
                <p class="text-xl font-medium">{{ activeCompany.name }}</p>
                <ChevronDown :class="showDropdownMenu ? 'rotate-180' : ''"/>
              </div>
              <div
                v-if="showDropdownMenu"
                class="absolute top-0 left-full ml-3 px-4.5 py-4 space-y-5 bg-gray-1 text-xl font-medium"
              >
                <div
                  v-for="item in filteredCompany"
                  :key="item.slug"
                  class="cursor-pointer hover:text-secondary whitespace-nowrap"
                  @click="goToSubCompany(item.slug); showDropdownMenu = false"
                >
                  {{ item.name }}
                </div>
              </div>
            </div>
            <h1 class="text-[40px] font-extrabold">
              {{ data.data.hero_title }}
            </h1>
            <div class="flex items-start gap-10 pt-8">
              <img
                :src="`/storage/${data.data.hero_images[1]}`"
                alt="Image"
                class="object-cover object-center w-[260px] aspect-[3/4]"
              />
              <div class="pt-7.5 space-y-6">
                <p>{{ data.data.hero_description }}</p>
                <div class="flex items-center gap-4">
                  <Button
                    class="w-fit !px-5"
                    @click="goToContact"
                  >
                    Contact Us
                  </Button>
                  <Button
                    v-if="data.data?.profile_link"
                    outline
                    class="flex items-center justify-center gap-2 w-fit !px-5"
                    @click="openBrochure(data.data.profile_link)"
                  >
                    <div>
                      <Download class="size-5" />
                    </div>
                    <p>Company Brochure</p>
                  </Button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-col xl:hidden items-center gap-2">
          <div class="flex items-center justify-center gap-6 pb-10 md:pb-16 lg:pb-24 px-6 md:px-0">
            <img
              :src="`/storage/${data.data.hero_images[0]}`"
              alt="Image 1"
              class="object-cover object-center w-3/5 md:w-1/2 aspect-[3/4]"
            />
            <img
              :src="`/storage/${data.data.hero_images[1]}`"
              alt="Image 2"
              class="object-cover object-center w-2/5 md:w-1/3 aspect-[3/4] translate-y-1/2"
            />
          </div>
          <p class="pt-7 text-sm md:text-xl font-medium">{{ activeCompany.name }}</p>
          <div class="flex flex-col justify-center text-center space-y-5 pt-2">
            <h1 class="text-2xl md:text-[40px] font-bold md:font-extrabold">
              {{ data.data.hero_title }}
            </h1>
            <p class="text-sm md:text-base">
              {{ data.data.hero_description }}
            </p>
          </div>
          <div class="md:w-full flex flex-col md:flex-row items-center justify-center gap-3.5 md:gap-4 py-9 md:pb-0">
            <Button
              class="w-full !px-5"
              @click="goToContact"
            >
              Contact Us
            </Button>
            <Button
              v-if="data.data?.profile_link"
              outline
              class="flex items-center justify-center w-full gap-2 !px-5"
              @click="openBrochure(data.data.profile_link)"
            >
              <div>
                <Download class="size-5" />
              </div>
              <p>Company Brochure</p>
            </Button>
          </div>
        </div>
      </div>
    </section>
    <section
      v-if="serviceCount"
      :class="[
        'py-8 md:py-16 space-y-6 lg:space-y-14',
        { 'flex flex-col md:items-center md:justify-center': serviceCount === 1 }
      ]"
    >
      <div
        :class="[
          'text-primary space-y-2 md:space-y-3',
          serviceCount === 1 && 'flex flex-col items-start md:items-center justify-start md:justify-center'
        ]"
      >
        <SectionTitle
          text="OUR SERVICES"
          :class="serviceCount === 1 ? '' : 'md:-ml-10'"
          :position="serviceCount === 1 ? 'center' : 'left'"
        />
        <h1 class="font-extrabold text-2xl md:text-[32px]">
          Expertise We Provide
        </h1>
      </div>
      <div
        v-if="!loading"
        :class="[
          'grid gap-4 lg:gap-10',
          {
            'lg:grid-cols-3': serviceCount > 2,
            'lg:grid-cols-2': serviceCount === 2,
            'flex items-center justify-center max-w-lg md:text-center': serviceCount === 1
          }
        ]"
      >
        <div
          v-for="(item, index) in data.services"
          :key="index"
          :class="[
            'p-6 md:py-7 space-y-2',
            serviceCount < 3 ? 'bg-gray-5 text-gray-1' : index % 2 === 1
              ? 'bg-secondary text-white' : 'bg-gray-5 text-gray-1'
          ]"
        >
          <p class="font-bold text-xl">
            {{ item.title }}
          </p>
          <p class="text-sm">
            {{ item.description }}
          </p>
        </div>
      </div>
      <Skeleton v-else height="180px" />
    </section>
    <section
      v-if="data?.data?.has_custom_section"
      class="flex flex-col lg:flex-row gap-4 lg:gap-10 xl:gap-14 py-12.5 pb-24 md:pt-16 lg:py-24 xl:py-28"
      :class="{ 'items-center': !data?.data?.custom_description }"
    >
      <img
        :src="`/storage/${data.data.custom_image}`"
        alt="Image"
        class="object-cover object-center w-full lg:w-90 xl:w-150 aspect-[4/3] md:aspect-[3/2]"
      />
      <div
        class="flex flex-col items-center lg:items-start justify-center text-center lg:text-left gap-3 lg:gap-4"
      >
        <h1 class="font-bold text-xl md:text-[32px]">
          {{ data?.data?.custom_title }}
        </h1>
        <p
          v-if="data?.data?.custom_description"
          class="text-sm md:text-base"
        >
          {{ data?.data?.custom_description }}
        </p>
      </div>
    </section>
    <ProjectSection :data="data.featured_projects" :loading="loading" />
    <section
      v-if="productSolutions?.length"
      class="-mx-6 md:-mx-28 px-6 md:px-28 py-10 md:py-15 xl:py-20 space-y-6.5"
    >
      <div class="flex flex-col items-start md:items-center justify-start md:justify-center text-primary space-y-3">
        <SectionTitle text="OUR PRODUCTS" position="center" />
        <h1 class="font-extrabold text-2xl md:text-[32px] max-w-md md:text-center">
          One-Stop Solution For Modern Building Systems
        </h1>
      </div>
      <div class="space-y-7.5 md:space-y-10">
        <div class="relative">
          <div class="hidden md:block absolute left-0 right-0 bottom-0 border-b border-gray-4" />
          <div class="overflow-x-auto no-scrollbar whitespace-nowrap">
            <div class="flex items-center justify-center gap-2 md:gap-10 w-max mx-auto">
              <div
                v-for="solution in productSolutions"
                :key="solution.slug"
                class="group relative py-1.5 md:py-4 px-3 md:px-0 text-xs md:text-sm border border-gray-4 md:border-0 rounded-full md:rounded-none hover:bg-gray-1 hover:border-gray-1 md:hover:bg-transparent hover:text-white md:hover:text-gray-1 cursor-pointer inline-block"
                :class="activeTab === solution.slug ? 'bg-gray-1 !border-gray-1 text-white md:bg-transparent md:text-gray-1 md:font-semibold' : 'md:text-gray-3'"
                @click="selectTab(solution.slug)"
              >
                <p>{{ solution.name }}</p>
                <div
                  :class="[
                    'hidden md:block absolute left-1/2 -translate-x-1/2 w-2/3 bottom-0 h-0.5 rounded-full bg-secondary',
                    activeTab === solution.slug ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'
                  ]"
                />
              </div>
            </div>
          </div>
        </div>
        <div v-if="activeBrands?.length >= 2">
          <div class="hidden md:block">
            <div
              class="grid gap-10 lg:gap-y-14"
              :class="activeBrands.length === 2 ? 'grid-cols-2' : 'grid-cols-2 lg:grid-cols-3'"
            >
              <div
                v-for="brand in activeBrands"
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
              v-for="brand in activeBrands"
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
            v-if="activeBrands?.length === 1"
            v-for="brand in activeBrands"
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
          <EmptyState
            v-else
            icon="Package"
            title="No products in this category"
            description="There are currently no products under this category"
            class="!pt-8 !pb-0"
          />
        </div>
      </div>
    </section>
    <ClientSection position="left" class="pt-8"/>
    <PartnerSection position="left" />
    <AchievementSection />
  </div>
</template>
<script setup>
import { useRoute, useRouter } from "vue-router";
import ClientSection from "@/components/ClientSection.vue";
import PartnerSection from "@/components/PartnerSection.vue";
import AchievementSection from "@/components/AchievementSection.vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import ProjectSection from "@/components/ProjectSection.vue";
import { getCompanyData } from "@/services/company";
import { getSolutionsByCompany } from "@/services/product";
import { computed, ref, watch } from "vue";
import Skeleton from "@/components/ui/Skeleton.vue";
import { ChevronDown, ChevronLeft, ChevronRight, Download } from "lucide-vue-next";
import Button from "@/components/ui/Button.vue";
import EmptyState from "@/components/ui/EmptyState.vue";
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Pagination, Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/navigation';

const route = useRoute();
const router = useRouter();

const subCompany = [
	{ name: "EPCON MULTI GUNA", slug: "epcon-multi-guna" },
	{ name: "EPCON MITRA GUNA", slug: "epcon-mitra-guna" },
	{ name: "EPCON GRAHA GUNA", slug: "epcon-graha-guna" },
];
const loading = ref(false);
const data = ref([]);
const serviceCount = computed(() => data.value.services?.length || 0);
const activeCompany = computed(() => {
  return subCompany.find(c => c.slug === route.params.slug) || null;
});
const filteredCompany = computed(() =>
  subCompany.filter(c => c.slug !== activeCompany.value.slug)
);
const productSolutions = ref([]);
const activeTab = ref(null);
const showDropdownMenu = ref(false);

function selectTab(slug) {
  activeTab.value = slug;
}

const activeBrands = computed(() => {
  return productSolutions.value.find(s => s.slug === activeTab.value)?.brands || [];
});

async function fetchCompanyData() {
  loading.value = true;
	try {
    data.value = await getCompanyData(route.params.slug);
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

async function fetchSolutions() {
  loading.value = true;
	try {
    productSolutions.value = await getSolutionsByCompany(route.params.slug);
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

watch(
  () => productSolutions.value,
  (newVal) => {
    if (newVal?.length && !activeTab.value) {
      activeTab.value = newVal[0].slug;
    }
  },
  { immediate: true }
);

function isActiveSubCompany(slug) {
  return route.params.slug === slug;
}

function goToSubCompany(slug) {
	router.push({ name: "Company", params: { slug } });
}

function goToContact() {
  router.push({ 
    name: "Contact",
    query: { company: activeCompany.value?.slug }
  });
}

function openBrochure(url) {
  if (!url) return;
  window.open(url, "_blank");
}

function goToProductBrand(slug) {
	router.push({ name: "ProductBrand", params: { slug } });
}

watch(
  () => route.params.slug,
  () => {
    showDropdownMenu.value = false;
    fetchCompanyData();
    fetchSolutions();
  },
  { immediate: true }
);
</script>
<style>
.product-progressbar {
  position: relative !important;
  height: 4px !important;
  background: #EAEAEA !important;
  border-radius: 8px;
  overflow: hidden !important;
}

.product-progressbar .swiper-pagination-progressbar-fill {
  background: #0A419B !important;
  border-radius: 8px;
}
</style>
