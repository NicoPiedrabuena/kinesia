<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import ExerciseForm from './ExerciseForm.vue';
const props = defineProps({ exercise: Object });
const form = useForm({ name: props.exercise.name, category: props.exercise.category, body_area: props.exercise.body_area, description: props.exercise.description ?? '', instructions: props.exercise.instructions ?? '', active: props.exercise.active, image: null, video: null, _method: 'patch' });
const submit = () => form.post(route('professional.exercises.update', props.exercise.id), { forceFormData: true });
</script>
<template><Head :title="`Editar ${exercise.name}`" /><ProfessionalLayout title="Editar ejercicio"><form class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" @submit.prevent="submit"><ExerciseForm :form="form" :exercise="exercise" /><div class="mt-6 flex justify-end gap-3"><Link :href="route('professional.exercises.show', exercise.id)" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium">Cancelar</Link><button :disabled="form.processing" class="rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-50">Guardar cambios</button></div></form></ProfessionalLayout></template>
