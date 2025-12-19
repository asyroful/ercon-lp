<template>
	<div class="bg-white rounded-2xl border border-gray-4 p-4 lg:p-6 space-y-5 font-medium">
		<div class="space-y-2">
			<p class="font-bold text-base md:text-xl">
				{{ data.position }}
			</p>
			<p class="text-primary text-sm md:text-base">
				{{ data.company }}
			</p>
		</div>
		<div class="border-t border-gray-4 pt-5 space-y-3.5 text-xs md:text-sm">
			<div class="detail-list">
				<div><User class="size-5" /></div>
				<p>{{ data.category }}</p>
			</div>
			<div v-if="data.work_type || data.location" class="detail-list">
				<div>
					<MapPin class="size-5" />
				</div>
				<p v-if="data.work_type">
					{{ data.work_type }}
				</p>
				<p v-if="data.work_type && data.location">|</p>
				<p v-if="data.location">
					{{ data.location }}
				</p>
			</div>
			<div class="detail-list">
				<div><BriefcaseBusiness class="size-5" /></div>
				<p>{{ data.level }}</p>
			</div>
			<div class="detail-list">
				<div><Banknote class="size-5" /></div>
				<p>{{ formatSalary(data.salary_min, data.salary_max) }}</p>
			</div>
		</div>
		<div class="flex items-center">
			<p v-if="data.deadline" class="text-secondary text-xs font-light">
				{{ data.deadline }}
			</p>
      <Button
        class="ml-auto"
        rounded
        @click="goToDetail(data.slug)"
      >
        Detail
      </Button>
		</div>
	</div>
</template>
<script setup>
import { useRouter } from "vue-router";
import { User, MapPin, BriefcaseBusiness, Banknote } from "lucide-vue-next";
import { formatSalary } from "@/utils/formatter";
import Button from "@/components/ui/Button.vue";

const router = useRouter();

defineProps({
  data: {
    type: Object,
    required: true,
  },
})

function goToDetail(slug) {
	router.push({ name: "CareerDetail", params: { slug } });
}
</script>
<style scoped>
.detail-list {
	@apply flex items-center gap-[8px];
}
</style>
