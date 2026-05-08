import { computed, ref } from "vue";
import { defineStore } from "pinia";
import { getAuth, login, logout } from "../api/admin";
import type { AdminUser } from "../types";

export const useAuthStore = defineStore("admin-auth", () => {
  const user = ref<AdminUser | null>(null);
  const initialized = ref(false);
  const loading = ref(false);

  const isAuthenticated = computed(() => Boolean(user.value));

  async function initialize() {
    if (initialized.value) {
      return;
    }

    try {
      const result = await getAuth();
      user.value = result.user;
    } catch {
      user.value = null;
    } finally {
      initialized.value = true;
    }
  }

  async function signIn(username: string, password: string) {
    loading.value = true;

    try {
      const result = await login({ username, password });
      user.value = result.user;
      initialized.value = true;
      return result.user;
    } finally {
      loading.value = false;
    }
  }

  async function signOut() {
    await logout();
    user.value = null;
    initialized.value = true;
  }

  return {
    user,
    initialized,
    loading,
    isAuthenticated,
    initialize,
    signIn,
    signOut
  };
});
