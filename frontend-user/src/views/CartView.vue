<script setup lang="ts">
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import { createOrder } from "../api/orders";
import { useCartStore } from "../stores/cart";
import { formatCurrency } from "../utils/format";

const router = useRouter();
const cartStore = useCartStore();
const creating = ref(false);
const message = ref("");
const errorMessage = ref("");

const form = reactive({
  customer_name: "演示用户",
  phone: "13800000000",
  address: "上海市浦东新区示例路 88 号",
  note: ""
});

async function submitOrder() {
  if (cartStore.items.length === 0) {
    errorMessage.value = "购物车为空，先选择一些商品吧";
    return;
  }

  creating.value = true;
  message.value = "";
  errorMessage.value = "";

  try {
    const result = await createOrder({
      ...form,
      items: cartStore.items.map((item) => ({
        product_id: item.id,
        quantity: item.quantity
      }))
    });

    message.value = `订单 ${result.order.order_no} 创建成功`;
    cartStore.clearCart();
    router.push({
      name: "orders",
      query: { created: result.order.order_no }
    });
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "创建订单失败";
  } finally {
    creating.value = false;
  }
}
</script>

<template>
  <section class="checkout-layout">
    <div class="section-block">
      <div class="section-head">
        <div>
          <p class="eyebrow">Cart</p>
          <h1 class="page-title">购物车与结算</h1>
        </div>
      </div>

      <div v-if="cartStore.items.length === 0" class="panel-empty">
        购物车还是空的，去商品中心挑选一些商品吧。
      </div>

      <div v-else class="cart-list">
        <article
          v-for="item in cartStore.items"
          :key="item.id"
          class="cart-item"
        >
          <div class="cart-item-main">
            <div class="cart-thumb">
              <img
                v-if="item.image_url"
                :src="item.image_url"
                :alt="item.name"
              />
              <div v-else class="media-fallback">商品图</div>
            </div>
            <div>
              <strong>{{ item.name }}</strong>
              <p>{{ item.category }}</p>
              <span>{{ formatCurrency(item.price) }}</span>
            </div>
          </div>

          <div class="cart-item-actions">
            <input
              :value="item.quantity"
              type="number"
              min="1"
              :max="item.stock"
              @input="
                cartStore.updateQuantity(
                  item.id,
                  Number(($event.target as HTMLInputElement).value)
                )
              "
            />
            <button class="button button-secondary" @click="cartStore.removeItem(item.id)">
              删除
            </button>
          </div>
        </article>
      </div>
    </div>

    <aside class="checkout-sidebar">
      <section class="section-block order-form-card">
        <p class="eyebrow">Checkout</p>
        <h2>提交演示订单</h2>

        <label class="field">
          <span>收货人</span>
          <input v-model="form.customer_name" type="text" />
        </label>
        <label class="field">
          <span>手机号</span>
          <input v-model="form.phone" type="text" />
        </label>
        <label class="field">
          <span>收货地址</span>
          <textarea v-model="form.address" rows="3" />
        </label>
        <label class="field">
          <span>订单备注</span>
          <textarea v-model="form.note" rows="3" />
        </label>

        <div class="summary-card">
          <div>
            <span>商品件数</span>
            <strong>{{ cartStore.totalCount }}</strong>
          </div>
          <div>
            <span>订单金额</span>
            <strong>{{ formatCurrency(cartStore.totalAmount) }}</strong>
          </div>
        </div>

        <button class="button button-primary full-width" :disabled="creating" @click="submitOrder">
          {{ creating ? "正在提交..." : "提交订单" }}
        </button>
        <p v-if="message" class="status-success">{{ message }}</p>
        <p v-if="errorMessage" class="status-error">{{ errorMessage }}</p>
      </section>
    </aside>
  </section>
</template>
