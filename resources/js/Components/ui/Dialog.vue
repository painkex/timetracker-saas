<script setup>
import { cn } from '@/lib/utils';

const props = defineProps({
  show: Boolean,
  class: {
    type: String,
    default: '',
  },
});

defineEmits(['close']);
</script>

<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
    <div class="fixed inset-0 bg-black/50 transition-opacity" @click="$emit('close')"></div>
    
    <div :class="cn('relative z-50 w-full max-w-lg transform overflow-hidden rounded-lg bg-white p-6 shadow-xl transition-all dark:bg-gray-800', props.class)">
      <div class="absolute right-4 top-4">
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-500">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <slot />
    </div>
  </div>
</template>
