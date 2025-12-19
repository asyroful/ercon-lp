<template>
  <section v-if="showSection" class="px-6 md:px-28 pt-8 pb-10 md:pt-9 md:pb-13 bg-white space-y-5.5 md:space-y-11">
    <div class="space-y-5">
      <div class="flex flex-col lg:flex-row justify-between gap-4 lg:gap-10">
        <div class="flex items-center gap-2 md:gap-4 overflow-x-auto no-scrollbar">
          <div
            v-for="(filter, index) in allFilters"
            :key="index"
            :class="[
              'whitespace-nowrap text-xs border rounded-full px-3 md:px-6 py-2 hover:border-gray-1 hover:bg-gray-1 hover:text-white cursor-pointer',
              activeFilter?.id === filter.id ? 'bg-gray-1 text-white border-gray-1 font-semibold' : 'bg-white border-gray-4 text-gray-2'
            ]"
            @click="selectFilter(filter)"
          >
            <p>{{ filter.name }}</p>
          </div>
        </div>
        <div class="relative w-1/2 md:w-63 place-self-end shrink-0">
          <div>
            <select
              v-model="sort"
              @change="handleSortChange"
              class="appearance-none border border-gray-4 px-3 py-2 rounded text-xs w-full focus:outline-none"
            >
              <option value="newest">Newest</option>
              <option value="oldest">Oldest</option>
            </select>

            <ChevronDown
              class="pointer-events-none absolute top-1/2 -translate-y-1/2 right-3 size-4"
            />
          </div>
        </div>
      </div>
      <div
        v-if="activeFilter?.id !== 'all' && activeFilter?.sub_filters?.length"
        class="flex items-center gap-2 overflow-x-auto no-scrollbar"
      >
        <div
          v-for="subfilter in activeFilter.sub_filters"
          :key="subfilter"
          :class="[
            'group relative whitespace-nowrap text-xs px-2 md:px-6 py-2 cursor-pointer hover:font-medium md:hover:underline',
            activeSubfilter === subfilter ? 'font-medium md:underline' : ''
          ]"
          @click="selectSubFilter(subfilter)"
        >
          <p>{{ subfilter }}</p>
          <div
            :class="[
              'md:hidden absolute left-1/2 -translate-x-1/2 w-full md:w-2/3 bottom-0 h-0.5 rounded-full bg-secondary',
              activeSubfilter === subfilter ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'
            ]"
          />
        </div>
      </div>
    </div>
    <div v-if="!loading">
      <div v-if="products?.length" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 md:gap-10">
        <div
          v-for="product in products"
          :key="product.id"
          class="group space-y-3 cursor-pointer"
          @click="goToDetail(product.slug)"
        >
          <img
            :src="product.image ? `/storage/${product.image}` : '/assets/images/no-image.svg'"
            class="w-full aspect-square object-cover object-center group-hover:opacity-80"
            alt="Product Image"
          />
          <div class="space-y-2">
            <p class="text-sm font-semibold group-hover:text-primary">{{ product.name }}</p>
            <p class="text-xs">{{ product.short_desc }}</p>
          </div>
        </div>
      </div>
      <EmptyState
        v-else
        icon="Package"
        title="No products in this category"
        description="There are currently no products under this category"
        class="!pt-8 !pb-0"
      />
    </div>
    <LoadingSpinner v-else class="mx-auto w-10 h-10 text-gray-4"/>
    <div v-if="pagination.last_page > 1" class="flex justify-center md:justify-end pt-5 md:pt-0">
      <Pagination
        :page="page"
        :lastPage="pagination.last_page"
        @change="handlePageChange"
      />
    </div>
  </section>
</template>
<script setup>
import { ref, watch, computed } from "vue";
import { useRouter } from "vue-router";
import EmptyState from "@/components/ui/EmptyState.vue";
import Pagination from "@/components/ui/Pagination.vue";
import { getProductLists } from "@/services/product";
import LoadingSpinner from "@/components/ui/Spinner.vue";
import { ChevronDown } from "lucide-vue-next";

const props = defineProps({
  data: Object,
});

const router = useRouter();

const loading = ref(false);
const activeFilter = ref(null);
const activeSubfilter = ref(null);
const products = ref([]);
const page = ref(1);
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 10,
  total: 0
});
const sort = ref("newest"); 

const allFilters = computed(() => [
  { id: '', name: 'All Products', sub_filters: [] },
  ...(props.data?.filters ?? []),
]);

const showSection = computed(() => {
  const hasFilters = props.data?.filters?.length > 0;
  const hasProducts = products.value.length > 0;

  if (!hasFilters && !hasProducts) return false;

  return true;
});

function handleSortChange() {
  page.value = 1;
  fetchProductLists();
}

function selectFilter(filter) {
  page.value = 1;
  activeFilter.value = filter;
  activeSubfilter.value = filter.sub_filters?.[0] ?? null;
  fetchProductLists();
}

function selectSubFilter(sub) {
  page.value = 1;
  activeSubfilter.value = sub;
  fetchProductLists();
}

watch(
  () => props.data?.id,
  (newId) => {
    if (!newId) return;

    products.value = [];
    activeFilter.value = null;
    activeSubfilter.value = null;

    if (props.data?.filters?.length) {
      activeFilter.value = allFilters.value[0];
    }

    fetchProductLists();
  },
  { immediate: true }
);

function handlePageChange(newPage) {
  page.value = newPage;
  fetchProductLists();
}

async function fetchProductLists() {
  products.value = [];
  loading.value = true;

  try {
    const params = {
      id: props.data?.id,
      filter: activeFilter.value?.id || null,
      subfilter: activeSubfilter.value || null,
      page: page.value,
      sort: sort.value
    };

    const response = await getProductLists(params);

    products.value = response.data;
    pagination.value = {
      current_page: response.current_page,
      last_page: response.last_page,
      per_page: response.per_page,
      total: response.total,
    };
  } catch (error) {
  } finally {
    loading.value = false;
  }
}

function goToDetail(slug) {
	router.push({ name: "ProductDetail", params: { slug } });
}
</script>
