<script setup>
import { Head } from '@inertiajs/vue3';
import PatientLayout from '@/Layouts/PatientLayout.vue';
defineProps({ assignments: Array, summary: Object });
</script>
<template>
    <Head title="Mi progreso" />
    <PatientLayout title="Mi progreso">
        <section class="grid grid-cols-3 gap-2"><div v-for="item in [['Adherencia', `${summary.adherence}%`], ['Completados', summary.completed], ['Omitidos', summary.skipped]]" :key="item[0]" class="rounded-2xl bg-white p-3 text-center shadow-sm"><p class="text-2xl font-bold text-teal-700">{{ item[1] }}</p><p class="mt-1 text-xs text-slate-500">{{ item[0] }}</p></div></section>
        <section class="mt-5 space-y-4"><article v-for="assignment in assignments" :key="assignment.id" class="rounded-2xl bg-white p-5 shadow-sm"><h2 class="font-semibold">{{ assignment.routine.name }}</h2><p class="mt-1 text-sm text-slate-500">{{ assignment.completed_logs_count }} de {{ assignment.logs_count }} registros completados</p><div v-if="assignment.feedback.length" class="mt-4 border-t pt-3"><p class="mb-2 text-sm font-medium">Dolor informado</p><div v-for="feedback in assignment.feedback.slice(0, 3)" :key="feedback.id" class="flex justify-between py-1 text-sm text-slate-600"><span>{{ new Date(feedback.performed_at).toLocaleDateString('es-AR') }}</span><span>{{ feedback.pain_before ?? '—' }} → {{ feedback.pain_after ?? '—' }}</span></div></div></article><div v-if="!assignments.length" class="rounded-2xl bg-white p-8 text-center text-slate-500 shadow-sm">Tu progreso aparecerá cuando comiences una rutina.</div></section>
    </PatientLayout>
</template>
