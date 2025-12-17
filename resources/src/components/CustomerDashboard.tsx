import { useState } from 'react';
import { Search, Star, Clock, ShoppingCart, Plus, Minus, X } from 'lucide-react';
import { ImageWithFallback } from './figma/ImageWithFallback';

interface Restaurant {
  id: string;
  name: string;
  rating: number;
  deliveryTime: string;
  cuisine: string;
  image: string;
  available: boolean;
}

interface MenuItem {
  id: string;
  name: string;
  description: string;
  price: number;
  category: string;
  image: string;
}

interface CartItem extends MenuItem {
  quantity: number;
}

const restaurants: Restaurant[] = [
  {
    id: '1',
    name: 'Italian Bistro',
    rating: 4.8,
    deliveryTime: '25-35 min',
    cuisine: 'Italian',
    image: 'italian restaurant',
    available: true,
  },
  {
    id: '2',
    name: 'Sushi Master',
    rating: 4.9,
    deliveryTime: '30-40 min',
    cuisine: 'Japanese',
    image: 'sushi restaurant',
    available: true,
  },
  {
    id: '3',
    name: 'Burger House',
    rating: 4.6,
    deliveryTime: '20-30 min',
    cuisine: 'American',
    image: 'burger restaurant',
    available: true,
  },
  {
    id: '4',
    name: 'Thai Spice',
    rating: 4.7,
    deliveryTime: '35-45 min',
    cuisine: 'Thai',
    image: 'thai restaurant',
    available: false,
  },
  {
    id: '5',
    name: 'Mediterranean Grill',
    rating: 4.8,
    deliveryTime: '25-35 min',
    cuisine: 'Mediterranean',
    image: 'mediterranean food',
    available: true,
  },
  {
    id: '6',
    name: 'Chinese Dragon',
    rating: 4.5,
    deliveryTime: '30-40 min',
    cuisine: 'Chinese',
    image: 'chinese restaurant',
    available: true,
  },
];

const menuItems: MenuItem[] = [
  {
    id: 'm1',
    name: 'Margherita Pizza',
    description: 'Fresh mozzarella, tomato sauce, and basil',
    price: 12.99,
    category: 'Main Course',
    image: 'margherita pizza',
  },
  {
    id: 'm2',
    name: 'Caesar Salad',
    description: 'Crisp romaine lettuce with Caesar dressing',
    price: 8.99,
    category: 'Appetizers',
    image: 'caesar salad',
  },
  {
    id: 'm3',
    name: 'Spaghetti Carbonara',
    description: 'Creamy pasta with bacon and parmesan',
    price: 14.99,
    category: 'Main Course',
    image: 'carbonara pasta',
  },
  {
    id: 'm4',
    name: 'Tiramisu',
    description: 'Classic Italian dessert with coffee flavor',
    price: 6.99,
    category: 'Desserts',
    image: 'tiramisu dessert',
  },
  {
    id: 'm5',
    name: 'Bruschetta',
    description: 'Toasted bread with tomatoes and garlic',
    price: 7.99,
    category: 'Appetizers',
    image: 'bruschetta',
  },
  {
    id: 'm6',
    name: 'Lasagna',
    description: 'Layered pasta with meat sauce and cheese',
    price: 15.99,
    category: 'Main Course',
    image: 'lasagna',
  },
];

export function CustomerDashboard() {
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedRestaurant, setSelectedRestaurant] = useState<Restaurant | null>(null);
  const [cart, setCart] = useState<CartItem[]>([]);

  const filteredRestaurants = restaurants.filter((restaurant) =>
    restaurant.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
    restaurant.cuisine.toLowerCase().includes(searchQuery.toLowerCase())
  );

  const addToCart = (item: MenuItem) => {
    setCart((prevCart) => {
      const existingItem = prevCart.find((cartItem) => cartItem.id === item.id);
      if (existingItem) {
        return prevCart.map((cartItem) =>
          cartItem.id === item.id
            ? { ...cartItem, quantity: cartItem.quantity + 1 }
            : cartItem
        );
      }
      return [...prevCart, { ...item, quantity: 1 }];
    });
  };

  const updateQuantity = (id: string, delta: number) => {
    setCart((prevCart) => {
      return prevCart
        .map((item) =>
          item.id === id ? { ...item, quantity: item.quantity + delta } : item
        )
        .filter((item) => item.quantity > 0);
    });
  };

  const removeFromCart = (id: string) => {
    setCart((prevCart) => prevCart.filter((item) => item.id !== id));
  };

  const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
  const deliveryFee = cart.length > 0 ? 3.99 : 0;
  const total = subtotal + deliveryFee;

  const groupedMenuItems = menuItems.reduce((acc, item) => {
    if (!acc[item.category]) {
      acc[item.category] = [];
    }
    acc[item.category].push(item);
    return acc;
  }, {} as Record<string, MenuItem[]>);

  if (selectedRestaurant) {
    return (
      <div className="flex gap-8">
        <div className="flex-1">
          <button
            onClick={() => setSelectedRestaurant(null)}
            className="mb-6 text-gray-600 hover:text-gray-900 transition-colors"
          >
            ← Back to Restaurants
          </button>

          <div className="bg-white rounded-lg shadow-md p-6 mb-6">
            <h1 className="text-gray-900 mb-2">{selectedRestaurant.name}</h1>
            <div className="flex items-center gap-4 text-gray-600">
              <div className="flex items-center gap-1">
                <Star className="w-4 h-4 fill-yellow-400 text-yellow-400" />
                <span>{selectedRestaurant.rating}</span>
              </div>
              <div className="flex items-center gap-1">
                <Clock className="w-4 h-4" />
                <span>{selectedRestaurant.deliveryTime}</span>
              </div>
              <span>{selectedRestaurant.cuisine}</span>
            </div>
          </div>

          <div className="space-y-8">
            {Object.entries(groupedMenuItems).map(([category, items]) => (
              <div key={category}>
                <h2 className="text-gray-900 mb-4">{category}</h2>
                <div className="space-y-4">
                  {items.map((item) => (
                    <div
                      key={item.id}
                      className="bg-white rounded-lg shadow-md p-4 flex gap-4 hover:shadow-lg transition-shadow"
                    >
                      <ImageWithFallback
                        src={item.image}
                        alt={item.name}
                        className="w-24 h-24 rounded-lg object-cover"
                      />
                      <div className="flex-1">
                        <h3 className="text-gray-900 mb-1">{item.name}</h3>
                        <p className="text-gray-600 mb-2">{item.description}</p>
                        <p className="text-[#F28500]">${item.price.toFixed(2)}</p>
                      </div>
                      <button
                        onClick={() => addToCart(item)}
                        className="bg-[#F28500] hover:bg-[#CC7722] text-white px-6 py-2 rounded-lg transition-colors h-fit"
                      >
                        Add
                      </button>
                    </div>
                  ))}
                </div>
              </div>
            ))}
          </div>
        </div>

        <div className="w-96">
          <div className="bg-white rounded-lg shadow-md p-6 sticky top-24">
            <h2 className="text-gray-900 mb-4 flex items-center gap-2">
              <ShoppingCart className="w-5 h-5" />
              Your Cart
            </h2>

            {cart.length === 0 ? (
              <p className="text-gray-500 text-center py-8">Your cart is empty</p>
            ) : (
              <>
                <div className="space-y-3 mb-6 max-h-96 overflow-y-auto">
                  {cart.map((item) => (
                    <div key={item.id} className="flex gap-3 pb-3 border-b border-gray-100">
                      <ImageWithFallback
                        src={item.image}
                        alt={item.name}
                        className="w-16 h-16 rounded-lg object-cover"
                      />
                      <div className="flex-1 min-w-0">
                        <h4 className="text-gray-900 truncate">{item.name}</h4>
                        <p className="text-gray-600">${item.price.toFixed(2)}</p>
                      </div>
                      <div className="flex flex-col items-end gap-2">
                        <button
                          onClick={() => removeFromCart(item.id)}
                          className="text-gray-400 hover:text-red-500 transition-colors"
                        >
                          <X className="w-4 h-4" />
                        </button>
                        <div className="flex items-center gap-2">
                          <button
                            onClick={() => updateQuantity(item.id, -1)}
                            className="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors"
                          >
                            <Minus className="w-3 h-3" />
                          </button>
                          <span className="text-gray-900 w-6 text-center">{item.quantity}</span>
                          <button
                            onClick={() => updateQuantity(item.id, 1)}
                            className="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors"
                          >
                            <Plus className="w-3 h-3" />
                          </button>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>

                <div className="space-y-2 mb-6 pt-4 border-t border-gray-200">
                  <div className="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>${subtotal.toFixed(2)}</span>
                  </div>
                  <div className="flex justify-between text-gray-600">
                    <span>Delivery Fee</span>
                    <span>${deliveryFee.toFixed(2)}</span>
                  </div>
                  <div className="flex justify-between text-gray-900 pt-2 border-t border-gray-200">
                    <span>Total</span>
                    <span>${total.toFixed(2)}</span>
                  </div>
                </div>

                <button className="w-full bg-[#F28500] hover:bg-[#CC7722] text-white py-3 rounded-lg transition-colors">
                  Place Order
                </button>
              </>
            )}
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="flex gap-8">
      <div className="flex-1">
        <div className="mb-8">
          <h1 className="text-gray-900 mb-6">Discover Restaurants</h1>
          <div className="relative">
            <Search className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
            <input
              type="text"
              placeholder="Search restaurants or cuisines..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F28500] focus:border-transparent"
            />
          </div>
        </div>

        <div className="grid grid-cols-3 gap-6">
          {filteredRestaurants.map((restaurant) => (
            <div
              key={restaurant.id}
              onClick={() => restaurant.available && setSelectedRestaurant(restaurant)}
              className={`bg-white rounded-lg shadow-md overflow-hidden transition-all ${
                restaurant.available
                  ? 'cursor-pointer hover:shadow-xl hover:-translate-y-1'
                  : 'opacity-60'
              }`}
            >
              <div className="relative h-48">
                <ImageWithFallback
                  src={restaurant.image}
                  alt={restaurant.name}
                  className="w-full h-full object-cover"
                />
                {!restaurant.available && (
                  <div className="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                    <span className="bg-white text-gray-900 px-4 py-2 rounded-lg">
                      Currently Closed
                    </span>
                  </div>
                )}
              </div>
              <div className="p-4">
                <h3 className="text-gray-900 mb-2">{restaurant.name}</h3>
                <div className="flex items-center justify-between text-gray-600">
                  <div className="flex items-center gap-1">
                    <Star className="w-4 h-4 fill-yellow-400 text-yellow-400" />
                    <span>{restaurant.rating}</span>
                  </div>
                  <div className="flex items-center gap-1">
                    <Clock className="w-4 h-4" />
                    <span>{restaurant.deliveryTime}</span>
                  </div>
                </div>
                <p className="text-gray-500 mt-2">{restaurant.cuisine}</p>
              </div>
            </div>
          ))}
        </div>
      </div>

      <div className="w-96">
        <div className="bg-white rounded-lg shadow-md p-6 sticky top-24">
          <h2 className="text-gray-900 mb-4 flex items-center gap-2">
            <ShoppingCart className="w-5 h-5" />
            Your Cart
          </h2>
          <p className="text-gray-500 text-center py-8">
            Select a restaurant to start ordering
          </p>
        </div>
      </div>
    </div>
  );
}
