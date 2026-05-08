import { http } from "./http";
import type { CreateOrderPayload, Order } from "../types";

export async function getOrders() {
  const { data } = await http.get<Order[]>("/api/orders.php");
  return data;
}

export async function createOrder(payload: CreateOrderPayload) {
  const { data } = await http.post<{ message: string; order: Order }>(
    "/api/orders.php",
    payload
  );
  return data;
}
