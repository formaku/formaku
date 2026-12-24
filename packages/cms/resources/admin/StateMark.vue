<script setup lang="ts">
import type { Mark } from "./states";

// The three bars of the Formaku mark, filled from the bottom as the record moves forward.
defineProps<{ mark: Mark }>();
const bars = [
  { width: 5, y: 10 },
  { width: 9, y: 5.5 },
  { width: 14, y: 1 },
];
</script>

<template>
  <span class="state-mark" :data-tone="mark.tone">
    <svg viewBox="0 0 14 14" width="14" height="14" aria-hidden="true">
      <rect
        v-for="(bar, index) in bars"
        :key="bar.y"
        :width="bar.width"
        :y="bar.y"
        height="3"
        rx="0.9"
        :opacity="index < mark.level ? 1 : 0.22"
      />
    </svg>
    <span>{{ mark.label }}</span>
  </span>
</template>
