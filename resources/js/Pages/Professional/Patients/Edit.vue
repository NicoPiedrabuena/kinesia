<script setup>
import { Head } from '@inertiajs/vue3';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import PatientForm from './PatientForm.vue';
defineProps({ patient: Object });
</script>
<template><Head :title="`Editar ${patient.full_name}`" /><ProfessionalLayout title="Editar paciente"><PatientForm :patient="patient" /></ProfessionalLayout></template>
