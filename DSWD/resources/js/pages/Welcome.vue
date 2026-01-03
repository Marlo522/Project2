<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Link } from '@inertiajs/vue3';
import AppHeaderLayout from @/layouts/app/AppHeaderLayout;

defineProps<{ canRegister: boolean }>();
</script>

<template>
    <main class="mx-auto max-w-7xl px-6 py-20">
      <section class="text-center space-y-6">
        <h1 class="text-4xl md:text-6xl font-bold tracking-tight">
          Build faster with Laravel + Vue
        </h1>
        <p class="mx-auto max-w-2xl text-muted-foreground">
          Modern SPA powered by Inertia, Fortify auth, and Tailwind CSS.
        </p>
        <div class="flex justify-center gap-4">
          <Link
            href="/dashboard"
            class="rounded-md bg-foreground text-background px-5 py-3 text-sm font-semibold"
          >
            View Dashboard
          </Link>
          <Link
            v-if="canRegister"
            href="/register"
            class="rounded-md border border-border px-5 py-3 text-sm"
          >
            Create account
          </Link>
        </div>
      </section>

      <section class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-lg border p-6">
          <h3 class="font-semibold">Authentication</h3>
          <p class="mt-2 text-sm text-muted-foreground">Fortify-based auth flows ready to use.</p>
        </div>
        <div class="rounded-lg border p-6">
          <h3 class="font-semibold">UI Components</h3>
          <p class="mt-2 text-sm text-muted-foreground">Shadcn-style components and Tailwind.</p>
        </div>
        <div class="rounded-lg border p-6">
          <h3 class="font-semibold">SSR-ready</h3>
          <p class="mt-2 text-sm text-muted-foreground">Inertia SSR configured out of the box.</p>
        </div>
      </section>
    </main>

    <footer class="mx-auto max-w-7xl px-6 py-8 text-center text-sm text-muted-foreground">
      © {{ new Date().getFullYear() }} DSWD. All rights reserved.
    </footer>
</template>