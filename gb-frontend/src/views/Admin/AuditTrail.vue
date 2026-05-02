<script setup>
  import { onMounted, ref } from "vue";
  import DataTable from 'primevue/datatable';
  import Column from "primevue/column";
  import ContentHeader from "@/components/shareable/ContentHeader.vue";
  import LoadingSkeleton from "@/components/shareable/LoadingSkeleton.vue";
  import EmptyState from "@/components/shareable/EmptyState.vue";

  onMounted(() => {
  });

  const auditLogs = ref([
    {
      timestamp: "2026-05-02 10:15",
      user: "Juan Dela Cruz",
      action: "CREATE",
      module: "Checklist",
      details: "Created checklist item"
    },
    {
      timestamp: "2026-05-02 10:20",
      user: "Maria Santos",
      action: "UPDATE",
      module: "Division",
      details: "Assigned division to checklist"
    }
  ]);

  const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
  const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template>
  <ContentHeader :title="'Admin'" :description="'Audit Trail'"/>
  <LoadingSkeleton v-if="loading" :loading="loading" :rows="10" />
  <EmptyState v-else-if="auditLogs.length === 0"
              title="No users yet."
              description="Create your first user to get started."
  />
  <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
    <DataTable :value="auditLogs"
                stripedRows
                responsiveLayout="scroll"
                tableStyle="min-width: 50rem">

      <Column field="timestamp" header="Date & Time"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass"/>
      <Column field="user"      header="User"         :headerClass="tableHeaderClass" :bodyClass="tableBodyClass"/>
      <Column field="action"    header="Action"       :headerClass="tableHeaderClass" :bodyClass="tableBodyClass"/>
      <Column field="module"    header="Module"       :headerClass="tableHeaderClass" :bodyClass="tableBodyClass"/>
      <Column field="details"   header="Details"      :headerClass="tableHeaderClass" :bodyClass="tableBodyClass"/>
    </DataTable>
  </div>
</template>