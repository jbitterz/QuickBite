import { useState } from 'react';
import { MapPin, DollarSign, Package, Navigation } from 'lucide-react';

interface Delivery {
  id: string;
  restaurantName: string;
  pickupAddress: string;
  dropoffAddress: string;
  customerName: string;
  payout: number;
  distance: string;
  estimatedTime: string;
}

const availableDeliveries: Delivery[] = [
  {
    id: 'DEL-2001',
    restaurantName: 'Italian Bistro',
    pickupAddress: '123 Main St, Downtown',
    dropoffAddress: '456 Oak Ave, Westside',
    customerName: 'John Smith',
    payout: 8.50,
    distance: '2.3 km',
    estimatedTime: '15 min',
  },
  {
    id: 'DEL-2002',
    restaurantName: 'Sushi Master',
    pickupAddress: '789 Center Blvd, Midtown',
    dropoffAddress: '321 Pine St, Eastside',
    customerName: 'Sarah Johnson',
    payout: 12.00,
    distance: '4.1 km',
    estimatedTime: '22 min',
  },
  {
    id: 'DEL-2003',
    restaurantName: 'Burger House',
    pickupAddress: '555 Market St, Downtown',
    dropoffAddress: '888 Elm St, Northside',
    customerName: 'Michael Brown',
    payout: 9.75,
    distance: '3.2 km',
    estimatedTime: '18 min',
  },
  {
    id: 'DEL-2004',
    restaurantName: 'Thai Spice',
    pickupAddress: '222 Broadway, Theater District',
    dropoffAddress: '999 Maple Ave, Southside',
    customerName: 'Emily Davis',
    payout: 11.50,
    distance: '3.8 km',
    estimatedTime: '20 min',
  },
];

export function RiderDashboard() {
  const [availableList, setAvailableList] = useState<Delivery[]>(availableDeliveries);
  const [currentDelivery, setCurrentDelivery] = useState<Delivery | null>(null);
  const [deliveryStatus, setDeliveryStatus] = useState<'picked_up' | 'in_transit'>('picked_up');

  const acceptDelivery = (delivery: Delivery) => {
    setCurrentDelivery(delivery);
    setAvailableList((prev) => prev.filter((d) => d.id !== delivery.id));
    setDeliveryStatus('picked_up');
  };

  const markAsDelivered = () => {
    setCurrentDelivery(null);
  };

  const startDelivery = () => {
    setDeliveryStatus('in_transit');
  };

  return (
    <div className="flex gap-8">
      <div className="flex-1">
        <div className="mb-8">
          <h1 className="text-gray-900 mb-2">Available Deliveries</h1>
          <p className="text-gray-600">Accept deliveries to start earning</p>
        </div>

        {availableList.length === 0 ? (
          <div className="bg-white rounded-lg shadow-md p-12 text-center">
            <Package className="w-16 h-16 text-gray-300 mx-auto mb-4" />
            <h3 className="text-gray-900 mb-2">No Available Deliveries</h3>
            <p className="text-gray-600">New delivery requests will appear here</p>
          </div>
        ) : (
          <div className="space-y-4">
            {availableList.map((delivery) => (
              <div
                key={delivery.id}
                className="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow"
              >
                <div className="flex items-start justify-between mb-4">
                  <div>
                    <h3 className="text-gray-900 mb-1">{delivery.id}</h3>
                    <p className="text-gray-600">{delivery.restaurantName}</p>
                  </div>
                  <div className="text-right">
                    <p className="text-[#F28500] mb-1">${delivery.payout.toFixed(2)}</p>
                    <p className="text-gray-600">{delivery.distance}</p>
                  </div>
                </div>

                <div className="space-y-3 mb-6">
                  <div className="flex gap-3">
                    <div className="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                      <MapPin className="w-4 h-4 text-blue-600" />
                    </div>
                    <div className="flex-1">
                      <p className="text-gray-900 mb-1">Pickup</p>
                      <p className="text-gray-600">{delivery.pickupAddress}</p>
                    </div>
                  </div>

                  <div className="flex gap-3">
                    <div className="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                      <MapPin className="w-4 h-4 text-green-600" />
                    </div>
                    <div className="flex-1">
                      <p className="text-gray-900 mb-1">Drop-off</p>
                      <p className="text-gray-600">{delivery.dropoffAddress}</p>
                      <p className="text-gray-500">Customer: {delivery.customerName}</p>
                    </div>
                  </div>
                </div>

                <div className="flex items-center justify-between">
                  <p className="text-gray-600">Est. time: {delivery.estimatedTime}</p>
                  <button
                    onClick={() => acceptDelivery(delivery)}
                    className="bg-[#F28500] hover:bg-[#CC7722] text-white px-6 py-2 rounded-lg transition-colors"
                  >
                    Accept Delivery
                  </button>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>

      <div className="w-96">
        <div className="bg-white rounded-lg shadow-md p-6 sticky top-24">
          <h2 className="text-gray-900 mb-4 flex items-center gap-2">
            <Navigation className="w-5 h-5" />
            Current Delivery
          </h2>

          {!currentDelivery ? (
            <div className="text-center py-8">
              <Package className="w-12 h-12 text-gray-300 mx-auto mb-3" />
              <p className="text-gray-600">No active delivery</p>
              <p className="text-gray-500">Accept a delivery to get started</p>
            </div>
          ) : (
            <div>
              <div className="mb-6">
                <div className="flex items-center justify-between mb-4">
                  <span className="px-3 py-1 rounded-full bg-blue-100 text-blue-700">
                    {deliveryStatus === 'picked_up' ? 'Picked Up' : 'In Transit'}
                  </span>
                  <span className="text-gray-900">{currentDelivery.id}</span>
                </div>

                <div className="mb-4 pb-4 border-b border-gray-100">
                  <p className="text-gray-900 mb-1">{currentDelivery.restaurantName}</p>
                  <p className="text-gray-600">for {currentDelivery.customerName}</p>
                </div>

                <div className="space-y-4 mb-6">
                  <div className="flex gap-3">
                    <div className="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                      <MapPin className="w-4 h-4 text-blue-600" />
                    </div>
                    <div className="flex-1">
                      <p className="text-gray-900 mb-1">Pickup</p>
                      <p className="text-gray-600">{currentDelivery.pickupAddress}</p>
                    </div>
                  </div>

                  <div className="h-8 border-l-2 border-dashed border-gray-300 ml-4"></div>

                  <div className="flex gap-3">
                    <div className="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                      <MapPin className="w-4 h-4 text-green-600" />
                    </div>
                    <div className="flex-1">
                      <p className="text-gray-900 mb-1">Drop-off</p>
                      <p className="text-gray-600">{currentDelivery.dropoffAddress}</p>
                    </div>
                  </div>
                </div>

                <div className="flex items-center justify-between mb-6 p-4 bg-gray-50 rounded-lg">
                  <div className="flex items-center gap-2">
                    <DollarSign className="w-5 h-5 text-[#F28500]" />
                    <span className="text-gray-900">Payout</span>
                  </div>
                  <span className="text-gray-900">${currentDelivery.payout.toFixed(2)}</span>
                </div>
              </div>

              {deliveryStatus === 'picked_up' ? (
                <button
                  onClick={startDelivery}
                  className="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg transition-colors mb-3"
                >
                  Start Delivery
                </button>
              ) : (
                <button
                  onClick={markAsDelivered}
                  className="w-full bg-[#F28500] hover:bg-[#CC7722] text-white py-3 rounded-lg transition-colors mb-3"
                >
                  Mark as Delivered
                </button>
              )}

              <button className="w-full bg-white hover:bg-gray-50 text-gray-900 border border-gray-200 py-3 rounded-lg transition-colors">
                Contact Customer
              </button>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
