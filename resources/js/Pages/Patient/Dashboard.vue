<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PatientLayout from '@/Layouts/PatientLayout.vue';
defineProps({ patient: Object, assignment: Object });
</script>
<template><Head title="Inicio paciente" /><PatientLayout><section class="rounded-3xl bg-white p-6 shadow-sm"><p class="text-sm font-medium text-teal-700">Hola {{ patient?.first_name || '' }}</p><template v-if="assignment"><h2 class="mt-2 text-2xl font-semibold">Tu rutina de hoy</h2><p class="mt-4 text-lg font-medium">{{ assignment.routine.name }}</p><p class="mt-1 text-slate-500">{{ assignment.routine.objective || 'Seguí las indicaciones de tu profesional.' }}</p><Link :href="route('patient.routines.show', assignment.id)" class="mt-6 block rounded-2xl bg-teal-600 px-5 py-4 text-center text-lg font-bold text-white">COMENZAR</Link></template><template v-else><h2 class="mt-2 text-xl font-semibold">No tenés una rutina activa hoy</h2><p class="mt-2 text-slate-500">Cuando tu profesional la asigne, aparecerá acá.</p></template></section></PatientLayout></template>
