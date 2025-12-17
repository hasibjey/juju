<template>
  <section class="wrapper min-h-screen overflow-hidden">
    <!-- Top notice -->
    

    <!-- Top header -->
    <LayoutTopHeader />

    <!-- Header -->
     <LayoutHeader />
    
    <!-- Navigation -->
     <LayoutNavigation />
    
    <!-- Main content -->
     <main>
        <slot />
     </main>

    <!-- Footer section -->
    <LayoutFooter />
    

    <!-- Mobile navigation -->
     <LazyLayoutMobileNavigation />
    
  </section>
</template>

<script setup>
</script>