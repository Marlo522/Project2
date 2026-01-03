<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppHeader from '@/components/AppHeader.vue';
import AppShell from '@/components/AppShell.vue';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <div class="min-h-svh bg-background">
    <header class="mx-auto max-w-7xl px-6 py-6 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <AppLogoIcon class="size-8 fill-current text-primary" />
        <span class="font-semibold">DSWD</span>
      </div>
      <nav class="flex items-center gap-4">
        <Link href="/login" class="text-sm font-medium text-foreground">Sign in</Link>
        <Link
          v-if="canRegister"
          href="/register"
          class="inline-flex items-center rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground"
        >
          Get started
        </Link>
        <Link href="/example" class="text-sm font-medium text-foreground">Example</Link>
      </nav>
    </header>
</template>
