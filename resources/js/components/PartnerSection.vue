<template>
  <section
    v-if="partners?.length"
    class="py-8 md:py-14 space-y-6 lg:space-y-14"
  >
    <div
      :class="[
        'text-primary space-y-2 md:space-y-3',
        position === 'center' ? 'flex flex-col items-start md:items-center justify-start md:justify-center' : ''
      ]"
    >
      <SectionTitle
        text="STRATEGIC PARTNERS"
        :position="position === 'center' ? 'center' : 'left'"
        :class="{ 'md:-ml-10': position !== 'center' }"
      />
      <h1 class="font-extrabold text-2xl md:text-[32px]">
        Commited to Excellence
      </h1>
    </div>
    <div
      :class="[
        'gap-5.5 md:gap-x-10 md:gap-y-8 text-center',
        partners.length < 4 ? 'grid grid-cols-2 md:flex md:flex-row items-center justify-center' : 'grid grid-cols-2 md:grid-cols-4'
      ]"
    >
      <div
        v-for="(partner, index) in partners"
        :key="index"
        class="flex flex-col items-center gap-1 w-full"
      >
        <img
          :src="partner.logo"
          class="w-43 md:w-55 xl:w-68.5 aspect-[2/1] object-contain"
          alt="Partner Logo"
        />
        <p
          v-if="partner.description"
          class="text-[11px] lg:text-sm text-gray-2"
        >
          {{ partner.description }}
        </p>
      </div>
    </div>
  </section>
</template>
<script setup>
import { ref, watch } from "vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import { getPartners } from "@/services/aboutUs";
import { useRoute } from 'vue-router';

defineProps({
  position: {
    type: String,
    required: false,
    default: 'center'
  },
});

const route = useRoute();

const loading = ref(false);
const partners = ref([]);

async function fetchPartners() {
  loading.value = true;
	try {
    partners.value = await getPartners(route.params.slug);
	} catch (err) {
	} finally {
    loading.value = false;
  }
}

watch(
  () => route.params.slug,
  () => fetchPartners(),
  { immediate: true }
);
</script>
