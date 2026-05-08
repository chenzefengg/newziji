<script setup lang="ts">
import { onMounted, ref } from "vue";
import { getOrders } from "../api/admin";
import type { Order } from "../types";
import { formatCurrency } from "../utils/format";

const loading = ref(true);
const orders = ref<Order[]>([]);

async function loadOrders() {
  loading.value = true;

  try {
    orders.value = await getOrders();
  } catch {
    orders.value = [];
  } finally {
    loading.value = false;
  }
}

onMounted(loadOrders);
</script>

<template>
  <section class="panel-card">
    <div class="panel-head">
      <div>
        <p class="eyebrow">Orders</p>
        <h3>订单管理</h3>
      </div>
    </div>

    <div v-if="loading" class="panel-empty slim">正在加载订单...</div>
    <div v-else-if="orders.length === 0" class="panel-empty slim">还没有订单记录</div>
    <div v-else class="stack-list">
      <div
        v-for="order in orders"
        :key="order.id"
        class="stack-item stack-order"
      >
        <div>
          <strong>{{ order.order_no }}</strong>
          <p>{{ order.customer_name }} · {{ order.phone }}</p>
          <p>{{ order.address }}</p>
        </div>
        <div class="stack-right">
          <span>{{ order.status }}</span>
          <strong>{{ formatCurrency(order.total_amount) }}</strong>
        </div>
      </div>
    </div>
  </section>
</template>
