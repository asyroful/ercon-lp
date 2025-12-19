<template>
  <nav class="isolate inline-flex -space-x-px rounded-md text-xs" aria-label="Pagination">
    <!-- PREV -->
    <button
      @click="goTo(page - 1)"
      :disabled="page === 1"
      class="relative inline-flex items-center rounded-l-md px-4 py-2 disabled:text-gray-3 disabled:cursor-not-allowed cursor-pointer"
      :class="outline ? 'border border-[#D5D5D5] hover:bg-gray-5 disabled:bg-[#F5F5F5]' : 'hover:text-secondary'"
    >
      Prev
    </button>

    <button
      v-if="pagesToShow.start > 1"
      @click="goTo(pagesToShow.start - blockSize)"
      class="relative inline-flex items-center justify-center w-10 h-10 cursor-pointer"
      :class="outline ? 'border border-[#D5D5D5] hover:bg-[#001639] hover:text-white' : 'hover:border hover:border-[#001639] hover:bg-white hover:text-[#001639]'"
    >
      ...
    </button>

    <!-- NUMBERS -->
    <button
      v-for="p in Array.from({ length: pagesToShow.end - pagesToShow.start + 1 }, (_, i) => pagesToShow.start + i)"
      :key="p"
      @click="goTo(p)"
      :class="[
        'relative inline-flex items-center justify-center w-10 h-10 cursor-pointer',
        outline ? 'border border-[#D5D5D5] hover:bg-[#001639] hover:text-white' : 'hover:border hover:border-[#001639] hover:bg-white hover:text-[#001639]',
        p === page
          ? (outline
              ? 'bg-[#001639] font-semibold text-white'
              : 'border border-[#001639] bg-white text-[#001639] font-semibold'
            )
          : ''
      ]"
    >
      {{ p }}
    </button>

    <button
      v-if="pagesToShow.end < lastPage"
      @click="goTo(pagesToShow.end + 1)"
      class="relative inline-flex items-center justify-center w-10 h-10 cursor-pointer"
      :class="outline ? 'border border-[#D5D5D5] hover:bg-[#001639] hover:text-white' : 'hover:border hover:border-[#001639] hover:bg-white hover:text-[#001639]'"
    >
      ...
    </button>

    <!-- NEXT -->
    <button
      @click="goTo(page + 1)"
      :disabled="page === lastPage"
      class="relative inline-flex items-center rounded-r-md px-4 py-2 disabled:text-gray-3 disabled:cursor-not-allowed cursor-pointer"
      :class="outline ? 'border border-[#D5D5D5] hover:bg-gray-5 disabled:bg-[#F5F5F5]' : 'hover:text-secondary'"
    >
      Next
    </button>
  </nav>
</template>
<script setup>
import { computed } from 'vue';

const props = defineProps({
  page: Number,
  lastPage: Number,
  outline: {
    type: Boolean,
    default: true
  }
});

const emit = defineEmits(["change"]);

function goTo(p) {
  if (p < 1 || p > props.lastPage) return;
  emit("change", p);
}

const blockSize = 3;

const pagesToShow = computed(() => {
  const block = Math.ceil(props.page / blockSize);
  const start = (block - 1) * blockSize + 1;
  const end = Math.min(block * blockSize, props.lastPage);

  return { start, end, block };
});
</script>
