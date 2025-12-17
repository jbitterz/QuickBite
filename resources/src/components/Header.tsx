import { UserRole } from '../App';
import { UtensilsCrossed, User } from 'lucide-react';

interface HeaderProps {
  currentRole: UserRole;
  onRoleChange: (role: UserRole) => void;
}

export function Header({ currentRole, onRoleChange }: HeaderProps) {
  return (
    <header className="bg-white shadow-sm sticky top-0 z-50">
      <div className="mx-auto px-8 py-4" style={{ maxWidth: '1440px' }}>
        <div className="flex items-center justify-between">
          <div className="flex items-center gap-3">
            <div className="bg-[#F28500] p-2 rounded-lg">
              <UtensilsCrossed className="w-6 h-6 text-white" />
            </div>
            <span className="text-gray-900" style={{ fontSize: '20px', fontWeight: '600' }}>
              FoodExpress
            </span>
          </div>

          <nav className="flex items-center gap-6">
            <button
              onClick={() => onRoleChange('customer')}
              className={`px-4 py-2 rounded-lg transition-colors ${
                currentRole === 'customer'
                  ? 'bg-[#F28500] text-white'
                  : 'text-gray-600 hover:text-gray-900'
              }`}
            >
              Customer
            </button>
            <button
              onClick={() => onRoleChange('restaurant')}
              className={`px-4 py-2 rounded-lg transition-colors ${
                currentRole === 'restaurant'
                  ? 'bg-[#F28500] text-white'
                  : 'text-gray-600 hover:text-gray-900'
              }`}
            >
              Restaurant Admin
            </button>
            <button
              onClick={() => onRoleChange('rider')}
              className={`px-4 py-2 rounded-lg transition-colors ${
                currentRole === 'rider'
                  ? 'bg-[#F28500] text-white'
                  : 'text-gray-600 hover:text-gray-900'
              }`}
            >
              Rider
            </button>

            <div className="ml-4 w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center cursor-pointer hover:bg-gray-300 transition-colors">
              <User className="w-5 h-5 text-gray-600" />
            </div>
          </nav>
        </div>
      </div>
    </header>
  );
}
