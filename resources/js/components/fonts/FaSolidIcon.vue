<script setup>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { fas } from '@fortawesome/free-solid-svg-icons';

const props = defineProps({
  name: {
    type: String,
    required: true // np. 'faHome'
  }
})
</script>

<template>  
  <FontAwesomeIcon v-if="fas[name]" :icon="fas[name]" class="w-5 h-5" />
</template>