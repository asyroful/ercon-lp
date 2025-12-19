<template>
  <div
    class="bg-gray-4 rounded-md animate-pulse"
    :style="`max-width: ${props.maxWidth}; height: ${props.height};`"
  ></div>
</template>
<script setup>
  const props = defineProps({
    maxWidth: {type: String, default: '100%'},
    height: { type: String, default: '100px' }
  });
</script>
