<script setup lang="ts">
import { computed, nextTick, ref, watch } from "vue";
import {
  ArrowUpRight, Box, Files, Image, Inbox, LayoutDashboard, Layers, LogOut, Plug, Puzzle, Settings, Shapes, Sparkles, X,
} from "lucide-vue-next";
import { t } from "./locale";

type MenuCollection = { id: number; name: string; kind: string };
const props = defineProps<{
  base: string;
  user?: { name?: string };
  collections: MenuCollection[];
  waiting: Map<number, number>;
  section: string;
  selectedId?: number;
  canBuild: boolean;
  hasExtensions: boolean;
  open: boolean;
}>();
const emit = defineEmits<{ navigate: [section: string]; choose: [id: number]; close: [] }>();
const closeButton = ref<HTMLButtonElement | null>(null);
const logoutUrl = document.querySelector<HTMLMetaElement>('meta[name="formaku-logout"]')?.content;
const csrf = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;

const groups = computed(() => [
  {
    title: t("Budowanie"),
    items: props.canBuild ? [
      { key: "builder", label: t("Buduj"), icon: Shapes },
      { key: "agency", label: t("Portale B2B"), icon: Layers },
      { key: "ai", label: t("Asystent AI"), icon: Sparkles },
      { key: "assistant", label: t("Asystent witryny"), icon: Plug },
    ] : [],
  },
  {
    title: t("System"),
    items: [
      ...(props.canBuild ? [{ key: "releases", label: t("Wydania"), icon: Box }] : []),
      { key: "settings", label: t("Ustawienia"), icon: Settings },
    ],
  },
].filter((group) => group.items.length));
const current = (key: string) =>
  props.section === key || (key === "builder" && props.section === "schema") ? "page" : undefined;

watch(() => props.open, async (open) => {
  if (!open) return;
  await nextTick();
  closeButton.value?.focus();
});
</script>

<template>
  <div v-if="open" class="fixed inset-0 z-30 bg-black/45 lg:hidden" aria-hidden="true" @click="emit('close')" />
  <aside class="panel-menu" :class="{ 'panel-menu-open': open }" @keydown.esc="emit('close')">
    <div class="flex items-center justify-between gap-2 px-3">
      <a :href="base" class="flex items-center gap-2.5 rounded-field text-white" aria-label="Formaku">
        <span class="brand-mark"><i /><i /><i /></span>
        <strong class="text-2xl font-semibold tracking-[-.05em]">formaku<span class="text-[#e08a63]">.</span></strong>
      </a>
      <button ref="closeButton" type="button" class="menu-icon lg:hidden" :aria-label="t('Zamknij menu')" @click="emit('close')">
        <X :size="20" aria-hidden="true" />
      </button>
    </div>
    <nav class="mt-7 flex flex-col gap-0.5" :aria-label="t('Menu panelu')">
      <button type="button" class="menu-item" :aria-current="current('dashboard')" @click="emit('navigate', 'dashboard')">
        <LayoutDashboard :size="17" aria-hidden="true" />{{ t("Przegląd") }}
      </button>
      <h2 class="menu-heading">{{ t("Treści i dane") }}</h2>
      <button
        v-for="collection in collections"
        :key="collection.id"
        type="button"
        class="menu-item"
        :aria-current="section === 'records' && selectedId === collection.id ? 'page' : undefined"
        @click="emit('choose', collection.id)"
      >
        <component :is="collection.kind === 'content' ? Files : Inbox" :size="17" aria-hidden="true" />
        <span class="min-w-0 truncate">{{ collection.name }}</span>
        <span v-if="waiting.get(collection.id)" class="menu-count" aria-hidden="true">{{ waiting.get(collection.id) }}</span>
      </button>
      <button type="button" class="menu-item" :aria-current="current('media')" @click="emit('navigate', 'media')">
        <Image :size="17" aria-hidden="true" />Media
      </button>
      <button
        v-if="hasExtensions" type="button" class="menu-item"
        :aria-current="current('extensions')" @click="emit('navigate', 'extensions')"
      >
        <Puzzle :size="17" aria-hidden="true" />{{ t("Rozszerzenia") }}
      </button>
      <template v-for="group in groups" :key="group.title">
        <h2 class="menu-heading">{{ group.title }}</h2>
        <button
          v-for="item in group.items" :key="item.key" type="button" class="menu-item"
          :aria-current="current(item.key)" @click="emit('navigate', item.key)"
        >
          <component :is="item.icon" :size="17" aria-hidden="true" />{{ item.label }}
        </button>
      </template>
      <a href="/portal" class="menu-item md:hidden"><ArrowUpRight :size="17" aria-hidden="true" />{{ t("Portal klienta") }}</a>
    </nav>
    <div class="mt-auto flex items-center gap-2.5 border-t border-white/12 pl-2 pt-4">
      <span class="grid size-9 shrink-0 place-items-center rounded-field bg-white/12 font-semibold text-white" aria-hidden="true">
        {{ user?.name?.[0] }}
      </span>
      <div class="min-w-0 flex-1 text-xs">
        <strong class="block truncate text-sm font-medium text-white">{{ user?.name }}</strong>
        <span class="whitespace-nowrap">Formaku 0.1.0 alpha</span>
      </div>
      <form v-if="logoutUrl" method="post" :action="logoutUrl">
        <input type="hidden" name="_token" :value="csrf" />
        <button class="menu-icon" :aria-label="t('Wyloguj się')" :title="t('Wyloguj się')">
          <LogOut :size="18" aria-hidden="true" />
        </button>
      </form>
    </div>
  </aside>
</template>
