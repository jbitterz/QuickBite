import { useState } from 'react';
import { GuestLayout } from './components/layouts/GuestLayout';
import { AppLayout } from './components/layouts/AppLayout';
import { AdminDashboardLayout } from './components/layouts/AdminDashboardLayout';
import { CustomerDashboard } from './components/CustomerDashboard';
import { RestaurantDashboard } from './components/RestaurantDashboard';
import { RiderDashboard } from './components/RiderDashboard';

export type UserRole = 'customer' | 'restaurant' | 'rider';

export default function App() {
  const [isAuthenticated, setIsAuthenticated] = useState(false);
  const [currentRole, setCurrentRole] = useState<UserRole>('customer');

  const handleLogin = (role: UserRole) => {
    setCurrentRole(role);
    setIsAuthenticated(true);
  };

  const handleLogout = () => {
    setIsAuthenticated(false);
    setCurrentRole('customer');
  };

  if (!isAuthenticated) {
    return <GuestLayout onLogin={handleLogin} />;
  }

  if (currentRole === 'restaurant') {
    return (
      <AdminDashboardLayout onLogout={handleLogout}>
        <RestaurantDashboard />
      </AdminDashboardLayout>
    );
  }

  return (
    <AppLayout currentRole={currentRole} onRoleChange={setCurrentRole} onLogout={handleLogout}>
      {currentRole === 'customer' && <CustomerDashboard />}
      {currentRole === 'rider' && <RiderDashboard />}
    </AppLayout>
  );
}
