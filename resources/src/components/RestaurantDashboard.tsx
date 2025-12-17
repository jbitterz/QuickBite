import { useState } from 'react';
import { Clock, DollarSign, User, Package } from 'lucide-react';

interface Order {
  id: string;
  customerName: string;
  items: string[];
  total: number;
  status: 'new' | 'confirmed' | 'preparing' | 'ready' | 'delivered';
  orderTime: string;
}

interface MenuItem {
  id: string;
  name: string;
  price: number;
  category: string;
  available: boolean;
}

const mockOrders: Order[] = [
  {
    id: 'ORD-1001',
    customerName: 'John Smith',
    items: ['Margherita Pizza', 'Caesar Salad'],
    total: 21.98,
    status: 'new',
    orderTime: '2 min ago',
  },
  {
    id: 'ORD-1002',
    customerName: 'Sarah Johnson',
    items: ['Spaghetti Carbonara', 'Tiramisu'],
    total: 21.98,
    status: 'new',
    orderTime: '5 min ago',
  },
  {
    id: 'ORD-1003',
    customerName: 'Michael Brown',
    items: ['Lasagna', 'Bruschetta'],
    total: 23.98,
    status: 'confirmed',
    orderTime: '12 min ago',
  },
  {
    id: 'ORD-1004',
    customerName: 'Emily Davis',
    items: ['Margherita Pizza', 'Tiramisu', 'Caesar Salad'],
    total: 28.97,
    status: 'preparing',
    orderTime: '18 min ago',
  },
  {
    id: 'ORD-1005',
    customerName: 'David Wilson',
    items: ['Spaghetti Carbonara', 'Bruschetta'],
    total: 22.98,
    status: 'ready',
    orderTime: '25 min ago',
  },
];

const mockMenuItems: MenuItem[] = [
  { id: '1', name: 'Margherita Pizza', price: 12.99, category: 'Main Course', available: true },
  { id: '2', name: 'Caesar Salad', price: 8.99, category: 'Appetizers', available: true },
  { id: '3', name: 'Spaghetti Carbonara', price: 14.99, category: 'Main Course', available: true },
  { id: '4', name: 'Tiramisu', price: 6.99, category: 'Desserts', available: true },
  { id: '5', name: 'Bruschetta', price: 7.99, category: 'Appetizers', available: true },
  { id: '6', name: 'Lasagna', price: 15.99, category: 'Main Course', available: false },
];

export function RestaurantDashboard() {
  const [orders, setOrders] = useState<Order[]>(mockOrders);
  const [view, setView] = useState<'orders' | 'menu'>('orders');
  const [menuItems, setMenuItems] = useState<MenuItem[]>(mockMenuItems);

  const updateOrderStatus = (orderId: string, newStatus: Order['status']) => {
    setOrders((prevOrders) =>
      prevOrders.map((order) =>
        order.id === orderId ? { ...order, status: newStatus } : order
      )
    );
  };

  const toggleAvailability = (itemId: string) => {
    setMenuItems((prevItems) =>
      prevItems.map((item) =>
        item.id === itemId ? { ...item, available: !item.available } : item
      )
    );
  };

  const getStatusBadge = (status: Order['status']) => {
    const styles = {
      new: 'bg-red-100 text-red-700',
      confirmed: 'bg-blue-100 text-blue-700',
      preparing: 'bg-yellow-100 text-yellow-700',
      ready: 'bg-green-100 text-green-700',
      delivered: 'bg-gray-100 text-gray-700',
    };

    const labels = {
      new: 'New Order',
      confirmed: 'Confirmed',
      preparing: 'Preparing',
      ready: 'Ready',
      delivered: 'Delivered',
    };

    return (
      <span className={`px-3 py-1 rounded-full ${styles[status]}`}>
        {labels[status]}
      </span>
    );
  };

  const getNextAction = (status: Order['status']) => {
    switch (status) {
      case 'new':
        return { label: 'Confirm Order', nextStatus: 'confirmed' as const };
      case 'confirmed':
        return { label: 'Start Preparing', nextStatus: 'preparing' as const };
      case 'preparing':
        return { label: 'Mark Ready', nextStatus: 'ready' as const };
      case 'ready':
        return { label: 'Mark Delivered', nextStatus: 'delivered' as const };
      default:
        return null;
    }
  };

  const newOrders = orders.filter((order) => order.status === 'new');
  const activeOrders = orders.filter((order) => order.status !== 'delivered');

  if (view === 'menu') {
    return (
      <div>
        <div className="flex items-center justify-between mb-8">
          <div>
            <h1 className="text-gray-900 mb-2">Menu Management</h1>
            <p className="text-gray-600">Manage your menu items and availability</p>
          </div>
          <button
            onClick={() => setView('orders')}
            className="bg-[#F28500] hover:bg-[#CC7722] text-white px-6 py-3 rounded-lg transition-colors"
          >
            View Orders
          </button>
        </div>

        <div className="bg-white rounded-lg shadow-md overflow-hidden">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-200">
              <tr>
                <th className="text-left px-6 py-4 text-gray-900">Item Name</th>
                <th className="text-left px-6 py-4 text-gray-900">Category</th>
                <th className="text-left px-6 py-4 text-gray-900">Price</th>
                <th className="text-left px-6 py-4 text-gray-900">Status</th>
                <th className="text-left px-6 py-4 text-gray-900">Actions</th>
              </tr>
            </thead>
            <tbody>
              {menuItems.map((item, index) => (
                <tr
                  key={item.id}
                  className={index !== menuItems.length - 1 ? 'border-b border-gray-100' : ''}
                >
                  <td className="px-6 py-4 text-gray-900">{item.name}</td>
                  <td className="px-6 py-4 text-gray-600">{item.category}</td>
                  <td className="px-6 py-4 text-gray-900">${item.price.toFixed(2)}</td>
                  <td className="px-6 py-4">
                    {item.available ? (
                      <span className="px-3 py-1 rounded-full bg-green-100 text-green-700">
                        Available
                      </span>
                    ) : (
                      <span className="px-3 py-1 rounded-full bg-red-100 text-red-700">
                        Unavailable
                      </span>
                    )}
                  </td>
                  <td className="px-6 py-4">
                    <button
                      onClick={() => toggleAvailability(item.id)}
                      className="text-[#F28500] hover:text-[#CC7722] transition-colors"
                    >
                      Toggle Availability
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    );
  }

  return (
    <div>
      <div className="flex items-center justify-between mb-8">
        <div>
          <h1 className="text-gray-900 mb-2">Order Management</h1>
          <p className="text-gray-600">Process and manage incoming orders</p>
        </div>
        <button
          onClick={() => setView('menu')}
          className="bg-white hover:bg-gray-50 text-gray-900 border border-gray-200 px-6 py-3 rounded-lg transition-colors"
        >
          Manage Menu
        </button>
      </div>

      {newOrders.length > 0 && (
        <div className="mb-8">
          <h2 className="text-gray-900 mb-4 flex items-center gap-2">
            <Package className="w-5 h-5 text-red-500" />
            New Orders ({newOrders.length})
          </h2>
          <div className="grid grid-cols-2 gap-6">
            {newOrders.map((order) => {
              const action = getNextAction(order.status);
              return (
                <div
                  key={order.id}
                  className="bg-white rounded-lg shadow-md p-6 border-2 border-red-200 animate-pulse"
                  style={{ animationDuration: '2s' }}
                >
                  <div className="flex items-start justify-between mb-4">
                    <div>
                      <h3 className="text-gray-900 mb-1">{order.id}</h3>
                      <p className="text-gray-600 flex items-center gap-2">
                        <User className="w-4 h-4" />
                        {order.customerName}
                      </p>
                    </div>
                    {getStatusBadge(order.status)}
                  </div>

                  <div className="mb-4 pb-4 border-b border-gray-100">
                    <p className="text-gray-600 mb-2">Items:</p>
                    <ul className="space-y-1">
                      {order.items.map((item, index) => (
                        <li key={index} className="text-gray-900">
                          • {item}
                        </li>
                      ))}
                    </ul>
                  </div>

                  <div className="flex items-center justify-between mb-4">
                    <div className="flex items-center gap-2 text-gray-600">
                      <Clock className="w-4 h-4" />
                      <span>{order.orderTime}</span>
                    </div>
                    <div className="flex items-center gap-2 text-gray-900">
                      <DollarSign className="w-5 h-5" />
                      <span>{order.total.toFixed(2)}</span>
                    </div>
                  </div>

                  {action && (
                    <button
                      onClick={() => updateOrderStatus(order.id, action.nextStatus)}
                      className="w-full bg-[#F28500] hover:bg-[#CC7722] text-white py-3 rounded-lg transition-colors"
                    >
                      {action.label}
                    </button>
                  )}
                </div>
              );
            })}
          </div>
        </div>
      )}

      <div>
        <h2 className="text-gray-900 mb-4">All Active Orders</h2>
        <div className="bg-white rounded-lg shadow-md overflow-hidden">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-200">
              <tr>
                <th className="text-left px-6 py-4 text-gray-900">Order ID</th>
                <th className="text-left px-6 py-4 text-gray-900">Customer</th>
                <th className="text-left px-6 py-4 text-gray-900">Items</th>
                <th className="text-left px-6 py-4 text-gray-900">Total</th>
                <th className="text-left px-6 py-4 text-gray-900">Status</th>
                <th className="text-left px-6 py-4 text-gray-900">Time</th>
                <th className="text-left px-6 py-4 text-gray-900">Action</th>
              </tr>
            </thead>
            <tbody>
              {activeOrders.map((order, index) => {
                const action = getNextAction(order.status);
                return (
                  <tr
                    key={order.id}
                    className={index !== activeOrders.length - 1 ? 'border-b border-gray-100' : ''}
                  >
                    <td className="px-6 py-4 text-gray-900">{order.id}</td>
                    <td className="px-6 py-4 text-gray-900">{order.customerName}</td>
                    <td className="px-6 py-4 text-gray-600">{order.items.length} items</td>
                    <td className="px-6 py-4 text-gray-900">${order.total.toFixed(2)}</td>
                    <td className="px-6 py-4">{getStatusBadge(order.status)}</td>
                    <td className="px-6 py-4 text-gray-600">{order.orderTime}</td>
                    <td className="px-6 py-4">
                      {action && (
                        <button
                          onClick={() => updateOrderStatus(order.id, action.nextStatus)}
                          className="text-[#F28500] hover:text-[#CC7722] transition-colors"
                        >
                          {action.label}
                        </button>
                      )}
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
