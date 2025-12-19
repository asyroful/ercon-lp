<template>
  <div class="flex flex-col gap-12 items-center justify-center pt-16 pb-8 text-center">
    <div class="relative">
      <div class="absolute inset-0 scale-180 rotate-12 rounded-xl border border-[#D4D4D4]/40"></div>

      <div class="relative flex items-center justify-center w-16 h-16 rounded-xl border border-[#D4D4D4]">
        <component :is="IconComponent" class="size-8" />
      </div>
    </div>

    <div class="space-y-2">
      <p class="text-lg font-semibold">
        {{ title }}
      </p>
      <p class="text-sm">
        {{ description}}
      </p>
    </div>
  </div>
</template>
<script setup>
import * as lucideIcons from "lucide-vue-next";

const props = defineProps({
  icon: {
    type: String,
    required: true,
  },
  title: {
    type: String,
    required: true,
  },
  description: {
    type: String,
    required: true,
  },
});

const IconComponent = lucideIcons[props.icon];
</script>
