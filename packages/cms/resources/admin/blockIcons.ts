import type { Component } from "vue";
import {
  AlignLeft, Columns2, Image, LayoutGrid, MessageCircleQuestionMark, MousePointerClick, PanelTop, Puzzle, SquareStack,
} from "lucide-vue-next";
import { isBuiltInBlock } from "./blocks";

const icons = {
  hero: PanelTop,
  text: AlignLeft,
  cta: MousePointerClick,
  image: Image,
  cards: LayoutGrid,
  faq: MessageCircleQuestionMark,
  container: SquareStack,
  columns: Columns2,
};

export function blockIcon(type: string): Component {
  return isBuiltInBlock(type) ? icons[type] : Puzzle;
}
