<template>
  <div
    v-if="content"
    class="flex flex-col-reverse xl:grid xl:grid-cols-2 gap-4 md:gap-6 xl:gap-14 items-center text-center xl:text-right"
    :class="[
      content?.images?.length === 1 ? '' : 'gap-8 md:gap-6',
      !(content?.subtitle || content?.title || hasDescription || content?.button?.type) && content?.images?.length === 1
        ? '!grid-cols-1 !gap-0'
        : ''
    ]"
  >
    <div class="flex flex-col gap-2 xl:gap-4">
      <p v-if="content?.subtitle" class="font-semibold text-base md:text-xl">
        {{ content.subtitle }}
      </p>
      <h2 v-if="content?.title" class="text-xl md:text-[32px] font-bold">
        {{ content.title }}
      </h2>

      <div
        v-if="hasDescription"
        class="text-sm md:text-base prose prose-sm max-w-none pt-1 xl:pt-0"
        v-html="content.description"
      ></div>

      <div v-if="content?.button?.type" class="pt-6 xl:pt-4">
        <Button v-if="content.button.type === 'internal'" class="w-fit md:!px-5" @click="handleClickButton(content.button.target)">
          {{ content.button.title ? content.button.title : 'Read More' }}
        </Button>
        <a
          v-else-if="content.button.type === 'external'"
          :href="content.button.url"
          target="_blank"
          rel="noopener noreferrer"
        >
          <Button class="w-fit md:!px-5">
            {{ content.button.title ? content.button.title : 'Read More' }}
          </Button>
        </a>
      </div>
    </div>
    
    <div :class="[
      'w-full',
      content?.images?.length === 1 ? '' : 'grid grid-cols-2 gap-6 xl:gap-10'
    ]">
      <template v-if="content?.images">
        <div
          v-for="(image, index) in content.images"
          :key="index"
          class="relative overflow-hidden"
        >
          <img
            :src="`/storage/${image}`"
            :alt="content.title"
            class="w-full h-full object-cover object-center"
            :class="[
              content.images.length === 1 ? 'aspect-[4/3] md:aspect-[3/2]' : 'aspect-[3/4] md:aspect-[2/3]',
              content.images.length === 1 ? 'xl:max-h-120' : ''
            ]"
          />
        </div>
      </template>
    </div>
  </div>
</template>
<script setup>
import { computed } from 'vue';
import Button from '../Button.vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const props = defineProps({
  content: Object,
})

const hasDescription = computed(() => {
  const html = props.content?.description || ''
  const clean = html.replace(/<[^>]*>/g, '').trim()
  return clean.length > 0
});

function handleClickButton(route) {
  router.push(route);
}
</script>
