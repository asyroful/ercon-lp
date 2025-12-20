<template>
  <footer class="relative bg-[#001639] w-full lg:mx-auto lg:max-w-7xl text-white text-xs lg:text-sm px-6 md:px-10 lg:px-14 pt-10 xl:pt-12 pb-6">
    <div class="flex flex-col md:flex-row gap-9 md:gap-20 xl:gap-24 items-start">
      <div class="space-y-10 lg:space-y-20">
        <div class="grid lg:grid-cols-2 xl:grid-cols-4 gap-8 md:gap-10 xl:gap-24">
          <div class="space-y-4 md:space-y-5.5 md:w-56">
            <img src="/public/assets/images/logo.png" alt="Logo" class="h-10 xl:h-14 w-fit" />
            <p
              v-for="(addr, i) in address"
              :key="i"
            >
              <a
                :href="`https://maps.google.com/?q=${encodeURIComponent(addr)}`"
                target="_blank"
                rel="noopener"
                class="hover:underline"
              >
                {{ addr }}
              </a>
            </p>
            <div>
              <LinkedIn
                class="fill-white hover:fill-[#0a66c2] cursor-pointer"
                @click="openLinkedIn"
              />
            </div>
          </div>
          <div
            v-for="(items, name) in contacts"
            :key="name"
            class="space-y-3"
          >
            <p class="font-medium">
              {{ name }}
            </p>
            <div
              v-for="(contact, i) in items"
              :key="i"
              class="space-y-1"
            >
              <div v-if="contact.email">
                <a :href="`mailto:${contact.email}`" class="lowercase hover:underline">{{ contact.email }}</a>
              </div>
              <div v-if="contact.phone">
                <a :href="`tel:${contact.phone}`" class="hover:underline">{{ contact.phone }}</a>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-col md:flex-row gap-8 lg:gap-20 md:absolute md:left-10 lg:left-14 xl:left-0 xl:static font-bold">
          <RouterLink v-for="(menu, idx) in menus" :key="idx" :to="menu.to" class="hover:text-secondary">
            {{ menu.label }}
          </RouterLink>
        </div>
      </div>
    </div>

    <div class="border-t-[0.4px] border-white mt-12 md:mt-16 xl:mt-10 pt-4 text-[11px] text-white">
      © {{ year }} EPCON Group. All Rights Reserved.
    </div>

    <div
      @click="scrollTop"
      class="flex items-center gap-1 absolute -right-6 md:-right-2 lg:right-0 bottom-36 rotate-270 text-white hover:text-secondary cursor-pointer"
    >
      <p class="font-semibold italic">
        Back To Top
      </p>
      <ArrowRight />
    </div>
  </footer>
</template>
<script setup>
import { ref, onMounted } from 'vue';
import { ArrowRight } from "lucide-vue-next";
import { getContacts, getAddress } from '@/services/contact';
import LinkedIn from "@/components/ui/icon/LinkedIn.vue";

const menus = [
  { label: "ABOUT US", to: "/about-us" },
  { label: "PROJECTS", to: "/projects" },
  { label: "SERVICES", to: "/services" },
  { label: "CAREER", to: "/careers" },
];
const contacts = ref([]);
const address = ref([]);
const loading = ref(false);
const linkedInURL = 'https://www.linkedin.com/company/epcongroup/jobs/?viewAsMember=true';
const year = new Date().getFullYear();

function openLinkedIn() {
  window.open(linkedInURL, '_blank');
}

function scrollTop() {
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

const fetchContacts = async () => {
  loading.value = true;
  try {
    address.value = await getAddress();
    contacts.value = await getContacts();
  } catch (err) {
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchContacts();
});
</script>
