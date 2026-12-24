<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from "vue";
import { X } from "lucide-vue-next";
import { t } from "./locale";

defineProps<{ url: string }>();
const emit = defineEmits<{ close: [] }>();
const widths = { desktop: 1280, tablet: 768, mobile: 390 } as const;
const viewport = ref<keyof typeof widths>("desktop");
const stage = ref<HTMLElement | null>(null);
const stageSize = ref({ width: 0, height: 0 });
// The page keeps its real width, so its breakpoints work, and is scaled down to fit the column.
const scale = computed(() => Math.min(1, (stageSize.value.width || widths[viewport.value]) / widths[viewport.value]));
const frameStyle = computed(() => ({
  width: `${widths[viewport.value]}px`,
  height: `${stageSize.value.height / scale.value}px`,
  transform: `scale(${scale.value})`,
  marginLeft: `${Math.max(0, (stageSize.value.width - widths[viewport.value] * scale.value) / 2)}px`,
}));

let scrollTop = 0;
// Every save reloads the frame. Return to the place the author was looking at.
function restoreScroll(event: Event) {
  const page = (event.target as HTMLIFrameElement).contentWindow;
  if (!page) return;
  page.scrollTo(0, scrollTop);
  page.addEventListener("scroll", () => { scrollTop = page.scrollY; }, { passive: true });
}

let observer: ResizeObserver | undefined;
onMounted(() => {
  observer = new ResizeObserver(([entry]) => {
    stageSize.value = { width: entry.contentRect.width, height: entry.contentRect.height };
  });
  if (stage.value) observer.observe(stage.value);
});
onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
  <section id="record-preview" class="page-preview" aria-labelledby="record-preview-heading">
    <header class="flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-base-300 px-4 py-2.5">
      <h2 id="record-preview-heading" class="font-semibold">{{ t("Podgląd strony") }}</h2>
      <p class="mr-auto text-xs text-base-content/70">{{ t("Ostatni zapisany szkic") }}</p>
      <select v-model="viewport" class="select select-sm w-auto" :aria-label="t('Szerokość podglądu')">
        <option value="desktop">{{ t("Komputer · 1280 px") }}</option>
        <option value="tablet">Tablet · 768 px</option>
        <option value="mobile">{{ t("Telefon · 390 px") }}</option>
      </select>
      <button type="button" class="btn btn-sm btn-square btn-ghost" :aria-label="t('Zamknij podgląd')" @click="emit('close')">
        <X :size="16" aria-hidden="true" />
      </button>
    </header>
    <div ref="stage" class="min-h-0 flex-1 overflow-hidden bg-base-200">
      <iframe
        :src="url"
        :title="t('Podgląd zapisanego szkicu')"
        sandbox="allow-same-origin"
        referrerpolicy="no-referrer"
        class="block max-w-none origin-top-left border-0 bg-white"
        :style="frameStyle"
        @load="restoreScroll"
      ></iframe>
    </div>
  </section>
</template>
