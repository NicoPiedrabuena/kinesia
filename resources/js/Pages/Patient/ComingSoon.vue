<script setup>
import { Head } from '@inertiajs/vue3';
import PatientLayout from '@/Layouts/PatientLayout.vue';
defineProps({ title: String, description: String });
</script>
<template><Head :title="title" /><PatientLayout :title="title"><section class="rounded-2xl bg-white p-6 shadow-sm"><p class="text-slate-600">{{ description }}</p><p class="mt-5 text-sm font-medium text-teal-700">Disponible próximamente</p></section></PatientLayout></template>
