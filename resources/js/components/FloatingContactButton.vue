<template>
  <a
    v-if="isVisible"
    href="https://epcon.taplink.id/"
    target="_blank"
    class="fixed bottom-6 right-6 z-40 flex items-center justify-center w-14 h-14 bg-secondary text-white rounded-full shadow-lg hover:scale-110 transition-all duration-300"
    aria-label="Contact Us"
  >
    <Phone class="w-6 h-6" />
  </a>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { Phone } from 'lucide-vue-next';

const route = useRoute();

const isVisible = computed(() => {
  return ['Home', 'Contact'].includes(route.name);
});
</script>
