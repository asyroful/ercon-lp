<template>
  <div>
    <section
      class="relative -mx-6 md:-mx-28 h-full pt-14.5 pb-11 md:pb-10 md:pt-24 xl:py-30 bg-cover bg-center flex flex-col items-center justify-center gap-7.5 md:gap-0 xl:gap-6 md:bg-gray-5 md:bg-[url('/assets/images/globe-bg.png')]">
      <div class="flex flex-col items-center justify-center gap-3 md:gap-5 text-center px-6">
        <h1 class="text-2xl md:text-[40px] font-bold md:font-extrabold uppercase md:max-w-5xl">
          {{ hero.title }}
        </h1>
        <p class="text-gray-2 text-xs md:text-base md:font-medium md:max-w-2xl lg:max-w-3xl xl:max-w-4xl">
          {{ hero.description }}
        </p>
      </div>
      <div ref="mapContainer" class="relative hidden xl:block w-full" @mouseleave="activeRegion = null">
        <MapsSection :activeRegion="activeRegion" @openRegion="openRegion" class="mx-auto xl:max-w-7xl" />
        <div v-if="activeRegion && areas"
          class="absolute z-10 max-w-sm bg-[#1D1D1D] text-white p-6 rounded flex flex-col gap-3"
          :class="areas[activeRegion.toLowerCase()]?.latest?.length >= 1 ? '!pt-3' : ''"
          :style="{ top: tooltipY + 'px', left: tooltipX + 'px' }">
          <div class="flex items-center gap-3.5">
            <p class="font-bold text-[32px]">{{ areas[activeRegion.toLowerCase()]?.total ?? 0 }}</p>
            <p>total projects in <span class="capitalize">{{ activeRegion }}</span></p>
          </div>
          <div v-if="areas[activeRegion.toLowerCase()]?.latest?.length" class="space-y-4.5">
            <div class="grid grid-cols-3 gap-5">
              <img v-for="item in areas[activeRegion.toLowerCase()]?.latest" :key="item.id" :src="item.image || '/assets/images/no-image.svg'"
                :alt="item.name" class="w-20 h-20 aspect-square rounded-lg object-cover object-center cursor-pointer hover:opacity-80" @click="goToProjectDetail(item.id)" />
            </div>
            <div class="w-fit place-self-end underline text-sm text-right cursor-pointer" @click="scrollToOther">View All</div>
          </div>
        </div>
      </div>
      <div class="xl:hidden w-full space-y-8 px-6 md:px-28 md:pt-10 md:pb-30">
        <MapsSection :activeRegion="activeRegionMobile" class="mx-auto w-full h-fit md:h-full" />
        <div class="w-full">
          <Swiper
            class="!flex !items-center !justify-center overflow-hidden"
            :modules="[Navigation]"
            :loop="true"
            :initialSlide="8"
            :navigation="{
              nextEl: '.swiper-button-next-region',
              prevEl: '.swiper-button-prev-region'
            }"
            :allowTouchMove="false"
            @slideChange="onSwipe"
          >
            <SwiperSlide v-for="region in regions" :key="region" class="relative space-y-1 md:space-y-2">
              <div class="flex items-center gap-1 md:gap-3.5 text-sm md:text-base justify-center">
                <p class="font-bold text-2xl md:text-[32px]">{{ areas[region.toLowerCase()]?.total ?? 0 }}</p>
                <p>total projects in <span class="capitalize">{{ region }}</span></p>
              </div>
              <div
                v-if="areas[region.toLowerCase()]?.latest?.length"
                class="flex justify-center"
              >
                <div
                  class="grid gap-3 md:gap-5"
                  :class="`grid-cols-${areas[region.toLowerCase()]?.latest.length}`"
                >
                  <img
                    v-for="item in areas[region.toLowerCase()]?.latest || []"
                    :key="item.id"
                    :src="item.image || '/assets/images/no-image.svg'"
                    :alt="item.name"
                    class="w-16 h-16 md:w-20 md:h-20 aspect-square rounded-lg object-cover object-center cursor-pointer hover:opacity-80"
                    @click="goToProjectDetail(item.id)"
                  />
                </div>
              </div>
              <div v-else class="flex justify-center text-sm md:text-base text-gray-3 h-16 md:h-20 items-center">
                <p>No projects found</p>
              </div>
            </SwiperSlide>
            <div class="text-white">
              <div class="swiper-button-prev-region nav-project absolute bottom-0 md:bottom-2 left-0 lg:left-16 -translate-y-1/2 hover:text-secondary">
                <ChevronLeft />
              </div>

              <div class="swiper-button-next-region nav-project absolute bottom-0 md:bottom-2 right-0 lg:right-16 -translate-y-1/2 hover:text-secondary">
                <ChevronRight />
              </div>
            </div>
          </Swiper>
        </div>
      </div>
    </section>
    <section v-if="loading" class="px-8 grid place-items-center md:-translate-y-1/2">
      <div class="px-6 py-5 md:px-8 md:py-7 md:max-w-3xl drop-shadow-lg rounded-2xl w-full bg-white">
        <div class="grid grid-cols-3 gap-6 md:gap-10">
          <div v-for="i in 3" :key="i">
            <Skeleton class="w-full !h-16 md:!h-[100px]" />
          </div>
        </div>
      </div>
    </section>
    <section v-else-if="!loading && summary.length"
      class="bg-white px-6 py-5 md:p-10 md:max-w-3xl mx-auto drop-shadow-[3px_4px_3px_rgba(0,0,0,0.10)] md:drop-shadow-lg rounded-2xl md:-translate-y-1/2">
      <div class="grid grid-cols-3 gap-10">
        <div v-for="item in summary" :key="item.title" class="flex items-center justify-center gap-2.5 md:gap-4">
          <img :src="item.icon" :alt="item.title" class="w-6 sm:w-12 aspect-square" />
          <div class="md:space-y-1">
            <p class="text-primary font-bold text-base md:text-[32px]">{{ item.value }}</p>
            <p class="text-[10px] md:text-base">{{ item.title }}</p>
          </div>
        </div>
      </div>
    </section>
    <ProjectSection :data="data.featured" :loading="loading" project-page class="mt-7 md:-mt-39 md:!pt-42 md:!pb-20" />
    <div v-if="loadingOngoing" class="py-10 md:py-15 xl:py-20">
      <Skeleton class="w-full !h-40 md:!h-50 lg:!h-60 xl:!h-95" />
    </div>
    <section
      v-else-if="!loadingOngoing && ongoingProjects?.length"
      class="relative -mx-6 md:-mx-28 px-6 md:px-28 py-10 md:py-15 space-y-14 bg-gray-5 md:bg-white"
    >
      <img
        src="/public/assets/images/patterns/pattern-06.svg"
        class="hidden md:block absolute right-5 lg:right-6 top-6 w-24 xl:w-32 pointer-events-none"
      />
      <img
        src="/public/assets/images/patterns/pattern-07.svg"
        class="hidden md:block absolute left-0 -bottom-20 lg:-bottom-13 w-22 xl:w-26 pointer-events-none"
      />
      <div class="hidden md:flex flex-col items-center justify-center text-primary space-y-3">
        <SectionTitle text="ONGOING PROJECTS" position="center" />
        <h1 class="font-extrabold text-[32px] max-w-md text-center">
          Our Works
        </h1>
      </div>
      <div>
        <Swiper
          :modules="[Pagination, Navigation, Grid]"
          :pagination="{
            el: '.ongoing-project-progressbar',
            type: 'progressbar'
          }"
          :breakpoints="{
            768: {
              slidesPerView: 2,
              spaceBetween: 40,
              grid: { rows: 2, fill: 'row' },
            },
            1280: {
              slidesPerView: 3,
              spaceBetween: 40,
              grid: { rows: 2, fill: 'row' },
            },
          }"
          :navigation="{
            nextEl: '.swiper-button-next-ongoing-project',
            prevEl: '.swiper-button-prev-ongoing-project'
          }"
          class="!hidden md:!block space-y-12 md:space-y-16"
        >
          <SwiperSlide
            v-for="(project, index) in ongoingProjects"
            :key="index"
          >
            <ProjectCard :data="project" />
          </SwiperSlide>
          <div class="flex items-center justify-center text-white w-full lg:w-5/6 mx-auto">
            <div class="w-fit swiper-button-prev-ongoing-project cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
              <ChevronLeft />
            </div>
            <div class="mx-auto ongoing-project-progressbar swiper-pagination !w-1/2 xl:!w-1/3"/>
            <div class="w-fit swiper-button-next-ongoing-project cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
              <ChevronRight />
            </div>
          </div>
        </Swiper>
        <div class="flex flex-col md:hidden gap-2">
          <div class="w-full space-y-2 pb-4">
            <h1 class="uppercase text-primary font-medium text-xs">
              ONGOING PROJECT
            </h1>
            <p class="font-bold text-xl">
              {{ ongoingProjects[activeIndex].name }}
            </p>
          </div>
          <div class="w-full">
            <Swiper
              class="overflow-hidden"
              :modules="[Navigation]"
              :loop="true"
              :navigation="{
                nextEl: '.swiper-button-next-project',
                prevEl: '.swiper-button-prev-project'
              }"
              @slideChange="onSlideChange"
            >
              <SwiperSlide
                v-for="(project, index) in ongoingProjects"
                :key="index"
              >
                <img
                  :src="project.image || '/assets/images/no-image.svg'"
                  class="aspect-[3/2] max-h-72 w-full object-cover object-center"
                  :alt="project.name"
                />
              </SwiperSlide>
              <div class="text-white">
                <div class="swiper-button-prev-project nav-project absolute top-1/2 left-5 -translate-y-1/2 hover:text-secondary">
                  <ChevronLeft />
                </div>

                <div class="swiper-button-next-project nav-project absolute top-1/2 right-5 -translate-y-1/2 hover:text-secondary">
                  <ChevronRight />
                </div>
              </div>
            </Swiper>
          </div>
          <div class="text-sm space-y-6">
            <p class="text-gray-2 line-clamp-6">
              {{ ongoingProjects[activeIndex].summary }}
            </p>
            <Button
              transparent
              title="View Details"
              @click="goToProjectDetail(ongoingProjects[activeIndex].id)"
            />
          </div>
        </div>
      </div>
    </section>
    <section ref="otherProjects" class="-mx-6 md:-mx-28 px-6 md:px-28 pt-8 pb-10 md:py-14 xl:py-16 space-y-5 md:space-y-14 bg-white">
      <div class="hidden md:flex flex-col items-center justify-center text-primary space-y-3">
        <SectionTitle text="OTHER PROJECTS" position="center" />
        <h1 class="font-extrabold text-[32px] max-w-md text-center">
          Explore Our Work
        </h1>
      </div>
      <div class="flex flex-col gap-3.5 md:gap-4">
        <div v-if="!loadingFilters" class="grid grid-cols-2 xl:flex xl:items-center w-full gap-3 lg:gap-4 xl:justify-between">
          <MultiSelect
            v-if="buildingTypes?.length"
            label="Building Type"
            :items="buildingTypes"
            v-model="filters.building_types"
          />
          <MultiSelect
            v-if="companies?.length"
            label="Sub Company"
            :items="companies"
            v-model="filters.companies"
          />
          <MultiSelect
            label="Type"
            :items="types"
            v-model="filters.maintenance"
          />
          <div class="flex items-center gap-2 text-xs w-full">
            <div class="relative w-full">
              <input
                v-model="filters.search"
                type="text"
                placeholder="Search"
                class="border border-gray-4 px-3 py-2 rounded w-full focus:outline-none pr-10 lg:pr-3 lg:pl-9"
                @keyup.enter="handleSearch"
              />
              <div
                class="absolute top-0 bottom-0 right-0 lg:left-3 flex items-center bg-primary px-2.5 rounded lg:bg-transparent lg:px-0 lg:pointer-events-none"
                :class="isSearchDisabled ? 'cursor-not-allowed' : 'cursor-pointer'"
                @click="handleSearch"
              >
                <Search
                  class="size-3.5 lg:size-4 text-white lg:text-gray-3"
                />
              </div>
            </div>

            <button
              @click="handleSearch"
              class="hidden lg:block bg-gray-1 text-white px-3 py-2 rounded"
              :class="isSearchDisabled ? 'cursor-not-allowed' : 'hover:bg-secondary cursor-pointer'"
            >
              Search
            </button>
          </div>

        </div>
        <div v-else class="space-y-5">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
            <div v-for="i in 4" :key="i">
              <Skeleton class="w-full" height="35px" />
            </div>
          </div>
          <Skeleton class="w-full" height="40px" />
        </div>
        <div
          v-if="solutions?.length"
          class="flex items-center gap-2 overflow-x-auto no-scrollbar"
        >
          <div
            v-for="solution in solutions"
            :key="solution.id"
            :class="[
              'group relative whitespace-nowrap text-xs px-2 md:px-4 py-3 cursor-pointer hover:font-medium md:hover:underline',
              filters.product_solution === solution.id ? 'font-medium md:underline' : ''
            ]"
            @click="selectProductSolution(solution)"
          >
            <p>{{ solution.name }}</p>
            <div
              :class="[
                'md:hidden absolute left-1/2 -translate-x-1/2 w-full md:w-2/3 bottom-0 h-0.5 rounded-full bg-secondary',
                filters.product_solution === solution.id ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'
              ]"
            />
          </div>
        </div>
      </div>
      <div>
        <LoadingSpinner v-if="loadingGetList" class="mx-auto w-10 h-10 text-gray-4"/>
        <div v-else>
          <div
            v-if="allProjects?.length"
            class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-6 md:gap-10"
          >
            <div
              v-for="(project, index) in allProjects"
              :key="index"
            >
              <ProjectCard :data="project" square />
            </div>
          </div>
          <EmptyState
            v-else
            icon="Building"
            title="No project found"
            description="Projects related to this category will appear here once available"
            class="!pt-8 !pb-4"
          />

          <div v-if="pagination.last_page > 1" class="flex justify-center md:justify-end pt-11">
            <PaginationCustom
              :page="filters.page"
              :lastPage="pagination.last_page"
              @change="handlePageChange"
            />
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import MapsSection from '@/components/MapsSection.vue';
import Skeleton from '@/components/ui/Skeleton.vue';
import { getOngoingProjects, getProjectFilters, getProjectLists, getSummary } from '@/services/project';
import ProjectSection from "@/components/ProjectSection.vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import ProjectCard from '@/components/ProjectCard.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination, Grid } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/grid';
import { ChevronLeft, ChevronRight, Search } from "lucide-vue-next";
import Button from "@/components/ui/Button.vue";
import { router } from '@/router';
import MultiSelect from '@/components/ui/MultiSelect.vue';
import PaginationCustom from "@/components/ui/Pagination.vue";
import EmptyState from '@/components/ui/EmptyState.vue';
import LoadingSpinner from "@/components/ui/Spinner.vue";

const hero = ref({
  title: 'PROJECTS',
  description: 'EPCON Group began in December 1995 with EPCON Prima Guna, providing engineering services for office fit-outs. In June 2000, EPCON Multi Guna was established to deliver integrated solutions in Building Automation, Environment Monitoring for Data Centers, and Security Systems.'
});
const loading = ref(false);
const loadingOngoing = ref(false);
const loadingFilters = ref(false);
const loadingGetList = ref(true);
const data = ref([]);
const areas = ref([]);
const summary = ref([
  {
    title: 'Projects',
    value: '',
    icon: '/assets/icons/project.svg'
  },
  {
    title: 'Clients',
    value: '',
    icon: '/assets/icons/client.svg'
  },
  {
    title: 'Years',
    value: '',
    icon: '/assets/icons/year.svg'
  },
]);

const mapContainer = ref(null);
const activeRegion = ref(null);
const showRegionModal = ref(false);
const activeRegionMobile = ref('jawa');
const tooltipX = ref(0);
const tooltipY = ref(0);
const ongoingProjects = ref([]);
const allProjects = ref([]);
const activeIndex = ref(0);

const buildingTypes = ref([]);
const solutions = ref([]);
const companies = ref([]);
const types = ref([
  {
    id: 0,
    name: 'Non Maintenance'
  },
  {
    id: 1,
    name: 'Maintenance'
  },
]);
const filters = reactive({
  page: 1,
  per_page: 10,
  building_types: [],
  companies: [],
  maintenance: [],
  product_solution: '',
  search: ''
});
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 10,
  total: 0
});
const otherProjects = ref(null);
const isSearchDisabled = computed(() => {
  const val = filters.search?.trim() ?? '';
  return val.length <= 1;
});
const regions = [
  'sumatra', 'batam', 'kalimantan', 'sulawesi', 'maluku', 'papua', 'NTB', 'bali', 'jawa', 
];

watch(
  [
    () => filters.building_types,
    () => filters.companies,
    () => filters.maintenance
  ],
  () => {
    handleFilterChange();
  },
  { deep: true }
);

watch(() => filters.search, (val) => {
  if (!val?.trim()) {
    handleFilterChange();
  }
});

function onSwipe(swiper) {
  activeRegionMobile.value = regions[swiper.realIndex];
}

const onSlideChange = (swiper) => {
  activeIndex.value = swiper.realIndex
};

function handleFilterChange() {
  filters.page = 1;
  fetchProjectLists();
}

function handleSearch() {
  const val = filters.search?.trim() ?? '';

  if (val.length <= 1) return;

  handleFilterChange();
}

function selectProductSolution(solution) {
  filters.product_solution = solution.id;
  handleFilterChange();
}

function scrollToOther() {
  otherProjects.value?.scrollIntoView({
    behavior: 'smooth',
    block: 'start'
  })
}

function openRegion({ region, x, y }) {
  activeRegion.value = region;
  const containerRect = mapContainer.value.getBoundingClientRect();
  tooltipX.value = x - containerRect.left;
  tooltipY.value = y - containerRect.top;

  const allowedRegions = ['ntb', 'bali'];

  if (activeRegion.value === 'jawa') {
    tooltipY.value = (y - containerRect.top) / 3;
  } else if (allowedRegions.includes(activeRegion.value?.toLowerCase())) {
    tooltipY.value = (y - containerRect.top) / 2.7;
  } else if (activeRegion.value === 'batam') {
    tooltipX.value += 30;
  } else if (activeRegion.value === 'papua') {
    tooltipX.value -= 30;
  }
}

async function fetchSummary() {
  loading.value = true;
  try {
    data.value = await getSummary();
    summary.value[0].value = data.value.summary.total_projects;
    summary.value[1].value = data.value.summary.total_clients;
    summary.value[2].value = data.value.summary.total_years;
    areas.value = data.value.areas;
  } catch (err) {
  } finally {
    loading.value = false;
  }
}

async function fetchOngoing() {
  loadingOngoing.value = true;
  try {
    ongoingProjects.value = await getOngoingProjects();
  } catch (err) {
  } finally {
    loadingOngoing.value = false;
  }
}

async function fetchProjectLists() {
  loadingGetList.value = true;
  try {
    const response = await getProjectLists(filters);
    allProjects.value = response.data;
    pagination.value = {
      current_page: response.current_page,
      last_page: response.last_page,
      per_page: response.per_page,
      total: response.total,
    };
  } catch (err) {
  } finally {
    loadingGetList.value = false;
  }
}

function handlePageChange(newPage) {
  filters.page = newPage;
  fetchProjectLists();
}

async function fetchFilters() {
  loadingFilters.value = true;
  try {
    const data = await getProjectFilters();

    buildingTypes.value = data.building_types;
    solutions.value = [
      { id: 'general', name: 'General' },
      ...data.solutions
    ];
    companies.value = data.companies;
    filters.product_solution = 'general';
  } catch (err) {
  } finally {
    loadingFilters.value = false;
  }
}

function goToProjectDetail(id) {
	router.push({ name: "ProjectDetail", params: { id } });
}

onMounted(async () => {
  await Promise.all([
    fetchSummary(),
    fetchOngoing(),
    fetchFilters()
  ]);

  await fetchProjectLists();
});
</script>
<style>
.ongoing-project-progressbar {
  position: relative !important;
  height: 4px !important;
  background: #EAEAEA !important;
  border-radius: 8px;
  overflow: hidden !important;
}

.ongoing-project-progressbar .swiper-pagination-progressbar-fill {
  background: #FF7F00 !important;
  border-radius: 8px;
}

@media (min-width: 768px) {
  .ongoing-project-progressbar.is-blue .swiper-pagination-progressbar-fill {
    background: #0a419b !important;
  }
}

.nav-project {
  @apply z-10 cursor-pointer bg-[#353535] rounded-full p-[4px];
}
</style>
