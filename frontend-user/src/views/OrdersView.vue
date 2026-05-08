<script setup lang="ts">
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { getOrders } from "../api/orders";
import type { Order } from "../types";
import { formatCurrency } from "../utils/format";

const route = useRoute();
const loading = ref(true);
const errorMessage = ref("");
const orders = ref<Order[]>([]);

const createdOrderNo = computed(() => String(route.query.created ?? ""));

async function fetchOrders() {
  loading.value = true;
  errorMessage.value = "";

  try {
    orders.value = await getOrders();
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "加载订单失败";
  } finally {
    loading.value = false;
  }
}

onMounted(fetchOrders);
</script>

<template>
  <section class="section-block">
    <div class="section-head">
      <div>
        <p class="eyebrow">Orders</p>
        <h1 class="page-title">我的订单</h1>
      </div>
    </div>

    <div v-if="createdOrderNo" class="status-success banner-notice">
      新订单 {{ createdOrderNo }} 已创建成功
    </div>

    <div v-if="loading" class="panel-empty">正在加载订单列表...</div>
    <div v-else-if="errorMessage" class="panel-empty panel-error">
      {{ errorMessage }}
    </div>
    <div v-else-if="orders.length === 0" class="panel-empty">
      暂时还没有订单记录
    </div>
    <div v-else class="orders-stack">
      <article
        v-for="order in orders"
        :key="order.id"
        class="order-card"
      >
        <div class="order-card-head">
          <div>
            <strong>{{ order.order_no }}</strong>
            <p>{{ order.customer_name }} · {{ order.phone }}</p>
          </div>
          <div class="order-right">
            <span class="order-status">{{ order.status }}</span>
            <strong>{{ formatCurrency(order.total_amount) }}</strong>
          </div>
        </div>

        <p class="order-address">{{ order.address }}</p>

        <div class="order-items">
          <div
            v-for="item in order.items"
            :key="`${order.id}-${item.product_id}`"
            class="order-item"
          >
            <span>{{ item.product_name }}</span>
            <span>x{{ item.quantity }}</span>
            <span>{{ formatCurrency(item.subtotal) }}</span>
          </div>
        </div>
      </article>
    </div>
  </section>
</template>
