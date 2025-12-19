<template>
  <div>
    <section
      class="-mx-6 md:-mx-28 h-full xl:aspect-[3/1] text-white pt-22 pb-11 md:pb-22 lg:py-30 bg-cover bg-center flex items-center justify-center bg-gray-4"
      style="background-image: url('/assets/images/team.png')"
    >
      <div class="flex flex-col items-center justify-center gap-3 md:gap-5 md:text-center px-6 xl:-mt-12 2xl:mt-0">
        <h1 class="text-2xl md:text-[40px] font-bold md:font-extrabold uppercase md:max-w-5xl drop-shadow-[2px_2px_4px_rgba(0,0,0,0.56)]">
          {{ hero.title }}
        </h1>
        <p class="text-sm md:text-base md:font-medium md:max-w-xl lg:max-w-4xl drop-shadow-[2px_2px_4px_rgba(0,0,0,0.56)]">
          {{ hero.description }}
        </p>
      </div>
    </section>
    <section v-if="loading" class="grid place-items-center lg:-translate-y-1/3 xl:-translate-y-1/2">
      <div class="bg-white py-8 md:pt-12 lg:p-10 lg:max-w-5xl lg:drop-shadow-xl lg:rounded-2xl w-full">
        <div class="grid lg:grid-cols-2 gap-6 lg:gap-10">
          <div v-for="i in 2" :key="i">
            <Skeleton class="w-full" height="120px" />
          </div>
        </div>
      </div>
    </section>
    <section
      v-else-if="!loading && items.length"
      class="bg-white text-sm py-8 md:pt-12 lg:p-10 lg:max-w-5xl lg:mx-auto lg:drop-shadow-xl lg:rounded-2xl lg:-translate-y-1/3 xl:-translate-y-1/2"
    >
      <div class="grid lg:grid-cols-2 gap-6 lg:gap-10">
        <div
          v-for="item in items"
          :key="item.title"
          class="flex items-start gap-4.5 lg:gap-5"
        >
          <img :src="item.icon" :alt="item.title" class="w-14 h-14 lg:w-18 lg:h-18 xl:w-20 xl:h-20"/>
          <div class="space-y-1 lg:space-y-2">
            <p class="font-bold text-base lg:text-xl">{{ item.title }}</p>
            <div v-html="item.text" />
          </div>
        </div>
      </div>
    </section>
    <section class="py-8 lg:pt-0 lg:pb-10 xl:-mt-6 space-y-6 lg:space-y-11 xl:space-y-15">
      <div class="flex flex-col items-start md:items-center justify-start md:justify-center text-primary space-y-3">
        <SectionTitle text="OUR VALUES" position="center" />
        <h1 class="font-extrabold text-2xl md:text-[32px]">
          Core Principles
        </h1>
      </div>
      <div class="hidden lg:block text-xs xl:text-sm">
        <div class="grid lg:grid-cols-5 items-center justify-center gap-4 text-center">
          <div
            v-for="(item, index) in values"
            :key="index"
            class="flex flex-col items-center space-y-1"
          >
            <p :class="index % 2 === 0 ? 'order-3' : 'order-1'">
              {{ item.text }}
            </p>
            <img
              :src="`/assets/images/values/desktop/${item.icon}`"
              class="w-full order-2"
              :alt="item.title"
            />
          </div>
        </div>
      </div>
      <div class="block lg:hidden text-xs">
        <div
          v-for="(item, index) in values"
          :key="index"
          :class="[
            'flex items-center gap-3 md:px-8',
            { '-mt-6 md:-mt-9': index !== 0 }
          ]"
        >
          <p :class="index % 2 === 0 ? 'order-3' : 'order-1 text-right'">
            {{ item.text }}
          </p>
          <img
            :src="`/assets/images/values/${item.icon}`"
            class="w-36 h-36 order-2"
            :alt="item.title"
          />
        </div>
      </div>
    </section>
    <section
      v-if="data?.services?.length"
      class="-mx-6 md:-mx-28 h-full px-6 md:px-28 pt-8 pb-16.5 md:pt-16 md:pb-24 space-y-10 md:space-y-16 bg-cover bg-center"
      style="background-image: url('/assets/images/structure-bg.png')"
    >
      <div class="text-white space-y-2 md:space-y-3">
        <SectionTitle text="BUSINESS STRUCTURE" class="md:-ml-10"/>
        <h1 class="font-extrabold text-2xl md:text-[32px]">
          The Epcon Ecosystem
        </h1>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 items-center justify-center gap-6 md:gap-10">
        <div
          v-for="(company, index) in data.services"
          :key="index"
          class="relative flex flex-col items-center space-y-4.5 md:space-y-4 bg-white pb-6.5 md:pb-8 h-full text-sm"
          :class="company.slug !== 'epcon-prima-guna' ? 'cursor-pointer' : ''"
          @click="company.slug !== 'epcon-prima-guna' && goToCompany(company.slug)"
        >
          <div
            v-if="company.slug === 'epcon-prima-guna'"
            class="absolute right-0 bg-gray-1 text-white px-2.5 py-1.5 font-semibold"
          >
            Holding Company
          </div>
          <img
            :src="company.image"
            :alt="company.name"
            class="object-cover object-center w-full aspect-[2/1]"
          />
          <div class="space-y-3.5 px-5.5">
            <img src="/public/assets/images/logo.png" alt="Logo" class="w-2/5 lg:w-1/2 xl:w-2/3" />
            <p class="font-bold text-lg">
              {{ company.name }}
            </p>
            <div class="space-y-4">
              <div
                v-for="(service, sIndex) in company.services"
                :key="sIndex"
                class="space-y-3"
              >
                <p class="font-medium text-base">
                  {{ service.title }}
                </p>
                <div
                  v-if="service?.subservices?.length"
                  class="space-y-3"
                >
                  <div
                    v-for="(sub, subIndex) in service.subservices"
                    :key="subIndex"
                    class="flex items-center gap-2.5"
                  >
                    <div>
                      <Check />
                    </div>
                    <p>{{ sub.title }}</p>
                  </div>
                </div>
              </div>
            </div>
            <div v-if="company.slug !== 'epcon-prima-guna'" class="pt-4">
              <Button
                transparent
                @click="goToCompany(company.slug)"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
    <div v-if="!loading">
      <JourneySection
        v-if="data?.journeys?.length"
        :data="data.journeys"
      />
      <ClientSection />
      <PartnerSection />
      <AchievementSection />
      <DocumentarySection />
    </div>
    <div v-else class="-mx-6 md:-mx-28">
      <Skeleton class="!h-82 md:!h-[320px] lg:!h-[500px] !rounded-none"/>
    </div>
    <div class="-mx-6 md:-mx-28">
      <ContactSection />
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import { getAboutUs } from "@/services/aboutUs";
import Check from "@/components/ui/icon/Check.vue";
import Button from "@/components/ui/Button.vue";
import ClientSection from "@/components/ClientSection.vue";
import PartnerSection from "@/components/PartnerSection.vue";
import Skeleton from "@/components/ui/Skeleton.vue";
import AchievementSection from "@/components/AchievementSection.vue";
import JourneySection from "@/components/JourneySection.vue";
import DocumentarySection from "@/components/DocumentarySection.vue";
import ContactSection from "@/components/ContactSection.vue";

const router = useRouter();
const loading = ref(false);
const hero = ref({
	title: 'Unified Expertise, Built on Experience',
	description: 'EPCON delivers integrated engineering solutions across MEP fit-outs, ELV and ICT system integration, and product supply. Since its founding in 1995, our team of experienced professionals has maintained a strong commitment to quality, safety, and efficiency, providing seamless solutions that meet the technical, operational, and economic needs of our clients. Through collaboration, innovation, and reliability, EPCON has become a trusted partner for corporations, institutions, and developers alike.'
});
const data = ref([]);
const items = ref([]);
const values = ref([
  {
    title: 'Enthusiasm',
    text: 'Bringing positive energy and passion to every task to inspire excellence in our work.',
    icon: 'enthusiasm.svg',
  },
  {
    title: 'Proactive',
    text: 'Taking initiative, anticipating needs, and delivering solutions before challenges arise.',
    icon: 'proactive.svg',
  },
  {
    title: 'Communication',
    text: 'Ensuring clarity, alignment, and collaboration through open, effective communication.',
    icon: 'communication.svg',
  },
  {
    title: 'Open-Minded',
    text: 'Embracing diverse ideas and perspectives to foster innovation and continuous growth.',
    icon: 'open-minded.svg',
  },
  {
    title: 'No Limit',
    text: 'Pushing boundaries, learning constantly, and striving for improvement without constraints.',
    icon: 'no-limit.svg',
  },
]);

async function fetchAboutUs() {
  loading.value = true;
	try {
    data.value = await getAboutUs();
    items.value = [
      {
        title: 'VISION',
        text: data.value.vision,
        icon: '/assets/icons/vision.svg'
      },
      {
        title: 'MISSION',
        text: data.value.mission,
        icon: '/assets/icons/mission.svg'
      }
    ]
  } catch (err) {
  } finally {
    loading.value = false
  }
}

function goToCompany(slug) {
	router.push({ name: "Company", params: { slug } });
}

onMounted(async () => {
	await fetchAboutUs();
});
</script>
