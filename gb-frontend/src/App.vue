<script setup>
  import Toast from 'primevue/toast'
  import ModalProvider from './provider/ModalProvider.vue';
  import { ConfirmDialog } from 'primevue';
</script>

<template>
  <RouterView />
  <Toast
    position="top-right"
    :pt="{
      root: { class: 'w-[24rem] max-w-[calc(100vw-1rem)]' },
      message: { class: 'rounded-xl border overflow-hidden' },
      messageContent: { class: 'items-start gap-3 p-3' },
      icon: { class: 'mt-0.5 shrink-0' },
      messageText: { class: 'min-w-0 flex-1' },
      summary: { class: 'text-sm font-semibold leading-5' },
      detail: { class: 'mt-1 text-sm leading-5 break-words' },
      closeButton: { class: 'mt-0.5 self-start shrink-0' }
    }"
  />
  <ModalProvider />
  <ConfirmDialog />
</template>
