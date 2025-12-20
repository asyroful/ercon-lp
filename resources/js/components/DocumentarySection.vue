<template>
  <section
    class="-mx-6 md:-mx-28 px-6 md:px-28 h-full bg-primary text-white py-8 md:pt-14 md:pb-16 xl:pt-20 bg-cover bg-center space-y-6 md:space-y-14"
    style="background-image: url('/assets/images/pattern-bg.png')"
  >
    <div class="flex flex-col items-start md:items-center justify-start md:justify-center space-y-2 md:space-y-3">
      <SectionTitle text="OUR DOCUMENTARY" position="center" />
      <h1 class="font-extrabold text-2xl md:text-[32px]">
        Behind The Work
      </h1>
    </div>
    <div class="flex flex-col gap-9.5 md:gap-16">
      <div class="space-y-5 md:space-y-14">
        <div class="relative">
          <div class="hidden md:block absolute left-0 right-0 bottom-0 border-b border-[#5077F6]" />
          <div class="overflow-x-auto no-scrollbar whitespace-nowrap">
            <div class="flex items-center justify-center gap-3.5 md:gap-10 w-max mx-auto">
              <div
                v-for="(label, key) in tabs"
                :key="key"
                class="group relative py-2.5 md:py-4 text-xs md:text-sm hover:text-white cursor-pointer"
                :class="activeTab === key ? 'font-medium md:font-light text-white' : 'text-white md:text-gray-3'"
                @click="selectTab(key)"
              >
                <p>{{ label }}</p>
                <div
                  :class="[
                    'absolute left-1/2 -translate-x-1/2 w-full md:w-2/3 bottom-0 h-0.5 rounded-full bg-secondary',
                    activeTab === key ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'
                  ]"
                />
              </div>
            </div>
          </div>
        </div>
        <div
          v-if="loading"
          class="grid grid-cols-2 md:grid-cols-3 gap-6 md:gap-y-10.5"
        >
          <div v-for="n in 3" :key="n">
            <Skeleton
              :class="[
                '!bg-gray-4/10 md:!h-[180px] lg:!h-[250px]',
                { 'hidden md:block': n === 3 }
              ]"
            />
          </div>
        </div>
        <div v-else>
          <div
            v-if="documentaries?.length"
            class="grid grid-cols-2 md:grid-cols-3 gap-6 md:gap-y-10.5"
          >
            <div
              v-for="(item, docIndex) in documentaries"
              :key="item.id"
              class="md:text-center space-y-2 md:space-y-4"
            >
              <Swiper
                :modules="[Scrollbar, Navigation]"
                :scrollbar="{
                  hide: false,
                }"
                :loop="true"
                :navigation="{
                  nextEl: `.swiper-button-next-doc-${docIndex}`,
                  prevEl: `.swiper-button-prev-doc-${docIndex}`
                }"
                class="aspect-[3/2] relative group"
              >
                <SwiperSlide
                  v-for="(img, index) in item.images"
                  :key="index"
                >
                  <img
                    :src="`/storage/${img}`"
                    class="w-full object-cover object-center"
                    alt="Documentary Image"
                  />
                </SwiperSlide>
                <!-- Left Navigation -->
                <div :class="`swiper-button-prev-doc-${docIndex} hidden lg:flex absolute inset-y-0 left-0 items-center justify-center w-12 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer z-10`">
                  <button class="text-white cursor-pointer">
                    <ChevronLeft class="size-6" />
                  </button>
                </div>
                <!-- Right Navigation -->
                <div :class="`swiper-button-next-doc-${docIndex} hidden lg:flex absolute inset-y-0 right-0 items-center justify-center w-12 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer z-10`">
                  <button class="text-white cursor-pointer">
                    <ChevronRight class="size-6" />
                  </button>
                </div>
              </Swiper>
              <p class="text-[11px] md:text-sm font-medium">
                {{ item.description }}
              </p>
            </div>
          </div>
          <EmptyState
            v-else
            icon="Camera"
            title="No documentation available"
            description="Documentation will appear here once available"
          />
        </div>
      </div>
      <div v-if="pagination.last_page > 1" class="flex justify-center md:justify-end">
        <Pagination
          :page="page"
          :lastPage="pagination.last_page"
          :outline="false"
          @change="handlePageChange"
        />
      </div>
    </div>
  </section>
</template>
<script setup>
import { ref, onMounted } from "vue";
import { getDocumentaries } from "@/services/aboutUs";
import { Swiper, SwiperSlide } from "swiper/vue";
import { Scrollbar, Navigation } from "swiper/modules";
import "swiper/css";
import "swiper/css/scrollbar";
import "swiper/css/navigation";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import EmptyState from "@/components/ui/EmptyState.vue";
import Skeleton from "@/components/ui/Skeleton.vue";
import Pagination from "@/components/ui/Pagination.vue";
import { ChevronLeft, ChevronRight } from "lucide-vue-next";

const loading = ref(false);
const tabs = {
  training_development: "Training & Development",
  company_event: "Company Event",
  team_activities: "Team Activities",
};
const activeTab = ref("training_development");
const documentaries = ref([]);
const page = ref(1);
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 10,
  total: 0
});

const selectTab = (tabKey) => {
  activeTab.value = tabKey;
  fetchDocumentaries();
};

async function fetchDocumentaries() {
  loading.value = true;
	try {
    const response = await getDocumentaries(activeTab.value, page.value);
    documentaries.value = response.data.data;
    pagination.value = {
      current_page: response.data.current_page,
      last_page: response.data.last_page,
      per_page: response.data.per_page,
      total: response.data.total,
    };
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

function handlePageChange(newPage) {
  page.value = newPage;
  fetchDocumentaries();
}

onMounted(async () => {
  await fetchDocumentaries();
});
</script>
