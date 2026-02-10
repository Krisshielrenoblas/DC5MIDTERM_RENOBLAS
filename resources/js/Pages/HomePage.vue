<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-100">
        <h1 class="text-4xl font-bold mb-4">
            Online Clinic Appointment System
        </h1>

        <p class="mb-6 text-gray-600">
            Book your clinic appointments easily.
        </p>

        <div class="space-x-4">
            <Link href="/login" class="px-4 py-2 bg-blue-500 text-white rounded">
                Login
            </Link>
            <Link href="/register" class="px-4 py-2 bg-green-500 text-white rounded">
                Register
            </Link>
        </div>
    </div>
</template>
