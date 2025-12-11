<?php

<template>
  <div>
    <h1>Orders</h1>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Total</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="order in orders.data" :key="order.id">
          <td>{{ order.id }}</td>
          <td>{{ order.user.name }}</td>
          <td>{{ order.total }}</td>
          <td>{{ order.status }}</td>
          <td>
            <inertia-link :href="route('admin.orders.show', order.id)">View</inertia-link>
            <a :href="route('admin.orders.invoice', order.id)" target="_blank">Invoice (PDF)</a>
          </td>
        </tr>
      </tbody>
    </table>

    <div style="margin-top:10px">
      <!-- pagination component or simple links -->
      <div v-if="orders.links">
        <a v-for="link in orders.links" :key="link.label" v-if="link.url" :href="link.url" v-html="link.label"></a>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({ orders: Object })
</script>
