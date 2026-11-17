<template>
  <component :is="layout">
    <router-view :key="$route.fullPath">

    </router-view>
  </component>
</template>

<script setup="js">
import { useI18n } from 'vue-i18n'
import { ref, computed, onMounted, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { useAuthStore } from '@/stores/authentication/authenticationStore'
import { useSessionMonitor } from '@/composables/useSessionMonitor.js'

const authStore = useAuthStore()

const { sessionUser } = storeToRefs(authStore)

useSessionMonitor()

const { t } = useI18n()
// send the intl to all the components
window.intl = t

const layout = computed(() => {
  if (sessionUser.value) {
    return 'Guest'
  }
  return 'Default'
})
</script>
