<script setup lang="ts">
import { parseDate } from '@internationalized/date';
import type { DateValue } from '@internationalized/date';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import {
    CalendarCell,
    CalendarCellTrigger,
    CalendarGrid,
    CalendarGridBody,
    CalendarGridHead,
    CalendarGridRow,
    CalendarHeadCell,
    CalendarHeader,
    CalendarHeading,
    CalendarNext,
    CalendarPrev,
    CalendarRoot,
} from 'reka-ui';
import { computed } from 'vue';

// Dates go in and out as YYYY-MM-DD strings.
const props = defineProps<{
    modelValue: string;
    min: string;
    label: string;
}>();
const emit = defineEmits<{ 'update:modelValue': [value: string] }>();

const selected = computed(() =>
    props.modelValue ? parseDate(props.modelValue) : undefined,
);

const pick = (date: DateValue | undefined) => {
    emit('update:modelValue', date ? date.toString() : '');
};

const chosen = computed(() =>
    props.modelValue
        ? new Date(`${props.modelValue}T00:00:00`).toLocaleDateString('en-PH', {
              weekday: 'long',
              month: 'long',
              day: 'numeric',
              year: 'numeric',
          })
        : 'No date picked yet',
);

const arrow =
    'flex size-9 items-center justify-center rounded-full hover:bg-slate-100 data-disabled:pointer-events-none data-disabled:opacity-30 dark:hover:bg-neutral-800';
</script>

<template>
    <div class="w-full max-w-xs">
        <CalendarRoot
            v-slot="{ weekDays, grid }"
            :model-value="selected"
            :default-placeholder="selected ?? parseDate(min)"
            :min-value="parseDate(min)"
            :calendar-label="label"
            weekday-format="short"
            locale="en-PH"
            prevent-deselect
            class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
            @update:model-value="pick"
        >
            <CalendarHeader class="flex items-center justify-between">
                <CalendarPrev :class="arrow">
                    <ChevronLeft class="size-4" aria-hidden="true" />
                </CalendarPrev>
                <CalendarHeading class="text-sm font-bold" />
                <CalendarNext :class="arrow">
                    <ChevronRight class="size-4" aria-hidden="true" />
                </CalendarNext>
            </CalendarHeader>

            <CalendarGrid
                v-for="month in grid"
                :key="month.value.toString()"
                class="mt-2 w-full table-fixed border-collapse"
            >
                <CalendarGridHead>
                    <CalendarGridRow>
                        <CalendarHeadCell
                            v-for="day in weekDays"
                            :key="day"
                            class="pb-1 text-xs font-semibold text-slate-400 dark:text-neutral-500"
                        >
                            {{ day.slice(0, 2) }}
                        </CalendarHeadCell>
                    </CalendarGridRow>
                </CalendarGridHead>
                <CalendarGridBody>
                    <CalendarGridRow
                        v-for="(week, index) in month.rows"
                        :key="index"
                    >
                        <CalendarCell
                            v-for="date in week"
                            :key="date.toString()"
                            :date="date"
                            class="p-0.5 text-center"
                        >
                            <CalendarCellTrigger
                                :day="date"
                                :month="month.value"
                                class="mx-auto flex size-9 cursor-pointer items-center justify-center rounded-full text-sm outline-none hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-[#356df1] data-disabled:pointer-events-none data-disabled:text-slate-300 data-outside-view:invisible data-selected:bg-[#356df1] data-selected:font-bold data-selected:text-white data-today:font-bold data-today:ring-1 data-today:ring-[#356df1] dark:hover:bg-neutral-800 dark:data-disabled:text-neutral-600"
                            />
                        </CalendarCell>
                    </CalendarGridRow>
                </CalendarGridBody>
            </CalendarGrid>
        </CalendarRoot>
        <p class="mt-2 text-xs text-slate-500 dark:text-neutral-400">
            {{ chosen }}
        </p>
    </div>
</template>
