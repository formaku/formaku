import { t } from "./locale";

// Keep in step with packages/cms/src/Services/StateLabels.php, which names the states in the customer portal.
const stateLabels: Record<string, string> = {
  new: "Nowe",
  in_progress: "W toku",
  waiting: "Oczekuje",
  accepted: "Zaakceptowane",
  rejected: "Odrzucone",
  done: "Gotowe",
  closed: "Zamknięte",
  cancelled: "Anulowane",
};

/** A readable name of a workflow state. Names written by the project's author stay as they are. */
export function stateLabel(state: string): string {
  if (Object.hasOwn(stateLabels, state)) return t(stateLabels[state]);
  if (!/^[a-z][a-z0-9_]*$/.test(state)) return state;
  const words = state.replaceAll("_", " ");
  return words[0].toUpperCase() + words.slice(1);
}

export type MarkTone = "quiet" | "live" | "attention";
export type Mark = { level: 1 | 2 | 3; tone: MarkTone; label: string };
type Publishable = { published_id?: number | null; draft_id?: number | null; publish_at?: string | null };

export function hasNewerDraft(record: Publishable): boolean {
  return !!record.published_id && !!record.draft_id && record.draft_id !== record.published_id;
}

/** How far a page is on its way to the public site: a draft, a scheduled page or a published one. */
export function publicationMark(record: Publishable): Mark {
  if (record.published_id) return { level: 3, tone: "live", label: t("Opublikowano") };
  return { level: record.publish_at ? 2 : 1, tone: "quiet", label: t("Szkic") };
}

/** How far a record is in the workflow of its collection. The first state waits for someone to pick it up. */
export function workflowMark(state: string, states: string[] = []): Mark {
  const index = Math.max(0, states.indexOf(state));
  const last = states.length - 1;
  if (last < 1) return { level: 1, tone: "quiet", label: stateLabel(state) };
  if (index === 0) return { level: 1, tone: "attention", label: stateLabel(state) };
  return index === last
    ? { level: 3, tone: "live", label: stateLabel(state) }
    : { level: 2, tone: "quiet", label: stateLabel(state) };
}
