<template>
  <section
    class="-mx-6 md:-mx-28 px-6 md:px-28 py-10 md:py-14 xl:pt-23.5 xl:pb-10 h-full bg-primary text-white lg:space-y-14"
    :class="projectPage ? 'space-y-6' : 'space-y-1'"
  >
    <div class="space-y-2 md:space-y-3"
      :class="projectPage ? 'flex flex-col items-start md:items-center justify-start md:justify-center' : ''">
      <SectionTitle text="FEATURED PROJECTS" :class="[
        { 'md:-ml-10 hidden md:flex': !projectPage }
      ]" :position="projectPage ? 'center' : 'left'" />
      <h1
        :class="projectPage ? 'font-extrabold text-2xl md:text-[32px]' : 'font-medium md:font-extrabold text-xs md:text-[32px] uppercase md:normal-case'"
      >
        {{ projectPage ? 'Our Leading Works' : 'Project That Define Our Standard' }}
      </h1>
    </div>
    <div v-if="loading" class="pb-10">
      <Skeleton class="w-full !h-40 md:!h-50 lg:!h-60 xl:!h-95" />
    </div>
    <div v-else>
      <Swiper
        v-if="!projectPage"
        :modules="[Navigation]"
        :slidesPerView="1"
        :spaceBetween="30"
        :speed="0"
        :allowTouchMove="false"
        :navigation="{
          nextEl: '.swiper-button-next-fproject',
          prevEl: '.swiper-button-prev-fproject'
        }"
        @swiper="onSwiper"
        @slideChange="onSlideChange"
        class="!hidden lg:!block space-y-10"
      >
        <SwiperSlide
          v-for="(chunk, sIndex) in chunkedProjects"
          :key="sIndex"
        >
          <div class="grid grid-cols-2 gap-14">
            <div>
              <div
                v-for="(project, index) in chunk"
                :key="project.id"
                :class="[
                  index === 0 ? 'pb-2.5' : 'py-2.5',
                  { 'border-b border-white': index !== chunk.length - 1 }
                ]"
              >
                <div
                  :class="[
                    'flex px-4 py-3.5',
                    totalSwiper > 1
                      ? 'flex-row items-center justify-between cursor-pointer hover:bg-[#101010]/24 rounded-xl'
                      : chunk.length === 1
                        ? 'flex-col space-y-6'
                        : 'flex-row items-center justify-between cursor-pointer hover:bg-[#101010]/24 rounded-xl',
                    {
                      'bg-[#101010]/24': project.id === activeProject?.id && (totalSwiper > 1 || chunk.length > 1),
                      'gap-2': totalSwiper === 1 && chunk.length === 2
                    }
                  ]"
                  @click="setActive(project)"
                >
                  <div
                    class="w-full"
                    :class="[
                      {
                        'space-y-3': totalSwiper === 1 && chunk.length === 1,
                        'flex flex-col space-y-3': totalSwiper === 1 && chunk.length === 2,
                        'flex flex-row items-center justify-between gap-12.5': totalSwiper > 1 || (totalSwiper === 1 && chunk.length > 2)
                      },
                    ]"
                  >
                    <p
                      class="font-semibold"
                      :class="chunk.length > 2 ? 'w-3/5' : 'w-full text-lg'"
                    >
                      {{ project.name }}
                    </p>
                    <p
                      class="text-xs"
                      :class="chunk.length > 2 ? 'w-2/5' : 'w-full'"
                    >
                      {{ project.scale }}
                    </p>
                    <p v-if="totalSwiper === 1 && chunk.length < 3" class="text-sm line-clamp-5">
                      {{ project.summary }}
                    </p>
                  </div>
                  <Button
                    v-if="totalSwiper === 1 && chunk.length === 1"
                    transparent
                    title="View Details"
                    class="w-fit"
                    @click="goToProjectDetail(project.id)"
                  />
                  <ArrowRight
                    v-else
                    class="size-5 hover:text-secondary" 
                    @click="goToProjectDetail(project.id)"
                  />
                </div>
              </div>
            </div>
            <img
              :src="activeProject?.image || '/assets/images/no-image.svg'"
              class="w-full aspect-[3/2] object-cover object-center"
              alt="Project Image"
            />
          </div>
        </SwiperSlide>
        <div class="flex items-center gap-2 text-white w-full">
          <div class="swiper-button-prev-fproject cursor-pointer hover:text-secondary">
            <ChevronLeft />
          </div>
          <div v-if="totalSwiper > 1" class="text-sm px-5">
            <p>{{ activeIndex }} of {{ totalSwiper }}</p>
          </div>
          <div class="swiper-button-next-fproject cursor-pointer hover:text-secondary">
            <ChevronRight />
          </div>
        </div>
      </Swiper>
      <Swiper
        :modules="[Pagination, Navigation]"
        :slidesPerView="1"
        :breakpoints="{
          0: {
            slidesPerView: 1
          },
          1024: {
            slidesPerView: projectPage ? Math.min(data?.length || 0, 2) : 1
          },
          1280: {
            slidesPerView: projectPage ? Math.min(data?.length || 0, 3) : 1
          },
        }"
        :spaceBetween="projectPage ? 40 : 30"
        :pagination="{
          el: '.fproject-progressbar',
          type: 'progressbar'
        }"
        :loop="true"
        :navigation="{
          nextEl: '.swiper-button-next-fproject-md',
          prevEl: '.swiper-button-prev-fproject-md'
        }"
        @swiper="onSwiper"
        @slideChange="onSlideChange"
        :class="[
          'space-y-8',
          projectPage ? 'lg:space-y-10' : 'lg:!hidden'
        ]"
      >
        <SwiperSlide
          v-for="(project, idx) in data"
          :key="idx"
        >
          <div class="flex flex-col w-full gap-8">
            <p v-if="!projectPage" class="font-semibold text-xl">
              {{ project.name }}
            </p>
            <div :class="projectPage ? 'space-y-4' : 'space-y-3'">
              <img
                :src="project.image || '/assets/images/no-image.svg'"
                class="w-full object-cover object-center"
                :class="projectPage ? 'aspect-[16/9]' : 'aspect-[3/2] md:aspect-[2/1]'"
                alt="Project Image"
              />
              <div :class="projectPage ? 'space-y-3' : 'space-y-6'">
                <div v-if="projectPage" class="space-y-2">
                  <div class="flex gap-2 items-center">
                    <div>
                      <Map />
                    </div>
                    <p class="text-sm font-medium">
                      {{ project.location }}
                    </p>
                  </div>
                  <p class="font-bold text-2xl md:text-[32px]">
                    {{ project.name }}
                  </p>
                  <p>
                    {{ project.scale }}
                  </p>
                </div>
                <p class="text-sm line-clamp-6">
                  {{ project.summary }}
                </p>
                <Button
                  transparent
                  class="!text-sm"
                  :title="projectPage ? 'View Project' : 'View Details'"
                  @click="goToProjectDetail(project.id)"
                />
              </div>
            </div>
          </div>
        </SwiperSlide>
        <div
          class="flex items-center justify-center text-white"
          :class="projectPage ? 'w-full lg:w-5/6 mx-auto' : 'w-full'"
        >
          <div class="w-fit swiper-button-prev-fproject-md cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
            <ChevronLeft />
          </div>
          <div
            class="mx-auto fproject-progressbar swiper-pagination !w-1/2"
            :class="projectPage ? 'xl:!w-1/3' : ''"
          />
          <div class="w-fit swiper-button-next-fproject-md cursor-pointer bg-gray-1 rounded-full p-1 hover:text-secondary">
            <ChevronRight />
          </div>
        </div>
      </Swiper>
    </div>
  </section>
</template>
<script setup>
import { useRouter } from "vue-router";
import { ref, onMounted, computed, watch, nextTick } from "vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { ArrowRight, ChevronLeft, ChevronRight } from "lucide-vue-next";
import Button from "@/components/ui/Button.vue";
import Skeleton from "@/components/ui/Skeleton.vue";
import Map from "@/components/ui/icon/Map.vue";

const props = defineProps({
  data: {
    type: Array,
    default: []
  },
  loading: {
    type: Boolean,
    default: false
  },
  projectPage: {
    type: Boolean,
    default: false
  }
});

const router = useRouter();

const chunkedProjects = computed(() => {
  const chunkSize = 5;
  const chunks = [];
  for (let i = 0; i < props.data.length; i += chunkSize) {
    chunks.push(props.data.slice(i, i + chunkSize));
  }
  return chunks;
});

const activeProject = ref(null);
const activeIndex = ref(1);
const totalSwiper = ref(0);
const swiperInstance = ref(null);

const onSwiper = (swiper) => {
  swiperInstance.value = swiper;

  nextTick(() => {
    totalSwiper.value = chunkedProjects.value.length;

    const firstChunk = chunkedProjects.value[0];
    if (firstChunk?.length) {
      activeProject.value = firstChunk[0];
    }
  });
};

const onSlideChange = (swiper) => {
  activeIndex.value = swiper.realIndex + 1;

  const currentChunk = chunkedProjects.value[swiper.realIndex];

  if (currentChunk?.length) {
    activeProject.value = currentChunk[0];
  }
};

watch(
  () => props.data,
  (val) => {
    if (val && val.length) {
      activeProject.value = val[0];
    }
  },
  { immediate: true }
);

watch(chunkedProjects, () => {
  nextTick(() => {
    if (swiperInstance.value) {
      swiperInstance.value.update();
      totalSwiper.value = chunkedProjects.value.length;
    }
  });
});

const setActive = (project) => {
  activeProject.value = project;
};

function goToProjectDetail(id) {
	router.push({ name: "ProjectDetail", params: { id } });
}

onMounted(() => {
  if (props.data?.length) {
    activeProject.value = props.data[0];
  }
});
</script>
<style>
.fproject-progressbar {
  position: relative !important;
  height: 4px !important;
  background: #EAEAEA !important;
  border-radius: 8px;
  overflow: hidden !important;
}

.fproject-progressbar .swiper-pagination-progressbar-fill {
  background: #FF7F00 !important;
  border-radius: 8px;
}
</style>
