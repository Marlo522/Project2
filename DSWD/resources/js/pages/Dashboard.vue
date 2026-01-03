<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';

withDefaults(
  defineProps<{ canRegister: boolean }>(),
  { canRegister: true },
);
</script>

<template>
  <Head title="DSWD — Welcome" />
  <div class="min-h-screen bg-white text-[#1b1b18] dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
    <header class="flex justify-between items-center px-6 py-4 border-b border-[#19140020] dark:border-[#3E3E3A]">
      <h1 class="font-semibold">DSWD</h1>
      <nav class="flex gap-3 text-sm">
        <Link v-if="$page.props.auth?.user" :href="dashboard()" class="px-3 py-1.5 rounded border hover:border-[#19140035] dark:border-[#3E3E3A]">
          Dashboard
        </Link>
        <template v-else>
          <Link :href="login()" class="px-3 py-1.5 rounded hover:underline">Log in</Link>
          <Link v-if="canRegister" :href="register()" class="px-3 py-1.5 rounded border hover:border-[#19140035] dark:border-[#3E3E3A]">
            Register
          </Link>
        </template>
      </nav>
    </header>

    <main class="container mx-auto px-6 py-16">
      <section class="max-w-3xl">
        <h2 class="text-3xl font-semibold mb-3">Welcome to DSWD</h2>
        <p class="text-[#706f6c] dark:text-[#A1A09A] mb-6">
          A simple landing page powered by Laravel + Inertia + Vue.
        </p>
        <div class="flex gap-3">
          <Link v-if="$page.props.auth?.user" :href="dashboard()" class="px-5 py-2 rounded bg-[#1b1b18] text-white hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A]">
            Go to Dashboard
          </Link>
          <template v-else>
            <Link :href="login()" class="px-5 py-2 rounded bg-[#1b1b18] text-white hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A]">
              Get started
            </Link>
            <Link v-if="canRegister" :href="register()" class="px-5 py-2 rounded border hover:border-[#19140035] dark:border-[#3E3E3A]">
              Create account
            </Link>
          </template>
        </div>
      </section>
    </main>
  </div>
</template>