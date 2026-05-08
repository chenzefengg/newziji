import { createRouter, createWebHistory } from "vue-router";
import { pinia } from "../stores";
import { useAuthStore } from "../stores/auth";

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: "/login",
      name: "login",
      component: () => import("../views/LoginView.vue"),
      meta: { public: true }
    },
    {
      path: "/",
      component: () => import("../layouts/AdminLayout.vue"),
      children: [
        {
          path: "",
          name: "dashboard",
          component: () => import("../views/DashboardView.vue")
        },
        {
          path: "products",
          name: "products",
          component: () => import("../views/ProductManageView.vue")
        },
        {
          path: "categories",
          name: "categories",
          component: () => import("../views/CategoryManageView.vue")
        },
        {
          path: "orders",
          name: "orders",
          component: () => import("../views/OrderManageView.vue")
        },
        {
          path: "users",
          name: "users",
          component: () => import("../views/UserManageView.vue")
        },
        {
          path: "settings",
          name: "settings",
          component: () => import("../views/SettingsView.vue")
        }
      ]
    }
  ],
  scrollBehavior() {
    return { top: 0 };
  }
});

router.beforeEach(async (to) => {
  const authStore = useAuthStore(pinia);

  if (!authStore.initialized) {
    await authStore.initialize();
  }

  if (to.meta.public) {
    if (authStore.isAuthenticated && to.name === "login") {
      return { name: "dashboard" };
    }

    return true;
  }

  if (!authStore.isAuthenticated) {
    return { name: "login" };
  }

  return true;
});

export default router;
