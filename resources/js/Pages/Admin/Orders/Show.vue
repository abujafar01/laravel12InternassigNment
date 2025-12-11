<template>
  <div>
    <h1>Order #{{ order.id }}</h1>
    <div>User: {{ order.user.name }} ({{ order.user.email }})</div>
    <div>Status: {{ order.status }}</div>

    <div style="margin-top:10px">
      <form @submit.prevent="changeStatus">
        <select v-model="form.status">
          <option value="pending">pending</option>
          <option value="processing">processing</option>
          <option value="completed">completed</option>
          <option value="cancelled">cancelled</option>
        </select>
        <button type="submit">Update Status</button>
      </form>
    </div>

    <div style="margin-top:10px">
      <a :href="route('admin.orders.invoice', order.id)" target="_blank">Download Invoice (PDF)</a>
    </div>

    <h3>Items</h3>
    <ul>
      <li v-for="item in order.items" :key="item.id">
        {{ item.product_name }} — {{ item.quantity }} × {{ item.price }} = {{ item.subtotal }}
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({ order: Object })
const form = ref({ status: props.order.status })

const changeStatus = () => {
  router.post(route('admin.orders.status', props.order.id), { status: form.value.status })
}
</script>
