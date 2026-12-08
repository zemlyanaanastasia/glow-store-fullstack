<script setup>
defineProps({
  product: { type: Object, required: true }
})
defineEmits(['add-to-cart'])
</script>

<template>
  <article class="product-card">
    <div class="product-image-wrap">
      <img :src="product.image" :alt="product.name" class="product-image" loading="lazy">
      <span v-if="product.badge" class="product-badge">{{ product.badge }}</span>
      <span class="product-category">{{ product.category }}</span>
    </div>
    <div class="product-info">
      <p class="product-brand">{{ product.brand }}</p>
      <h3>{{ product.name }}</h3>
      <p class="product-description">{{ product.description }}</p>
      <div class="product-bottom">
        <div class="price-group">
          <span class="product-price">{{ product.price }} ₴</span>
          <span v-if="product.oldPrice" class="old-price">{{ product.oldPrice }} ₴</span>
        </div>
        <button class="add-button" type="button" @click="$emit('add-to-cart', product)" :aria-label="`Додати ${product.name} у кошик`">
          <span>+</span>
          <span class="add-button-text">Додати</span>
        </button>
      </div>
    </div>
  </article>
</template>
