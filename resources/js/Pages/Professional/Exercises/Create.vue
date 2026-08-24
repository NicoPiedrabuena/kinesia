<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import ExerciseForm from './ExerciseForm.vue';
const form = useForm({ name: '', category: '', body_area: '', description: '', instructions: '', active: true, image: null, video: null });
const submit = () => form.post(route('professional.exercises.store'), { forceFormData: true });
</script>
<template><Head title="Nuevo ejercicio" /><ProfessionalLayout title="Nuevo ejercicio"><form class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" @submit.prevent="submit"><ExerciseForm :form="form" /><div class="mt-6 flex justify-end gap-3"><Link :href="route('professional.exercises.index')" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium">Cancelar</Link><button :disabled="form.processing" class="rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-50">Guardar ejercicio</button></div></form></ProfessionalLayout></template>
