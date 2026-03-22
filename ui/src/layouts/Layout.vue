<script setup lang="ts">
import Sidebar from './partials/Sidebar.vue';

</script>

<template>
    <div class="min-h-screen bg-slate-50 font-sans text-slate-900">
    <!-- Main Content -->
     <Sidebar />
    <main class="md:ml-56 p-4 lg:p-6">
      <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </main>
</div>
</template>