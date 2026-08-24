<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
defineProps({ patients: Array });
const adherence = (assignment) => assignment.logs_count ? Math.round(assignment.completed_logs_count / assignment.logs_count * 100) : 0;
</script>
<template>
    <Head title="Seguimiento" />
    <ProfessionalLayout title="Seguimiento">
        <div v-if="patients.length" class="space-y-4">
            <article v-for="patient in patients" :key="patient.id" class="rounded-2xl border bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3"><div><Link :href="route('professional.patients.show', patient.id)" class="text-lg font-semibold text-teal-700">{{ patient.full_name }}</Link><p class="text-sm text-slate-500">{{ patient.routine_assignments.length }} tratamiento(s) activo(s)</p></div></div>
                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    <div v-for="assignment in patient.routine_assignments" :key="assignment.id" class="rounded-xl bg-slate-50 p-4"><div class="flex justify-between gap-2"><p class="font-medium">{{ assignment.routine.name }}</p><span class="text-sm font-semibold text-teal-700">{{ adherence(assignment) }}%</span></div><div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-200"><div class="h-full rounded-full bg-teal-500" :style="{ width: `${adherence(assignment)}%` }" /></div><p class="mt-2 text-xs text-slate-500">{{ assignment.completed_logs_count }} de {{ assignment.logs_count }} registros completados</p><p v-if="assignment.feedback[0]" class="mt-3 text-sm text-slate-600">Último registro: dolor {{ assignment.feedback[0].pain_before ?? '—' }} → {{ assignment.feedback[0].pain_after ?? '—' }} · {{ assignment.feedback[0].difficulty || 'sin dificultad informada' }}</p></div>
                </div>
            </article>
        </div>
        <div v-else class="rounded-2xl border border-dashed bg-white p-10 text-center text-slate-500">Todavía no hay tratamientos activos para seguir.</div>
    </ProfessionalLayout>
</template>
