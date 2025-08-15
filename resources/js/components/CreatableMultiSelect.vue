<script setup lang="ts">
import { ref, computed, watch, onMounted, nextTick } from 'vue';

interface Option {
  id: number;
  name: string;
}

const props = defineProps<{
  options: Option[];
  label?: string;
  placeholder?: string;
  disabled?: boolean;
  ids?: number[]; // v-model:ids
  names?: string[]; // v-model:names (newly created)
  color?: 'blue' | 'purple' | 'gray';
}>();

const emit = defineEmits<{
  (e: 'update:ids', v: number[]): void;
  (e: 'update:names', v: string[]): void;
}>();

const query = ref('');
const open = ref(false);
const inputRef = ref<HTMLInputElement | null>(null);
const menuRef = ref<HTMLDivElement | null>(null);

const ids = ref<number[]>(props.ids ? [...props.ids] : []);
const names = ref<string[]>(props.names ? [...props.names] : []);

// Utility: shallow array equality
function eqArr<T>(a?: T[] | null, b?: T[] | null) {
  if (a === b) return true;
  if (!a || !b) return false;
  if (a.length !== b.length) return false;
  for (let i = 0; i < a.length; i++) if (a[i] !== b[i]) return false;
  return true;
}

let syncingFromProps = false;

// Sync down from props when they actually change
watch(() => props.ids, (v) => {
  syncingFromProps = true;
  if (!eqArr(v, ids.value)) ids.value = v ? [...v] : [];
  syncingFromProps = false;
}, { deep: false });

watch(() => props.names, (v) => {
  syncingFromProps = true;
  if (!eqArr(v, names.value)) names.value = v ? [...v] : [];
  syncingFromProps = false;
}, { deep: false });

// Emit up only when changed locally and not during prop sync
watch(ids, (v, oldV) => {
  if (syncingFromProps) return;
  if (!eqArr(v, oldV)) emit('update:ids', v);
}, { deep: false });

watch(names, (v, oldV) => {
  if (syncingFromProps) return;
  if (!eqArr(v, oldV)) emit('update:names', v);
}, { deep: false });

const selectedExisting = computed<Option[]>(() => {
  const map = new Map<number, Option>();
  for (const o of props.options || []) map.set(o.id, o);
  return ids.value.map(id => map.get(id)).filter(Boolean) as Option[];
});

const filtered = computed(() => {
  const q = query.value.trim().toLowerCase();
  const base = (props.options || []).filter(o => o.name.toLowerCase().includes(q));
  // Exclude already selected
  const selectedSet = new Set(ids.value);
  return base.filter(o => !selectedSet.has(o.id));
});

const canCreate = computed(() => {
  const q = query.value.trim();
  if (!q) return false;
  const lower = q.toLowerCase();
  // Prevent duplicate by name among options and names
  if ((props.options || []).some(o => o.name.toLowerCase() === lower)) return false;
  if (names.value.some(n => n.toLowerCase() === lower)) return false;
  return true;
});

function addExisting(opt: Option) {
  if (props.disabled) return;
  if (!ids.value.includes(opt.id)) {
    ids.value = [...ids.value, opt.id];
  }
  query.value = '';
  focusInputSoon();
}

function createFromQuery() {
  if (props.disabled) return;
  const q = query.value.trim();
  if (!q) return;
  const lower = q.toLowerCase();
  
  // If matches existing option by name, select it instead
  const match = (props.options || []).find(o => o.name.toLowerCase() === lower);
  if (match) {
    addExisting(match);
  } else if (!names.value.map(n => n.toLowerCase()).includes(lower)) {
    names.value = [...names.value, q];
  } else {
  }
  
  query.value = '';
  focusInputSoon();
}

function removeExisting(id: number) {
  ids.value = ids.value.filter(x => x !== id);
}
function removeNew(name: string) {
  names.value = names.value.filter(x => x !== name);
}

function onKeydown(e: KeyboardEvent) {
  if (e.key === 'Enter') {
    e.preventDefault();
    if (canCreate.value) createFromQuery();
  } else if (e.key === 'Backspace' && !query.value) {
    // Remove last chip
    if (names.value.length) names.value.pop();
    else if (ids.value.length) ids.value.pop();
  }
}

function focusInputSoon() { nextTick(() => inputRef.value?.focus()); }

function onClickOutside(ev: MouseEvent) {
  if (!open.value) return;
  const t = ev.target as Node;
  if (menuRef.value && !menuRef.value.contains(t)) {
    open.value = false;
  }
}

onMounted(() => {
  document.addEventListener('click', onClickOutside);
});

const colorClasses = computed(() => {
  const m = {
    blue: {
      chip: 'bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-900/40 dark:text-blue-200 dark:border-blue-700',
      create: 'text-blue-600 hover:bg-blue-50 dark:text-blue-300 dark:hover:bg-blue-900/30',
    },
    purple: {
      chip: 'bg-purple-50 text-purple-700 border border-purple-200 dark:bg-purple-900/40 dark:text-purple-200 dark:border-purple-700',
      create: 'text-purple-600 hover:bg-purple-50 dark:text-purple-300 dark:hover:bg-purple-900/30',
    },
    gray: {
      chip: 'bg-gray-100 text-gray-700 border border-gray-200 dark:bg-gray-700/50 dark:text-gray-200 dark:border-gray-600',
      create: 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50',
    },
  } as const;
  return m[props.color || 'gray'];
});
</script>

<template>
  <div class="w-full">
    <label v-if="props.label" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ props.label }}</label>
    <div ref="menuRef" class="relative">
      <!-- Input box with chips -->
      <div
        class="flex min-h-[38px] w-full flex-wrap items-center gap-1 rounded-lg border border-gray-300 bg-white px-2 py-1 text-sm focus-within:ring-2 focus-within:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        :class="{ 'opacity-60 cursor-not-allowed': disabled }"
        @click="!disabled && (open = true, focusInputSoon())"
      >
        <!-- Existing selected chips -->
        <span
          v-for="opt in selectedExisting"
          :key="'id-' + opt.id"
          class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs"
          :class="colorClasses.chip"
        >
          {{ opt.name }}
          <button type="button" class="ml-1 hover:opacity-80" @click.stop="removeExisting(opt.id)">×</button>
        </span>
        <!-- Newly created chips -->
        <span
          v-for="n in names"
          :key="'name-' + n"
          class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs"
          :class="colorClasses.chip"
        >
          {{ n }}
          <button type="button" class="ml-1 hover:opacity-80" @click.stop="removeNew(n)">×</button>
        </span>
        <!-- Text input -->
        <input
          ref="inputRef"
          v-model="query"
          type="text"
          :placeholder="(selectedExisting.length || names.length) ? '' : (placeholder || 'Search or create...')"
          class="flex-1 min-w-[8ch] bg-transparent py-1 outline-none placeholder-gray-400 dark:placeholder-gray-400"
          :disabled="disabled"
          @keydown="onKeydown"
          @focus="open = true"
        />
      </div>

      <!-- Dropdown -->
      <div v-if="open" class="absolute z-20 mt-1 w-full overflow-hidden rounded-md border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
        <ul class="max-h-56 overflow-y-auto py-1 text-sm">
          <li
            v-for="opt in filtered"
            :key="opt.id"
            class="cursor-pointer px-3 py-2 text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700"
            @click.prevent="addExisting(opt)"
          >
            {{ opt.name }}
          </li>
          <li v-if="canCreate" class="cursor-pointer px-3 py-2 flex items-center justify-between" @click.prevent="createFromQuery()">
            <span class="text-gray-700 dark:text-gray-200">Create "{{ query.trim() }}"</span>
            <span class="text-xs" :class="colorClasses.create">Enter</span>
          </li>
          <li v-if="!filtered.length && !canCreate" class="px-3 py-2 text-gray-400 dark:text-gray-500">No results</li>
        </ul>
      </div>
    </div>
  </div>
</template>

<style scoped>
</style>
