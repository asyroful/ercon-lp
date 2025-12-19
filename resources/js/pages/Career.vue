<template>
	<div class="space-y-8 lg:space-y-14 w-full">
		<div class="relative -mx-6 md:-mx-28">
			<img
				src="/public/assets/images/career.png"
				class="grayscale h-48 md:h-[270px] xl:h-[430px] w-full object-cover object-right"
			>
			<div class="flex flex-col py-10 px-6 md:py-11 md:pb-16 md:px-20 bg-secondary text-white space-y-2 md:space-y-3 xl:w-1/2 xl:absolute xl:bottom-0">
				<SectionTitle text="CAREER" />
				<div class="flex flex-col space-y-5 xl:px-7.5">
					<p class="font-bold text-2xl md:text-[40px]">
						{{ hero.title }}
					</p>
					<p class="text-sm md:text-base">
						{{ hero.description }}
					</p>
				</div>
			</div>
		</div>
		<div
			v-if="loading"
			class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 md:gap-10 md:-mx-9 xl:mx-0"
		>
			<div
				v-for="n in 3"
				:key="n"
			>
				<Skeleton height="220px" class="!rounded-2xl" />
			</div>
		</div>
		<div v-else>
			<div
				v-if="careers?.length"
				class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 md:gap-10 md:-mx-9 xl:mx-0"
			>
				<CareerCard
					v-for="(item, index) in careers"
					:key="index"
					:data="item"
				/>
			</div>
			<EmptyState
				v-else
				icon="BriefcaseBusiness"
				title="No openings yet"
				description="New career opportunities will be listed here soon."
			/>
		</div>
		<div
			class="-mx-6 md:-mx-28 flex flex-col items-center justify-center gap-8 max-h-64 bg-cover bg-bottom py-10 lg:py-36 text-white"
			style="background-image: url('/assets/images/work-illustration.png');"
		>
			<p class="font-semibold text-xl md:text-[40px]">
				Available Opportunities
			</p>
			<Button
				outline
				@click="openLinkedIn"
      >
        LinkedIn
      </Button>
		</div>
	</div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { getCareers } from "@/services/career";
import CareerCard from "@/components/CareerCard.vue";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import Button from "@/components/ui/Button.vue";
import EmptyState from "@/components/ui/EmptyState.vue";
import Skeleton from "@/components/ui/Skeleton.vue";

const careers = ref([]);
const loading = ref(false);
const hero = ref({
	title: "Join Our Team",
	description: "Be part of a collaborative and dynamic workplace where your skills and ideas make a difference. At EPCON, we value talent, growth, and contribution across every department, empowering you to build a meaningful career."
});
const linkedInURL = 'https://www.linkedin.com/company/epcongroup/jobs/?viewAsMember=true';

async function fetchCareers() {
	loading.value = true;
	try {
		careers.value = await getCareers();
	} catch (err) {
	} finally {
		loading.value = false;
	}
}

function openLinkedIn() {
  window.open(linkedInURL, '_blank')
}

onMounted(() => {
	fetchCareers();
});
</script>
