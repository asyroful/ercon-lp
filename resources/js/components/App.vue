<template>
	<div class="min-h-screen bg-white text-gray-1 flex flex-col">
    <Navbar />
    <div class="flex-1 px-6 md:px-28 lg:max-w-7xl lg:mx-auto w-full">
      <router-view></router-view>
    </div>
    <Footer />
    <FloatingContactButton />
  </div>
</template>
<script setup>
import Navbar from "@/components/Navbar.vue";
import Footer from "@/components/Footer.vue";
import FloatingContactButton from "@/components/FloatingContactButton.vue";
</script>
