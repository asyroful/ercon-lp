<template>
	<div class="space-y-8 lg:space-y-16 w-full pb-8">
		<div
			class="flex flex-col xl:flex-row items-center justify-between bg-primary text-white -mx-6 md:-mx-28"
		>
			<div class="w-full xl:w-3/5 px-6 md:px-28 space-y-5 py-10.5 lg:py-16 xl:py-22">
				<SectionTitle text="OUR SERVICES" class="xl:-mx-7.5"/>
				<div class="space-y-5">
					<p class="font-bold text-2xl md:text-[40px]">
						{{ hero.title }}
					</p>
					<p class="text-sm md:text-base">
						{{ hero.description }}
					</p>
				</div>
			</div>
			<img
				src="/public/assets/images/services.png"
				class="w-full xl:w-2/5 object-cover object-center h-72 lg:h-96 xl:h-[440px]"
			/>
		</div>
		<div
			v-if="loading"
			class="grid md:grid-cols-2 xl:grid-cols-3 gap-8 md:gap-12 pb-8"
		>
			<div
				v-for="n in 3"
				:key="n"
			>
				<Skeleton height="120px" />
			</div>
		</div>
		<div v-else>
			<div
				v-if="data?.length"
				class="grid md:grid-cols-2 xl:grid-cols-3 gap-8 md:gap-12 text-sm md:pt-4 lg:pt-0 md:pb-4 lg:pb-8"
			>
				<div v-for="company in data" :key="company.slug">
					<div v-if="company.services?.length" class="flex flex-col h-full space-y-3 md:space-y-4">
						<div class="space-y-1">
							<p class="text-primary font-semibold text-sm">
								{{ company.company_name }}
							</p>
							<div
								v-for="service in company.services"
								:key="service.id"
								class="space-y-1 md:space-y-2"
							>
								<p class="text-primary font-bold text-base md:text-2xl">
									{{ service.title }}
								</p>
								<p>{{ service.description }}</p>
							</div>
						</div>
						<div
							class="mt-auto flex items-center gap-1 text-secondary font-semibold text-xs md:text-sm cursor-pointer"
							@click="handleLearnMore(company.slug)"
						>
							<p>Learn More</p>
							<div>
								<ChevronRight class="size-4 md:size-5" />
							</div>
						</div>
					</div>
				</div>
			</div>
			<EmptyState
				v-else
				icon="Wrench"
				title="No services available"
				description="Available services will be listed here once provided."
				class="md:pb-12"
			/>
		</div>
	</div>
</template>

<script setup>
import { useRouter } from "vue-router";
import { ref, onMounted } from "vue";
import { getServices } from "@/services/service";
import { ChevronRight } from "lucide-vue-next";
import SectionTitle from "@/components/ui/SectionTitle.vue";
import EmptyState from "@/components/ui/EmptyState.vue";
import Skeleton from "@/components/ui/Skeleton.vue";

const router = useRouter();

const data = ref([]);
const loading = ref(false);
const hero = ref({
	title: "Delivering All in One Engineering Excellence",
	description: "We provide a complete spectrum of engineering services from MEP fit-out to ELV and ICT system integration. Our approach ensures seamless coordination across disciplines, enabling efficient execution, reliable performance, and long-term value for modern developments."
});

async function fetchServices() {
	loading.value = true;
	try {
		data.value = await getServices();
	} catch (err) {
	} finally {
		loading.value = false;
	}
}

function handleLearnMore(slug) {
	router.push({ name: "Company", params: { slug } });
}

onMounted(() => {
	fetchServices();
});
</script>
