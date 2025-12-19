<template>
  <div class="relative w-full text-xs">
    <div
      :class="[
        'border border-gray-4 px-3 rounded py-2 w-full focus:outline-none',
        open ? '!rounded-b-none' : ''
      ]"
      @click="open = !open"
    >
      <p>{{ label }}</p>
      <ChevronDown
        class="pointer-events-none absolute top-1/2 -translate-y-1/2 right-3 size-4"
      />
    </div>
    <div v-if="open" class="absolute top-8.5 border border-t-0 border-gray-4 rounded-b px-3 py-2 space-y-3 w-full z-10 bg-white max-h-56 overflow-y-auto">
      <div
        v-for="item in items"
        :key="item.id"
        class="group cursor-pointer flex items-start gap-2.5"
        @click="toggle(item.id)"
      >
        <input
          type="checkbox"
          :value="item.id"
          :checked="internalValue.includes(item.id)"
          class="w-3.5 h-3.5 aspect-square"
        />
        <p
          :class="[
            'group-hover:text-primary',
            internalValue.includes(item.id) ? 'text-primary' : 'text-gray-1'
          ]"
        >
          {{ item.name }}
        </p>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ChevronDown } from "lucide-vue-next";
import { ref, watch } from "vue";

const props = defineProps({
  modelValue: {
    type: Array,
    default: () => []
  },
  items: {
    type: Array,
    default: () => []
  },
  label: String
});

const emit = defineEmits(["update:modelValue"]);

const open = ref(false);

const internalValue = ref([...props.modelValue]);

watch(
  () => props.modelValue,
  val => {
    internalValue.value = [...val];
  }
);

function toggle(id) {
  const exists = internalValue.value.includes(id);

  internalValue.value = exists
    ? internalValue.value.filter(i => i !== id)
    : [...internalValue.value, id];

  emit("update:modelValue", internalValue.value);
}
</script>
<style scoped>
input[type="checkbox"] {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  border: 1px solid #EAEAEA !important;
  border-radius: 4px;
  cursor: pointer;
  background-color: white;
}

input[type="checkbox"]:checked {
  border-color: #0A419B !important;
  background-color: #0A419B !important;
  position: relative;
}

.group:hover input[type="checkbox"] {
  border-color: #0A419B !important;
}

input[type="checkbox"]:checked::after {
  content: "";
  position: absolute;
  top: 1.5px;
  left: 4px;
  width: 4px;
  height: 7px;
  border: solid white;
  border-width: 0 1px 1px 0;
  transform: rotate(45deg);
}
</style>
