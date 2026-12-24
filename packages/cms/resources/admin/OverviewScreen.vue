<script setup lang="ts">
import { ArrowRight, Files, Inbox, Plus } from "lucide-vue-next";
import { t } from "./locale";
import { formatDateTime, formatRelative } from "./dates";
import { hasNewerDraft, publicationMark, stateLabel, workflowMark } from "./states";
import StateMark from "./StateMark.vue";

export type RecordSummary = {
  id: number;
  collection_id: number;
  label: string;
  state: string;
  published_id: number | null;
  draft_id: number | null;
  publish_at: string | null;
  updated_at: string;
};
export type CollectionSummary = {
  id: number;
  total: number;
  states: Record<string, number>;
  unpublished?: number;
  changed?: number;
  scheduled?: number;
};
export type Overview = { collections: CollectionSummary[]; recent: RecordSummary[] };
type OverviewCollection = {
  id: number; name: string; kind: string; can_create?: boolean; definition: { states?: string[] };
};
type Filter = { publication?: string; state?: string };

const props = defineProps<{
  counts?: Record<string, number>;
  collections: OverviewCollection[];
  overview: Overview | null;
  failed: boolean;
  canBuild: boolean;
}>();
const emit = defineEmits<{
  open: [record: RecordSummary];
  choose: [id: number, filter?: Filter];
  create: [id: number];
  build: [];
  retry: [];
}>();

const totalOf = (id: number) => props.overview?.collections.find((item) => item.id === id)?.total ?? 0;
const collectionOf = (id: number) => props.collections.find((collection) => collection.id === id);
function mark(record: RecordSummary) {
  const collection = collectionOf(record.collection_id);
  return collection?.kind === "content"
    ? publicationMark(record)
    : workflowMark(record.state, collection?.definition.states);
}

type Task = { key: string; text: string; filter: Filter; waiting: boolean };
function tasks(collection: OverviewCollection): Task[] {
  const summary = props.overview?.collections.find((item) => item.id === collection.id);
  if (!summary) return [];
  if (collection.kind === "content") {
    return ([
      ["changed", t("Nowsze szkice: {0}", summary.changed ?? 0), true],
      ["unpublished", t("Nieopublikowane: {0}", summary.unpublished ?? 0), false],
      ["scheduled", t("Zaplanowane: {0}", summary.scheduled ?? 0), false],
    ] as const).filter(([key]) => summary[key]).map(([key, text, waiting]) =>
      ({ key, text, waiting, filter: { publication: key } }));
  }
  const states = collection.definition.states ?? [];
  return states.slice(0, -1).filter((state) => summary.states[state]).map((state, index) => ({
    key: state,
    text: `${stateLabel(state)}: ${summary.states[state]}`,
    filter: { state },
    waiting: index === 0,
  }));
}
</script>

<template>
  <dl class="stat-strip">
    <div v-for="(label, key) in { records: t('Wszystkie rekordy'), published: t('Opublikowane treści'), media: t('Pliki w bibliotece') }" :key="key">
      <dt>{{ label }}</dt>
      <dd>{{ counts?.[key] ?? 0 }}</dd>
    </div>
  </dl>

  <section v-if="!collections.length" class="panel-card p-8 lg:p-10">
    <h2 class="max-w-lg text-2xl font-semibold tracking-tight">{{ t("Zacznij od pierwszej kolekcji") }}</h2>
    <p class="mt-3 max-w-lg text-base-content/70">
      {{ t("Kolekcja to zestaw podobnych rzeczy: stron, zgłoszeń albo produktów. Podaj jej pola, a panel przygotuje listę i formularz.") }}
    </p>
    <button v-if="canBuild" type="button" class="btn btn-primary mt-6" @click="emit('build')">
      {{ t("Otwórz builder") }}<ArrowRight :size="16" aria-hidden="true" />
    </button>
  </section>

  <div v-else class="grid items-start gap-6 xl:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)]">
    <section aria-labelledby="overview-recent" class="panel-card overflow-hidden xl:order-1">
      <h2 id="overview-recent" class="panel-card-title">{{ t("Ostatnio zmieniane") }}</h2>
      <div v-if="failed" class="flex flex-wrap items-center gap-3 px-5 pb-5 text-sm">
        <span>{{ t("Nie udało się wczytać ostatnich zmian.") }}</span>
        <button type="button" class="btn btn-sm" @click="emit('retry')">{{ t("Spróbuj ponownie") }}</button>
      </div>
      <div v-else-if="!overview" class="space-y-3 px-5 pb-5" aria-hidden="true">
        <div v-for="row in 5" :key="row" class="skeleton h-9 rounded-field" />
      </div>
      <p v-else-if="!overview.recent.length" class="px-5 pb-6 text-sm text-base-content/70">
        {{ t("Tu pojawią się pierwsze rekordy.") }}
      </p>
      <ul v-else class="divide-y divide-base-300 border-t border-base-300">
        <li v-for="record in overview.recent" :key="record.id">
          <button type="button" class="recent-row" @click="emit('open', record)">
            <span class="min-w-0">
              <span class="block truncate font-medium">{{ record.label }}</span>
              <span class="block truncate text-xs text-base-content/70">{{ collectionOf(record.collection_id)?.name }}</span>
            </span>
            <span class="flex flex-wrap justify-end gap-x-3 gap-y-1">
              <StateMark :mark="mark(record)" />
              <span v-if="hasNewerDraft(record)" class="tag-attention">{{ t("Nowszy szkic") }}</span>
            </span>
            <span class="hidden w-28 text-right text-xs text-base-content/70 sm:block" :title="formatDateTime(record.updated_at)">
              {{ formatRelative(record.updated_at) }}
            </span>
          </button>
        </li>
      </ul>
    </section>

    <section aria-labelledby="overview-collections" class="panel-card overflow-hidden xl:order-2">
      <h2 id="overview-collections" class="panel-card-title">{{ t("Twoje kolekcje") }}</h2>
      <ul class="divide-y divide-base-300 border-t border-base-300">
        <li v-for="collection in collections" :key="collection.id" class="flex items-start gap-3 px-5 py-4">
          <component
            :is="collection.kind === 'content' ? Files : Inbox" :size="18"
            class="mt-0.5 shrink-0 text-primary" aria-hidden="true"
          />
          <div class="min-w-0 flex-1">
            <button type="button" class="block w-full text-left hover:underline" @click="emit('choose', collection.id)">
              <span class="block font-medium">{{ collection.name }}</span>
              <span class="block text-xs text-base-content/70">
                {{ collection.kind === "content" ? t("Treści") : t("Dane aplikacji") }}<template v-if="overview">
                  · {{ t("Rekordy: {0}", totalOf(collection.id)) }}</template>
              </span>
            </button>
            <div class="mt-1.5 flex min-h-6 flex-wrap items-center gap-1.5">
              <button
                v-for="task in tasks(collection)" :key="task.key" type="button"
                :class="task.waiting ? 'tag-attention' : 'tag'" @click="emit('choose', collection.id, task.filter)"
              >{{ task.text }}</button>
              <span v-if="overview && !tasks(collection).length" class="text-xs text-base-content/70">
                {{ t("Wszystko załatwione") }}
              </span>
            </div>
          </div>
          <button
            v-if="collection.can_create" type="button" class="btn btn-sm btn-square"
            :aria-label="t('Nowy rekord: {0}', collection.name)" :title="t('Nowy rekord: {0}', collection.name)"
            @click="emit('create', collection.id)"
          ><Plus :size="16" aria-hidden="true" /></button>
        </li>
      </ul>
    </section>
  </div>
</template>
