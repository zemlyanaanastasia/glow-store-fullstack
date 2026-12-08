<script setup>
defineProps({
  item: { type: Object, required: true }
})
defineEmits(['increase', 'decrease', 'remove'])
</script>

<template>
  <article class="cart-item">
    <img :src="item.image" :alt="item.name" class="cart-item-image">
    <div class="cart-item-main">
      <p class="product-brand">{{ item.brand }}</p>
      <h3>{{ item.name }}</h3>
      <strong>{{ item.price }} ₴</strong>
      <div class="cart-item-controls">
        <div class="quantity-control" :aria-label="`Кількість: ${item.quantity}`">
          <button type="button" @click="$emit('decrease', item.id)" aria-label="Зменшити кількість">−</button>
          <span>{{ item.quantity }}</span>
          <button type="button" @click="$emit('increase', item.id)" aria-label="Збільшити кількість">+</button>
        </div>
        <button class="remove-button" type="button" @click="$emit('remove', item.id)">Видалити</button>
      </div>
    </div>
  </article>
</template>
