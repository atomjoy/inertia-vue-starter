<script setup>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { fab } from '@fortawesome/free-brands-svg-icons'

const props = defineProps({
  name: {
    type: String,
    required: true // np. 'faGithub', 'faGoogle', 'faLinkedinIn'
  }
})
</script>

<template>  
  <FontAwesomeIcon v-if="fab[name]" :icon="fab[name]" class="w-5 h-5" />
</template>