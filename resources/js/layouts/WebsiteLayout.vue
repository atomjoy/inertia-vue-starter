<script setup>
import Header from '@/components/website/Header.vue'
import Footer from '@/components/website/Footer.vue'
</script>

<template>
	<div>
		<header>
			<Header />
		</header>

		<main>
			<slot />
		</main>

		<footer>
			<Footer />
		</footer>
	</div>
</template>
