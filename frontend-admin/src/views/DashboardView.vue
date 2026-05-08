<script setup lang="ts">
import { onMounted, ref } from "vue";
import { getDashboard } from "../api/admin";
import type { DashboardStats } from "../types";
import { formatCurrency } from "../utils/format";

const loading = ref(true);
const errorMessage = ref("");
const dashboard = ref<DashboardStats | null>(null);

async function loadDashboard() {
  loading.value = true;
  errorMessage.value = "";

  try {
    dashboard.value = await getDashboard();
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "加载仪表盘失败";
  } finally {
    loading.value = false;
  }
}

onMounted(loadDashboard);
</script>

<template>
  <section v-if="loading" class="panel-empty">正在加载仪表盘...</section>
  <section v-else-if="errorMessage" class="panel-empty panel-error">
    {{ errorMessage }}
  </section>
  <template v-else-if="dashboard">
    <section class="stats-grid">
      <article class="stat-card">
        <span>商品总数</span>
        <strong>{{ dashboard.productCount }}</strong>
      </article>
      <article class="stat-card">
        <span>分类数量</span>
        <strong>{{ dashboard.categoryCount }}</strong>
      </article>
      <article class="stat-card">
        <span>订单总数</span>
        <strong>{{ dashboard.orderCount }}</strong>
      </article>
      <article class="stat-card">
        <span>订单总额</span>
        <strong>{{ formatCurrency(dashboard.orderAmount) }}</strong>
      </article>
      <article class="stat-card">
        <span>低库存商品</span>
        <strong>{{ dashboard.lowStockProducts }}</strong>
      </article>
      <article class="stat-card">
        <span>客户数量</span>
        <strong>{{ dashboard.customerCount }}</strong>
      </article>
    </section>

    <section class="admin-grid">
      <article class="panel-card">
        <div class="panel-head">
          <div>
            <p class="eyebrow">Orders</p>
            <h3>最新订单</h3>
          </div>
        </div>

        <div v-if="dashboard.latestOrders.length === 0" class="panel-empty slim">
          暂时还没有订单
        </div>
        <div v-else class="stack-list">
          <div
            v-for="order in dashboard.latestOrders"
            :key="order.id"
            class="stack-item"
          >
            <div>
              <strong>{{ order.order_no }}</strong>
              <p>{{ order.customer_name }} · {{ order.phone }}</p>
            </div>
            <div class="stack-right">
              <span>{{ order.status }}</span>
              <strong>{{ formatCurrency(order.total_amount) }}</strong>
            </div>
          </div>
        </div>
      </article>

      <article class="panel-card">
        <div class="panel-head">
          <div>
            <p class="eyebrow">Category</p>
            <h3>分类分布</h3>
          </div>
        </div>

        <div v-if="dashboard.categorySummary.length === 0" class="panel-empty slim">
          暂无分类数据
        </div>
        <div v-else class="stack-list">
          <div
            v-for="item in dashboard.categorySummary"
            :key="item.category"
            class="stack-item"
          >
            <span>{{ item.category }}</span>
            <strong>{{ item.product_count }} 件商品</strong>
          </div>
        </div>
      </article>
    </section>
  </template>
</template>
