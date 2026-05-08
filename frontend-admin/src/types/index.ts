export interface AdminUser {
  id: number;
  username: string;
}

export interface Product {
  id: number;
  name: string;
  category: string;
  price: number | string;
  stock: number | string;
  description: string;
  image_url?: string;
  created_at?: string;
  updated_at?: string;
}

export interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
  cover_image?: string;
  sort_order?: number;
  product_count?: number;
}

export interface OrderItem {
  id?: number;
  product_id: number;
  product_name: string;
  price: number;
  quantity: number;
  image_url?: string;
  subtotal: number;
}

export interface Order {
  id: number;
  order_no: string;
  customer_name: string;
  phone: string;
  address: string;
  note: string;
  status: string;
  total_amount: number;
  created_at: string;
  items: OrderItem[];
}

export interface CustomerProfile {
  id: number;
  name: string;
  phone: string;
  city: string;
  level: string;
  total_orders: number;
  total_spent: number;
  created_at: string;
}

export interface DashboardStats {
  productCount: number;
  categoryCount: number;
  orderCount: number;
  orderAmount: number;
  totalStock: number;
  customerCount: number;
  lowStockProducts: number;
  latestOrders: Order[];
  categorySummary: Array<{
    category: string;
    product_count: number;
  }>;
}
