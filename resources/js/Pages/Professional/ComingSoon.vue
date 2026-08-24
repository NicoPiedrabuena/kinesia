<script setup>
import { Head } from '@inertiajs/vue3';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
defineProps({ title: String, description: String });
</script>
<template><Head :title="title" /><ProfessionalLayout :title="title"><section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm"><div class="grid h-12 w-12 place-items-center rounded-xl bg-teal-50 text-xl text-teal-700">✓</div><h2 class="mt-5 text-xl font-semibold">{{ title }}</h2><p class="mt-2 max-w-xl text-slate-600">{{ description }}</p><p class="mt-6 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">Módulo previsto para una próxima fase</p></section></ProfessionalLayout></template>
