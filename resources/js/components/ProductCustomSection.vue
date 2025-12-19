<template>
  <section v-if="data?.length"
    class="flex flex-col gap-14 md:gap-20 xl:gap-24 mx-auto px-6 md:px-28 py-12 md:py-16 bg-white">
    <div v-for="section in data" :key="section.id">
      <Type1 v-if="section.type === 1" :content="section.content" />
      <Type2 v-if="section.type === 2" :content="section.content" />
      <Type3 v-if="section.type === 3" :content="section.content" />
      <Type4 v-if="section.type === 4" :content="section.content" />
      <Type5 v-if="section.type === 5" :content="section.content" />
    </div>
  </section>
</template>

<script setup>
import Type1 from './ui/template/Type1.vue';
import Type2 from './ui/template/Type2.vue';
import Type3 from './ui/template/Type3.vue';
import Type4 from './ui/template/Type4.vue';
import Type5 from './ui/template/Type5.vue';

const props = defineProps({
  data: Array,
});
</script>
