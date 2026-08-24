<script setup>
import { Head } from '@inertiajs/vue3';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
defineProps({ metrics: Object });
</script>
<template>
    <Head title="Inicio profesional" />
    <ProfessionalLayout title="Inicio">
        <section class="rounded-2xl border bg-white p-6 shadow-sm"><p class="text-sm font-medium text-teal-700">Panel profesional</p><h2 class="mt-2 text-2xl font-semibold">Tu práctica, en un solo lugar</h2><p class="mt-2 text-slate-600">Un resumen actualizado de tus pacientes y sus tratamientos.</p></section>
        <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article v-for="item in [['Pacientes', metrics.patients], ['Rutinas activas', metrics.active_assignments], ['Ejercicios completados esta semana', metrics.completed_this_week], ['Registros de dolor esta semana', metrics.feedback_this_week]]" :key="item[0]" class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ item[0] }}</p><p class="mt-2 text-3xl font-semibold text-slate-900">{{ item[1] }}</p></article>
        </section>
    </ProfessionalLayout>
</template>
