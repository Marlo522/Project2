<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>

<template>
  <div class="min-h-svh bg-background">
    <header class="mx-auto max-w-7xl px-6 py-6 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <span class="font-semibold">Example</span>
      </div>
      <nav class="flex items-center gap-4">
        <Link href="/" class="text-sm font-medium text-foreground">Home</Link>
        <Link href="/dashboard" class="text-sm font-medium text-foreground">Dashboard</Link>
      </nav>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-20 space-y-6">
      <h1 class="text-4xl md:text-5xl font-bold">Example Page</h1>
      <p class="text-muted-foreground max-w-2xl">
        This is a sample Inertia page wired to Laravel via the
        <code>Inertia::render('Example')</code> route. Use this as a template for new pages.
      </p>
      <div class="flex gap-4">
        <Link href="/" class="rounded-md border border-border px-5 py-3 text-sm">Back to Home</Link>
      </div>
    </main>
  </div>
</template>
