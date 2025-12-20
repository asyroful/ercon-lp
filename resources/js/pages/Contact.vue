<template>
  <div class="py-6.5 md:py-20 space-y-6 md:space-y-16 lg:max-w-5xl mx-auto">
    <div class="text-left md:text-center space-y-2 md:space-y-5">
      <h1 class="text-2xl md:text-5xl font-bold uppercase md:normal-case">Connect with Our Team</h1>
      <p class="text-gray-2 text-sm md:text-base">
        Reach out to our experts to explore tailored engineering solutions across MEP, ELV, and ICT systems. We're
        ready to provide guidance, technical insight, and reliable support for you.
      </p>
    </div>

    <form @submit.prevent="handleSubmit" class="text-sm space-y-6 lg:space-y-8">
      <div class="grid lg:grid-cols-2 gap-4.5 lg:gap-13">
        <div class="space-y-3.5 lg:space-y-3">
          <div class="flex flex-col gap-2 lg:gap-3">
            <label class="font-medium">Name<span class="text-red-500">*</span></label>
            <input v-model="form.name" type="text" required maxlength="255"
              class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary" />
          </div>

          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5 lg:gap-4.5">
            <div class="flex flex-col gap-2 lg:gap-3 w-full">
              <label class="font-medium">Email<span class="text-red-500">*</span></label>
              <input v-model="form.email" type="email" required maxlength="255"
                class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary" />
            </div>

            <div class="flex flex-col gap-2 lg:gap-3 w-full">
              <label class="font-medium">Phone</label>
              <input v-model="form.phone" type="tel" maxlength="20" pattern="[0-9+\-\s()]*"
                class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary" />
            </div>
          </div>

          <div class="flex flex-col gap-2 lg:gap-3">
            <label class="font-medium">Company<span class="text-red-500">*</span></label>
            <input v-model="form.company" type="text" required maxlength="255"
              class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary" />
          </div>

          <div class="flex flex-col gap-2 lg:gap-3">
            <label class="font-medium">Position<span class="text-red-500">*</span></label>
            <input v-model="form.position" type="text" required maxlength="255"
              class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary" />
          </div>

          <div class="flex flex-col gap-2 lg:gap-3">
            <label class="font-medium">Interest<span class="text-red-500">*</span></label>
            <div class="relative">
              <select v-model="form.service_id" required
                class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary appearance-none bg-white">
                <option disabled value="">Select Interest</option>
                <template v-for="group in serviceGroups" :key="group.slug">
                  <option v-for="service in group.services" :key="service.id" :value="service.id">
                    {{ service.title }}
                  </option>
                </template>
              </select>
              <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-4">
                <ChevronDown class="w-5 h-5" />
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-3.5 lg:space-y-3">
          <div class="flex flex-col gap-2 lg:gap-3">
            <label class="font-medium">Topic<span class="text-red-500">*</span></label>
            <div class="flex flex-col xl:flex-row gap-3 xl:gap-6">
              <template v-if="loading">
                <div v-for="i in 2" :key="i" class="flex items-center gap-2">
                  <div class="w-6 h-6 rounded-full bg-gray-4 animate-pulse"></div>
                  <div class="h-4 w-32 bg-gray-4 rounded animate-pulse"></div>
                </div>
              </template>
              <label v-else v-for="category in categories" :key="category.id" :for="`topic-${category.id}`" class="flex items-center gap-2 cursor-pointer py-3">
                <input type="radio" :id="`topic-${category.id}`" :value="category.id" v-model="form.topic_id"
                  class="sr-only" @change="form.topic_name = category.name" />
                <span
                  class="w-6 h-6 rounded-full border border-gray-4 flex items-center justify-center"
                >
                  <span
                    :class="['w-3 h-3 rounded-full', form.topic_id === category.id ? 'bg-secondary scale-100' : 'scale-0']"
                  />
                </span>
                <span>{{ category.name }}</span>
              </label>
            </div>
          </div>

          <div class="flex flex-col gap-2 lg:gap-3">
            <label class="font-medium">Project Name<span class="text-red-500">*</span></label>
            <input v-model="form.project_name" type="text" required maxlength="255"
              class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary" />
          </div>

          <div class="flex flex-col gap-2 lg:gap-3">
            <label class="font-medium">Message<span class="text-red-500">*</span></label>
            <textarea v-model="form.message" required rows="13" maxlength="2000"
              class="w-full px-4 py-3 border border-gray-4 rounded focus:outline-none focus:border-primary resize-none"></textarea>
          </div>
        </div>
      </div>

      <div class="flex justify-end">
        <Button :class="{'pointer-events-none !bg-gray-4': submitting}" type="submit" rounded>
          <p v-if="!submitting">Send</p>
          <p v-else>Sending...</p>
        </Button>
      </div>
    </form>

    <div v-if="showSuccess" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 px-6">
      <div class="bg-white rounded-2xl p-10 max-w-md w-full text-center space-y-6 relative">
        <X class="absolute top-4 right-4 text-gray-3 cursor-pointer hover:text-gray-2" @click="showSuccess = false" />
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto text-green-600">
          <MailCheck class="size-8" />
        </div>
        <div class="flex flex-col gap-2 lg:gap-3">
          <h3 class="text-2xl font-bold">Message Sent!</h3>
          <p>Thank you for reaching out. Our team will get back to you shortly.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, reactive, watch } from 'vue';
import { useRoute } from 'vue-router';
import { getContactCategories, sendContact } from '@/services/contact';
import { getServices } from '@/services/service';
import Button from "@/components/ui/Button.vue";
import { ChevronDown, X, MailCheck } from "lucide-vue-next";

const submitting = ref(false);
const showSuccess = ref(false);
const loading = ref(true);
const categories = ref([]);
const serviceGroups = ref([]);
const route = useRoute();

const form = reactive({
  name: '',
  email: '',
  phone: '',
  company: '',
  position: '',
  company_id: 2,
  service_id: '',
  topic_id: null,
  topic_name: '',
  project_name: '',
  message: '',
});

watch(() => form.service_id, (newVal) => {
  if (!newVal) return;
  for (const group of serviceGroups.value) {
    if (group.services.find(s => s.id === newVal)) {
      form.company_id = group.company_id;
      break;
    }
  }
});

const handleSubmit = async () => {
  submitting.value = true;
  try {
    await sendContact(form);
    showSuccess.value = true;
    resetForm();
  } catch (err) {
    alert(err);
  } finally {
    submitting.value = false;
  }
};

const resetForm = () => {
  form.name = '';
  form.email = '';
  form.phone = '';
  form.company = '';
  form.position = '';
  form.service_id = '';
  form.project_name = '';
  form.topic_id = categories.value[0]?.id || null;
  form.topic_name = categories.value[0]?.name || '';
  form.message = '';
};

onMounted(async () => {
  loading.value = true;
  try {
    const [cats, serviceData] = await Promise.all([
      getContactCategories(),
      getServices()
    ]);

    categories.value = cats;
    if (cats.length) {
      form.topic_id = cats[0].id;
      form.topic_name = cats[0].name;
    }

    serviceGroups.value = serviceData.map(group => ({
      ...group,
      name: group.company_name, // Map company_name to name for template compatibility
    }));

    if (route.query.company) {
      const company = serviceGroups.value.find(c => c.slug === route.query.company);
      if (company?.services?.length) {
        form.service_id = company.services[0].id;
      }
    }

  } catch (err) {
    console.error(err);
  } finally {
    loading.value = false;
  }
});
</script>
