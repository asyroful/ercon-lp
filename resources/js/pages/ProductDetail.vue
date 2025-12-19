<template>
  <div class="relative text-xs md:text-sm py-6 md:py-10 xl:py-20 z-0">
    <Spinner
      v-if="loading"
      class="mx-auto h-8 w-8"
    />
    <div v-else-if="!loading && data" class="space-y-8 bg-white">
      <div>
        <Breadcrumb class="text-primary">
          <BreadcrumbList>
            <BreadcrumbItem>
              <BreadcrumbLink
                :to="{ name: 'ProductSolution', params: { slug: data.solution.slug } }"
                class="text-xs font-medium"
              >
                {{ data.solution.name }}
              </BreadcrumbLink>
            </BreadcrumbItem>
            <BreadcrumbSeparator />

            <BreadcrumbItem>
              <BreadcrumbLink
                :to="{ name: 'ProductBrand', params: { slug: data.brand.slug } }"
                class="text-xs font-medium"
              >
                {{ data.brand.name }}
              </BreadcrumbLink>
            </BreadcrumbItem>
            <BreadcrumbSeparator />

            <BreadcrumbItem>
              <BreadcrumbPage class="text-xs !font-medium text-gray-1">{{ data.name }}</BreadcrumbPage>
            </BreadcrumbItem>
          </BreadcrumbList>
        </Breadcrumb>
      </div>
      <div class="space-y-12 md:space-y-16">
        <div class="flex flex-col md:flex-row gap-8 md:gap-16 md:items-center">
          <div class="w-full md:w-1/2 xl:w-120">
            <ProductGallery :images="data?.images" />
          </div>
          <div class="w-full md:w-1/2 space-y-6">
            <div class="space-y-3 md:space-y-4">
              <h1 class="font-extrabold text-xl md:text-[32px]">
                {{ data.name }}
              </h1>
              <p>{{ data.description }}</p>
            </div>
            <Button
              class="w-fit !px-3.5 pointer-events-auto"
              @click="goToContact"
            >
              Get a Quote
            </Button>
          </div>
        </div>
        <div class="border border-gray-4">
          <div
            v-if="tabs"
            :class="`grid grid-cols-${tabs.length} text-center text-xs md:text-base`"
          >
            <div
              v-for="tab in tabs"
              :key="tab.key"
              :class="[
                'group relative py-4 md:py-6 hover:font-medium hover:text-gray-1',
                {
                  'cursor-pointer': tabs.length > 1
                },
                activeTab === tab.key ? 'font-medium' : 'text-gray-3'
              ]"
              @click="activeTab = tab.key"
            >
              <p>{{ tab.label }}</p>
              <div
                :class="[
                  'absolute left-1/2 -translate-x-1/2 w-full bottom-0 h-0.5 md:h-1',
                  tabs.length === 1 ? 'bg-gray-5' : activeTab === tab.key ? 'bg-primary' : 'bg-gray-5 group-hover:bg-primary'
                ]"
              />
            </div>
          </div>
          <div
            v-if="showDownloadAlert && alertMessage"
            class="flex items-center gap-3 m-4 md:m-8 md:!mb-0 w-fit px-6 py-3 z-10 border border-amber-500 bg-amber-50 text-amber-500"
          >
            <div>
              <Info class="size-5"/>
            </div>
            <p class="font-medium">{{ alertMessage }}</p>
          </div>
          <div class="p-4 md:p-8">
            <div v-if="activeTab === 'details'" v-html="data.details" class="w-full prose prose-sm" />
            <div
              v-else-if="activeTab === 'media'"
              class="grid lg:grid-cols-2 xl:grid-cols-3 gap-6 md:gap-8 lg:gap-10"
            >
              <div
                v-for="(media, id) in data.medias"
                :key="id"
                class="flex flex-col gap-3"
              >
                <div class="aspect-video bg-gray-4">
                  <template v-if="media.type === 'image'">
                    <img
                      :src="`/storage/${media.image_path}`"
                      class="w-full object-cover object-center"
                    />
                  </template>
                  <template v-else-if="media.type === 'link'">
                    <iframe
                      v-if="isYoutube(media.url)"
                      class="w-full h-full object-cover object-center"
                      :src="getYouTubeEmbed(media.url)"
                      frameborder="0"
                      allow="fullscreen; encrypted-media"
                      allowfullscreen
                    ></iframe>
                    <iframe
                      v-else-if="isGoogleDrive(media.url)"
                      class="w-full h-full object-cover object-center"
                      :src="getGoogleDrivePreview(media.url)"
                      allow="fullscreen; encrypted-media"
                      allowfullscreen
                    ></iframe>
                    <video
                      v-else
                      playsinline
                      controls
                      class="w-full h-full object-cover object-center"
                    >
                      <source :src="media.url" type="video/mp4" />
                    </video>
                  </template>
                </div>
                <div
                  class="flex items-center gap-1 md:gap-1.5 md:text-lg cursor-pointer hover:underline"
                  @click="openPreview(media)"
                >
                  <p>{{ media.title }}</p>
                  <div>
                    <ArrowUpRight class="size-4 md:size-5 text-primary rotate-10" />
                  </div>
                </div>
              </div>
            </div>
            <div
              v-else-if="activeTab === 'downloads'"
              class="grid lg:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-8 lg:gap-10"
            >
              <div
                v-for="(file, index) in data.files"
                :key="index"
                class="border border-gray-4 py-4 md:py-10 space-y-2 text-center md:text-lg"
              >
                <p class="font-bold text-sm md:text-[22px]">
                  {{ file.custom_name ? file.custom_name : file.name }}
                </p>
                <p>{{ file.file_type }}</p>
                <div class="flex justify-center pt-2 md:pt-3">
                  <Button
                    rounded
                    class="gap-2 md:gap-4 w-fit !px-5 md:!px-12 !bg-gray-1 hover:!bg-secondary !font-light text-xs md:text-lg"
                    :class="downloadingLink === file.link ? 'pointer-events-none !bg-gray-4' : ''"
                    @click="downloadFile(file.link)"
                  >
                    Download

                    <Download
                      v-if="downloadingLink !== file.link"
                      class="size-4 md:size-5"
                    />

                    <Spinner
                      v-else
                      class="w-5 h-5"
                    />
                  </Button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-if="previewMedia">
          <Dialog v-model:open="isPreviewOpen">
            <DialogContent
              class="sm:!max-w-2xl !w-full px-8 py-12 overflow-hidden text-white bg-primary border-0"
              @escape-key-down="closePreview"
              @interact-outside.prevent
            >
              <DialogHeader>
                <DialogTitle>{{ previewMedia.title }}</DialogTitle>
                <DialogDescription class="sr-only">
                  Preview media dialog
                </DialogDescription>
              </DialogHeader>

              <div class="bg-gray-4 flex items-center justify-center aspect-video">
                <template v-if="previewMedia.type === 'image'">
                  <img
                    :src="`/storage/${previewMedia.image_path}`"
                    class="w-full object-cover object-center"
                  />
                </template>
                <template v-else-if="previewMedia.type === 'link'">
                  <iframe
                    v-if="isYoutube(previewMedia.url)"
                    class="w-full h-full object-cover object-center"
                    :src="getYouTubeEmbed(previewMedia.url)"
                    frameborder="0"
                    allow="fullscreen; encrypted-media"
                    allowfullscreen
                  ></iframe>
                  <iframe
                    v-else-if="isGoogleDrive(previewMedia.url)"
                    class="w-full h-full object-cover object-center"
                    :src="getGoogleDrivePreview(previewMedia.url)"
                    allow="fullscreen; encrypted-media"
                    allowfullscreen
                  ></iframe>
                  <video
                    v-else
                    playsinline
                    controls
                    class="w-full h-full object-cover object-center"
                  >
                    <source :src="previewMedia.url" type="video/mp4" />
                  </video>
                </template>
              </div>
            </DialogContent>
          </Dialog>
        </div>
      </div>
    </div>
    <img
      v-if="!loading"
      src="/public/assets/images/patterns/pattern-05.svg"
      class="absolute left-0 bottom-0 pointer-events-none -z-5 w-1/2 lg:w-1/3 -mx-6 md:-mx-28"
    />
  </div>
</template>
<script setup>
import { useRoute, useRouter } from "vue-router";
import { getDetails } from "@/services/product";
import { computed, ref, watch } from "vue";
import ProductGallery from "@/components/ui/ThumbsGallery.vue";
import Button from "@/components/ui/Button.vue";
import {
  Breadcrumb,
  BreadcrumbList,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbPage,
  BreadcrumbSeparator,
} from "@/components/ui/breadcrumb";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from '@/components/ui/dialog';
import { ArrowUpRight, Download, Info } from "lucide-vue-next";
import axios from "axios";
import Spinner from "@/components/ui/Spinner.vue";
import { getUrl, isYoutube, getYoutubeId, isGoogleDrive, getGoogleDrivePreview } from "@/utils/formatter";

const route = useRoute();
const router = useRouter();

const loading = ref(false);
const data = ref(null);
const activeTab = ref(null);
const downloadingLink = ref(null);
const showDownloadAlert = ref(false);
const alertMessage = ref("");
const countdown = ref(3);
const previewMedia = ref(null);
const isPreviewOpen = ref(false);

const hasDetails = computed(() => {
  const html = data.value?.details || ''
  const clean = html.replace(/<[^>]*>/g, '').trim()
  return clean.length > 0
});

const tabs = computed(() => {
  const t = [];

  if (hasDetails.value) {
    t.push({ key: 'details', label: 'Details' });
  }

  if (data.value?.medias.length > 0) {
    t.push({ key: 'media', label: 'Media' });
  }

  if (data.value?.files.length > 0) {
    t.push({ key: 'downloads', label: 'Downloads' });
  }

  return t;
});

async function fetchDetails() {
  loading.value = true;
	try {
    data.value = await getDetails(route.params.slug);
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

watch(
  () => route.params.slug,
  () => fetchDetails(),
  { immediate: true }
);

watch(tabs, (v) => {
  if (v.length > 0 && !activeTab.value) {
    activeTab.value = v[0].key;
  }
});

function openPreview(media) {
  previewMedia.value = media;
  isPreviewOpen.value = true;
}

function closePreview() {
  isPreviewOpen.value = false;
  previewMedia.value = null;
}

async function downloadFile(link) {
  downloadingLink.value = link;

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
    countdown.value = 3;
    showDownloadAlert.value = true;
    alertMessage.value = `Failed to download the file. Opening the original link in ${countdown.value}`;

    const interval = setInterval(() => {
    countdown.value--;

    if (countdown.value > 0) {
      alertMessage.value = `Failed to download the file. Opening the original link in ${countdown.value}`;
    } else {
      clearInterval(interval);
      showDownloadAlert.value = false;
      window.open(link, "_blank");
    }
  }, 1500);
  } finally {
    downloadingLink.value = null;
  }
}

function goToContact() {
  router.push({ name: "Contact" });
}

const getYouTubeEmbed = (url) => {
  const id = getYoutubeId(url);
  return `https://www.youtube.com/embed/${id}?modestbranding=1`;
};
</script>