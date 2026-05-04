<script setup>
  import { onMounted, ref } from "vue";
  import Column from "primevue/column";
  import DataTable from "primevue/datatable";
  import ContentHeader from "@/components/shareable/ContentHeader.vue";
  import EmptyState from "@/components/shareable/EmptyState.vue";
  import LoadingSkeleton from "@/components/shareable/LoadingSkeleton.vue";
  import api from "@/axios/api";
  import Paginator from "primevue/paginator";
  import Badges from "@/components/shareable/Badges.vue";
  import { useDateConverter } from "@/composables/dateConverter";

  onMounted(() => {
    fetchAuditLogs(1);
  });

  const { dateConverter, formatTime } = useDateConverter();
  const auditLogs = ref([]);
  const loading = ref(false);
  const first = ref(0);
  const rows = ref(10);
  const totalRecords = ref(0);
  const currentPage = ref(1);

  const fetchAuditLogs = async (page = 1) => {
    loading.value = true;
    try {
      const response = await api.get('/v1/audit-logs', {
        params: { page }
      });

      if (response.data.success) {
        const paginationData  = response.data.auditLogs

        auditLogs.value       = paginationData.data || []
        totalRecords.value    = paginationData.total || 0
        currentPage.value     = paginationData.current_page || 1
        rows.value            = paginationData.per_page || 10
      } else {
        console.error('Error fetching audit logs:', response.data.message)
      }

    } catch (error) {
      console.error('Error fetching audit logs:', error);
    } finally {
      loading.value = false;
    }
  };

  const handlePageChange = (event) => {
      fetchAuditLogs(event.page + 1);
  };

  const getActionVariant = (log) => {
    const action = (
      log?.properties?.event ||
      log?.event ||
      log?.description?.split(' ')?.[0] || ''
    ).toLowerCase();

    return {
      created: 'emerald',
      updated: 'blue',
      deleted: 'red',
      submitted: 'emerald',
      validated: 'violet',
    }[action] || 'yellow';
  };

  const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
  const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template>
  <ContentHeader :title="'Admin'" :description="'Audit Trail'"/>
  <LoadingSkeleton v-if="loading" :loading="loading" :rows="10" />
  <EmptyState v-else-if="auditLogs.length === 0"
              title="No audit logs yet."
              description="Audit logs will appear here as system activities occur."
  />
  <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
    <DataTable :value="auditLogs"
              stripedRows
              responsiveLayout="scroll"
              tableStyle="min-width: 50rem">
      <Column field="created_at" header="Date & Time" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
        <template #body="slotProps">
          <div class="flex flex-col leading-tight">
            <span class="text-sm font-medium text-gray-900">
              {{ dateConverter(slotProps.data.created_at) }}
            </span>
            <span class="text-xs text-gray-500">
              {{ formatTime(slotProps.data.created_at) }}
            </span>
          </div>
        </template>
      </Column>
      <Column header="User" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
        <template #body="slotProps">
              {{ slotProps.data.causer?.name ?? 'System' }}
          <p class="text-xs text-slate-500">
            {{ slotProps.data.causer?.roles?.map(r => r.name).join(', ') ?? 'No role' }}
          </p>  
        </template>
      </Column>
      <Column field="description" header="Action" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
        <template #body="slotProps">
          <Badges v-if="slotProps.data.description" :variant="getActionVariant(slotProps.data)">
            {{ slotProps.data.description.charAt(0).toUpperCase() + slotProps.data.description.slice(1) }}
          </Badges>
        </template>
      </Column>
      <Column header="Description"   :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
        <template #body="slotProps">
          <span class="">
            {{ slotProps.data.log_name }} {{ slotProps.data.description }}
          </span>
        </template>
      </Column>
    </DataTable>
    <Paginator v-model:first="first"
              :rows="rows"
              :totalRecords="totalRecords"
              @page="handlePageChange"/>
  </div>
</template>