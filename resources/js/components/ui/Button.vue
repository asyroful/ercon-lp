<template>
  <button
    :type="type"
    :class="[
      'bg-secondary hover:bg-gray-1 font-medium rounded-lg text-white px-12 py-2 cursor-pointer text-sm md:text-base transition-colors duration-700',
      {
        '!rounded-full w-30 h-10 flex items-center justify-center font-semibold': rounded,
        'bg-transparent hover:bg-white border border-white hover:text-black transition-colors duration-700': outline,
        '!bg-transparent !text-secondary font-semibold text-xs md:text-sm !px-0 !py-0': transparent
      }
    ]"
    v-bind="attrs"
  >
    <slot />
    <div
      v-if="transparent"
      class="flex items-center gap-1 group"
    >
      <p>{{ title }}</p>
      <div class="duration-700 group-hover:translate-x-3">
        <ChevronRight class="size-4 md:size-5" />
      </div>
    </div>
  </button>
</template>
<script setup>
import { ChevronRight } from 'lucide-vue-next';
import { useAttrs } from 'vue'

defineProps({
  type: {
    type: String,
    default: 'button',
  },
  rounded: {
    type: Boolean,
    default: false,
  },
  outline: {
    type: Boolean,
    default: false,
  },
  transparent: {
    type: Boolean,
    default: false,
  },
  title:  {
    type: String,
    default: 'Learn More',
  },
})

const attrs = useAttrs()
</script>