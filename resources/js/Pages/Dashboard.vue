<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const stats = ref({
    totalHours: 0,
    totalRevenue: 0,
    activeProjects: 0,
    pendingInvoices: 0,
    recentTimeEntries: []
});

const projectStats = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const [dashboardRes, projectsRes] = await Promise.all([
            axios.get('/api/statistics/dashboard'),
            axios.get('/api/statistics/projects')
        ]);
        
        stats.value = dashboardRes.data;
        projectStats.value = projectsRes.data.projects;
    } catch (error) {
        console.error('Error fetching statistics:', error);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">
                    <!-- Total Hours Card -->
                    <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Hours</p>
                                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                        {{ stats.totalHours }}
                                    </p>
                                </div>
                                <div class="p-3 bg-blue-100 rounded-full dark:bg-blue-900">
                                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Revenue Card -->
                    <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Revenue</p>
                                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                        ${{ stats.totalRevenue.toFixed(2) }}
                                    </p>
                                </div>
                                <div class="p-3 bg-green-100 rounded-full dark:bg-green-900">
                                    <svg class="w-8 h-8 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Projects Card -->
                    <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Active Projects</p>
                                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                        {{ stats.activeProjects }}
                                    </p>
                                </div>
                                <div class="p-3 bg-purple-100 rounded-full dark:bg-purple-900">
                                    <svg class="w-8 h-8 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Invoices Card -->
                    <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pending Invoices</p>
                                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                        {{ stats.pendingInvoices }}
                                    </p>
                                </div>
                                <div class="p-3 bg-yellow-100 rounded-full dark:bg-yellow-900">
                                    <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project Statistics -->
                <div class="mb-8 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                            Project Statistics
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Project</th>
                                        <th scope="col" class="px-6 py-3">Hours</th>
                                        <th scope="col" class="px-6 py-3">Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="project in projectStats" :key="project.id" 
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            {{ project.title }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ project.hours }}
                                        </td>
                                        <td class="px-6 py-4">
                                            ${{ project.revenue.toFixed(2) }}
                                        </td>
                                    </tr>
                                    <tr v-if="projectStats.length === 0">
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                            No projects found
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Time Entries -->
                <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Recent Time Entries
                            </h3>
                            <Link :href="route('time-entries.index')" 
                                class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                View All
                            </Link>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Project</th>
                                        <th scope="col" class="px-6 py-3">Start Time</th>
                                        <th scope="col" class="px-6 py-3">Duration</th>
                                        <th scope="col" class="px-6 py-3">Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="entry in stats.recentTimeEntries" :key="entry.id"
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            {{ entry.project?.title || 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ new Date(entry.start_time).toLocaleString() }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ entry.duration ? entry.duration.toFixed(2) + 'h' : 'Running...' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ entry.notes || '-' }}
                                        </td>
                                    </tr>
                                    <tr v-if="stats.recentTimeEntries.length === 0">
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                            No recent time entries
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 gap-6 mt-8 md:grid-cols-3">
                    <Link :href="route('clients.index')" 
                        class="flex items-center justify-center p-6 text-center transition-colors bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div>
                            <svg class="w-12 h-12 mx-auto mb-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Manage Clients</h4>
                        </div>
                    </Link>

                    <Link :href="route('projects.index')" 
                        class="flex items-center justify-center p-6 text-center transition-colors bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div>
                            <svg class="w-12 h-12 mx-auto mb-3 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Manage Projects</h4>
                        </div>
                    </Link>

                    <Link :href="route('time-entries.index')" 
                        class="flex items-center justify-center p-6 text-center transition-colors bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div>
                            <svg class="w-12 h-12 mx-auto mb-3 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Track Time</h4>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
