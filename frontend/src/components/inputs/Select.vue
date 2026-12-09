<script setup="js">
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue'

const props = defineProps({
    modelValue: { type: [String, Number, Array], default: '' },
    placeholder: { type: String, default: '' },
    disabled: { type: Boolean, default: false },
    autofocus: { type: Boolean, default: false },
    required: { type: Boolean, default: false },
    label: { type: String, default: '' },
    error: { type: String, default: '' },
    name: { type: String, default: '' },
    id: { type: String, default: '' },
    classes: { type: String, default: '' },
    help: { type: String, default: '' },
    options: { type: Array, required: true },
    multiple: { type: Boolean, default: false },
    closeOnSelect: { type: Boolean, default: true }
})

const emit = defineEmits([
    'update:modelValue',
    'change'
])

const container = ref(null)
const input = ref(null)

const isOpen = ref(false)
const search = ref('')
const highlightedIndex = ref(-1)

const selectedValues = computed(() => {
    if (!props.multiple) {
        return []
    }

    return Array.isArray(props.modelValue) ? props.modelValue : []
})

const selectedOption = computed(() => {
    if (props.multiple) {
        return null
    }

    return props.options.find(
        option => String(option.value) === String(props.modelValue)
    ) || null
})

const selectedOptions = computed(() => {
    if (!props.multiple) {
        return []
    }

    return props.options.filter(option =>
        selectedValues.value.some(
            value => String(value) === String(option.value)
        )
    )
})

const isSelected = (option) => {
    if (props.multiple) {
        return selectedValues.value.some(
            value => String(value) === String(option.value)
        )
    }

    return String(option.value) === String(props.modelValue)
}

const filteredOptions = computed(() => {
    const query = search.value.trim().toLowerCase()

    if (!query) {
        return props.options
    }

    return props.options.filter(option =>
        String(option.label)
            .toLowerCase()
            .includes(query)
    )
})

const displayValue = computed(() => {
    if (props.multiple) {
        return search.value
    }

    if (isOpen.value) {
        return search.value
    }

    return selectedOption.value?.label || ''
})

const displayPlaceholder = computed(() => {
    if (props.multiple && selectedOptions.value.length) {
        return ''
    }

    return props.placeholder
})

const open = async () => {
    if (props.disabled) {
        return
    }

    isOpen.value = true
    search.value = props.multiple
        ? ''
        : (selectedOption.value?.label || '')
    highlightedIndex.value = -1

    await nextTick()

    input.value?.focus()
}

const close = () => {
    isOpen.value = false
    search.value = ''
    highlightedIndex.value = -1
}

const toggle = () => {
    if (isOpen.value) {
        close()
    } else {
        open()
    }
}

const emitChange = (value, option) => {
    emit('update:modelValue', value)

    emit('change', {
        target: { value },
        option
    })
}

const selectOption = (option) => {
    if (props.multiple) {
        const exists = selectedValues.value.some(
            value => String(value) === String(option.value)
        )

        const next = exists
            ? selectedValues.value.filter(
                value => String(value) !== String(option.value)
            )
            : [...selectedValues.value, option.value]

        emitChange(next, option)

        search.value = ''
        highlightedIndex.value = -1

        if (props.closeOnSelect) {
            close()
        } else {
            nextTick(() => input.value?.focus())
        }

        return
    }

    emitChange(option.value, option)
    close()
}

const removeValue = (option) => {
    if (!props.multiple) {
        return
    }

    const next = selectedValues.value.filter(
        value => String(value) !== String(option.value)
    )

    emitChange(next, option)

    if (isOpen.value) {
        nextTick(() => input.value?.focus())
    }
}

const clear = () => {
    const emptyValue = props.multiple ? [] : ''

    emitChange(emptyValue, null)

    search.value = ''
    highlightedIndex.value = -1

    if (isOpen.value) {
        nextTick(() => input.value?.focus())
    }
}

const hasValue = computed(() => {
    if (props.multiple) {
        return selectedValues.value.length > 0
    }

    return props.modelValue !== ''
})

const handleInput = (event) => {
    search.value = event.target.value
    highlightedIndex.value = filteredOptions.value.length
        ? 0
        : -1

    if (!isOpen.value) {
        isOpen.value = true
    }
}

const handleBackspace = () => {
    if (
        props.multiple &&
        !search.value &&
        selectedOptions.value.length
    ) {
        removeValue(selectedOptions.value[selectedOptions.value.length - 1])
    }
}

const handleKeydown = (event) => {
    if (props.disabled) {
        return
    }

    if (!isOpen.value) {
        if (
            event.key === 'ArrowDown' ||
            event.key === 'Enter' ||
            event.key === ' '
        ) {
            event.preventDefault()
            open()
        }

        return
    }

    switch (event.key) {
        case 'ArrowDown':
            event.preventDefault()

            if (!filteredOptions.value.length) {
                return
            }

            highlightedIndex.value =
                highlightedIndex.value < filteredOptions.value.length - 1
                    ? highlightedIndex.value + 1
                    : 0

            break

        case 'ArrowUp':
            event.preventDefault()

            if (!filteredOptions.value.length) {
                return
            }

            highlightedIndex.value =
                highlightedIndex.value > 0
                    ? highlightedIndex.value - 1
                    : filteredOptions.value.length - 1

            break

        case 'Enter':
            event.preventDefault()

            if (
                highlightedIndex.value >= 0 &&
                filteredOptions.value[highlightedIndex.value]
            ) {
                selectOption(
                    filteredOptions.value[highlightedIndex.value]
                )
            }

            break

        case 'Backspace':
            handleBackspace()
            break

        case 'Escape':
            event.preventDefault()
            close()
            break

        case 'Tab':
            close()
            break
    }
}

const handleClickOutside = (event) => {
    if (!container.value?.contains(event.target)) {
        close()
    }
}

onMounted(() => {
    document.addEventListener('mousedown', handleClickOutside)
})

onBeforeUnmount(() => {
    document.removeEventListener('mousedown', handleClickOutside)
})
</script>

<template>
    <div ref="container" class="flex flex-col gap-1 m-2">
        <label v-if="label || $slots.label" :for="id" class="flex flex-row justify-start items-center gap-1 font-semibold text-zinc-900 dark:text-zinc-50 text-xs align-baseline whitespace-nowrap" :title="label">
            <template v-if="label">
                {{ label }}:

                <span v-if="required" class="font-bold text-[0.3rem] text-tomato-500">
                    <i class="bi bi-asterisk"></i>
                </span>
                <span v-if="help" class="font-bold" :alt="help" :title="help">
                    <i class="bi bi-info-circle-fill"></i>
                </span>
            </template>

            <slot v-else name="label" />
        </label>

        <div class="relative">
            <!-- Combobox -->
            <div class="flex items-center bg-zinc-100 dark:bg-zinc-800 border border-olive-wood-500 dark:border-zinc-600 rounded-md focus-within:outline focus-within:outline-olive-wood-500" :class="[
                classes,
                {
                    'opacity-50 cursor-not-allowed': disabled
                }
            ]">
                <div class="pl-3 text-zinc-500 dark:text-zinc-400">
                    <i class="bi bi-search"></i>
                </div>

                <div class="flex flex-wrap flex-1 items-center gap-1 py-1 pl-2 min-w-0">
                    <span v-for="option in selectedOptions" :key="option.value" class="inline-flex items-center gap-1 bg-olive-wood-500/20 px-2 py-0.5 rounded text-zinc-900 dark:text-zinc-100 text-xs">
                        {{ option.label }}

                        <button v-if="!disabled" type="button" class="hover:text-tomato-500" tabindex="-1" @mousedown.prevent @click="removeValue(option)">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>

                    <input ref="input" :id="id" :name="name" :value="displayValue" :placeholder="displayPlaceholder" :disabled="disabled" :required="required && !hasValue" :autofocus="autofocus" autocomplete="off" role="combobox" :aria-expanded="isOpen" aria-autocomplete="list" aria-multiselectable="multiple"
                        class="flex-1 bg-transparent px-1 focus:outline-none min-w-[4rem] text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-500 text-xs" @focus="open" @input="handleInput" @keydown="handleKeydown" />
                </div>

                <button v-if="hasValue && !disabled" type="button" class="px-2 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200" tabindex="-1" @mousedown.prevent @click="clear">
                    <i class="bi bi-x"></i>
                </button>

                <button type="button" class="px-3 border-zinc-300 dark:border-zinc-600 border-l text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200" :disabled="disabled" tabindex="-1" @mousedown.prevent @click="toggle">
                    <i class="bi" :class="isOpen
                        ? 'bi-chevron-up'
                        : 'bi-chevron-down'"></i>
                </button>
            </div>

            <div v-if="isOpen" class="right-0 left-0 z-50 absolute bg-zinc-100 dark:bg-zinc-800 shadow-lg mt-1 border border-zinc-300 dark:border-zinc-600 rounded-md max-h-60 overflow-y-auto">

                <div v-if="!filteredOptions.length" class="px-3 py-2 text-zinc-500 dark:text-zinc-400 text-xs">
                    No results found.
                </div>

                <button v-for="(option, index) in filteredOptions" :key="option.value" type="button" class="flex items-center px-3 py-2 w-full text-xs text-left transition-colors" :class="[
                    index === highlightedIndex
                        ? 'bg-zinc-200 dark:bg-zinc-700'
                        : 'hover:bg-zinc-200 dark:hover:bg-zinc-700',

                    isSelected(option)
                        ? 'font-semibold'
                        : ''
                ]" @mousedown.prevent @click="selectOption(option)" @mouseenter="highlightedIndex = index">
                    <span class="flex-1">
                        {{ option.label }}
                    </span>

                    <i v-if="isSelected(option)" class="ml-2 bi bi-check"></i>
                </button>
            </div>
        </div>

        <p v-if="error" class="text-olive-wood-500 text-xs">
            {{ error }}
        </p>
    </div>
</template>
