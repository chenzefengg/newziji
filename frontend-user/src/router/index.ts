import { createRouter, createWebHistory } from "vue-router";

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: "/",
      component: () => import("../layouts/UserLayout.vue"),
      children: [
        {
          path: "",
          name: "home",
          component: () => import("../views/HomeView.vue")
        },
        {
          path: "products",
          name: "products",
          component: () => import("../views/ProductListView.vue")
        },
        {
          path: "products/:id",
          name: "product-detail",
          component: () => import("../views/ProductDetailView.vue")
        },
        {
          path: "cart",
          name: "cart",
          component: () => import("../views/CartView.vue")
        },
        {
          path: "orders",
          name: "orders",
          component: () => import("../views/OrdersView.vue")
        },
        {
          path: "profile",
          name: "profile",
          component: () => import("../views/ProfileView.vue")
        }
      ]
    }
  ],
  scrollBehavior() {
    return { top: 0 };
  }
});

export default router;
