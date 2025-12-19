<template>
  <section v-if="data?.length" class="px-6 md:px-28 py-8 md:py-16 xl:pb-32 bg-white space-y-5 md:space-y-14">
    <div class="flex flex-col items-start md:items-center justify-start md:justify-center text-primary space-y-3">
      <SectionTitle text="PRODUCT LINE" position="center" />
      <h1 class="font-extrabold text-2xl md:text-[32px]">
        Explore The Brand
      </h1>
    </div>
    <div class="space-y-6 md:space-y-10">
      <div v-if="data.length > 1" ref="stickyRef" class="sticky top-0 z-5 bg-white py-1.5">
        <div class="relative">
          <div class="hidden md:block absolute left-0 right-0 bottom-0 border-b border-gray-4" />
          <div class="overflow-x-auto no-scrollbar whitespace-nowrap">
            <div class="flex items-center justify-center gap-2 md:gap-10 w-max mx-auto">
              <div
                v-for="item in data"
                :key="item.id"
                class="group relative py-2.5 md:py-4 px-3 md:px-0 text-xs md:text-sm hover:text-gray-1 cursor-pointer inline-block"
                :class="activeTab === item.id ? 'font-medium md:font-semibold' : 'text-gray-3'"
                @click="selectTab(item.id)"
              >
                <p>{{ item.name }}</p>
                <div
                  :class="[
                    'block absolute left-1/2 -translate-x-1/2 w-full md:w-2/3 bottom-0 h-0.5 rounded-full bg-secondary',
                    activeTab === item.id ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'
                  ]"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
      <div ref="contentRef">
        <div class="hidden md:block">
          <div v-if="classifications.length >= 2">
            <div
              class="grid gap-x-10 gap-y-14"
              :class="classifications.length >= 4 ? 'grid-cols-2 xl:grid-cols-4' : 'grid-cols-' + classifications.length"
            >
              <div
                v-for="item in classifications"
                :key="item.id"
                class="flex flex-col items-center gap-4 text-center"
              >
                <img
                  :src="item.image_path ? item.image_path : `/storage/${logo}`"
                  :class="[
                    'aspect-[3/2] w-full object-center',
                    item.image_path ? 'object-cover' : 'object-contain'
                  ]"
                  :alt="item.name"
                />
                <p class="font-bold text-xl">{{ item.name }}</p>
                <div class="space-y-8">
                  <div
                    v-for="(spec, index) in item.specs" :key="index"
                    class="space-y-2"
                  >
                    <p class="uppercase font-semibold text-sm">{{ spec.name }}</p>
                    <p class="text-xs">{{ spec.value }}</p>
                  </div>
                </div>
                <div
                  v-if="item.product_slug || item.brochure_link"
                  class="flex items-center pt-4 flex-col gap-3"
                  :class="classifications.length >= 4 ? '' : 'xl:flex-row xl:gap-4'"
                >
                  <Button
                    v-if="item.product_slug"
                    class="w-full !px-3.5 !bg-gray-1 hover:!bg-secondary"
                    @click="goToProduct(item.product_slug)"
                  >
                    Product List
                  </Button>
                  <Button
                    v-if="item.brochure_link"
                    outline
                    class="w-full !px-3.5 brochure-btn !text-gray-2 !border-gray-3 hover:!text-white hover:!bg-gray-1 hover:!border-gray-1"
                    :class="downloadingLink.id === item.id ? 'pointer-events-none' : ''"
                    @click="downloadBrochure(item.id, item.brochure_link)"
                  >
                    <div>
                      <Download
                        v-if="downloadingLink.id !== item.id"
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
          <div v-else>
            <div
              v-if="classifications.length === 1"
              v-for="item in classifications"
              :key="item.id"
              class="flex flex-row items-center justify-center gap-10"
            >
              <div
                class="w-1/2 text-center"
                :class="item.image_path ? 'aspect-[3/2] space-y-3' : ''"
              >
                <p class="font-bold text-xl">{{ item.name }}</p>
                <img
                  :src="item.image_path ? item.image_path : `/storage/${logo}`"
                  :class="[
                    'w-full object-center',
                    item.image_path ? 'object-cover' : 'object-contain'
                  ]"
                  :alt="item.name"
                />
              </div>
              <div class="w-1/2 space-y-8">
                <div
                  v-for="(spec, index) in item.specs" :key="index"
                  class="space-y-2"
                >
                  <p class="uppercase font-semibold text-sm">{{ spec.name }}</p>
                  <p class="text-xs">{{ spec.value }}</p>
                </div>
                <div
                  v-if="item.product_slug || item.brochure_link"
                  class="flex flex-col lg:flex-row lg:items-center gap-3 lg:gap-4"
                >
                  <Button
                    v-if="item.product_slug"
                    class="!px-5 xl:!px-12 !bg-gray-1 hover:!bg-secondary"
                    @click="goToProduct(item.product_slug)"
                  >
                    Product List
                  </Button>
                  <Button
                    v-if="item.brochure_link"
                    outline
                    class="!px-5 xl:!px-12 brochure-btn !text-gray-2 !border-gray-3 hover:!text-white hover:!bg-gray-1 hover:!border-gray-1"
                    :class="downloadingLink.id === item.id ? 'pointer-events-none' : ''"
                    @click="downloadBrochure(item.id, item.brochure_link)"
                  >
                    <div>
                      <Download
                        v-if="downloadingLink.id !== item.id"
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
            <EmptyState
              v-else
              icon="Package"
              title="No products in this category"
              description="There are currently no products under this category"
              class="!pt-8 !pb-0"
            />
          </div>
        </div>
        <div class="md:hidden">
          <Swiper
            v-if="classifications.length"
            :slidesPerView="2.5"
            :spaceBetween="20"
            class="space-y-4"
          >
            <SwiperSlide
              v-for="item in classifications"
              :key="item.id"
              class="group cursor-pointer"
              @click="selectClassification(item)"
            >
              <div
                :class="[
                  'grid grid-rows-1 items-center justify-center p-2 gap-2 border rounded-lg',
                  activeClassification.id === item.id ? 'border-2 border-primary' : 'border-gray-4 group-hover:border-primary'
                ]"
              >
                <img
                  :src="item.image_path ? item.image_path : `/storage/${logo}`"
                  :class="[
                    'aspect-[16/9] w-full object-center',
                    item.image_path ? 'object-cover' : 'object-contain'
                  ]"
                  :alt="item.name"
                />
                <p class="font-medium text-xs text-center line-clamp-1">{{ item.name }}</p>
              </div>
            </SwiperSlide>
            <div
              v-if="activeClassification.id"
              class="bg-gray-5 text-sm"
            >
              <div class="px-4 py-3 bg-primary text-white font-semibold">
                {{ activeClassification.name }}
              </div>
              <div class="px-4 pt-3 pb-6 space-y-4">
                <div
                  v-for="(spec, index) in activeClassification.specs" :key="index"
                  class="space-y-1"
                >
                  <p class="uppercase font-semibold text-sm">{{ spec.name }}</p>
                  <p class="text-xs">{{ spec.value }}</p>
                </div>
                <div
                  v-if="activeClassification.product_slug || activeClassification.brochure_link"
                  class="flex items-center gap-4 pt-1"
                >
                  <Button
                    v-if="activeClassification.product_slug"
                    class="w-fit !px-3.5 !bg-gray-1 hover:!bg-secondary"
                    @click="goToProduct(activeClassification.product_slug)"
                  >
                    Product List
                  </Button>
                  <Button
                    v-if="activeClassification.brochure_link" 
                    outline
                    class="w-fit !px-3.5 brochure-btn !text-gray-2 !border-gray-3 hover:!text-white hover:!bg-gray-1 hover:!border-gray-1"
                    :class="downloadingLink.id === activeClassification.id ? 'pointer-events-none' : ''"
                    @click="downloadBrochure(activeClassification.id, activeClassification.brochure_link)"
                  >
                    <div>
                      <Download
                        v-if="downloadingLink.id !== activeClassification.id"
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
          </Swiper>
          <EmptyState
            v-else
            icon="Package"
            title="No products in this category"
            description="There are currently no products under this category"
            class="!pt-8 !pb-0"
          />
        </div>
      </div>
    </div>
  </section>
</template>
<script setup>
import { ref, onMounted, watch } from "vue";
import { useRouter } from "vue-router";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import Button from "@/components/ui/Button.vue";
import EmptyState from "@/components/ui/EmptyState.vue";
import { Swiper, SwiperSlide } from 'swiper/vue';
import 'swiper/css';
import { getLineDetails } from "@/services/product";
import { Download } from "lucide-vue-next";
import axios from "axios";
import { getUrl } from "@/utils/formatter";
import Spinner from "@/components/ui/Spinner.vue";
import { router } from "@/router";

const props = defineProps({
  data: {
    type: Array,
    default: []
  },
  logo: {
    type: String,
    default: ''
  },
});

const loading = ref(false);
const activeTab = ref(null);
const classifications = ref([]);
const activeClassification = ref(null);
const contentRef = ref(null);
const stickyRef = ref(null);
const downloadingLink = ref({
  id: '',
  link: '',
});

function scrollToContent() {
  if (contentRef.value && stickyRef.value) {
    const stickyHeight = stickyRef.value.offsetHeight + 35;
    const scrollToPosition = contentRef.value.offsetTop - stickyHeight;

    window.scrollTo({
      top: scrollToPosition,
      behavior: 'smooth'
    });
  }
}

function selectTab(id) {
  activeTab.value = id;
  fetchLineDetails(activeTab.value);
  scrollToContent();
}

function selectClassification(item) {
  activeClassification.value = item;
}

watch(
  () => props.data,
  (newVal) => {
    if (newVal?.length) {
      activeTab.value = newVal[0].id;
      fetchLineDetails(activeTab.value);
    }
  },
  { immediate: true }
);

async function fetchLineDetails(id) {
  loading.value = true;
	try {
    classifications.value = await getLineDetails(id);
    activeClassification.value = classifications.value[0];
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

function goToProduct(slug) {
	router.push({ name: "ProductDetail", params: { slug } });
}

async function downloadBrochure(id, link) {
  downloadingLink.value = {
    id: id,
    link: link
  };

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
    downloadingLink.value = {
      id: '',
      link: ''
    };
  }
}
</script>
<style scoped>
.brochure-btn {
  @apply flex items-center justify-center gap-[8px];
}
</style>
