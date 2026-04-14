<script setup>
    import DashboardCard from '@/components/ui/DashboardCard.vue';
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';
    import { ref, computed, onMounted } from 'vue';

    const { visible } = useSidebarVisibleStore();
    const metrics = ref({
        totalSubmissions: 156,
        pendingValidation: 23,
        validated: 127,
        rejected: 6,
        completionRate: 81.4,
        avgValidationTime: '2.3 hrs',

    });

    const recentSubmissions = ref([
        { id: 1, user: 'John Doe', semester: 'Fall 2026', status: 'pending', items: 12, date: '2 hrs ago' },
        { id: 2, user: 'Jane Smith', semester: 'Fall 2026', status: 'validated', items: 8, date: '5 hrs ago' },
        { id: 3, user: 'Mike Johnson', semester: 'Fall 2026', status: 'pending', items: 15, date: '1 day ago' },
    ]);

    const statusCounts = computed(() => ({
        pending: recentSubmissions.value.filter(s => s.status === 'pending').length,
        validated: recentSubmissions.value.filter(s => s.status === 'validated').length,
    }));
</script>

<template>
    <section class="mx-auto w-full max-w-7xl space-y-6">
        <header class="space-y-1">
            <p class="section-caption uppercase tracking-[0.16em]">Admin</p>
            <h1 class="section-title font-extrabold">Dashboard</h1>
        </header>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <DashboardCard title="Total Submissions"    :value="metrics.totalSubmissions"   desc="All time submissions" />
            <DashboardCard title="Pending Validation"   :value="metrics.pendingValidation"  desc="Awaiting review"      valueColor="text-amber-600 dark:text-amber-400" />
            <DashboardCard title="Validated"            :value="metrics.validated"          desc="Submissions approved" valueColor="text-green-600 dark:text-green-400" />
            <DashboardCard title="Total Users"          :value="metrics.avgValidationTime"  desc="Active users"         valueColor="text-blue-600 dark:text-blue-400" />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
            <div class="surface-card rounded-lg p-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Recent Submissions</h2>
                <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="py-3 text-left font-medium text-gray-600 dark:text-gray-400">User</th>
                        <th class="py-3 text-left font-medium text-gray-600 dark:text-gray-400">Semester</th>
                        <th class="py-3 text-left font-medium text-gray-600 dark:text-gray-400">Items</th>
                        <th class="py-3 text-left font-medium text-gray-600 dark:text-gray-400">Status</th>
                        <th class="py-3 text-left font-medium text-gray-600 dark:text-gray-400">Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="submission in recentSubmissions" :key="submission.id" class="border-b border-gray-100 dark:border-gray-800">
                        <td class="py-3 text-gray-900 dark:text-white">{{ submission.user }}</td>
                        <td class="py-3 text-gray-600 dark:text-gray-400">{{ submission.semester }}</td>
                        <td class="py-3 text-gray-600 dark:text-gray-400">{{ submission.items }}</td>
                        <td class="py-3">
                        <span :class="[
                            'inline-block rounded-full px-3 py-1 text-xs font-medium',
                            submission.status === 'pending' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                        ]">
                            {{ submission.status }}
                        </span>
                        </td>
                        <td class="py-3 text-gray-600 dark:text-gray-400">{{ submission.date }}</td>
                    </tr>
                    </tbody>
                </table>
                </div>
            </div>
            </div>

            <div class="space-y-6">
                <div class="surface-card rounded-lg p-6">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                    <div class="space-y-2">
                        <a href="/admin/validate-gobags" class="btn-brand block w-full text-center">Review Pending</a>
                        <button class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Export Report</button>
                    </div>
                </div>

                <div class="surface-card rounded-lg p-6">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Status Overview</h2>
                    <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Pending</span>
                        <span class="text-lg font-semibold text-amber-600">{{ statusCounts.pending }}</span>
                    </div>
                    <div class="bg-amber-100 dark:bg-amber-900" style="height: 8px; border-radius: 4px;"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Validated</span>
                        <span class="text-lg font-semibold text-green-600">{{ statusCounts.validated }}</span>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900" style="height: 8px; border-radius: 4px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>