<template>
  <div
    v-if="position === 'left'"
    class="flex items-center gap-2 lg:gap-5"
  >
    <span class="h-px w-6 lg:w-[56px] bg-current" />
    <span class="font-medium text-xs md:text-sm">{{ text }}</span>
  </div>
  <div v-else>
    <div class="relative w-full hidden md:flex items-center">
      <div class="relative inline-flex items-center justify-center">
        <span class="font-medium text-xs md:text-sm">{{ text }}</span>
        <span class="absolute right-full mr-2 lg:mr-5 h-px w-6 lg:w-[56px] bg-current" />
      </div>
    </div>

    <div class="md:hidden flex items-center gap-2 lg:gap-5">
      <span class="h-px w-6 lg:w-[56px] bg-current" />
      <span class="font-medium text-xs md:text-sm">{{ text }}</span>
    </div>
  </div>
</template>
<script setup>
defineProps({
  text: {
    type: String,
    required: true,
  },
  position: {
    type: String,
    required: false,
    default: 'left'
  },
})
</script>
