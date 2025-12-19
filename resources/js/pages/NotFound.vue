<template>
  <div class="-mx-6 md:-mx-28 h-[500px] md:h-[900px] xl:h-screen bg-cover bg-center bg-[url('/assets/images/404.png')]">
    <div
      class="px-6 py-16 xl:py-8 max-w-sm sm:max-w-xl flex flex-col items-center justify-center text-center mx-auto gap-2 md:gap-4">
      <div>
        <h1 class="font-semibold text-[64px] md:text-[180px]">404</h1>
        <h2 class="font-medium text-[20px] md:text-[32px] -mt-2 md:-mt-10">Page Not Found</h2>
      </div>
      <p class="text-xs md:text-base">{{ description }}</p>
      <div
        class="flex items-center gap-4 font-medium md:font-semibold text-sm md:text-lg pt-3 cursor-pointer"
        @click="goToHome"
      >
        <ArrowLeft />
        <p>Back to Home</p>
      </div>
    </div>
  </div>
</template>
<script setup>
import { router } from '@/router';
import { ArrowLeft } from 'lucide-vue-next';
import { ref } from 'vue';

const description = ref('The page you’re looking for isn’t available at the moment. It may have been removed, the link might be outdated, or the address was entered incorrectly.');

function goToHome() {
  router.push('/');
}
</script>
