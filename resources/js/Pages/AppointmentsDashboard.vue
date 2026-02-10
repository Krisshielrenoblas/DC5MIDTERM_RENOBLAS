<script setup>
import { usePage } from '@inertiajs/vue3';
const user = usePage().props.auth.user;
</script>

<template>
    <div class="p-6">
        <h1 class="text-2xl font-bold">Dashboard</h1>

        <p class="mt-2">
            Welcome, <strong>{{ user.name }}</strong>
        </p>

        <p>
            Email: <strong>{{ user.email }}</strong>
        </p>

        <a href="/appointments" class="mt-4 inline-block text-blue-500">
            Go to Appointments
        </a>
    </div>
</template>
