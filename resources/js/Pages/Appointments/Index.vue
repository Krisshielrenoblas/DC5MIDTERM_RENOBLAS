<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    appointments: Array
});

const form = useForm({
    patient_name: '',
    appointment_date: '',
    doctor: ''
});

function submit() {
    form.post('/appointments');
}
</script>

<template>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Appointments</h1>

        <!-- Form -->
        <form @submit.prevent="submit" class="space-y-3 mb-6">
            <input
                v-model="form.patient_name"
                placeholder="Patient Name"
                class="border p-2 w-full"
            />

            <input
                type="date"
                v-model="form.appointment_date"
                class="border p-2 w-full"
            />

            <input
                v-model="form.doctor"
                placeholder="Doctor"
                class="border p-2 w-full"
            />

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Add Appointment
            </button>
        </form>

        <!-- List -->
        <div>
            <h2 class="text-xl font-semibold mb-2">Your Appointments</h2>

            <ul>
                <li
                    v-for="appt in appointments"
                    :key="appt.id"
                    class="border p-3 mb-2"
                >
                    <strong>{{ appt.patient_name }}</strong>
                    — {{ appt.appointment_date }}
                    with Dr. {{ appt.doctor }}
                </li>
            </ul>
        </div>
    </div>
</template>
