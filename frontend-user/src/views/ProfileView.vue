<script setup lang="ts">
import { computed, onMounted, ref } from "vue";
import { getOrders } from "../api/orders";
import { useCartStore } from "../stores/cart";
import type { Order } from "../types";
import { formatCurrency } from "../utils/format";

const cartStore = useCartStore();
const orders = ref<Order[]>([]);
const loading = ref(true);

const totalSpend = computed(() =>
  orders.value.reduce((sum, order) => sum + Number(order.total_amount || 0), 0)
);

async function loadProfileData() {
  loading.value = true;

  try {
    orders.value = await getOrders();
  } catch {
    orders.value = [];
  } finally {
    loading.value = false;
  }
}

onMounted(loadProfileData);
</script>

<template>
  <section class="profile-grid">
    <article class="section-block profile-card">
      <p class="eyebrow">Profile</p>
      <h1 class="page-title">个人中心</h1>
      <p class="detail-copy">
        这里先提供商城改造阶段的会员主页骨架，后续可以继续接入真实用户登录、地址、优惠券和积分系统。
      </p>

      <div class="profile-meta">
        <div>
          <span>会员昵称</span>
          <strong>演示用户</strong>
        </div>
        <div>
          <span>会员等级</span>
          <strong>成长会员</strong>
        </div>
        <div>
          <span>默认城市</span>
          <strong>上海</strong>
        </div>
      </div>
    </article>

    <article class="section-block stats-panel">
      <p class="eyebrow">Snapshot</p>
      <h2>账户概览</h2>

      <div class="summary-card vertical">
        <div>
          <span>购物车商品</span>
          <strong>{{ cartStore.totalCount }}</strong>
        </div>
        <div>
          <span>订单总数</span>
          <strong>{{ loading ? "--" : orders.length }}</strong>
        </div>
        <div>
          <span>累计消费</span>
          <strong>{{ loading ? "--" : formatCurrency(totalSpend) }}</strong>
        </div>
      </div>
    </article>
  </section>
</template>
