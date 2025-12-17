import axios from 'axios';

const API_BASE_URL = 'http://localhost/QuickBite/public/api';

const api = axios.create({
  baseURL: API_BASE_URL,
});

export const restaurantAPI = {
  getAll: () => api.get('/restaurants'),
  getById: (id: number) => api.get(`/restaurants/${id}`),
  getMenu: (id: number) => api.get(`/restaurants/${id}/menu`),
};

export const orderAPI = {
  create: (data: any) => api.post('/orders', data),
  update: (id: number, data: any) => api.put(`/orders/${id}`, data),
  delete: (id: number) => api.delete(`/orders/${id}`),
};

export const authAPI = {
  register: (data: any) => api.post('/register', data),
  login: (data: any) => api.post('/login', data),
  logout: () => api.post('/logout'),
};

export default api;