<template>
	<div class="pt-12 w-full font-medium pb-20 md:-mx-9 xl:mx-0">
		<div v-if="loading" class="flex flex-col gap-3 w-full xl:w-2/3">
      <div class="mb-8 space-y-2">
        <Skeleton height="50px" />
        <Skeleton height="40px" />
      </div>
      <div
				v-for="n in 4"
				:key="n"
        class="w-1/2"
			>
        <Skeleton height="30px" />
			</div>
      <Skeleton height="180px" class="mt-6"/>
    </div>
		<div v-else class="flex flex-col xl:flex-row justify-between gap-8 xl:gap-20">
			<div class="w-full xl:w-2/3 space-y-5 md:space-y-6">
				<div class="space-y-2">
					<p class="font-bold text-[22px] md:text-[32px]">
						{{ data.position }}
					</p>
					<p class="text-primary md:text-xl">
						{{ data.company }}
					</p>
				  <hr class="my-4 md:my-5 text-gray-4" />
				</div>
        <div class="space-y-4 text-sm md:text-base">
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
            <div>
              <BriefcaseBusiness class="size-5" />
            </div>
            <div class="flex gap-2">
              <p>{{ data.level }}</p>
              <span v-if="data.minimal_requirement">
                ({{ data.minimal_requirement }})
              </span>
            </div>
          </div>
          <div class="detail-list">
            <div><Banknote class="size-5" /></div>
            <p>{{ formatSalary(data.salary_min, data.salary_max) }}</p>
          </div>
          <p v-if="data.deadline" class="text-secondary text-xs md:text-sm">
            {{ data.deadline }}
          </p>
        </div>
        <div class="space-y-2">
          <div v-html="data.job_description" class="text-xs md:text-sm prose prose-sm max-w-none" />
          <div v-html="data.qualification" class="text-xs md:text-sm prose prose-sm max-w-none" />
        </div>
        <div class="py-2">
          <Button @click="applyJob(data.position)">
            Apply
          </Button>
        </div>
			</div>
			<div
        v-if="otherJobs.length"
        class="max-w-md xl:w-1/3 space-y-5"
      >
				<p class="font-semibold text-sm md:text-xl">Other Jobs</p>
        <div class="grid gap-5">
          <CareerCard
            v-for="(item, index) in otherJobs"
            :key="index"
            :data="item"
          />
        </div>
			</div>
		</div>
	</div>
</template>

<script setup>
import { ref, watch } from "vue";
import { useRoute } from "vue-router";
import { User, MapPin, BriefcaseBusiness, Banknote } from "lucide-vue-next";
import { formatSalary } from "@/utils/formatter";
import { getCareerDetail } from "@/services/career";
import CareerCard from "@/components/CareerCard.vue";
import Button from "@/components/ui/Button.vue";
import Skeleton from "@/components/ui/Skeleton.vue";

const route = useRoute();

const data = ref(null);
const otherJobs = ref([]);
const loading = ref(true);

async function fetchCareerDetail() {
	loading.value = true;
	try {
		const response = await getCareerDetail(route.params.slug);
		data.value = response.career;
		otherJobs.value = response.other_jobs;
	} catch (err) {
	} finally {
		loading.value = false;
	}
}

function applyJob(position) {
  const email = "hrd@epcon.co.id";
  const subject = encodeURIComponent(`EPCON | Recruitment | ${position}`);

  window.location.href = `mailto:${email}?subject=${subject}`;
}

watch(
  () => route.params.slug,
  () => fetchCareerDetail(),
  { immediate: true }
);
</script>
<style scoped>
.detail-list {
	@apply flex items-center gap-[12px];
}
</style>
