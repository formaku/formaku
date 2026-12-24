<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, ref, useId, watch, type Component } from "vue";
import { Search } from "lucide-vue-next";
import { t } from "./locale";

export type Command = { key: string; label: string; hint?: string; icon: Component; run: () => void };
const props = defineProps<{ commands: Command[]; find: (text: string) => Promise<Command[]> }>();

const id = useId();
const dialog = ref<HTMLDialogElement | null>(null);
const input = ref<HTMLInputElement | null>(null);
const list = ref<HTMLElement | null>(null);
const query = ref("");
const active = ref(0);
const records = ref<Command[]>([]);
const searching = ref(false);
const failed = ref(false);
let timer: ReturnType<typeof setTimeout> | undefined;
let requestId = 0;

const plain = (text: string) =>
  text.toLowerCase().replaceAll("ł", "l").normalize("NFD").replace(/[\u0300-\u036f]/g, "");
const screens = computed(() => {
  const words = plain(query.value).split(/\s+/).filter(Boolean);
  return props.commands.filter(({ label, hint }) => {
    const text = plain(`${label} ${hint ?? ""}`);
    return words.every((word) => text.includes(word));
  });
});
const results = computed(() => [...records.value, ...screens.value]);

watch(query, (text) => {
  clearTimeout(timer);
  const current = ++requestId;
  active.value = 0;
  failed.value = false;
  searching.value = text.trim().length > 1;
  if (!searching.value) {
    records.value = [];
    return;
  }
  timer = setTimeout(async () => {
    try {
      const found = await props.find(text.trim());
      if (current === requestId) records.value = found;
    } catch {
      if (current !== requestId) return;
      records.value = [];
      failed.value = true;
    } finally {
      if (current === requestId) searching.value = false;
    }
  }, 220);
});

function open() {
  if (!dialog.value || dialog.value.open || document.querySelector("dialog[open]")) return;
  query.value = "";
  records.value = [];
  active.value = 0;
  dialog.value.showModal();
  // Safari leaves the focus outside the dialog when it opens from the keyboard.
  input.value?.focus();
}
defineExpose({ open });

function run(command?: Command) {
  if (!command) return;
  dialog.value?.close();
  command.run();
}

async function move(offset: number) {
  if (!results.value.length) return;
  active.value = (active.value + offset + results.value.length) % results.value.length;
  await nextTick();
  list.value?.querySelector('[aria-selected="true"]')?.scrollIntoView({ block: "nearest" });
}

function shortcut(event: KeyboardEvent) {
  if ((event.metaKey || event.ctrlKey) && !event.shiftKey && !event.altKey && event.key.toLowerCase() === "k") {
    event.preventDefault();
    open();
  }
}
onMounted(() => window.addEventListener("keydown", shortcut));
onBeforeUnmount(() => {
  clearTimeout(timer);
  window.removeEventListener("keydown", shortcut);
});
</script>

<template>
  <Teleport to="body">
    <dialog ref="dialog" class="modal items-start" :aria-label="t('Szukaj w panelu')" @click.self="dialog?.close()">
      <div class="modal-box mt-[12vh] max-w-xl overflow-hidden p-0">
        <div class="flex items-center gap-3 border-b border-base-300 px-4">
          <Search :size="18" class="shrink-0 text-base-content/70" aria-hidden="true" />
          <input
            ref="input"
            v-model="query"
            class="h-14 w-full bg-transparent text-base outline-none"
            role="combobox"
            aria-expanded="true"
            aria-autocomplete="list"
            autocomplete="off"
            maxlength="200"
            :aria-label="t('Szukaj w panelu')"
            :aria-controls="id + '-list'"
            :aria-activedescendant="results.length ? `${id}-${active}` : undefined"
            :placeholder="t('Tytuł, kolekcja albo ekran')"
            @keydown.down.prevent="move(1)"
            @keydown.up.prevent="move(-1)"
            @keydown.enter.prevent="run(results[active])"
          />
          <kbd class="kbd kbd-sm">Esc</kbd>
        </div>
        <ul :id="id + '-list'" ref="list" role="listbox" class="max-h-[50vh] overflow-y-auto p-2" :aria-label="t('Wyniki')">
          <li
            v-for="(command, index) in results"
            :id="`${id}-${index}`"
            :key="command.key"
            role="option"
            class="flex cursor-pointer items-center gap-3 rounded-field px-3 py-2.5 text-sm"
            :class="{ 'bg-base-200': index === active }"
            :aria-selected="index === active"
            @pointermove="active = index"
            @click="run(command)"
          >
            <component :is="command.icon" :size="17" class="shrink-0 text-base-content/70" aria-hidden="true" />
            <span class="min-w-0 truncate font-medium">{{ command.label }}</span>
            <span v-if="command.hint" class="ml-auto shrink-0 text-xs text-base-content/70">{{ command.hint }}</span>
          </li>
        </ul>
        <p v-if="failed" class="px-5 pb-4 text-sm text-error">{{ t("Nie udało się przeszukać rekordów.") }}</p>
        <p v-else-if="!results.length" class="px-5 pb-5 text-sm text-base-content/70">
          {{ searching ? t("Szukam…") : t("Nic nie pasuje. Spróbuj krótszego słowa.") }}
        </p>
      </div>
    </dialog>
  </Teleport>
</template>
