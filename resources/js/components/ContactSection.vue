<template>
  <section class="w-full text-white">
    <div class="hidden md:block">
      <div
        class="flex flex-col px-28 gap-8 bg-cover bg-center py-14 lg:py-20 xl:py-24"
        style="background-image: url('/assets/images/customer-service-bg.png')"
      >
        <p class="font-semibold text-[32px]">
          Let's Discuss <br />
          Your Next Project
        </p>
        <Button
          outline
          class="w-fit !px-3.5"
          @click="goToContact"
        >
          Get in Touch
        </Button>
      </div>
    </div>

    <div
      class="md:hidden relative w-full h-64 bg-cover bg-center"
      style="background-image: url('/assets/images/customer-service.png');"
    >
      <div class="absolute inset-0 bg-gradient-to-b from-black/20 to-black"></div>
      <div class="absolute bottom-0 left-0 px-6 py-8 space-y-4">
        <p class="font-semibold text-xl">
          Let's Discuss <br />
          Your Next Project
        </p>
        <Button
          outline
          class="w-fit !px-3.5"
          @click="goToContact"
        >
          Get in Touch
        </Button>
      </div>
    </div>
  </section>
</template>
<script setup>
import { useRouter } from "vue-router";
import Button from "@/components/ui/Button.vue";

const router = useRouter();

function goToContact() {
  router.push({ name: "Contact" });
}
</script>
