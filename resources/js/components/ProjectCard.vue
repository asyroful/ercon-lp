<template>
  <div
    class="group cursor-pointer"
    :class="square ? 'space-y-3' : 'space-y-4'"
    @click="goToProjectDetail(data.id)"
  >
    <img
      :src="data.image || '/assets/images/no-image.svg'"
      class="w-full object-cover object-center group-hover:opacity-80"
      :class="square ? 'aspect-square' : 'aspect-[16/9]'"
      alt="Project Image"
    />
    <div
      class="space-y-3"
      :class="square ? 'text-xs md:text-sm' : 'text-sm'"
    >
      <div class="space-y-1">
        <div class="text-gray-3 flex items-center gap-1 md:gap-2">
          <div>
            <Map
              class="w-4 h-4 md:w-5 md:h-5"
            />
          </div>
          <p class="font-medium">
            {{ data.location }}
          </p>
        </div>
        <p
          class="font-bold group-hover:text-primary pt-1"
          :class="square ? 'text-sm md:text-xl' : 'text-xl'"
        >
          {{ data.name }}
        </p>
        <p>{{ data.scale }}</p>
      </div>
      <p v-if="data.summary && !hideSummary" class="text-gray-2 line-clamp-5">
        {{ data.summary }}
      </p>
    </div>
  </div>
</template>
<script setup>
import Map from "@/components/ui/icon/Map.vue";
import { router } from "@/router";

const props = defineProps({
  data: {
    type: Object,
    required: true,
  },
  square: {
    type: Boolean,
    required: false,
  },
  hideSummary: {
    type: Boolean,
    required: false,
  },
});

function goToProjectDetail(id) {
	router.push({ name: "ProjectDetail", params: { id } });
}
</script>
