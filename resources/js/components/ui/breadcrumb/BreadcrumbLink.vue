<script setup>
import { cn } from "@/lib/utils";
import { RouterLink } from "vue-router";

const props = defineProps({
  href: { type: String, default: null },
  to: { type: [String, Object], default: null },
  class: String
});
</script>

<template>
  <RouterLink
    v-if="props.to"
    :to="props.to"
    :class="cn('hover:text-foreground transition-colors', props.class)"
  >
    <slot />
  </RouterLink>

  <a
    v-else
    :href="props.href"
    :class="cn('hover:text-foreground transition-colors', props.class)"
  >
    <slot />
  </a>
</template>
