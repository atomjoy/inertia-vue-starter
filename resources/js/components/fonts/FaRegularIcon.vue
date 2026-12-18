<script setup>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { far } from '@fortawesome/free-regular-svg-icons';

const props = defineProps({
  name: {
    type: String,
    required: true // np. 'faHome'
  }
})
</script>

<template>  
  <FontAwesomeIcon v-if="far[name]" :icon="far[name]" class="w-5 h-5" />
</template>