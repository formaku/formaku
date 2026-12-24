<script setup lang="ts">
import { watch } from "vue";
import { useEditor, EditorContent } from "@tiptap/vue-3";
import StarterKit from "@tiptap/starter-kit";
import { Bold, Heading2, Heading3, Italic, List, ListOrdered, Quote, Redo2, Undo2 } from "lucide-vue-next";
import { t } from "./locale";

const props = defineProps<{ modelValue: any; label: string }>();
const emit = defineEmits(["update:modelValue"]);
const editor = useEditor({
  extensions: [
    StarterKit.configure({
      codeBlock: false,
      horizontalRule: false,
      link: false,
      underline: false,
    }),
  ],
  content: props.modelValue ?? {
    type: "doc",
    content: [{ type: "paragraph" }],
  },
  editorProps: { attributes: () => ({ "aria-label": props.label }) },
  onUpdate: ({ editor }) => emit("update:modelValue", editor.getJSON()),
});
const chain = () => editor.value!.chain().focus();
const formats = [
  { label: "Pogrubienie", icon: Bold, active: ["bold"], run: () => chain().toggleBold().run() },
  { label: "Kursywa", icon: Italic, active: ["italic"], run: () => chain().toggleItalic().run() },
  { label: "Nagłówek drugiego poziomu", icon: Heading2, active: ["heading", { level: 2 }], run: () => chain().toggleHeading({ level: 2 }).run() },
  { label: "Nagłówek trzeciego poziomu", icon: Heading3, active: ["heading", { level: 3 }], run: () => chain().toggleHeading({ level: 3 }).run() },
  { label: "Lista punktowana", icon: List, active: ["bulletList"], run: () => chain().toggleBulletList().run() },
  { label: "Lista numerowana", icon: ListOrdered, active: ["orderedList"], run: () => chain().toggleOrderedList().run() },
  { label: "Cytat", icon: Quote, active: ["blockquote"], run: () => chain().toggleBlockquote().run() },
] as const;
const isActive = ([name, attributes]: readonly [string, object?]) => editor.value?.isActive(name, attributes) ?? false;
watch(
  () => props.modelValue,
  (v) => {
    if (
      editor.value &&
      v &&
      JSON.stringify(editor.value.getJSON()) !== JSON.stringify(v)
    )
      editor.value.commands.setContent(v, { emitUpdate: false });
  },
  { deep: true },
);
</script>
<template>
  <div class="rounded-field border border-base-content/20 bg-base-100 focus-within:border-base-content/50">
    <div class="flex flex-wrap gap-0.5 border-b border-base-300 p-1" role="group" :aria-label="t('Formatowanie tekstu')">
      <button
        v-for="format in formats"
        :key="format.label"
        type="button"
        class="btn btn-sm btn-square btn-ghost"
        :aria-label="t(format.label)"
        :title="t(format.label)"
        :aria-pressed="isActive(format.active)"
        :disabled="!editor"
        @click="format.run"
      >
        <component :is="format.icon" :size="16" aria-hidden="true" />
      </button>
      <button
        type="button" class="btn btn-sm btn-square btn-ghost ml-auto" :aria-label="t('Cofnij')" :title="t('Cofnij')"
        :disabled="!editor?.can().undo()" @click="chain().undo().run()"
      >
        <Undo2 :size="16" aria-hidden="true" />
      </button>
      <button
        type="button" class="btn btn-sm btn-square btn-ghost" :aria-label="t('Ponów')" :title="t('Ponów')"
        :disabled="!editor?.can().redo()" @click="chain().redo().run()"
      >
        <Redo2 :size="16" aria-hidden="true" />
      </button>
    </div>
    <EditorContent :editor="editor" />
  </div>
</template>
