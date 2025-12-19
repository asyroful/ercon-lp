<template>
  <section
    v-if="achievements?.length"
    class="bg-gray-5 -mx-6 md:-mx-28 h-full px-6 md:px-28 pt-8 pb-10 md:pt-14 md:pb-16 xl:pb-26 space-y-6 lg:space-y-14"
  >
    <div class="flex flex-col items-start md:items-center justify-start md:justify-center text-primary space-y-2 md:space-y-3">
      <SectionTitle text="COMPLIANCE & ACHIEVEMENTS" position="center" />
      <h1 class="font-extrabold text-2xl md:text-[32px]">
        Upholding Standards, Celebrating Milestones
      </h1>
    </div>
    <div
      :class="[
        'gap-x-6 gap-y-5.5 md:gap-x-10 md:gap-y-8',
        achievements.length < 4 ? 'grid grid-cols-2 md:flex md:flex-row items-start justify-start md:items-center md:justify-center' : 'grid grid-cols-2 md:grid-cols-4'
      ]"
    >
      <div
        v-for="(achievement, index) in achievements"
        :key="index"
        class="flex flex-col items-left md:items-center gap-2 md:gap-4 w-full"
      >
        <img
          :src="achievement.image"
          class="w-43 md:w-68 aspect-square object-contain"
          alt="Achievement Image"
        />
        <p
          v-if="achievement.title"
          class="font-semibold text-[11px] lg:text-sm text-gray-1 text-center"
        >
          {{ achievement.title }}
        </p>
      </div>
    </div>
  </section>
</template>
<script setup>
import { ref, watch } from "vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import { getAchievements } from "@/services/aboutUs";
import { useRoute } from 'vue-router';

const route = useRoute();

const loading = ref(false);
const achievements = ref([]);

async function fetchAchievements() {
  loading.value = true;
	try {
    achievements.value = await getAchievements(route.params.slug);
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

watch(
  () => route.params.slug,
  () => fetchAchievements(),
  { immediate: true }
);
</script>
