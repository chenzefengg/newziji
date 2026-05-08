import { computed, ref, watch } from "vue";
import { defineStore } from "pinia";
import type { CartItem, Product } from "../types";
import { toNumber } from "../utils/format";

const STORAGE_KEY = "newziji-user-cart";

function loadCart(): CartItem[] {
  if (typeof window === "undefined") {
    return [];
  }

  try {
    const saved = window.localStorage.getItem(STORAGE_KEY);
    return saved ? (JSON.parse(saved) as CartItem[]) : [];
  } catch {
    return [];
  }
}

export const useCartStore = defineStore("cart", () => {
  const items = ref<CartItem[]>(loadCart());

  watch(
    items,
    (value) => {
      if (typeof window !== "undefined") {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify(value));
      }
    },
    { deep: true }
  );

  const totalCount = computed(() =>
    items.value.reduce((sum, item) => sum + item.quantity, 0)
  );
  const totalAmount = computed(() =>
    items.value.reduce((sum, item) => sum + item.price * item.quantity, 0)
  );

  function addItem(product: Product, quantity = 1) {
    const targetId = Number(product.id);
    const existing = items.value.find((item) => item.id === targetId);

    if (existing) {
      existing.quantity = Math.min(existing.quantity + quantity, existing.stock || 9999);
      return;
    }

    items.value.unshift({
      id: targetId,
      name: product.name,
      category: product.category,
      price: toNumber(product.price),
      stock: toNumber(product.stock),
      image_url: product.image_url,
      quantity: Math.min(quantity, Math.max(1, toNumber(product.stock) || 1))
    });
  }

  function removeItem(id: number) {
    items.value = items.value.filter((item) => item.id !== id);
  }

  function updateQuantity(id: number, quantity: number) {
    const item = items.value.find((entry) => entry.id === id);
    if (!item) {
      return;
    }

    if (quantity <= 0) {
      removeItem(id);
      return;
    }

    item.quantity = Math.min(quantity, item.stock || 9999);
  }

  function clearCart() {
    items.value = [];
  }

  return {
    items,
    totalCount,
    totalAmount,
    addItem,
    removeItem,
    updateQuantity,
    clearCart
  };
});
