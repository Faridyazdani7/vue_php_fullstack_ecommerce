
<template>
  <!-- Container دور همه چیز -->
  
    <div class="min-h-screen flex flex-col ">
      
      <Header />
      <Container>
      <main class="grow">
        <!-- اینجا صفحات (HomeView/AboutView) می‌آیند -->
        <router-view />
      </main>
      </Container>
      <Footer />
      
    </div>
  
</template>

<script setup lang="ts">
import Header from '../header/HeaderVue.vue';
import Footer from '../footer/FooterVue.vue';
import Container from '../container/ContainerVue.vue'
</script>