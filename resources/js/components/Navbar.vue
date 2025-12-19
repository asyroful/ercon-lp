<template>
  <nav class="bg-white">
    <div class="relative mx-auto max-w-7xl py-4 px-6 xl:px-4 flex items-center justify-between">
      <RouterLink to="/">
        <img src="/public/assets/images/logo.png" alt="Logo" class="h-8 lg:h-10 xl:h-12 w-full lg:w-32 xl:w-full object-contain" />
      </RouterLink>

      <ul class="hidden lg:flex items-center gap-1">
        <li v-for="item in menus" :key="item.id">
          <div
            v-if="item.id !== 'product'"
            class="w-28 flex items-center justify-center"
          >
            <RouterLink
              v-if="item.id !== 'product'"
              :to="item.to"
              :class="[
                'group menu font-medium hover:text-primary gap-1',
                {
                  'text-primary !font-bold': isActive(item.to)
                }
              ]"
              @click="showMegaMenu = false"
              @mouseenter="showMegaMenu = false"
            >
              {{ item.name }}

              <div
                :class="[
                  'h-0.5 w-9 rounded-lg',
                  isActive(item.to) ? 'bg-primary' : 'bg-transparent group-hover:bg-primary'
                ]"
              />
            </RouterLink>
          </div>
          <div
            v-else
            class="w-28 flex items-center justify-center"
          >
            <button
              type="button"
              :class="[
                'group menu font-medium hover:text-primary gap-1 cursor-pointer',
                {
                  'text-primary !font-bold': isActive('/products/')
                }
              ]"
              @mouseenter="showMegaMenu = true"
              @click.stop="showMegaMenu = !showMegaMenu"
              @touchend.stop.prevent="showMegaMenu = !showMegaMenu"
              :aria-expanded="showMegaMenu"
              aria-haspopup="true"
            >
              {{ item.name }}

              <div
                :class="[
                  'h-0.5 w-9 rounded-lg',
                  isActive('/products/') ? 'bg-primary' : 'bg-transparent group-hover:bg-primary'
                ]"
              />
            </button>
          </div>

          <div
            v-if="item.id === 'product'"
            :class="[
              'absolute left-0 right-0 top-full z-50 transition-opacity duration-150',
              showMegaMenu ? 'opacity-100 pointer-events-auto' : 'opacity-0 pointer-events-none'
            ]"
            @mouseenter="showMegaMenu = true"
            @mouseleave="showMegaMenu = false"
            @click.stop
          >
            <div class="mx-auto max-w-6xl bg-white p-8 shadow-xl">
              <div class="grid grid-cols-2 lg:grid-cols-4 gap-10">
                <div v-for="(solution, i) in productSolutions" :key="i" class="space-y-3">
                  <RouterLink
                    :to="`/products/solution/${solution.slug}`"
                    class="block font-semibold text-primary hover:underline"
                    @click="showMegaMenu = false"
                  >
                    {{ solution.name }}
                  </RouterLink>
                  <ul class="space-y-2">
                    <li v-for="(brand, j) in solution.brands ?? []" :key="j">
                      <RouterLink
                        :to="`/products/brand/${brand.slug}`"
                        class="hover:text-primary"
                        @click="showMegaMenu = false"
                      >
                        {{ brand.name }}
                      </RouterLink>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </li>
      </ul>

      <button
        class="lg:hidden cursor-pointer"
        @click="openMobile()"
        aria-label="Open menu" aria-controls="mobile-drawer" :aria-expanded="showMobileMenu"
      >
        <Menu />
      </button>

      <!-- Mobile drawer -->
      <transition name="fade">
        <div
          v-if="showMobileMenu"
          id="mobile-drawer"
          class="fixed -top-2 bottom-0 right-0 w-full bg-white z-[100] p-6 overflow-y-auto"
          @keydown.esc="closeMobile()"
        >
          <!-- Header -->
          <div
            v-if="mobileStep !== 'products' && mobileStep !== 'brands'"
            class="flex items-center justify-between mb-4"
          >
            <RouterLink to="/" @click="closeAll()">
              <img src="/public/assets/images/logo.png" alt="Logo" class="h-8 w-full" />
            </RouterLink>
            <div @click="closeMobile()" aria-label="Close menu">
              <X class="text-gray-3 cursor-pointer hover:text-gray-2" />
            </div>
          </div>

          <!-- Level: ROOT -->
          <div v-if="mobileStep === 'root'" class="divide-y divide-gray-4">
            <div
              v-for="item in menus"
              :key="item.id"
              class="py-4"
            >
              <div 
                class="hover-menu group hover:text-primary"
                @click="handleMobileRoot(item)"
              >
                <span class="font-medium" :class="isActiveForMobile(item) ? 'text-primary font-semibold' : ''">
                  {{ item.name }}
                </span>
                <div v-if="item.id === 'product'" class="text-gray-3 group-hover:text-primary">
                  <ChevronRight />
                </div>
              </div>
            </div>
          </div>

          <!-- Level: PRODUCTS → Solutions -->
          <div v-else-if="mobileStep === 'products'" class="space-y-2 pt-1">
            <div class="flex items-center justify-between mb-4">
              <div
                class="flex items-center gap-2 -ml-1.5 hover:text-primary group cursor-pointer"
                @click="mobileBackToRoot()"
              >
                <ChevronLeft class="text-gray-3 size-5 group-hover:text-primary" />
                <span class="font-medium">Go Back</span>
              </div>
              <div @click="closeMobile()" aria-label="Close menu">
                <X class="text-gray-3 cursor-pointer hover:text-gray-2" />
              </div>
            </div>

            <p class="font-medium tracking-wide text-primary pt-3">PRODUCTS</p>

            <div class="divide-y divide-gray-4">
              <div
                v-for="(solution, i) in productSolutions"
                :key="i"
                class="py-4"
              >
                <div
                  class="hover-menu gap-0.5 group hover:text-primary"
                  @click="openBrands(solution)"
                >
                  <span class="font-medium text-left line-clamp-2">{{ solution.name }}</span>
                  <div class="text-gray-3 group-hover:text-primary">
                    <ChevronRight />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Level: PRODUCTS → Brands -->
          <div v-else-if="mobileStep === 'brands'" class="space-y-2 pt-1">
            <div class="flex items-center justify-between mb-4">
              <div
                class="flex items-center gap-2 -ml-1.5 hover:text-primary group cursor-pointer"
                @click="mobileBackToProducts()"
              >
                <ChevronLeft class="text-gray-3 size-5 group-hover:text-primary" />
                <span class="font-medium">Go Back</span>
              </div>
              <div @click="closeMobile()" aria-label="Close menu">
                <X class="text-gray-3 cursor-pointer hover:text-gray-2" />
              </div>
            </div>

            <div class="pt-3">
              <div
                class="hover-menu gap-0.5 text-primary group"
                @click="goTo(`/products/solution/${currentSolution.slug}`)"
              >
                <span class="font-semibold text-left line-clamp-2">{{ currentSolution?.name?.toUpperCase?.() || 'BRANDS' }}</span>
              </div>
            </div>

            <div class="divide-y divide-gray-4">
              <div
                v-for="(brand, j) in currentSolution.brands ?? []"
                :key="j"
                class="py-4"
              >
                <div
                  class="hover-menu gap-0.5 group hover:text-primary"
                  @click="goTo(`/products/brand/${brand.slug}`)"
                >
                  <span class="font-medium text-left line-clamp-2">{{ brand.name }}</span>
                  <div class="group-hover:text-primary text-gray-3">
                    <ArrowRight />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </nav>
</template>
<script setup>
import { ref, onMounted, watch, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { ArrowRight, ChevronLeft, ChevronRight, Menu, X } from "lucide-vue-next";
import { getSolutions } from "@/services/product";
import { useProductStore } from "@/stores/product";

const route = useRoute();
const router = useRouter();
const productStore = useProductStore();

const menus = [
	{ id: "home", name: "Home", to: "/" },
	{ id: "about-us", name: "About Us", to: "/about-us" },
	{ id: "product", name: "Products" },
	{ id: "project", name: "Projects", to: "/projects" },
	{ id: "service", name: "Services", to: "/services" },
	{ id: "career", name: "Career", to: "/careers" },
	{ id: "contact", name: "Contact", to: "/contact" },
];
const loading = ref(false);
const showMegaMenu = ref(false);
const productSolutions = computed(() => productStore.solutions);

const fetchProductSolutions = async () => {
	loading.value = true;
	try {
    await getSolutions();
	} finally {
		loading.value = false;
	}
};

function isActive(path) {
  const current = route.path;

  if (path === '/') {
    return current === '/';
  }

  if (path === '/about-us') {
    return current === '/about-us' || current.startsWith('/sub-company/');
  }

  return current.startsWith(path);
}

const showMobileMenu = ref(false);
const mobileStep = ref('root'); // 'root' | 'products' | 'brands'
const currentSolution = ref(null);

function openMobile() {
  showMobileMenu.value = true;
}

function closeMobile() {
  showMobileMenu.value = false;
  mobileStep.value = 'root';
  currentSolution.value = null;
}

function closeAll() {
  showMegaMenu.value = false;
  closeMobile();
}

watch(showMobileMenu, (open) => {
  document.body.style.overflow = open ? 'hidden' : '';
});

function handleMobileRoot(item) {
  if (item.id === 'product') {
    mobileStep.value = 'products';
    return;
  }

  if (item.to) {
    router.push(item.to);
    closeMobile();
  }
}

function openBrands(solution) {
  currentSolution.value = solution;
  mobileStep.value = 'brands';
}

function mobileBackToProducts() {
  mobileStep.value = 'products';
  currentSolution.value = null;
}

function mobileBackToRoot() {
  mobileStep.value = 'root';
  currentSolution.value = null;
}

function goTo(path) {
  router.push(path);
  closeAll();
}

function isActiveForMobile(item) {
  const current = route.path;

  if (item.id === 'product') {
    return current.startsWith('/products/');
  }

  if (item.id === 'about-us') {
    return current === '/about-us' || current.startsWith('/sub-company/');
  }

  return isActive(item.to);
}

onMounted(fetchProductSolutions);
</script>
<style scoped>
.menu {
  @apply inline-flex flex-col items-center w-fit;
}

.hover-menu {
  @apply w-full flex items-center justify-between cursor-pointer;
}
</style>
