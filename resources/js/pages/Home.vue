<template>
  <div class="-mx-6 md:-mx-28">
    <section class="relative w-full overflow-hidden text-white text-center">
      <Swiper
        class="aspect-[5/4] md:aspect-[16/9] lg:aspect-[12/5] xl:aspect-[3/1] object-cover object-center h-full bg-primary"
        :modules="[EffectFade, Pagination, Navigation]"
				effect="fade"
				:loop="true"
				:navigation="{
					nextEl: '.swiper-button-next-custom',
					prevEl: '.swiper-button-prev-custom'
				}"
        :pagination="{ clickable: true }"
      >
        <SwiperSlide v-for="(item, index) in data.backgrounds" :key="index">
          <template v-if="item.type === 'image'">
            <img :src="`/storage/${item.path}`" class="w-full h-full object-cover object-center" />
          </template>

           <template v-else-if="item.type === 'video'">
            <video
              autoplay
              muted
              loop
              playsinline
              class="w-full h-full object-cover object-center"
            >
              <source :src="`/storage/${item.path}`" type="video/mp4" />
            </video>
          </template>

          <template v-else-if="item.type === 'link'">
            <iframe
              v-if="isYoutube(item.url)"
              class="w-full h-full object-cover object-center pointer-events-none"
              :src="getYouTubeEmbed(item.url)"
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
              <source :src="item.url" type="video/mp4" />
            </video>
          </template>
        </SwiperSlide>

        <!-- Left Navigation -->
        <div class="hidden md:flex absolute inset-y-0 left-0 w-50 z-10 items-center justify-center group/left cursor-pointer">
          <button class="p-2 swiper-button-prev-custom text-white cursor-pointer opacity-0 group-hover/left:opacity-100 transition-opacity duration-300">
            <ChevronLeft class="size-20" />
          </button>
        </div>

        <!-- Right Navigation  -->
        <div class="hidden md:flex absolute inset-y-0 right-0 w-50 z-10 items-center justify-center group/right cursor-pointer">
          <button class="p-2 swiper-button-next-custom text-white cursor-pointer opacity-0 group-hover/right:opacity-100 transition-opacity duration-300">
            <ChevronRight class="size-20" />
          </button>
        </div>
      </Swiper>

      <div class="absolute inset-0 z-10 bg-black/10 flex flex-col items-center justify-center px-6 gap-7 md:gap-10 pointer-events-none">
        <div class="flex flex-col items-center justify-center gap-3 md:gap-5">
          <h1 class="text-2xl md:text-[40px] font-bold md:font-extrabold uppercase md:max-w-5xl drop-shadow-[2px_2px_4px_rgba(0,0,0,0.56)]">
            {{ hero.title }}
          </h1>
          <p class="text-sm md:text-xl md:font-semibold md:max-w-xl drop-shadow-[2px_2px_4px_rgba(0,0,0,0.56)]">
            {{ hero.description }}
          </p>
        </div>
        <div class="flex gap-8">
          <Button
            class="w-fit !px-3.5 pointer-events-auto"
            @click="goToServices"
          >
            Our Services
          </Button>
          <Button
            outline
            class="w-fit !px-3.5 pointer-events-auto"
            @click="goToContact"
          >
            Get in Touch
          </Button>
        </div>
      </div>
    </section>
    <section class="relative px-6 md:px-28 py-11 md:py-14 xl:py-22">
      <img
        src="/public/assets/images/patterns/pattern-01.svg"
        class="absolute right-0 top-6 w-16 hidden md:block md:w-20 xl:w-28 pointer-events-none"
      />
      <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div class="grid w-full md:w-1/2 px-6 md:px-8 md:max-h-[380px]">
          <Skeleton v-if="!loadedImage" class="!h-50 lg:!h-36 xl:!h-[250px] w-full md:w-5/6" />

          <img
            v-show="loadedImage"
            :key="activePair[0]"
            :src="activePair[0]"
            @load="loadedImage = true"
            class="md:-translate-x-8 w-5/6 md:w-2/3 md:h-50 lg:h-36 xl:h-[250px] md:aspect-[16/9] about-us-image"
          />
          <img
            v-show="loadedImage"
            :key="activePair[1]"
            :src="activePair[1]"
            @load="loadedImage = true"
            class="translate-x-1/5 -translate-y-1/3 md:-translate-y-1/2 w-5/6 md:w-2/3 md:h-50 lg:h-36 xl:h-[250px] md:aspect-[16/9] about-us-image"
          />
        </div>

        <div v-if="!loadedImage" class="w-full md:w-1/2 flex flex-col gap-4 md:gap-6 pt-12 md:pt-0">
          <Skeleton height="30px" class="w-1/3" />
          <Skeleton height="60px" />
          <Skeleton height="50px" />
        </div>
        <div 
          v-show="loadedImage"
          class="text-primary w-full md:w-1/2 text-left space-y-3"
        >
          <SectionTitle text="ABOUT US"/>
          <div
            v-if="servicesData?.[0]?.services?.length"
            class="space-y-4"
          >
            <h1 class="font-extrabold text-2xl md:text-[32px]">
              {{ servicesData[0].services[0].title }}
            </h1>
            <p class="text-sm !text-gray-2">
              {{ servicesData[0].services[0].description }}
            </p>
          </div>
          <div class="pt-1 md:pt-5">
            <Button
              transparent
              @click="goToAboutUs"
            />
          </div>
        </div>
      </div>
    </section>
		<section class="px-6 md:px-28 pt-4 pb-12 md:py-11">
			<Swiper
				v-if="!loading"
        :modules="[Autoplay, Navigation, Grid]"
    		:breakpoints="{
					0: {
						slidesPerView: 3,
						spaceBetween: 24,
						grid: { rows: 2, fill: 'row' },
						loop: false
					},
					768: {
						slidesPerView: 8,
						spaceBetween: 16,
						grid: { rows: 1 },
						loop: true
					},
					1280: {
						slidesPerView: 12,
						spaceBetween: 20,
						grid: { rows: 1 },
						loop: true
					},
				}"
				:autoplay="{
					delay: 2500,
					disableOnInteraction: false,
				}"
				:centeredSlides="true"
        :centeredSlidesBounds="true"
				:navigation="{
					nextEl: '.swiper-button-next-client',
					prevEl: '.swiper-button-prev-client'
				}"
      >
        <SwiperSlide v-for="(client, index) in clients" :key="index">
          <img :src="client" class="w-26 md:w-40.5 aspect-[3/2] object-contain" alt="Client Logo" />
        </SwiperSlide>
				<div class="text-gray-1">
					<div class="swiper-button-prev-client absolute z-10 top-1/2 left-0 -translate-y-1/2 cursor-pointer bg-white rounded-full p-px hover:text-secondary">
						<ChevronLeft />
					</div>

					<div class="swiper-button-next-client absolute z-10 top-1/2 right-0 -translate-y-1/2 cursor-pointer bg-white rounded-full p-px hover:text-secondary">
						<ChevronRight />
					</div>
				</div>
      </Swiper>
			<div v-else class="grid grid-cols-3 md:grid-cols-6 gap-4 md:gap-6">
				<div
					v-for="n in 6"
					:key="n"
				>
					<Skeleton height="60px"/>
				</div>
			</div>
		</section>
    <div v-if="!loading">
      <section v-if="filteredServices?.length" class="pt-6 md:pt-14 lg:pt-16 space-y-8 lg:space-y-10">
        <div class="flex flex-col items-start md:items-center justify-start md:justify-center px-6 md:px-0 text-primary space-y-3">
          <SectionTitle text="OUR SERVICES" position="center" />
          <h1 class="font-extrabold text-2xl md:text-[32px]">
            We Provide Engineering Excellence
          </h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 text-white">
          <div
            v-for="(item, index) in filteredServices"
            :key="index"
            :style="{ backgroundImage: `url(${item.image})` }"
            class="group relative w-full md:h-80 aspect-[16/9] overflow-hidden"
          >
            <img
              :src="item.image"
              class="w-full h-full object-cover object-center transition-transform duration-400 group-hover:scale-125"
            />
            <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-all duration-400" />
            <div class="absolute inset-0 flex flex-col items-center justify-center px-6 md:px-12 space-y-8">
              <div
                v-if="item.services"
                class="text-center font-semibold space-y-3"
              >
                <p class="text-sm">
                  {{ item.name }}
                </p>
                <p class="uppercase text-[22px] md:text-2xl">
                  {{ item.services[0].title }}
                </p>
              </div>
              <Button
                transparent
                class="!text-white"
                @click="goToSubCompany(item.slug)"
              />
            </div>
          </div>
        </div>
      </section>
      <section
        v-if="data.projects?.length"
        class="relative px-6 md:px-28 py-10 lg:py-15 bg-gray-5 text-sm"
      >
        <div class="hidden lg:block absolute bottom-0 right-0 w-[35%] h-[60%] bg-primary z-0" />
        <div class="flex flex-col lg:flex-row items-center gap-4 lg:gap-10">
          <div class="w-full lg:w-1/2 space-y-2">
            <h1 class="uppercase text-primary font-medium text-xs md:text-sm">
              Projects That Define Our Standard
            </h1>
            <p class="font-bold text-xl lg:text-[40px]">
              {{ data.projects[activeIndex].name }}
            </p>
            <div class="hidden lg:block space-y-8">
              <p class="text-gray-2 line-clamp-8">
                {{ data.projects[activeIndex].summary }}
              </p>
              <Button
                transparent
                title="View Details"
                @click="goToProject(data.projects[activeIndex].id)"
              />
            </div>
          </div>
          <div class="w-full lg:w-1/2">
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
                v-for="(project, index) in data.projects"
                :key="index"
              >
                <img
                  :src="project.image || '/assets/images/no-image.svg'"
                  class="aspect-[3/2] max-h-72 lg:max-h-82 2xl:max-h-96 w-full object-cover object-center"
                  :alt="project.name"
                />
              </SwiperSlide>
              <div class="text-white">
                <div class="swiper-button-prev-project nav-project absolute top-1/2 left-5 lg:top-auto lg:left-auto lg:bottom-6 lg:right-30 -translate-y-1/2 hover:text-secondary">
                  <ChevronLeft />
                </div>

                <div class="swiper-button-next-project nav-project absolute top-1/2 right-5 lg:top-auto lg:bottom-6 lg:right-8 -translate-y-1/2 hover:text-secondary">
                  <ChevronRight />
                </div>
              </div>
            </Swiper>
          </div>
          <div class="lg:hidden space-y-6">
            <p class="text-gray-2 line-clamp-6">
              {{ data.projects[activeIndex].summary }}
            </p>
            <Button
              transparent
              title="View Details"
              @click="goToProject(data.projects[activeIndex].id)"
            />
          </div>
        </div>
      </section>
      <section
        v-if="productSolutions?.length"
        class="relative px-6 md:px-28 py-10 md:py-15 xl:py-20 space-y-6 lg:space-y-11"
      >
        <img
          src="/public/assets/images/patterns/pattern-02.svg"
          class="absolute left-0 top-6 w-16 hidden md:block md:w-20 xl:w-28 pointer-events-none"
        />
        <div class="hidden lg:block absolute bg-primary w-[35%] h-[4%] right-0 top-0" />
        <div class="flex flex-col items-start md:items-center justify-start md:justify-center text-primary space-y-3">
          <SectionTitle text="OUR PRODUCTS" position="center" />
          <h1 class="font-extrabold text-2xl md:text-[32px] max-w-md md:text-center">
            One-Stop Solution For Modern Building Systems
          </h1>
        </div>
        <Swiper
          :modules="[Autoplay, Pagination]"
          :spaceBetween="48"
          :autoplay="{
            delay: 3000,
            disableOnInteraction: false
          }"
          :breakpoints="{
            0: {
              slidesPerView: 1,
            },
            768: {
              slidesPerView: 2,
            },
            1024: {
              slidesPerView: 2.5,
            },
            1280: {
              slidesPerView: 3.5,
            },
          }"
        >
          <SwiperSlide
            v-for="(solution, index) in productSolutions"
            :key="index"
            class="space-y-3"
          >
            <div class="text-base">
              <img
                :src="solution.image"
                class="aspect-[3/2] w-full object-cover object-center"
                :alt="solution.name"
              />
              <div class="bg-primary text-white py-2.5 px-3.5 font-semibold">
                {{ solution.name }}
              </div>
            </div>
            <div class="text-sm text-gray-2 line-clamp-3">
              {{ stripHtml(solution.description) }}
            </div>
            <div class="pt-2">
              <Button
                transparent
                title="Details"
                class="!text-xs"
                @click="goToProductSolution(solution.slug)"
              />
            </div>
          </SwiperSlide>
        </Swiper>
      </section>
    </div>
    <div v-else>
      <Skeleton class="!h-82 md:!h-[320px] lg:!h-[500px] !rounded-none"/>
    </div>
    <ContactSection />
  </div>
</template>
<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";
import { useRouter } from "vue-router";
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, EffectFade, Pagination, Navigation, Grid } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/pagination';
import 'swiper/css/navigation';
import 'swiper/css/grid';
import { getHomeData } from "@/services/home";
import { getClients } from "@/services/aboutUs";
import { getAllServices } from "@/services/service";
import { isYoutube, getYoutubeId, stripHtml } from "@/utils/formatter";
import Button from "@/components/ui/Button.vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import ContactSection from "@/components/ContactSection.vue";
import { ChevronLeft, ChevronRight } from "lucide-vue-next";
import Skeleton from "@/components/ui/Skeleton.vue";
import { useProductStore } from "@/stores/product";

const router = useRouter();
const productStore = useProductStore();

const hero = ref({
  title: 'PROVIDING THE MOST COMPREHENSIVE ENGINEERING SERVICES',
  description: 'Delivering optimal solutions through technical excellence and cost efficiency.'
});
const loading = ref(false);
const loadedImage = ref(false)
const data = ref([]);
const images = ref([]);
const index = ref(0);
const servicesData = ref([]);
const clients = ref([]);
let interval = null;

const productSolutions = computed(() => productStore.solutions);

async function fetchHomeData() {
	try {
    data.value = await getHomeData();
    images.value = data.value.company_images;
	} catch (err) {
	}
}

async function fetchServices() {
	try {
		servicesData.value = await getAllServices();
	} catch (err) {
	}
}

async function fetchClients() {
	try {
    clients.value = await getClients();
	} catch (err) {
	}
}

const filteredServices = computed(() =>
  servicesData.value?.filter((item) => item.slug !== 'epcon-prima-guna')
);

const getYouTubeEmbed = (url) => {
  const id = getYoutubeId(url);
  return `https://www.youtube.com/embed/${id}?autoplay=1&mute=1&loop=1&playlist=${id}&controls=0&modestbranding=1`;
};

const activeIndex = ref(0);

const onSlideChange = (swiper) => {
  activeIndex.value = swiper.realIndex
};

function goToServices() {
  router.push({ name: "Services" });
}

function goToContact() {
  router.push({ name: "Contact" });
}

function goToAboutUs() {
	router.push({ name: "AboutUs" });
}

function goToSubCompany(slug) {
	router.push({ name: "Company", params: { slug } });
}

function goToProject(id) {
	router.push({ name: "ProjectDetail", params: { id } });
}

function goToProductSolution(slug) {
	router.push({ name: "ProductSolution", params: { slug } });
}

const activePair = computed(() => {
  const start = index.value * 2;
  return [images.value[start], images.value[start + 1]];
});

onMounted(async () => {
  loading.value = true;

  try {
    await fetchHomeData();
    if (images.value.length) {
      interval = setInterval(() => {
        index.value = (index.value + 1) % Math.ceil(images.value.length / 2);
      }, 5000);
    }

    await Promise.all([
      fetchServices(),
      fetchClients(),
    ]);
  } finally {
    loading.value = false;
  }
});

onUnmounted(() => {
  clearInterval(interval);
});
</script>
<style scoped>
:deep(.swiper-pagination-bullet) {
  background: #949494;
  opacity: 1;
}

:deep(.swiper-pagination-bullet-active) {
  background: #FFFFFF;
}

.about-us-image {
  @apply aspect-[2/1] object-cover object-center;
}

.nav-project {
  @apply z-10 cursor-pointer bg-[#353535] rounded-full p-[4px];
}
</style>
